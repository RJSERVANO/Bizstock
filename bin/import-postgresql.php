<?php
declare(strict_types=1);

use BizStock\Support\PdoFactory;

require dirname(__DIR__).'/vendor/autoload.php';

// Each run creates an isolated schema. Existing schemas are never overwritten.
try {
    if (PHP_SAPI !== 'cli' || $argc !== 2 || !preg_match('/^bizstock_[a-z][a-z0-9_]{1,38}$/D', $argv[1])) {
        throw new RuntimeException('Pass a new bizstock_ schema name.');
    }
    $schema = $argv[1];
    $root = dirname(__DIR__);
    $config = require $root.'/config/bootstrap.php';
    $source = (new PdoFactory($config))->connection();
    if ($config->dbTarget !== 'mysql84' || $config->dbTlsCa === '') throw new RuntimeException('Verified MySQL source required.');
    $url = parse_url((string)getenv('BIZSTOCK_PG_SESSION_URL'));
    $ca = realpath((string)getenv('BIZSTOCK_PG_CA'));
    if (!$ca || !is_array($url) || !preg_match('/^aws-[0-9]+-ap-southeast-1\.pooler\.supabase\.com$/D', $url['host']??'')
        || ($url['port']??5432)!==5432 || ($url['path']??'')!=='/postgres' ||
        rawurldecode($url['user']??'')!=='postgres.bjjoyeetwluzftrukkma') throw new RuntimeException('Invalid Singapore session pooler configuration.');
    $target = new PDO('pgsql:host='.$url['host'].';port=5432;dbname=postgres;sslmode=verify-full;sslrootcert='.str_replace('\\','/',$ca),
        rawurldecode($url['user']), rawurldecode($url['pass']), [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    if (!$target->query('SELECT ssl FROM pg_stat_ssl WHERE pid=pg_backend_pid()')->fetchColumn()) throw new RuntimeException('Pooler upstream SSL required.');

    $tables=['schema_migrations','users','categories','suppliers','products','transactions','security_locks',
        'operation_requests','audit_events','rate_limits','stock_counts','stock_count_lines','web_sessions','private_image_objects'];
    $source->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
    $source->exec('START TRANSACTION WITH CONSISTENT SNAPSHOT, READ ONLY');
    $existing=$source->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    if (array_diff($existing,$tables)||array_diff($tables,$existing)) throw new RuntimeException('Unexpected source table set.');
    $target->beginTransaction();
    $target->exec("CREATE SCHEMA $schema");
    $target->exec("REVOKE ALL ON SCHEMA $schema FROM PUBLIC,anon,authenticated,service_role");
    $target->exec("SET LOCAL search_path TO $schema,pg_catalog");
    $target->exec("SET LOCAL TIME ZONE 'UTC'");
    $target->exec(file_get_contents($root.'/database/postgresql/baseline.sql'));
    $counts=[];
    foreach ($tables as $table) {
        $stage=$table;
        $fields=$source->query("SHOW COLUMNS FROM $table")->fetchAll(PDO::FETCH_ASSOC);
        $names=$mysql=$postgres=$parameters=[];
        $identity=null;
        foreach ($fields as $field) {
            $col=$field['Field'];
            if (!preg_match('/^[a-z_][a-z0-9_]*$/D',$col)) throw new RuntimeException('Invalid source column.');
            $names[]=$col;
            $binary=str_contains($field['Type'],'blob');
            $mysql[]=$binary?"LOWER(HEX($col))":$col;
            $postgres[]=$binary?"encode($col,'hex')":(str_starts_with($field['Type'],'datetime')?"to_char($col,'YYYY-MM-DD HH24:MI:SS.US')":$col);
            $parameters[]=$binary?"decode(?,'hex')":'?';
            if($field['Extra']==='auto_increment') $identity=$col;
        }
        $pk=$source->query("SHOW INDEX FROM $table WHERE Key_name='PRIMARY'")->fetchAll(PDO::FETCH_ASSOC);
        usort($pk,fn($a,$b)=>$a['Seq_in_index']<=>$b['Seq_in_index']);
        $rows=$source->query('SELECT '.implode(',',$mysql)." FROM $table ORDER BY ".implode(',',array_column($pk,'Column_name')));
        $expected=[];
        $prefix="INSERT INTO $table (".implode(',',$names).') VALUES ';
        $values='('.implode(',',$parameters).')';
        $batch=[];
        $flush=static function() use (&$batch,$target,$prefix,$values): void {
            if (!$batch) return;
            $statement=$target->prepare($prefix.implode(',',array_fill(0,count($batch),$values)));
            $statement->execute(array_merge(...$batch));
            $batch=[];
        };
        $digest=static fn($row)=>hash('sha256',serialize(array_map(static fn($v)=>$v===null?null:(string)$v,$row)));
        while($row=$rows->fetch(PDO::FETCH_NUM)) {
            $expected[]=$digest($row);
            $batch[]=$row;
            if(count($batch)>=64 || $table==='private_image_objects') $flush();
        }
        $flush();
        $actual=[];
        $check=$target->query('SELECT '.implode(',',$postgres)." FROM $table");
        while($row=$check->fetch(PDO::FETCH_NUM)) $actual[]=$digest($row);
        sort($expected,SORT_STRING);sort($actual,SORT_STRING);
        if ($expected!==$actual) throw new RuntimeException('Row digests differ.');
        $counts[$table]=count($actual);
        if($identity!==null){
            $next=$source->prepare('SELECT AUTO_INCREMENT FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name=?');
            $next->execute([$table]);
            $target->prepare('SELECT setval(pg_get_serial_sequence(?,?),GREATEST(?::bigint,COALESCE(MAX('.$identity.'),0)+1),false) FROM '.$table)
                ->execute([$table,$identity,$next->fetchColumn()?:1]);
        }
    }
    $drift=$target->query("SELECT COUNT(*) FROM products p WHERE quantity <> (SELECT COALESCE(SUM(CASE WHEN type='IN' THEN quantity ELSE -quantity END),0) FROM transactions t WHERE t.product_id=p.product_id)")->fetchColumn();
    if((int)$drift!==0)throw new RuntimeException('Stock reconciliation failed.');
    $target->commit();
    $source->commit();
    echo json_encode(['verified_tables'=>count($counts),'verified_rows'=>array_sum($counts),'image_objects'=>$counts['private_image_objects'],'inventory_discrepancies'=>0]),PHP_EOL;
} catch (Throwable $error) {
    if (isset($target) && $target->inTransaction()) $target->rollBack();
    if (isset($source) && $source->inTransaction()) $source->rollBack();
    // Database errors can contain row contents, DSNs or identifiers supplied by the client.
    fwrite(STDERR,'Import failed at '.($stage??'setup').' ('.get_class($error).' '.$error->getCode().').'.PHP_EOL);
    exit(1);
}
