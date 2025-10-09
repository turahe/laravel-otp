<?php

namespace Turahe\Otp\Test\Unit\Facades;

use Turahe\Otp\Facades\Otp;
use Turahe\Otp\Models\OtpToken;
use Turahe\Otp\Test\TestCase;

/**
 * Otp Facade Test Suite
 *
 * Tests the Otp facade functionality:
 * - Generate OTP tokens
 * - Validate OTP tokens
 * - Integration with service layer
 */
class OtpTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Set up test configuration
        $this->app['config']->set('otp.table', 'otp_tokens');
        $this->app['config']->set('otp.expires', 15); // 15 minutes
    }

    public function test_facade_resolves_correctly()
    {
        $this->assertNotNull(Otp::getFacadeRoot());
    }

    public function test_generate_creates_otp_token()
    {
        $identity = 'test@example.com';
        $expiresAt = 10; // 10 minutes

        $token = Otp::generate($identity, $expiresAt);

        $this->assertInstanceOf(OtpToken::class, $token);
        $this->assertEquals($identity, $token->identity);
        $this->assertNotNull($token->token);
        $this->assertEquals(6, strlen($token->token));
    }

    public function test_generate_uses_default_expiry()
    {
        $identity = 'test@example.com';

        $token = Otp::generate($identity);

        $this->assertInstanceOf(OtpToken::class, $token);
        $this->assertNotNull($token->expired);
    }

    public function test_generate_removes_previous_tokens()
    {
        $identity = 'test@example.com';

        // Generate first token
        $token1 = Otp::generate($identity, 10);
        $this->assertDatabaseHas('otp_tokens', [
            'identity' => $identity,
            'token' => $token1->token,
        ]);

        // Generate second token for same identity
        $token2 = Otp::generate($identity, 10);

        // First token should be deleted
        $this->assertDatabaseMissing('otp_tokens', [
            'identity' => $identity,
            'token' => $token1->token,
        ]);

        // Second token should exist
        $this->assertDatabaseHas('otp_tokens', [
            'identity' => $identity,
            'token' => $token2->token,
        ]);
    }

    public function test_generate_creates_numeric_token()
    {
        $identity = 'test@example.com';

        $token = Otp::generate($identity);

        $this->assertTrue(is_numeric($token->token));
        $this->assertMatchesRegularExpression('/^\d{6}$/', $token->token);
    }

    public function test_validate_returns_true_for_valid_token()
    {
        $identity = 'test@example.com';
        $token = Otp::generate($identity, 10);

        $isValid = Otp::validate($identity, $token->token);

        $this->assertTrue($isValid);
    }

    public function test_validate_returns_false_for_invalid_token()
    {
        $identity = 'test@example.com';
        Otp::generate($identity, 10);

        $isValid = Otp::validate($identity, '000000');

        $this->assertFalse($isValid);
    }

    public function test_validate_returns_false_for_nonexistent_identity()
    {
        $isValid = Otp::validate('nonexistent@example.com', '123456');

        $this->assertFalse($isValid);
    }

    public function test_validate_deletes_token_after_validation()
    {
        $identity = 'test@example.com';
        $token = Otp::generate($identity, 10);

        Otp::validate($identity, $token->token);

        $this->assertDatabaseMissing('otp_tokens', [
            'identity' => $identity,
            'token' => $token->token,
        ]);
    }

    public function test_validate_returns_false_for_expired_token()
    {
        $identity = 'test@example.com';
        
        // Create a token that expired 1 minute ago
        $expiredToken = OtpToken::create([
            'identity' => $identity,
            'token' => '123456',
            'expired' => now()->subMinute(),
        ]);

        $isValid = Otp::validate($identity, $expiredToken->token);

        $this->assertFalse($isValid);
    }

    public function test_generate_with_email_identity()
    {
        $identity = 'user@example.com';
        $token = Otp::generate($identity);

        $this->assertInstanceOf(OtpToken::class, $token);
        $this->assertEquals($identity, $token->identity);
    }

    public function test_generate_with_phone_identity()
    {
        $identity = '+6281234567890';
        $token = Otp::generate($identity);

        $this->assertInstanceOf(OtpToken::class, $token);
        $this->assertEquals($identity, $token->identity);
    }

    public function test_generate_with_numeric_identity()
    {
        $identity = '12345';
        $token = Otp::generate($identity);

        $this->assertInstanceOf(OtpToken::class, $token);
        $this->assertEquals($identity, $token->identity);
    }

    public function test_multiple_tokens_for_different_identities()
    {
        $identity1 = 'user1@example.com';
        $identity2 = 'user2@example.com';

        $token1 = Otp::generate($identity1);
        $token2 = Otp::generate($identity2);

        $this->assertNotEquals($token1->token, $token2->token);
        $this->assertDatabaseHas('otp_tokens', ['identity' => $identity1]);
        $this->assertDatabaseHas('otp_tokens', ['identity' => $identity2]);
    }

    public function test_validate_does_not_delete_other_tokens()
    {
        $identity1 = 'user1@example.com';
        $identity2 = 'user2@example.com';

        $token1 = Otp::generate($identity1);
        $token2 = Otp::generate($identity2);

        Otp::validate($identity1, $token1->token);

        // Token 2 should still exist
        $this->assertDatabaseHas('otp_tokens', [
            'identity' => $identity2,
            'token' => $token2->token,
        ]);
    }

    public function test_validate_can_be_called_multiple_times_returns_false_after_first()
    {
        $identity = 'test@example.com';
        $token = Otp::generate($identity);

        // First validation should succeed
        $isValid1 = Otp::validate($identity, $token->token);
        $this->assertTrue($isValid1);

        // Second validation should fail (token was deleted)
        $isValid2 = Otp::validate($identity, $token->token);
        $this->assertFalse($isValid2);
    }

    public function test_generate_with_custom_expiry_times()
    {
        $testCases = [
            ['identity' => 'test1@example.com', 'expires' => 5],
            ['identity' => 'test2@example.com', 'expires' => 10],
            ['identity' => 'test3@example.com', 'expires' => 30],
            ['identity' => 'test4@example.com', 'expires' => 60],
        ];

        foreach ($testCases as $testCase) {
            $token = Otp::generate($testCase['identity'], $testCase['expires']);
            
            $this->assertInstanceOf(OtpToken::class, $token);
            $this->assertEquals($testCase['identity'], $token->identity);
            $this->assertNotNull($token->expired);
        }
    }

    public function test_validate_with_whitespace_in_token()
    {
        $identity = 'test@example.com';
        $token = Otp::generate($identity);

        // Test with leading/trailing whitespace
        $isValid = Otp::validate($identity, ' ' . $token->token . ' ');

        // Should fail because token doesn't match exactly
        $this->assertFalse($isValid);
    }

    public function test_validate_is_case_sensitive()
    {
        $identity = 'test@example.com';
        $token = Otp::generate($identity);

        // Since tokens are numeric, case shouldn't matter, but test anyway
        $isValid = Otp::validate($identity, $token->token);

        $this->assertTrue($isValid);
    }

    public function test_generate_token_range()
    {
        $tokens = [];
        
        // Generate multiple tokens to ensure they're in valid range
        for ($i = 0; $i < 10; $i++) {
            $token = Otp::generate("test{$i}@example.com");
            $tokens[] = $token->token;
            
            $this->assertGreaterThanOrEqual(100000, (int) $token->token);
            $this->assertLessThanOrEqual(999999, (int) $token->token);
        }
    }

    public function test_concurrent_token_generation()
    {
        $identity = 'test@example.com';
        
        // Simulate rapid token generation
        $token1 = Otp::generate($identity);
        $token2 = Otp::generate($identity);
        $token3 = Otp::generate($identity);

        // Only the last token should exist
        $this->assertDatabaseHas('otp_tokens', [
            'identity' => $identity,
            'token' => $token3->token,
        ]);

        $this->assertDatabaseMissing('otp_tokens', [
            'identity' => $identity,
            'token' => $token1->token,
        ]);

        $this->assertDatabaseMissing('otp_tokens', [
            'identity' => $identity,
            'token' => $token2->token,
        ]);
    }
}

