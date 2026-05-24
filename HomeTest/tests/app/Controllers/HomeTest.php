<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;

class HomeTest extends TestCase
{
    public function testHomePage()
    {
        $result = $this->get('/');
        $result->assertStatus(200);
    }
}
