<?php
declare(strict_types=1);
namespace BizStock\Support;
use BizStock\Repositories\SessionRepository;
final class DatabaseSessionHandler implements \SessionHandlerInterface, \SessionUpdateTimestampHandlerInterface
{
    private ?string $locked=null;
    public function __construct(private SessionRepository $repository,private string $namespace,private int $ttl) {}
    private function key(string $id): string { return hash('sha256',$this->namespace.'|'.$id); }
    private function acquire(string $id): string {
        $key=$this->key($id);
        if ($this->locked!==$key) { $this->close();$this->repository->lock($key);$this->locked=$key; }
        return $key;
    }
    public function open(string $path,string $name): bool { return true; }
    public function close(): bool {
        if ($this->locked!==null) { $this->repository->unlock($this->locked);$this->locked=null; } return true;
    }
    public function read(string $id): string|false { $data=$this->repository->read($this->acquire($id));return $data===false?'':$data; }
    public function write(string $id,string $data): bool { $this->repository->write($this->acquire($id),$data,time()+$this->ttl);return true; }
    public function destroy(string $id): bool { $this->repository->destroy($this->acquire($id));return true; }
    public function gc(int $max_lifetime): int|false { return $this->repository->gc(); }
    public function validateId(string $id): bool { return $this->repository->read($this->key($id))!==false; }
    public function updateTimestamp(string $id,string $data): bool { return $this->write($id,$data); }
}
