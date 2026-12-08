<?php
declare(strict_types=1);
namespace BizStock\Support;
final class RequestContext
{
    public static function apply(Config $config): void
    {
        if ($config->proxyMode!=='vercel') { return; }
        if (getenv('VERCEL')!=='1' || ($_SERVER['HTTP_X_FORWARDED_PROTO']??'')!=='https') {
            throw new \BizStock\Http\HttpException(403,'HTTPS_REQUIRED','HTTPS is required.');
        }
        $peer=$_SERVER['HTTP_X_VERCEL_FORWARDED_FOR']??$_SERVER['HTTP_X_FORWARDED_FOR']??'';
        if (!is_string($peer) || !filter_var($peer,FILTER_VALIDATE_IP)) { throw new \RuntimeException('Trusted client address unavailable.'); }
        $_SERVER['HTTPS']='on'; $_SERVER['REMOTE_ADDR']=$peer;
    }
}
