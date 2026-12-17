<?php declare(strict_types=1);

namespace Rat\EasyBill\Tests;

use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use Illuminate\Foundation\Application;
use Orchestra\Testbench\TestCase as Orchestra;
use Rat\EasyBill\Client;
use Rat\EasyBill\ServiceProvider;

abstract class TestCase extends Orchestra
{
    protected MockHandler $http;

    /**
     * 
     * @param Application $app 
     * @return array 
     */
    protected function getPackageProviders($app): array
    {
        return [ServiceProvider::class];
    }

    /**
     * 
     * @param Application $app 
     * @return void 
     */
    protected function defineEnvironment($app): void
    {
        $app['config']->set('cache.default', 'array');
        $app['config']->set('easybill-sdk.api_key', 'offline');
        $app['config']->set('easybill-sdk.base_url', 'https://easybill.invalid/rest/v1');
        $app['config']->set('easybill-sdk.request_limit', 0);
    }

    /**
     * 
     * @return void 
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->http = new MockHandler();
        $this->app->instance(Client::class, new Client(handler: \Closure::fromCallable($this->http)));
    }

    /**
     * 
     * @param array $body 
     * @param int $status 
     * @return void 
     */
    protected function respond(array $body, int $status = 200): void
    {
        $this->http->append(new Response($status, ['Content-Type' => 'application/json'], json_encode($body, JSON_THROW_ON_ERROR)));
    }
}
