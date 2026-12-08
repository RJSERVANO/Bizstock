<?php
declare(strict_types=1);
namespace BizStock\Support;
interface PrivateImageStore
{
    public function read(string $name): string|false;
    public function write(string $name,string $bytes): void;
    public function delete(string $name): void;
}
