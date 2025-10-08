<?php

namespace Turahe\Otp\Test;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Application;

class TestCase extends \Orchestra\Testbench\TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpDatabase($this->app);
    }

    protected function getPackageProviders($app)
    {
        return [
            \Turahe\Otp\OtpServiceProvider::class,
        ];
    }

    /**
     * @param  Application  $app
     */
    protected function getEnvironmentSetUp($app)
    {
        $this->initializeDirectory($this->getTempDirectory(), $app);

        $app['config']->set('database.default', 'sqlite');
        $app['config']->set('database.connections.sqlite', [
            'driver' => 'sqlite',
            'database' => $this->getTempDirectory().'/database.sqlite',
            'prefix' => '',
        ]);
    }

    protected function setUpDatabase(Application $app)
    {
        file_put_contents($this->getTempDirectory().'/database.sqlite', null);

        $app['db']->connection()->getSchemaBuilder()->create('test_models', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->nullable();
            $table->string('other_field')->nullable();
            $table->string('url')->nullable();
        });

        // Create otp_tokens table for testing
        $app['db']->connection()->getSchemaBuilder()->create('otp_tokens', function (Blueprint $table) {
            $table->id();
            $table->string('identity'); // email or number phone
            $table->string('token');
            $table->timestamp('expired');
            $table->timestamps();
        });
    }

    protected function initializeDirectory(string $directory, Application $app)
    {
        if ($app['files']->isDirectory($directory)) {
            $app['files']->deleteDirectory($directory);
        }
        if (! $app['files']->isDirectory($directory)) {
            $app['files']->makeDirectory($directory, 0755, true);
        }
    }

    protected function getTempDirectory(): string
    {
        return __DIR__.'/temp';
    }
}
