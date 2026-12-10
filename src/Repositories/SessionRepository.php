<?php
declare(strict_types=1);
namespace BizStock\Repositories;
final readonly class SessionRepository
{
    public function __construct(private \PDO $pdo) {}
    public function lock(string $key): void {
        if (\BizStock\Support\DatabasePlatform::postgres($this->pdo)) {
            $q=$this->pdo->prepare('SELECT pg_advisory_lock(hashtextextended(?,0))');
            $q->execute([$key]);
            return;
        }
        $q=$this->pdo->prepare('SELECT GET_LOCK(?,10)'); $q->execute([$key]);
        if ((int)$q->fetchColumn()!==1) { throw new \RuntimeException('Session busy.'); }
    }
    public function unlock(string $key): void { $q=$this->pdo->prepare(\BizStock\Support\DatabasePlatform::postgres($this->pdo)?'SELECT pg_advisory_unlock(hashtextextended(?,0))':'SELECT RELEASE_LOCK(?)');$q->execute([$key]); }
    public function read(string $key): string|false {
        $q=$this->pdo->prepare('SELECT '.(\BizStock\Support\DatabasePlatform::postgres($this->pdo)?"encode(payload,'hex')":'payload').' FROM web_sessions WHERE session_key=? AND expires_at>?');
        $q->execute([$key,time()]);$value=$q->fetchColumn();return $value!==false && \BizStock\Support\DatabasePlatform::postgres($this->pdo) ? hex2bin($value) : $value;
    }
    public function write(string $key,string $data,int $expiry): void {
        if (\BizStock\Support\DatabasePlatform::postgres($this->pdo)) {
            $q=$this->pdo->prepare("INSERT INTO web_sessions(session_key,payload,expires_at) VALUES (?,decode(?,'hex'),?) ON CONFLICT(session_key) DO UPDATE SET payload=excluded.payload,expires_at=excluded.expires_at");
            $q->execute([$key,bin2hex($data),$expiry]);return;
        }
        $q=$this->pdo->prepare('INSERT INTO web_sessions(session_key,payload,expires_at) VALUES (?,?,?) ON DUPLICATE KEY UPDATE payload=VALUES(payload),expires_at=VALUES(expires_at)');$q->execute([$key,$data,$expiry]);
    }
    public function destroy(string $key): void { $q=$this->pdo->prepare('DELETE FROM web_sessions WHERE session_key=?');$q->execute([$key]); }
    public function gc(): int { $q=$this->pdo->prepare(\BizStock\Support\DatabasePlatform::postgres($this->pdo)?'DELETE FROM web_sessions WHERE session_key IN (SELECT session_key FROM web_sessions WHERE expires_at<? LIMIT 200 FOR UPDATE SKIP LOCKED)':'DELETE FROM web_sessions WHERE expires_at<? LIMIT 200');$q->execute([time()]);return $q->rowCount(); }
}
