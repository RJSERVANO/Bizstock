<?php
declare(strict_types=1);
use BizStock\Support\{Config,PdoFactory,DatabaseSessionHandler,RequestProfile};
use BizStock\Repositories\SessionRepository;
require __DIR__.'/BusinessFixture.php';
$f=new BusinessFixture('performance');
try {
 $c=new Config(...array_replace(get_object_vars($f->config),['sessionDriver'=>'database','perfTrace'=>true]));
 RequestProfile::start(true);$reads=new PdoFactory($c,true);$p=$reads->connection();
 $f->check($p===$reads->sessionConnection(),'read request reuses session connection');
 $f->check(!$p->getAttribute(PDO::ATTR_EMULATE_PREPARES),'application native prepares restored after connector checks');
 $namespace='performance';$id=bin2hex(random_bytes(12));$key=hash('sha256',$namespace.'|'.$id);
 $repo=new SessionRepository($p);$repo->write($key,'exact|payload',time()+60);
 $handler=new DatabaseSessionHandler($repo,$namespace,60);RequestProfile::start(true);
 $f->check($handler->validateId($id),'known unexpired session validates');
 $f->check($handler->read($id)==='exact|payload','locked validation payload used by read');
 $profile=RequestProfile::snapshot();$f->check($profile['operations']['execute.session.data']['count']===1,'validation and initial read use one data query');
 $other=(new PdoFactory($c))->connection();$q=$other->prepare('SELECT GET_LOCK(?,0)');$q->execute([$key]);$f->check((int)$q->fetchColumn()===0,'validation retains exclusive session lock');
 $handler->close();$q->execute([$key]);$f->check((int)$q->fetchColumn()===1,'closing read session releases advisory lock');$q=$other->prepare('SELECT RELEASE_LOCK(?)');$q->execute([$key]);
 $writes=new PdoFactory($c,false);$app=$writes->connection();$session=$writes->sessionConnection();$f->check($app!==$session,'write requests retain separate session connection');
 $app->beginTransaction();$app->exec("INSERT INTO categories(category_name) VALUES ('Uncommitted request')");
 $sessionRepo=new SessionRepository($session);$sessionRepo->write($key,'survives|rollback',time()+60);$app->rollBack();
 $f->check($sessionRepo->read($key)==='survives|rollback','business rollback cannot discard session persistence');
 $sessionRepo->write($key,'expired',time()-1);$f->check(!$handler->validateId($id),'expired ID cannot reuse cached validation');$handler->close();$sessionRepo->destroy($key);
 $f->check(!str_contains(json_encode(RequestProfile::snapshot()),'survives|rollback'),'profile contains no session contents');
 $limiterKey=hash('sha256','race-'.bin2hex(random_bytes(12)));$jobs=[];foreach([1,2] as $actor)$jobs[]=['action'=>'rate-limit','actor'=>$actor,'key'=>$limiterKey,'limit'=>1];$race=$f->workers($jobs);$retries=array_map(static fn($r)=>$r['result']['retry'],$race);sort($retries);
 $f->check($retries[0]===0&&$retries[1]>0,'concurrent limiter consumption admits exactly one request');
 $q=$p->prepare('SELECT attempts FROM rate_limits WHERE limiter_key=?');$q->execute([$limiterKey]);$f->check((int)$q->fetchColumn()===1,'blocked concurrent attempt does not increment');
 $q=$p->prepare('UPDATE rate_limits SET window_started_at=DATE_SUB(UTC_TIMESTAMP(6),INTERVAL 10 MINUTE),reset_at=DATE_SUB(UTC_TIMESTAMP(6),INTERVAL 5 MINUTE) WHERE limiter_key=?');$q->execute([$limiterKey]);
 $p->beginTransaction();$limiter=new \BizStock\Repositories\RateLimitRepository($p);$f->check($limiter->consume($limiterKey,1)===0,'expired limiter window starts with one consumed attempt');$f->check($limiter->consume($limiterKey,1)>0,'renewed window immediately enforces its limit');$p->commit();
 $q=$p->prepare('UPDATE rate_limits SET reset_at=DATE_ADD(window_started_at,INTERVAL 10 MINUTE) WHERE limiter_key=?');$q->execute([$limiterKey]);$p->beginTransaction();$retry=$limiter->consume($limiterKey,1);$p->commit();$f->check($retry>0&&$retry<=300,'normalization of an oversized window cannot bypass a full bucket');
 // Real database-backed session: a read page must persist its one-time notice removal.
 $sessions=new \BizStock\Support\SessionManager($c,new PdoFactory($c));
 $sessions->authenticate($f->actor());$_SESSION['password_change_notice']=true;session_write_close();
 $readFactory=new PdoFactory($c,true);$readSessions=new \BizStock\Support\SessionManager($c,$readFactory);
 $auth=new \BizStock\Services\AuthService($readFactory,$readSessions);
 $controller=new \BizStock\Http\Controllers\AuthController($auth,$readSessions,$c);
 $first=$controller->page('account');$second=$controller->page('account');
 $f->check(str_contains($first->body,'Password changed. Other sessions have been signed out.'),'first account read presents stored password-change notice');
 $f->check(!str_contains($second->body,'Password changed. Other sessions have been signed out.'),'next account read does not repeat consumed notice');
 $f->check(session_status()!==PHP_SESSION_ACTIVE,'account read persists notice and releases its lock');
 echo 'PASS: '.$f->checks.' session/connection/rate-limit performance safety assertions.'.PHP_EOL;
}finally{RequestProfile::start(false);$f->close();}
