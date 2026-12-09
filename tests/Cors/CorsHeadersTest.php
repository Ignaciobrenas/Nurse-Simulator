<?php

namespace App\Tests\Cors;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Checks the nelmio_cors configuration that lets the Angular frontend call the API (#81).
 */
class CorsHeadersTest extends KernelTestCase
{
    private const ANGULAR_ORIGIN = 'http://localhost:4200';
    private const FOREIGN_ORIGIN = 'http://evil.example';

    private function handle(Request $request): Response
    {
        return self::bootKernel()->handle($request);
    }

    private function preflight(string $origin, string $method, string $uri = '/nurse/1'): Response
    {
        return $this->handle(Request::create($uri, 'OPTIONS', server: [
            'HTTP_ORIGIN' => $origin,
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => $method,
            'HTTP_ACCESS_CONTROL_REQUEST_HEADERS' => 'Content-Type, Accept, Authorization',
        ]));
    }

    public static function apiMethods(): array
    {
        return [['GET'], ['POST'], ['PUT'], ['DELETE']];
    }

    #[DataProvider('apiMethods')]
    public function testPreflightFromAngularOriginIsAllowed(string $method): void
    {
        $response = $this->preflight(self::ANGULAR_ORIGIN, $method);

        $this->assertSame(Response::HTTP_OK, $response->getStatusCode());
        $this->assertSame(self::ANGULAR_ORIGIN, $response->headers->get('Access-Control-Allow-Origin'));
        $this->assertStringContainsString($method, $response->headers->get('Access-Control-Allow-Methods'));
        $allowedHeaders = strtolower($response->headers->get('Access-Control-Allow-Headers'));
        foreach (['content-type', 'accept', 'authorization'] as $header) {
            $this->assertStringContainsString($header, $allowedHeaders);
        }
    }

    public function testPreflightFromForeignOriginIsNotAllowed(): void
    {
        $response = $this->preflight(self::FOREIGN_ORIGIN, 'GET');

        $this->assertFalse($response->headers->has('Access-Control-Allow-Origin'));
    }

    public function testActualRequestFromAngularOriginCarriesAllowOrigin(): void
    {
        $response = $this->handle(Request::create('/route-that-does-not-exist', 'GET', server: [
            'HTTP_ORIGIN' => self::ANGULAR_ORIGIN,
        ]));

        $this->assertSame(self::ANGULAR_ORIGIN, $response->headers->get('Access-Control-Allow-Origin'));
    }
}
