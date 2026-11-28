<?php
namespace Arsip\Core;

final readonly class Response
{
    public function __construct(public string $body = '', public int $status = 200, public array $headers = []) {}

    public static function redirect(string $path): self
    {
        return new self('', 303, ['Location' => $path]);
    }

    public function send(): void
    {
        http_response_code($this->status);
        header('Content-Type: text/html; charset=utf-8');
        header('Cache-Control: no-store');
        header('X-Content-Type-Options: nosniff');
        header("Content-Security-Policy: default-src 'self'; frame-ancestors 'none'; base-uri 'none'; form-action 'self'");
        foreach ($this->headers as $name => $value) {
            header("$name: $value");
        }
        echo $this->body;
    }
}
