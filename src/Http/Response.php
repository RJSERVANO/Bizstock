<?php
declare(strict_types=1);

namespace BizStock\Http;

final readonly class Response
{
    public function __construct(public int $status, public string $body, public array $headers = [], private ?\Closure $tail = null) {}

    public static function json(array $body, int $status = 200, array $headers = []): self
    {
        return new self($status, json_encode($body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES),
            ['Content-Type' => 'application/json; charset=utf-8'] + $headers);
    }

    public static function success(mixed $data,array $meta=[],int $status=200): self
    {return self::json(['data'=>$data,'meta'=>$meta===[]?(object)[]:$meta],$status,['Cache-Control'=>'no-store','X-Content-Type-Options'=>'nosniff']);}

    public function send(bool $head = false, bool $stream = false): void
    {
        http_response_code($this->status);
        foreach ($this->headers as $name => $value) {
            header($name . ': ' . $value);
        }
        if (!$head) {
            if ($this->tail !== null) {
                while (ob_get_level()>0) { ob_end_flush(); }
                echo $this->body;
                flush();
                echo ($this->tail)();
                return;
            }
            if ($stream && strlen($this->body)>1048576) {
                while (ob_get_level()>0) { ob_end_flush(); }
                for ($offset=0,$length=strlen($this->body);$offset<$length;$offset+=65536) {
                    echo substr($this->body,$offset,65536); flush();
                }
                return;
            }
            echo $this->body;
        }
    }
}
