<?php
declare(strict_types=1);
require __DIR__.'/BusinessFixture.php';
$f=new BusinessFixture('initialdata');
try{
    $f->product('INITIAL');$f->serve();
    foreach([1=>'Admin',2=>'Staff',5=>'Viewer'] as $id=>$role){
        $session=$f->login($id);
        foreach(['/dashboard','/products','/categories',...($role!=='Viewer'?['/suppliers','/history','/reports/inventory','/reports/transactions','/analytics','/stock-counts']:[]),...($role==='Admin'?['/users','/audit-events']:[])] as $path){
            [$status,,,$body]=$f->http($path,$session);
            $f->check($status===200 && is_string($body) && str_contains($body,'id="initial-page-data"'),$role.' initial HTML '.$path);
            preg_match('~<template id="initial-page-data">(.*?)</template>~s',$body,$match);
            $data=json_decode(html_entity_decode($match[1],ENT_QUOTES|ENT_HTML5,'UTF-8'),true,512,JSON_THROW_ON_ERROR);
            $f->check(count($data)<=3 && count($data)>0,'bounded initial payload');
            if($role==='Viewer')$f->check(!str_contains(json_encode($data),'supplier_name')&&!str_contains(json_encode($data),'password_hash'),'Viewer field allowlist');
        }
    }
    $viewer=$f->login(5);[$status]=$f->http('/suppliers',$viewer);$f->check($status===403,'Viewer HTML supplier denied');
    $f->browser('tests/browser/initial-page-data.cjs');
    echo 'PASS: '.$f->checks.' initial page data integration assertions.'.PHP_EOL;
}finally{$f->close();}
