<?php
declare(strict_types=1);
namespace BizStock\Support;
final readonly class LocalPrivateImageStore implements PrivateImageStore
{
    public function __construct(private string $directory) {}
    private function path(string $name): string {
        if (!preg_match('/^[a-f0-9]{32}\.webp$/D',$name)) { throw new \RuntimeException('Invalid image reference.'); }
        return $this->directory.'/'.$name;
    }
    public function read(string $name): string|false {
        $path=$this->path($name);return is_file($path)&&!is_link($path)?@file_get_contents($path):false;
    }
    public function write(string $name,string $bytes): void {
        if (!is_dir($this->directory)&&!@mkdir($this->directory,0700,true)&&!is_dir($this->directory)) { throw new \RuntimeException('Image storage unavailable.'); }
        if(is_link($this->directory)||is_link(dirname($this->directory))||realpath(dirname($this->directory))!==realpath(dirname($this->directory,2).'/uploads')) { throw new \RuntimeException('Unsafe image storage.'); }
        $path=$this->path($name);$handle=fopen($path,'x+b');
        try { chmod($path,0600);if(fwrite($handle,$bytes)!==strlen($bytes)) { throw new \RuntimeException('Image storage failed.'); } }
        catch (\Throwable $e) { fclose($handle);$this->delete($name);throw $e; } fclose($handle);
    }
    public function delete(string $name): void { $path=$this->path($name);if(is_file($path)&&!is_link($path)){unlink($path);} }
}
