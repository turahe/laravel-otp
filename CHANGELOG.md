# Changelog

All notable changes to `turahe/otp` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.1.0] - 2025-01-20

### 🚀 Major Improvements

- **PHPStan Level 8**: Achieved zero errors with PHPStan Level 8 static analysis
- **Code Quality**: Full PSR-12 compliance with comprehensive static analysis
- **API Enhancement**: Added `plainText()` method to `TokenInterface` and `Token` service

### 🐛 Bug Fixes

- **PHPStan Compliance**: Fixed all 6 PHPStan errors and warnings:
  - Removed deprecated `checkMissingIterableValueType` configuration
  - Added missing `plainText()` method to `TokenInterface` and implementation in `Token` service
  - Fixed `timeLeft()` method return type from `float` to `int`
  - Fixed parameter type casting in `extend()` method calls
  - Updated `OtpToken::$fillable` PHPDoc type to `array<int, string>`
  - Removed unused ignore patterns from PHPStan configuration

### ✨ New Features

- **Token Interface**: Added `plainText(): string` method for accessing plain text token values
- **Enhanced Documentation**: Updated README with PHPStan Level 8 badge and improved API documentation

### 🔧 Technical Improvements

- **Static Analysis**: 
  - PHPStan Level 8 with zero errors
  - Improved type safety across the codebase
  - Better IDE support with accurate type hints

- **Dependencies**:
  - Added `phpstan/phpstan: ^1.10` for static analysis
  - Added `nunomaduro/larastan: ^2.0` for Laravel-specific PHPStan rules

- **Configuration**:
  - Updated `phpstan.neon` with proper error handling and level 8 analysis
  - Removed deprecated configuration options

### 📝 Documentation

- **README Updates**:
  - Updated PHPStan badge to show "Level 8 ✓" status
  - Enhanced CI/CD pipeline documentation
  - Added `plainText()` method to API reference
  - Updated test counts to reflect current state (126 tests, 274 assertions)
  - Improved code quality section highlighting zero PHPStan errors

### 🧪 Testing

- **Test Suite**: Maintained comprehensive test coverage with 126 tests and 274 assertions
- **Quality Assurance**: All tests passing with PHPStan Level 8 compliance

## [1.0.1] - 2025-01-09

### 🐛 Bug Fixes

- **Service Provider**: Fixed missing command registration for `otp:prune` command
- **Token Interface**: Changed methods from static to instance methods for better OOP compliance
- **Token Service**: Fixed attribute inconsistencies (`expiry_time` → `expired`)
- **Service Provider Binding**: Improved Token class binding to support instance method delegation

### ✨ Enhancements

- **README**: Added comprehensive badges (Codecov, PHP Version, Laravel Version, PHPStan)
- **Facade Tests**: Added 21 comprehensive tests (86 assertions) for Otp Facade functionality
- **Feature Tests**: Replaced Mockery alias mocks with real database interactions for more reliable testing

### 🔧 Technical Improvements

- **Token Service**:
  - Changed `generate()` and `validate()` from static to instance methods
  - Fixed `retrieveByAttributes()` return value
  - Added missing `cipherText()` method
  - Fixed all attribute references to use correct property names
  
- **Test Suite**:
  - Total: 126 tests with 274 assertions (up from 105 tests, 171 assertions)
  - Unit tests: 93 tests, 200 assertions
  - Feature tests: 33 tests, 74 assertions
  - All tests passing with no Mockery issues

- **Code Quality**:
  - No linting errors
  - PSR-12 compliant
  - PHPStan enabled

### 📝 Documentation

- Updated README with additional badges for better visibility
- Improved Facade method documentation with correct type hints
- All `@method` annotations now reflect instance methods correctly

## [1.0.0] - 2025-01-20

### 🎉 Initial Stable Release

This is the first stable release of Laravel OTP, a robust package for generating and validating One-Time Passwords (OTP) with comprehensive testing and modern CI/CD pipeline.

### ✨ Features

#### Core Functionality
- **OTP Generation**: Secure 6-digit numeric tokens with configurable expiry
- **Email Integration**: Built-in email sending with customizable Blade templates
- **Token Management**: Database-backed token storage with automatic cleanup
- **Identity Support**: Flexible identity system supporting emails, phone numbers, or custom identifiers
- **Phone Validation**: libphonenumber integration for international phone number validation
- **Email Validation**: Disposable email provider detection and validation

