<?php
declare(strict_types=1);
namespace BizStock\Support;

/** Derive bounded initial reads from our rendered filter controls, not a second filter definition. */
final class InitialPageData
{
    public static function requests(string $html,string $uri,string $base): array
    {
        if(!class_exists(\DOMDocument::class))return [];
        $path=substr(explode('?',$uri,2)[0],strlen($base));
        $endpoints=['/products'=>'/products','/history'=>'/transactions','/reports/inventory'=>'/reports/inventory','/reports/transactions'=>'/reports/transactions','/analytics'=>'/analytics','/users'=>'/users','/audit-events'=>'/audit-events','/stock-counts'=>'/stock-counts'];
        if(!isset($endpoints[$path])&&!in_array($path,['/dashboard','/categories','/suppliers','/products/new','/movements'],true)&&!preg_match('~^/products/[1-9][0-9]*/edit$~D',$path))return [];
        $previous=libxml_use_internal_errors(true);
        try{$doc=new \DOMDocument();$doc->loadHTML('<?xml encoding="UTF-8">'.$html,LIBXML_NONET|LIBXML_NOERROR|LIBXML_NOWARNING);}
        finally{libxml_clear_errors();libxml_use_internal_errors($previous);}
        $xp=new \DOMXPath($doc);$main=$xp->query('//main')->item(0);if(!$main)return [];
        $role=$main->getAttribute('data-role');$requests=[];
        if($path==='/movements'){
            parse_str(explode('?',$uri,2)[1]??'',$movement);
            return isset($movement['reversal_id'])?[]:['/products?q=&per_page=100'];
        }
        if($path==='/dashboard'){
            $period=$xp->query('//*[@data-activity-period]')->item(0);
            $requests[]='/dashboard'.($period?'?period=7':'');
            if($period)$requests[]='/analytics?group=unit&period=7&per_page=100';
            return $requests;
        }
        $form=$xp->query('//form[@data-search]')->item(0);$values=[];
        if($form)foreach($xp->query('.//input[@name]|.//select[@name]',$form) as $field){
            $value=$field->getAttribute('value');
            if($field->tagName==='select'){$options=$xp->query('.//option[@selected]',$field);$option=$options->item(0)??$xp->query('.//option',$field)->item(0);$value=$option?->getAttribute('value')??'';}
            $values[$field->getAttribute('name')]=$value;
        }
        if(in_array($path,['/products','/history'],true)){
            parse_str($path==='/products'?$main->getAttribute('data-list-query'):(explode('?',$uri,2)[1]??''),$query);
            foreach($query as $key=>$value)if(array_key_exists($key,$values)&&is_string($value))$values[$key]=$value;
        }
        // Match the client's compact, nonempty filter serialization.
        $values=array_filter($values,static fn($v)=>trim($v)!=='');
        if($path==='/analytics'){
            $end=new \DateTimeImmutable('today',new \DateTimeZone('Asia/Manila'));
            $values['date_from']=$end->modify('-6 days')->format('Y-m-d');$values['date_to']=$end->format('Y-m-d');
        }
        if(in_array($path,['/categories','/suppliers'],true)){
            $admin=$main->getAttribute('data-can-manage')==='true';
            $values=['include_products'=>'true']+($admin?['include_edit_version'=>'true']:[])+['q'=>'','sort'=>$path==='/categories'?'category_name':'supplier_name','page'=>'1','per_page'=>'25'];
            return [$path.'?'.http_build_query($values,'','&',PHP_QUERY_RFC3986)];
        }
        if(isset($endpoints[$path])){
            $values['page']=$path==='/products'?($query['page']??'1'):'1';$values['per_page']=$path==='/products'?($query['per_page']??'25'):'25';
            $requests[]=$endpoints[$path].'?'.http_build_query($values,'','&',PHP_QUERY_RFC3986);
        }
        if(in_array($path,['/products','/history','/reports/inventory','/reports/transactions','/products/new'],true)||str_ends_with($path,'/edit'))$requests[]='/categories?per_page=100&page=1';
        if(in_array($path,['/products','/reports/inventory','/products/new'],true)||str_ends_with($path,'/edit'))if($role!=='Viewer')$requests[]='/suppliers?per_page=100&page=1';
        if(preg_match('~^/products/([1-9][0-9]*)/edit$~D',$path,$edit)){
            $requests[]='/products/'.$edit[1];$requests[]='/transactions?product_id='.$edit[1].'&per_page=1';
        }
        return $requests;
    }
}
