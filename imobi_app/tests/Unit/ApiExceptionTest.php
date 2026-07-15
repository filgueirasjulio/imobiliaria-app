<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Exceptions\ApiException;

class ApiExceptionTest extends TestCase
{
    public function test_api_exception_status_and_message()
    {
        $ex = new ApiException('Not found', 404);
        $this->assertEquals(404, $ex->getStatus());
        $this->assertEquals('Not found', $ex->getMessage());
    }
}
