<?php

namespace Tests\Http;

use PHPUnit\Framework\Assert;

class Response
{
    public int $status;
    public string $body;

    public function __construct(int $status, string $body)
    {
        $this->status = $status;
        $this->body = $body;
    }

    public function assertStatus(int $expected): void
    {
        Assert::assertSame($expected, $this->status, sprintf('Expected HTTP status %d, got %d.', $expected, $this->status));
    }

    public function assertSee(string $text): void
    {
        Assert::assertStringContainsString($text, $this->body, sprintf('Expected response body to contain "%s".', $text));
    }
}