#### Laravel Integration
- **Service Provider**: Auto-discovery support for Laravel 10.x, 11.x, 12.x
- **Facade**: Convenient `Otp` facade for easy access
- **Mail Queue**: Integration with Laravel's queue system for async email sending
- **Console Commands**:
  - `otp:prune` - Clean up expired tokens
- **Helper Functions**:
  - `validation_number()` - Phone number validation
  - `format_phone()` - E.164 phone formatting
  - `format_whatsapp()` - WhatsApp-specific formatting
  - `get_email_provider()` - Extract email domain
  - `validate_email()` - Disposable email detection

#### Testing & Quality
- **Comprehensive Test Suite**: 105 tests with 171 assertions
  - 72 Unit tests (114 assertions)
  - 33 Feature tests (57 assertions)
- **Test Organization**: Separated Unit and Feature test suites for better organization
- **Code Style**: Laravel Pint integration with PSR-12 compliance
- **Static Analysis**: PHPStan configuration for code quality
- **Modern PHPUnit**: PHPUnit 11.x configuration without deprecations

#### CI/CD Pipeline
- **Multi-Version Testing**: PHP 8.2, 8.3, 8.4 × Laravel 10.x, 11.x, 12.x
- **Parallel Execution**: Separate unit and feature test jobs for faster feedback
- **Code Coverage**: Codecov integration with automated uploads
- **Security Audits**: Automated dependency vulnerability scanning
- **Auto-Updates**: Dependabot configuration for dependencies and GitHub Actions
- **Release Automation**: Automatic changelog generation and GitHub releases

### 📦 Package Details

#### Requirements
- PHP ^8.2
- Laravel ^10.0|^11.0|^12.0
- giggsey/libphonenumber-for-php ^8.0|^9.0

#### Composer Scripts
- `composer test` - Run all tests
- `composer test:unit` - Run unit tests only
- `composer test:feature` - Run feature tests only
- `composer cs-check` - Check code style with Pint
- `composer cs-fix` - Fix code style issues
- `composer stan` - Run PHPStan analysis

### 🔧 Configuration

#### Published Files
- `config/otp.php` - Main OTP configuration
- `config/disposable-email-providers.php` - List of disposable email domains
- Migration: `create_otp_tokens_table`
- Email template: `resources/views/emails/otp.blade.php`

#### Configuration Options
- Token expiry time (default: 15 minutes)
- Token length customization
- Email template customization
- Database table name
- Disposable email provider list

### 📚 Documentation

#### Included Documentation
- `README.md` - Complete package documentation with usage examples
- `.github/WORKFLOWS.md` - CI/CD workflows documentation
- `CHANGELOG.md` - Version history and changes
- Comprehensive PHPDoc comments throughout codebase

### 🔐 Security

- Secure token generation using random number generation
- Token expiry mechanism to prevent token reuse
- Disposable email detection to prevent spam
- Phone number validation to ensure valid formats
- Regular security audits via GitHub Actions
- Composer audit integration

### 🛠️ Developer Experience

- Modern package structure following Laravel conventions
- PSR-4 autoloading for all classes
- Helper functions for common operations
- Facade for convenient access
- Queue integration for async operations
- Event-driven architecture ready
- Type hints and return types throughout

### 📊 Statistics

- **Total Files**: 20 source files
- **Total Tests**: 105 tests
- **Total Assertions**: 171 assertions
- **Code Coverage**: Core functionality fully covered
- **CI/CD Jobs**: 56 automated checks per commit
- **Supported Versions**: 9 PHP/Laravel combinations

### 🎯 Use Cases

Perfect for:
- User authentication systems
- Email verification workflows
- Two-factor authentication (2FA)
- Password reset mechanisms
- Phone number verification
- Secure access control
- Account activation
- Transaction verification

### 🙏 Credits

- **Author**: Nur Wachid (nur@wach.id)
- **Organization**: Turahe
- **License**: MIT

### 📝 Notes

This release represents a production-ready, well-tested, and thoroughly documented OTP package for Laravel applications. All features have been tested across multiple PHP and Laravel versions with comprehensive CI/CD automation.

---

## How to Upgrade

As this is the initial stable release, there are no upgrade paths from previous versions.

### Installation

```bash
composer require turahe/otp
php artisan vendor:publish --provider="Turahe\Otp\OtpServiceProvider"
php artisan migrate
```

### Configuration

Review and update the published configuration files:
- `config/otp.php`
- `config/disposable-email-providers.php`

### Testing

Ensure your application works correctly:
```bash
php artisan test
```

---

**Full Changelog**: https://github.com/turahe/laravel-otp/commits/v1.0.0

