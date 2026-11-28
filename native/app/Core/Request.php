<?php
namespace Arsip\Core;

final readonly class Request
{
    public function __construct(public string $method, public string $path, public array $input, public string $ip) {}

    public static function capture(): self
    {
        return new self($_SERVER['REQUEST_METHOD'] ?? 'GET', explode('?', $_SERVER['REQUEST_URI'] ?? '/')[0],
            $_POST, $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');
    }

    public function text(string $key): string
    {
        return is_string($this->input[$key] ?? null) ? $this->input[$key] : '';
    }
}
