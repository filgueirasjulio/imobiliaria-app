<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Http\Request;
use App\Exceptions\ApiException;
use App\Http\Middleware\ApiExceptionHandler;

class ApiExceptionHandlerTest extends TestCase
{
    public function test_middleware_catches_api_exception_and_returns_json()
    {
        $middleware = new ApiExceptionHandler();
        $request = Request::create('/api/test', 'GET');

        $response = $middleware->handle($request, function () {
            throw new ApiException('Fail', 422);
        });

        $this->assertEquals(422, $response->getStatusCode());
        $data = $response->getData(true);
        $this->assertArrayHasKey('error', $data);
        $this->assertTrue($data['error']);
        $this->assertEquals('Fail', $data['message']);
    }
}
