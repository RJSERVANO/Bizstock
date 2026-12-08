<?php
declare(strict_types=1);
namespace BizStock\Support;

/** Opt-in request-local counters. Never stores SQL, values, IDs, URLs or credentials. */
final class RequestProfile
{
    private static bool $enabled=false;
    private static array $operations=[];
    private static int $connections=0;
    private static float $bootstrap=0;
    public static function start(bool $enabled): void { self::$enabled=$enabled; self::$operations=[]; self::$connections=0; self::$bootstrap=(microtime(true)-(float)($_SERVER['REQUEST_TIME_FLOAT']??microtime(true)))*1000; }
    public static function connection(float $ms): void { if(self::$enabled){self::$connections++;self::record('connect',$ms);} }
    public static function record(string $operation,float $ms): void { if(!self::$enabled)return;self::$operations[$operation]??=['count'=>0,'ms'=>0.0];self::$operations[$operation]['count']++;self::$operations[$operation]['ms']+=round($ms,3); }
    public static function sql(string $action,string $sql,float $ms): void {
        $kind='business';$upper=strtoupper($sql);
        foreach(['GET_LOCK'=>'session.lock','RELEASE_LOCK'=>'session.unlock','WEB_SESSIONS'=>'session.data','RATE_LIMITS'=>'auth.limiter','VERSION()'=>'connection.policy','SSL_CIPHER'=>'connection.tls','INFORMATION_SCHEMA'=>'connection.policy'] as $token=>$label)if(str_contains($upper,$token)){$kind=$label;break;}
        if(str_starts_with(ltrim($upper),'SET '))$kind='connection.policy';
        self::record($action.'.'.$kind,$ms);
    }
    public static function snapshot(): array { return ['event'=>'request.profile','connections'=>self::$connections,'bootstrap_ms'=>round(self::$bootstrap,3),'request_ms'=>round((microtime(true)-(float)($_SERVER['REQUEST_TIME_FLOAT']??microtime(true)))*1000,3),'operations'=>self::$operations]; }
    public static function emit(): void { if(self::$enabled)error_log(json_encode(self::snapshot(),JSON_THROW_ON_ERROR)); }
}
