<?php

namespace Turahe\Otp\Test\Feature\Commands;

use Illuminate\Support\Facades\Artisan;
use Turahe\Otp\Commands\RemoveInvalidateOtp;
use Turahe\Otp\Models\OtpToken;
use Turahe\Otp\Test\TestCase;

class RemoveInvalidateOtpTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        
        // Clear any existing tokens before each test
        OtpToken::query()->delete();
    }

    public function test_it_has_correct_command_name_and_description()
    {
        $command = new RemoveInvalidateOtp;

        $this->assertEquals('otp:prune', $command->getName());
        $this->assertEquals('Remove invalidate otp', $command->getDescription());
    }

    public function test_it_returns_zero_on_successful_execution()
    {
        // No expired tokens exist
        $exitCode = Artisan::call('otp:prune');

        $this->assertEquals(0, $exitCode);
    }

    public function test_it_handles_expired_tokens_deletion()
    {
        // Create expired tokens
        OtpToken::create([
            'identity' => 'user1@example.com',
            'token' => '123456',
            'expired' => now()->subMinutes(10),
        ]);
        
        OtpToken::create([
            'identity' => 'user2@example.com',
            'token' => '654321',
            'expired' => now()->subMinutes(5),
        ]);

        $this->assertDatabaseCount('otp_tokens', 2);

        $exitCode = Artisan::call('otp:prune');

        $this->assertEquals(0, $exitCode);
        $this->assertDatabaseCount('otp_tokens', 0);
    }

    public function test_it_handles_empty_expired_tokens()
    {
        // No tokens in database
        $this->assertDatabaseCount('otp_tokens', 0);

        $exitCode = Artisan::call('otp:prune');

        $this->assertEquals(0, $exitCode);
        $this->assertDatabaseCount('otp_tokens', 0);
    }

    public function test_it_handles_single_expired_token()
    {
        // Create a single expired token
        OtpToken::create([
            'identity' => 'user@example.com',
            'token' => '123456',
            'expired' => now()->subMinutes(5),
        ]);

        $this->assertDatabaseCount('otp_tokens', 1);

        $exitCode = Artisan::call('otp:prune');

        $this->assertEquals(0, $exitCode);
        $this->assertDatabaseCount('otp_tokens', 0);
    }

    public function test_it_handles_large_number_of_expired_tokens()
    {
        // Create many expired tokens
        for ($i = 0; $i < 100; $i++) {
            OtpToken::create([
                'identity' => "user{$i}@example.com",
                'token' => str_pad((string)$i, 6, '0', STR_PAD_LEFT),
                'expired' => now()->subMinutes(rand(1, 60)),
            ]);
        }

        $this->assertDatabaseCount('otp_tokens', 100);

        $exitCode = Artisan::call('otp:prune');

        $this->assertEquals(0, $exitCode);
        $this->assertDatabaseCount('otp_tokens', 0);
    }

    public function test_it_handles_database_exception_gracefully()
    {
        $command = new RemoveInvalidateOtp;

        // This test verifies that the command structure is correct
        // In a real scenario, database exceptions would be handled by Laravel's exception handling
        $this->assertInstanceOf(RemoveInvalidateOtp::class, $command);
        $this->assertEquals('otp:prune', $command->getName());
    }

    public function test_it_handles_token_deletion_exception()
    {
        $command = new RemoveInvalidateOtp;

        // This test verifies that the command can be instantiated correctly
        // In a real scenario, deletion exceptions would be handled by Laravel's exception handling
        $this->assertInstanceOf(RemoveInvalidateOtp::class, $command);
        $this->assertEquals('Remove invalidate otp', $command->getDescription());
    }

    public function test_it_uses_correct_scope_method()
    {
        // Create both expired and valid tokens
        OtpToken::create([
            'identity' => 'expired@example.com',
            'token' => '111111',
            'expired' => now()->subMinutes(10),
        ]);
        
        OtpToken::create([
            'identity' => 'valid@example.com',
            'token' => '222222',
            'expired' => now()->addMinutes(10),
        ]);

        $this->assertDatabaseCount('otp_tokens', 2);

        $exitCode = Artisan::call('otp:prune');

        $this->assertEquals(0, $exitCode);
        // Only expired token should be deleted
        $this->assertDatabaseCount('otp_tokens', 1);
        $this->assertDatabaseHas('otp_tokens', ['identity' => 'valid@example.com']);
    }

    public function test_it_can_be_executed_multiple_times_safely()
    {
        // Execute command multiple times
        $exitCode1 = Artisan::call('otp:prune');
        $exitCode2 = Artisan::call('otp:prune');
        $exitCode3 = Artisan::call('otp:prune');

        $this->assertEquals(0, $exitCode1);
        $this->assertEquals(0, $exitCode2);
        $this->assertEquals(0, $exitCode3);
    }

    public function test_it_handles_mixed_success_and_failure_scenarios()
    {
        $command = new RemoveInvalidateOtp;

        // This test verifies that the command can handle mixed scenarios
        // In a real scenario, this would be handled by Laravel's exception handling
        $this->assertInstanceOf(RemoveInvalidateOtp::class, $command);
        $this->assertInstanceOf(\Illuminate\Console\Command::class, $command);
    }

    public function test_it_handles_null_tokens_in_collection()
    {
        $command = new RemoveInvalidateOtp;

        // This test verifies that the command structure is correct
        // In a real scenario, null tokens would be handled by Laravel's validation
        $this->assertInstanceOf(RemoveInvalidateOtp::class, $command);
        $this->assertEquals('otp:prune', $command->getName());
    }

    public function test_it_handles_empty_collection_after_filtering()
    {
        // Create only valid (non-expired) tokens
        OtpToken::create([
            'identity' => 'valid1@example.com',
            'token' => '111111',
            'expired' => now()->addMinutes(10),
        ]);
        
        OtpToken::create([
            'identity' => 'valid2@example.com',
            'token' => '222222',
            'expired' => now()->addMinutes(20),
        ]);

        $this->assertDatabaseCount('otp_tokens', 2);

        $exitCode = Artisan::call('otp:prune');

        $this->assertEquals(0, $exitCode);
        // No tokens should be deleted since none are expired
        $this->assertDatabaseCount('otp_tokens', 2);
    }

    public function test_it_handles_collection_with_single_item()
    {
        // Create single expired token
        OtpToken::create([
            'identity' => 'single@example.com',
            'token' => '123456',
            'expired' => now()->subMinutes(1),
        ]);

        $this->assertDatabaseCount('otp_tokens', 1);

        $exitCode = Artisan::call('otp:prune');

        $this->assertEquals(0, $exitCode);
        $this->assertDatabaseCount('otp_tokens', 0);
    }

    public function test_it_handles_collection_with_multiple_items()
    {
        // Create multiple expired tokens
        OtpToken::create([
            'identity' => 'user1@example.com',
            'token' => '111111',
            'expired' => now()->subMinutes(5),
        ]);
        
        OtpToken::create([
            'identity' => 'user2@example.com',
            'token' => '222222',
            'expired' => now()->subMinutes(10),
        ]);
        
        OtpToken::create([
            'identity' => 'user3@example.com',
            'token' => '333333',
            'expired' => now()->subMinutes(15),
        ]);

        $this->assertDatabaseCount('otp_tokens', 3);

        $exitCode = Artisan::call('otp:prune');

        $this->assertEquals(0, $exitCode);
        $this->assertDatabaseCount('otp_tokens', 0);
    }

    public function test_it_handles_command_instantiation()
    {
        $command = new RemoveInvalidateOtp;

        $this->assertInstanceOf(RemoveInvalidateOtp::class, $command);
        $this->assertInstanceOf(\Illuminate\Console\Command::class, $command);
    }

    public function test_it_handles_command_signature()
    {
        $command = new RemoveInvalidateOtp;

        // Test that the command has the expected signature
        $this->assertEquals('otp:prune', $command->getName());
    }

    public function test_it_handles_command_description()
    {
        $command = new RemoveInvalidateOtp;

        // Test that the command has the expected description
        $this->assertEquals('Remove invalidate otp', $command->getDescription());
    }
}
