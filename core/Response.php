<?php

namespace Core;

class Response {
    private string $content;
    private int $status;
    private array $header;

    public function __construct(string $content,int $status = 200,array $header = []) {
        $this->content = $content;
        $this->status = $status;
        $this->header = $header;
    }

    public function send() {
        http_response_code($this->status);

        foreach ($this->header as $key => $value) {
            header("$key: $value");
        }

        echo $this->content;
    }
}