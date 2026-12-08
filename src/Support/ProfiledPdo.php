<?php
declare(strict_types=1);
namespace BizStock\Support;
final class ProfiledPdo extends \PDO
{
    public function prepare(string $query,array $options=[]): \PDOStatement|false { $start=hrtime(true);try{return parent::prepare($query,$options);}finally{RequestProfile::sql('prepare',$query,(hrtime(true)-$start)/1e6);} }
    public function query(string $query,?int $fetchMode=null,mixed ...$fetchModeArgs): \PDOStatement|false { $start=hrtime(true);try{return $fetchMode===null?parent::query($query):parent::query($query,$fetchMode,...$fetchModeArgs);}finally{RequestProfile::sql('query',$query,(hrtime(true)-$start)/1e6);} }
    public function exec(string $statement): int|false { $start=hrtime(true);try{return parent::exec($statement);}finally{RequestProfile::sql('exec',$statement,(hrtime(true)-$start)/1e6);} }
    public function beginTransaction(): bool { $start=hrtime(true);try{return parent::beginTransaction();}finally{RequestProfile::record('transaction.begin',(hrtime(true)-$start)/1e6);} }
    public function commit(): bool { $start=hrtime(true);try{return parent::commit();}finally{RequestProfile::record('transaction.commit',(hrtime(true)-$start)/1e6);} }
    public function rollBack(): bool { $start=hrtime(true);try{return parent::rollBack();}finally{RequestProfile::record('transaction.rollback',(hrtime(true)-$start)/1e6);} }
}
