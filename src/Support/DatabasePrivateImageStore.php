<?php
declare(strict_types=1);
namespace BizStock\Support;
use BizStock\Repositories\PrivateImageRepository;
final readonly class DatabasePrivateImageStore implements PrivateImageStore
{
    public function __construct(private PrivateImageRepository $repository) {}
    private function validate(string $name): void { if(!preg_match('/^[a-f0-9]{32}\.webp$/D',$name)){throw new \RuntimeException('Invalid image reference.');} }
    public function read(string $name): string|false { $this->validate($name);return $this->repository->read($name); }
    public function write(string $name,string $bytes): void { $this->validate($name);$this->repository->write($name,$bytes); }
    public function delete(string $name): void { $this->validate($name);$this->repository->delete($name); }
}
