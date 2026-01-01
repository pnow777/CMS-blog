<?php 

declare(strict_types=1);

namespace Core;

class Request
{
    private array $get = [];
    private array $post = [];
    private array $server = [];
    private array $file = [];

    public function __construct(array $get, array $post, array $server, array $file)
    {
        $this->get = $get;
        $this->post = $post;
        $this->server = $server;
        $this->file = $file;
    }

    public function getParam(string $name, $default = null): mixed
    {   
        return $this->get[$name] ?? $default;
    }

    public function setGetParam(string $name, $value = null): void
    {
        $this->get[$name] = $value;
    }

    public function getFileParam(string $name): array
    {
        return $this->file[$name];
    }

    public function postParam(string $name, $default = null): string|array|null
    {
        return $this->post[$name] ?? $default;
    }

    public function isPost(): bool
    {
        return $this->server['REQUEST_METHOD'] === 'POST';
    }

    public function getPath(): string
    {
        return trim($this->get['path'] ?? '', '/');
    }

    public function getProtocol(): string
    {
        if (!empty($this->server['HTTPS']) && $this->server['HTTPS'] !== 'off') {
            return 'https';
        }
        return 'http';
    }

    public function getHost(): string
    {
        return $this->server['HTTP_HOST'] ?? '';
    }

    public function getBaseUrl(): string
    {
        return $this->getProtocol() . '://' . $this->getHost();
    }
}