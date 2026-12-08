<?php
declare(strict_types=1);
use BizStock\Support\{Config,PdoFactory,DatabaseSessionHandler,DatabasePrivateImageStore,RequestContext};
use BizStock\Repositories\{SessionRepository,PrivateImageRepository};
require dirname(__DIR__,2).'/vendor/autoload.php';
if (PHP_SAPI==='cli-server') {
    if (($_SERVER['REQUEST_URI']??'')!=='/stream') { http_response_code(404);return; }
    (new \BizStock\Http\Response(200,str_repeat('0123456789abcdef',1048576),['Content-Type'=>'application/octet-stream']))->send(false,true);
    return;
}
if (($argv[1]??'')==='lock-probe') {
    $c=require dirname(__DIR__,2).'/config/bootstrap.php';$p=(new PdoFactory($c))->freshConnection();
    $q=$p->prepare('SELECT GET_LOCK(?,0)');$q->execute([$argv[2]]);echo $q->fetchColumn();exit;
}
require __DIR__.'/BusinessFixture.php';
$f=new BusinessFixture('cloud');
try {
    $c=$f->config;$factory=new PdoFactory($c);$p=$factory->freshConnection();
    $repository=new SessionRepository($p);$handler=new DatabaseSessionHandler($repository,'probe',2);
    $f->check(!$handler->validateId('unknown'),'strict mode rejects invented IDs');
    $handler->read('session');$handler->write('session','exact|payload');
    $key=hash('sha256','probe|session');
    $proc=proc_open([PHP_BINARY,__FILE__,'lock-probe',$key],[0=>['pipe','r'],1=>['pipe','w'],2=>['pipe','w']],$pipes,$c->root,$f->environment());fclose($pipes[0]);$out=stream_get_contents($pipes[1]);$err=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);$exit=proc_close($proc);
    $f->check($exit===0&&$out==='0','independent process cannot acquire held session lock');
    $f->check(!$f->pdo->inTransaction(),'session lock does not own business transaction');
    $handler->close();$handler=new DatabaseSessionHandler(new SessionRepository($factory->freshConnection()),'probe',2);
    $f->check($handler->read('session')==='exact|payload','session survives new connection/handler');$handler->close();
    $f->pdo->exec('UPDATE web_sessions SET expires_at=0');$f->check(!$handler->validateId('session'),'expired session ID rejected');
    $f->check($handler->gc(2)===1,'bounded expired session collection');
    $store=new DatabasePrivateImageStore(new PrivateImageRepository($f->pdo));$name=bin2hex(random_bytes(16)).'.webp';$bytes="\0binary\xff";
    $store->write($name,$bytes);$again=new DatabasePrivateImageStore(new PrivateImageRepository($factory->freshConnection()));
    $f->check($again->read($name)===$bytes,'binary image exact across independent connections');
    $store->delete($name);$f->check($again->read($name)===false,'deleted image is inaccessible');
    $f->check($c->sessionDriver==='files'&&$c->imageDriver==='files'&&$c->proxyMode==='none','local defaults preserved');
    if (getenv('CLOUD_TEST_TLS_CA')) {
        $secure=new Config(...array_replace(get_object_vars($c),['dbTlsCa'=>getenv('CLOUD_TEST_TLS_CA')]));
        $tls=(new PdoFactory($secure))->freshConnection()->query("SHOW STATUS LIKE 'Ssl_cipher'")->fetch();
        $f->check(($tls['Value']??'')!=='','verified TLS connection uses encryption');
        $wrong=new Config(...array_replace(get_object_vars($c),['dbTlsCa'=>getenv('CLOUD_TEST_WRONG_CA')]));
        try {(new PdoFactory($wrong))->freshConnection();throw new RuntimeException('Wrong CA accepted');}
        catch (\PDOException) { $f->check(true,'wrong trusted CA rejected'); }
    }
    $socket=stream_socket_server('tcp://127.0.0.1:0');$address=stream_socket_get_name($socket,false);fclose($socket);
    $streamProcess=proc_open([PHP_BINARY,'-d','output_buffering=0','-S',$address,__FILE__],[0=>['pipe','r'],1=>['file',$c->root.'/var/stream.log','a'],2=>['file',$c->root.'/var/stream.log','a']],$streamPipes,$c->root);
    fclose($streamPipes[0]);
    try {
        for($i=0;$i<100;$i++){$ready=@stream_socket_client('tcp://'.$address,$code,$error,0.1);if($ready){fclose($ready);break;}usleep(10000);}
        $download=file_get_contents('http://'.$address.'/stream');
        $f->check(strlen($download)===16777216&&hash('sha256',$download)===hash('sha256',str_repeat('0123456789abcdef',1048576)),'complete 16 MiB streamed HTTP payload byte preservation');
    } finally {proc_terminate($streamProcess);proc_close($streamProcess);}
    $_SERVER['HTTP_X_FORWARDED_PROTO']='https';$_SERVER['REMOTE_ADDR']='127.0.0.1';RequestContext::apply($c);
    $f->check(!isset($_SERVER['HTTPS']),'local mode ignores spoofed forwarding headers');
    putenv('APP_LOG_PATH=php://stderr');$loaded=Config::load($c->root);
    $f->check($loaded->logPath==='php://stderr','production stderr logging bootstraps without private writable directories');putenv('APP_LOG_PATH');
    $production=new Config(...array_replace(get_object_vars($c),['environment'=>'production','proxyMode'=>'vercel']));
    $f->reject(fn()=>RequestContext::apply($production),403,'Vercel proxy mode rejects requests outside Vercel');
    putenv('VERCEL=1');$_SERVER['HTTP_X_VERCEL_FORWARDED_FOR']='203.0.113.5';RequestContext::apply($production);
    $f->check($_SERVER['HTTPS']==='on'&&$_SERVER['REMOTE_ADDR']==='203.0.113.5','explicit Vercel mode normalizes edge HTTPS and client address');
    $options=\BizStock\Support\SessionManager::cookieOptions($production);
    $f->check($options['secure']&&$options['httponly']&&$options['samesite']==='Lax','production cookie security retained');
    putenv('VERCEL');unset($_SERVER['HTTPS']);
    putenv('SESSION_DRIVER=database');putenv('IMAGE_DRIVER=database');putenv('APP_STREAM_RESPONSES=1');
    $f->serve();$jar=$f->login();$old=$jar['cookie'];
    [$status]=$f->http('/api/v1/auth/me',$jar);$f->check($status===200,'database HTTP session authenticates');
    $f->serve();[$status]=$f->http('/api/v1/auth/me',$jar);$f->check($status===200,'HTTP session survives distinct web process');
    [$status]=$f->http('/api/v1/products',$jar,'POST',[], 'invalid');$f->check($status===403,'CSRF remains enforced');
    $viewer=$f->login(5);[$status]=$f->http('/api/v1/users',$viewer);$f->check($status===403,'Viewer cannot read users');
    $product=$f->product();$image=imagecreatetruecolor(4,4);ob_start();imagewebp($image);$webp=ob_get_clean();
    $boundary='boundary'.bin2hex(random_bytes(12));$body="--$boundary\r\nContent-Disposition: form-data; name=\"image\"; filename=\"test.webp\"\r\nContent-Type: image/webp\r\n\r\n$webp\r\n--$boundary--\r\n";
    $ctx=stream_context_create(['http'=>['method'=>'POST','ignore_errors'=>true,'header'=>"Cookie: bizstock_session={$jar['cookie']}\r\nX-CSRF-Token: {$jar['token']}\r\nContent-Type: multipart/form-data; boundary=$boundary",'content'=>$body]]);
    $result=file_get_contents($f->origin.'/api/v1/products/'.$product.'/image',false,$ctx);$headers=http_get_last_response_headers();
    $f->check(str_contains($headers[0],'200'),'validated HTTP image upload stored in database');
    $f->serve();[$status,,,$raw]=$f->http('/api/v1/products/'.$product.'/image',$jar);
    $f->check($status===200&&str_starts_with($raw,'RIFF'),'image survives web process replacement');
    $oldName=$f->pdo->query('SELECT product_image FROM products WHERE product_id='.$product)->fetchColumn();
    file_get_contents($f->origin.'/api/v1/products/'.$product.'/image',false,$ctx);
    $f->check($store->read($oldName)===false&&(int)$f->pdo->query('SELECT COUNT(*) FROM private_image_objects')->fetchColumn()===1,'replacement removes old durable object');
    $f->pdo->exec('UPDATE products SET is_active=0 WHERE product_id='.$product);
    file_get_contents($f->origin.'/api/v1/products/'.$product.'/image',false,$ctx);$headers=http_get_last_response_headers();
    $f->check(str_contains($headers[0],'409')&&(int)$f->pdo->query('SELECT COUNT(*) FROM private_image_objects')->fetchColumn()===1,'failed owner transaction removes newly uploaded object');
    $f->pdo->exec('UPDATE products SET is_active=1 WHERE product_id='.$product);
    [$status]=$f->http('/api/v1/products/'.$product.'/image',$jar,'DELETE',[],$jar['token']);
    $f->check($status===200&&(int)$f->pdo->query('SELECT COUNT(*) FROM private_image_objects')->fetchColumn()===0,'authorized deletion clears owner object');
    [$status]=$f->http('/api/v1/auth/logout',$jar,'POST',[],$jar['token']);$f->check($status===200,'logout succeeds');
    $jar['cookie']=$old;[$status]=$f->http('/api/v1/auth/me',$jar);$f->check($status===401,'logout destroys durable session');
    echo 'PASS: '.$f->checks.' cloud persistence assertions on '.$c->dbTarget.PHP_EOL;
} finally { putenv('SESSION_DRIVER');putenv('IMAGE_DRIVER');putenv('APP_STREAM_RESPONSES');$f->close(); }
