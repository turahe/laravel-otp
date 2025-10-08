# GitHub Actions Workflows

This document describes the CI/CD workflows configured for the Laravel OTP package.

## Workflows Overview

### 1. **CI Workflow** (`ci.yml`)

Main continuous integration workflow that runs on every push and pull request.

#### Jobs:

**Unit Tests**
- Runs on: PHP 8.2, 8.3, 8.4 × Laravel 10.*, 11.*, 12.* (27 test matrices)
- Tests: 72 unit tests, 114 assertions
- Purpose: Test individual classes/methods in isolation
- Command: `vendor/bin/phpunit --testsuite=Unit`

**Feature Tests**
- Runs on: PHP 8.2, 8.3, 8.4 × Laravel 10.*, 11.*, 12.* (27 test matrices)
- Tests: 33 feature tests, 57 assertions
- Purpose: Test Laravel framework integration
- Command: `vendor/bin/phpunit --testsuite=Feature`

**Code Coverage**
- Runs on: PHP 8.4 only
- Tests: All 105 tests with Xdebug coverage
- Upload: Codecov for coverage tracking
- Command: `vendor/bin/phpunit --coverage-clover=coverage.xml`

**Code Quality**
- Runs on: PHP 8.4
- Checks:
  - Laravel Pint (code style)
  - PHPStan (static analysis)
- Commands:
  - `composer cs-check`
  - `composer stan`

**Security Audit**
- Runs on: PHP 8.4
- Purpose: Check for known security vulnerabilities
- Command: `composer audit --no-interaction`

**Validate Composer**
- Runs on: PHP 8.4
- Checks:
  - composer.json validation
  - composer.lock up-to-date status
- Commands:
  - `composer validate --strict`
  - `composer install --dry-run`

#### Performance Optimizations:
- ✅ Composer cache for faster dependency installation
- ✅ Separate unit/feature tests for parallel execution
- ✅ Coverage only runs once (PHP 8.4) to save time
- ✅ No coverage on unit/feature tests for faster feedback

---

### 2. **Dependabot Workflow** (`dependabot.yml` - workflow)

Automatically tests Dependabot PRs before approval.

#### Jobs:

**Test Dependabot PR**
- Runs on: PHP 8.2, 8.3, 8.4
- Purpose: Ensure dependency updates don't break tests
- Command: `composer test`

**Approve Dependabot PR**
- Auto-approves if tests pass
- Requires: test-dependabot job success

---

### 3. **Release Workflow** (`release.yml`)

Triggered when a version tag is pushed (e.g., `v1.0.0`).

#### Jobs:

**Test Release**
- Runs on: PHP 8.2, 8.3, 8.4 × Laravel 10.*, 11.*, 12.*
- fail-fast: true (stops on first failure)
- Tests: All tests + code quality checks
- Commands:
  - `composer test`
  - `composer cs-check`
  - `composer stan`

**Create GitHub Release**
- Requires: All tests passing
- Generates: Automatic changelog from commits
- Creates: GitHub release with release notes

---

### 4. **Dependabot Configuration** (`dependabot.yml` - config)

Automated dependency updates.

#### Composer Updates:
- Schedule: Weekly on Mondays at 09:00
- Limit: 10 open PRs max
- Labels: `dependencies`, `composer`
- Commit prefix: `chore`
- Versioning: Increase strategy

#### GitHub Actions Updates:
- Schedule: Weekly on Mondays at 09:00
- Limit: 5 open PRs max
- Labels: `dependencies`, `github-actions`
- Commit prefix: `ci`

---

## Workflow Features

### ✅ Best Practices

1. **Parallel Execution**: Unit and feature tests run separately for faster feedback
2. **Matrix Strategy**: Tests across all supported PHP/Laravel versions
3. **Caching**: Composer dependencies cached for ~60% faster builds
4. **Security**: Regular audits via Dependabot and `composer audit`
5. **Code Quality**: Automated Pint and PHPStan checks
6. **Coverage**: Tracked via Codecov

### 📊 Expected Run Times

- **Unit Tests**: ~30-45 seconds per matrix
- **Feature Tests**: ~20-30 seconds per matrix
- **Coverage**: ~1-2 minutes
- **Code Quality**: ~30 seconds
- **Total CI Time**: ~5-8 minutes (parallel execution)

### 🔐 Required Secrets

- `CODECOV_TOKEN`: For uploading coverage reports (optional)
- `GITHUB_TOKEN`: Auto-provided by GitHub Actions

### 🎯 Status Badges

Add to README.md:

```markdown
[![CI](https://github.com/turahe/laravel-otp/workflows/CI/badge.svg)](https://github.com/turahe/laravel-otp/actions)
[![codecov](https://codecov.io/gh/turahe/laravel-otp/branch/master/graph/badge.svg)](https://codecov.io/gh/turahe/laravel-otp)
```

---

## Troubleshooting

### Tests Failing?

1. Run locally: `composer test`
2. Check specific suite:
   - `composer test:unit`
   - `composer test:feature`

### Code Quality Issues?

1. Fix style: `composer cs-fix`
2. Check style: `composer cs-check`
3. Analyze code: `composer stan`

### Dependency Issues?

1. Update deps: `composer update`
2. Audit security: `composer audit`
3. Validate: `composer validate --strict`

---

## Maintenance

### Adding New Tests

1. Unit tests → `tests/Unit/`
2. Feature tests → `tests/Feature/`
3. Run: `composer test` to verify

### Updating PHP/Laravel Versions

1. Update matrix in `ci.yml`
2. Update `composer.json` requirements
3. Test locally across versions

### Updating Actions

Dependabot will automatically create PRs for:
- GitHub Actions updates
- Composer dependency updates

Review and approve after CI passes.

