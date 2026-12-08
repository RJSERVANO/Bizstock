<?php
// Exercise the external runner on explicitly disposable loopback data; never starts a deployment.
declare(strict_types=1);
require __DIR__.'/BusinessFixture.php';
$f=new BusinessFixture('remote_runner');
try {
    putenv('SESSION_DRIVER=database');putenv('IMAGE_DRIVER=database');$f->serve();
    $env=array_replace(getenv(),['CLOUD_SMOKE_ORIGIN'=>$f->origin,'CLOUD_SMOKE_LOCAL_DISPOSABLE'=>'1','CLOUD_SMOKE_AUTH'=>'1','CLOUD_DEMO_CONFIRMED'=>$f->origin,'CLOUD_SMOKE_WRITE_APPROVED'=>$f->origin]);
    foreach(['ADMIN'=>'test1','STAFF'=>'test2','VIEWER'=>'test5'] as $role=>$name){$env['CLOUD_'.$role.'_USERNAME']=$name;$env['CLOUD_'.$role.'_PASSWORD']=$f->password;}
    $p=proc_open(['node','tests/browser/cloud-deployment.cjs'],[0=>['pipe','r'],1=>['pipe','w'],2=>['redirect',1]],$pipes,$f->config->root,$env);fclose($pipes[0]);$out=stream_get_contents($pipes[1]);fclose($pipes[1]);$exit=proc_close($p);echo str_replace($f->password,'[redacted]',$out);$f->check($exit===0,'remote acceptance runner on disposable database');
} finally {putenv('SESSION_DRIVER');putenv('IMAGE_DRIVER');$f->close();}
