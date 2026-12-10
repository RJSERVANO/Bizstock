<?php
declare(strict_types=1);
namespace BizStock\Repositories;
final readonly class PrivateImageRepository
{
    public function __construct(private \PDO $pdo) {}
    public function read(string $key): string|false { $q=$this->pdo->prepare('SELECT content FROM private_image_objects WHERE object_key=?');$q->execute([$key]);$value=$q->fetchColumn();return is_resource($value)?stream_get_contents($value):$value; }
    public function write(string $key,string $bytes): void { $q=$this->pdo->prepare('INSERT INTO private_image_objects(object_key,content) VALUES (?,'.(\BizStock\Support\DatabasePlatform::postgres($this->pdo)?"decode(?,'hex')":'?').')');$q->execute([$key,\BizStock\Support\DatabasePlatform::postgres($this->pdo)?bin2hex($bytes):$bytes]); }
    public function delete(string $key): void { $q=$this->pdo->prepare('DELETE FROM private_image_objects WHERE object_key=?');$q->execute([$key]); }
}
