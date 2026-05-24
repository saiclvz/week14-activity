<?php

namespace Tests;

use PHPUnit\Framework\TestCase as BaseTestCase;
use Tests\Http\Response;

class TestCase extends BaseTestCase
{
    protected function get(string $uri): Response
    {
        ob_start();

        if ($uri === '/') {
            require __DIR__ . '/../public/index.php';
            $status = http_response_code();
        } else {
            $status = 404;
        }

        $body = (string) ob_get_clean();

        return new Response($status, $body);
    }
}
