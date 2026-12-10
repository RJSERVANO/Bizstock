<?php
declare(strict_types=1);
namespace BizStock\Repositories;
final readonly class DashboardRepository
{
 public function __construct(private \PDO $pdo){}
 public function counts(): array
 {
  $rows=$this->pdo->query('SELECT unit_code,COUNT(*) AS active_products,CAST(COALESCE(SUM(CAST(quantity AS DECIMAL(30,0))),0) AS DECIMAL(45,0)) AS total_units,COALESCE(SUM(CASE WHEN quantity<=minimum_threshold THEN 1 ELSE 0 END),0) AS low_stock_products,COALESCE(SUM(CASE WHEN quantity=0 THEN 1 ELSE 0 END),0) AS out_of_stock_products FROM products WHERE is_active=1 '.(\BizStock\Support\DatabasePlatform::postgres($this->pdo)?'GROUP BY ROLLUP(unit_code)':'GROUP BY unit_code WITH ROLLUP'))->fetchAll();
  $result=['active_products'=>0,'total_units'=>'0','low_stock_products'=>0,'quantity_by_unit'=>[],'out_of_stock_products'=>0];
  foreach($rows as $r){if($r['unit_code']===null){foreach(['active_products','low_stock_products','out_of_stock_products'] as $key)$result[$key]=(int)$r[$key];$result['total_units']=$r['total_units'];}else $result['quantity_by_unit'][]=['unit_code'=>$r['unit_code'],'quantity'=>$r['total_units']];}
  usort($result['quantity_by_unit'],static fn($a,$b)=>strcmp($a['unit_code'],$b['unit_code']));return $result;
 }

 /** Indexed UTC range; Manila has a fixed +08:00 offset throughout the supported reporting range. */
 public function activity(string $from,string $until): array
 {
  $aggregate="CAST(COALESCE(SUM(CASE WHEN type='IN' THEN CAST(quantity AS DECIMAL(30,0)) ELSE 0 END),0) AS DECIMAL(45,0)) AS units_in, CAST(COALESCE(SUM(CASE WHEN type='OUT' THEN CAST(quantity AS DECIMAL(30,0)) ELSE 0 END),0) AS DECIMAL(45,0)) AS units_out";
  $day=\BizStock\Support\DatabasePlatform::postgres($this->pdo)?"DATE(transaction_date+INTERVAL '8 hours')":'DATE(DATE_ADD(transaction_date,INTERVAL 8 HOUR))';
  $group=\BizStock\Support\DatabasePlatform::postgres($this->pdo)?"GROUP BY ROLLUP($day)":'GROUP BY date WITH ROLLUP';
  $daily=$this->pdo->prepare("SELECT $day AS date, {$aggregate} FROM transactions WHERE transaction_date>=? AND transaction_date<? $group");
  $daily->execute([$from,$until]);
  $days=[];$totals=['units_in'=>'0','units_out'=>'0'];foreach($daily->fetchAll() as $row){if($row['date']===null)$totals=['units_in'=>$row['units_in'],'units_out'=>$row['units_out']];else $days[]=$row;}usort($days,static fn($a,$b)=>strcmp($a['date'],$b['date']));return ['days'=>$days,'totals'=>$totals];
 }
}
