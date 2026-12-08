<?php
declare(strict_types=1);
namespace BizStock\Repositories;
final readonly class SessionRepository
{
    public function __construct(private \PDO $pdo) {}
    public function lock(string $key): void {
        $q=$this->pdo->prepare('SELECT GET_LOCK(?,10)'); $q->execute([$key]);
        if ((int)$q->fetchColumn()!==1) { throw new \RuntimeException('Session busy.'); }
    }
    public function unlock(string $key): void { $q=$this->pdo->prepare('SELECT RELEASE_LOCK(?)');$q->execute([$key]); }
    public function read(string $key): string|false {
        $q=$this->pdo->prepare('SELECT payload FROM web_sessions WHERE session_key=? AND expires_at>?');
        $q->execute([$key,time()]);return $q->fetchColumn();
    }
    public function write(string $key,string $data,int $expiry): void {
        $q=$this->pdo->prepare('INSERT INTO web_sessions(session_key,payload,expires_at) VALUES (?,?,?) ON DUPLICATE KEY UPDATE payload=VALUES(payload),expires_at=VALUES(expires_at)');$q->execute([$key,$data,$expiry]);
    }
    public function destroy(string $key): void { $q=$this->pdo->prepare('DELETE FROM web_sessions WHERE session_key=?');$q->execute([$key]); }
    public function gc(): int { $q=$this->pdo->prepare('DELETE FROM web_sessions WHERE expires_at<? LIMIT 200');$q->execute([time()]);return $q->rowCount(); }
}
