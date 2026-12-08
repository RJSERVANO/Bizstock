<?php
declare(strict_types=1);
namespace BizStock\Support;
final class ProfiledStatement extends \PDOStatement
{
    protected function __construct() {}
    public function execute(?array $params=null): bool { $start=hrtime(true);try{return parent::execute($params);}finally{RequestProfile::sql('execute',$this->queryString,(hrtime(true)-$start)/1e6);} }
}
