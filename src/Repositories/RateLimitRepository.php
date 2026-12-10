<?php
declare(strict_types=1);
namespace BizStock\Repositories;

final class RateLimitRepository
{
    private ?\PDOStatement $insert = null;
    private ?\PDOStatement $increment = null;
    public function __construct(private readonly \PDO $pdo) {}

    // The caller owns one transaction and consistent peer-before-account locking.
    public function consume(string $key, int $limit): int
    {
        if (\BizStock\Support\DatabasePlatform::postgres($this->pdo)) {
            $upsert=$this->insert??=$this->pdo->prepare("INSERT INTO rate_limits(limiter_key,window_started_at,reset_at,attempts)
                VALUES (?,statement_timestamp(),statement_timestamp()+interval '5 minutes',1)
                ON CONFLICT(limiter_key) DO UPDATE SET
                    attempts=CASE WHEN LEAST(rate_limits.reset_at, rate_limits.window_started_at+interval '5 minutes')<=statement_timestamp() THEN 1 ELSE rate_limits.attempts+1 END,
                    window_started_at=CASE WHEN LEAST(rate_limits.reset_at, rate_limits.window_started_at+interval '5 minutes')<=statement_timestamp() THEN statement_timestamp() ELSE rate_limits.window_started_at END,
                    reset_at=CASE WHEN LEAST(rate_limits.reset_at, rate_limits.window_started_at+interval '5 minutes')<=statement_timestamp() THEN statement_timestamp()+interval '5 minutes' ELSE LEAST(rate_limits.reset_at, rate_limits.window_started_at+interval '5 minutes') END
                WHERE LEAST(rate_limits.reset_at,rate_limits.window_started_at+interval '5 minutes')<=statement_timestamp() OR rate_limits.attempts<? RETURNING attempts");
            $upsert->execute([$key,$limit]);
            if($upsert->fetchColumn()!==false)return 0;
            $q=$this->pdo->prepare("SELECT GREATEST(1,CEIL(EXTRACT(EPOCH FROM (LEAST(reset_at,window_started_at+interval '5 minutes')-statement_timestamp())))) FROM rate_limits WHERE limiter_key=?");
            $q->execute([$key]);return (int)$q->fetchColumn();
        }
        $insert=$this->insert??=$this->pdo->prepare('INSERT INTO rate_limits(limiter_key,window_started_at,reset_at,attempts) VALUES (?,UTC_TIMESTAMP(6),DATE_ADD(UTC_TIMESTAMP(6),INTERVAL 5 MINUTE),0) ON DUPLICATE KEY UPDATE reset_at=LEAST(reset_at,DATE_ADD(window_started_at,INTERVAL 5 MINUTE))');
        $insert->execute([$key]);
        // The upsert above already holds this row's exclusive lock until the
        // caller commits. Conditional increment avoids a select on allowed attempts.
        $update=$this->increment??=$this->pdo->prepare('UPDATE rate_limits SET attempts=IF(reset_at<=UTC_TIMESTAMP(6),1,attempts+1),window_started_at=IF(reset_at<=UTC_TIMESTAMP(6),UTC_TIMESTAMP(6),window_started_at),reset_at=IF(reset_at<=UTC_TIMESTAMP(6),DATE_ADD(UTC_TIMESTAMP(6),INTERVAL 5 MINUTE),reset_at) WHERE limiter_key=? AND (reset_at<=UTC_TIMESTAMP(6) OR attempts<?)');
        for($attempt=0;$attempt<2;$attempt++) {
            $update->execute([$key,$limit]); if($update->rowCount()===1)return 0;
            $select=$this->pdo->prepare('SELECT GREATEST(0,CEIL(TIMESTAMPDIFF(MICROSECOND,UTC_TIMESTAMP(6),reset_at)/1000000)) FROM rate_limits WHERE limiter_key=?');
            $select->execute([$key]);$remaining=(int)$select->fetchColumn();if($remaining>0)return $remaining;
            // The window expired between UPDATE and SELECT; retry under the same lock.
        }
        throw new \RuntimeException('Rate-limit window could not be advanced.');
    }
}
