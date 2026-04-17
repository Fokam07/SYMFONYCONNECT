# 🧪 SymfoConnect - Tests Documentation

## Overview

SymfoConnect includes a comprehensive test suite covering unit tests, functional tests, and API tests.

### Test Statistics

- **Total Tests**: 5+
- **Unit Tests**: 2
- **Functional Tests**: 3
- **Test Coverage**: Core entities, controllers, and API endpoints

---

## Running Tests

### Run All Tests
```bash
php bin/phpunit
```

### Run Specific Test Class
```bash
php bin/phpunit tests/Unit/Entity/UserTest.php
php bin/phpunit tests/Functional/HomeControllerTest.php
```

### Run with Coverage Report
```bash
php bin/phpunit --coverage-html=coverage
```

### Run in Watch Mode (requires watchman)
```bash
php bin/phpunit --watch
```

---

## Test Descriptions

### 1. Unit Tests - User Entity (`tests/Unit/Entity/UserTest.php`)

**Purpose**: Verify business logic related to user relationships

#### Tests:
- ✅ `testUserCannotFollowThemselves()` - Ensures a user cannot follow themselves
- ✅ `testGetFollowersCountReturnsCorrectNumber()` - Verifies follower count calculation
- ✅ `testIsFollowingWorksCorrectly()` - Tests the `isFollowing()` method

**Command**:
```bash
php bin/phpunit tests/Unit/Entity/UserTest.php
```

---

### 2. Unit Tests - Message Service (`tests/Unit/Service/MessageServiceTest.php`)

**Purpose**: Verify message entity behavior

#### Tests:
- ✅ `testMessageCanBeMarkedAsRead()` - Verifies message read status toggling
- ✅ `testMessagePropertiesAreCorrect()` - Validates message properties

**Command**:
```bash
php bin/phpunit tests/Unit/Service/MessageServiceTest.php
```

---

### 3. Functional Test - Home Page (`tests/Functional/HomeControllerTest.php`)

**Purpose**: Verify public pages respond correctly

#### Tests:
- ✅ `testHomePageReturns200()` - Checks HTTP 200 status on home page
- ✅ `testHomePageContainsDiscoverText()` - Validates page content

**Command**:
```bash
php bin/phpunit tests/Functional/HomeControllerTest.php
```

---

### 4. Functional Test - Post Controller (`tests/Functional/PostControllerTest.php`)

**Purpose**: Verify post creation form access control

#### Tests:
- ✅ `testNewPostRedirectsToLoginIfNotAuthenticated()` - Verifies unauthenticated users are redirected to `/login`
- ✅ `testAuthenticatedUserCanAccessPostForm()` - Verifies authenticated users can access the form

**Command**:
```bash
php bin/phpunit tests/Functional/PostControllerTest.php
```

---

### 5. Functional Test - API Endpoints (`tests/Functional/ApiPostControllerTest.php`)

**Purpose**: Verify API responses and JSON format

#### Tests:
- ✅ `testGetPostsApiReturnsValidJson()` - Validates `/api/posts` returns correct JSON-LD format
- ✅ `testGetPostsWithoutPaginationReturnsArray()` - Verifies pagination parameter
- ✅ `testGetSinglePostReturnsValidJson()` - Validates single post endpoint response

**Command**:
```bash
php bin/phpunit tests/Functional/ApiPostControllerTest.php
```

---

## Test Results

### Expected Output

```
PHPUnit 9.6.x by Sebastian Bergmann

...... 5 passed, 0 warnings                                            [100%]

Time: 00:02.456, Memory: 12.50 MB

OK (5 tests, 5 assertions)
```

### Debug Mode

For verbose test output:
```bash
php bin/phpunit -vvv
```

For even more details:
```bash
php bin/phpunit --debug
```

---

## Environment Setup for Tests

Tests run with `APP_ENV=test` configured in `phpunit.xml.dist`:

```xml
<server name="APP_ENV" value="test" force="true" />
```

### Database Configuration

By default, tests use SQLite in-memory database for speed:

```bash
# Create test database (if using MySQL)
php bin/console doctrine:database:create --env=test
php bin/console doctrine:migrations:migrate --env=test --no-interaction
```

### Load Test Fixtures (Optional)

```bash
php bin/console doctrine:fixtures:load --env=test --no-interaction
```

---

## Continuous Integration

### GitHub Actions Example

Create `.github/workflows/tests.yml`:

```yaml
name: Tests

on: [push, pull_request]

jobs:
  tests:
    runs-on: ubuntu-latest
    
    services:
      mysql:
        image: mysql:8.0
        env:
          MYSQL_ROOT_PASSWORD: root
          MYSQL_DATABASE: test_db
        options: >-
          --health-cmd="mysqladmin ping"
          --health-interval=10s
          --health-timeout=5s
          --health-retries=3

    steps:
      - uses: actions/checkout@v3
      
      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.2'
      
      - name: Install dependencies
        run: composer install -q --no-ansi --no-interaction --no-scripts
      
      - name: Run tests
        run: php bin/phpunit
```

---

## Writing New Tests

### Unit Test Example

```php
<?php

namespace App\Tests\Unit\Service;

use PHPUnit\Framework\TestCase;

class MyServiceTest extends TestCase
{
    public function testSomething(): void
    {
        // Arrange
        $service = new MyService();
        
        // Act
        $result = $service->doSomething();
        
        // Assert
        $this->assertEquals('expected', $result);
    }
}
```

### Functional Test Example

```php
<?php

namespace App\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class MyControllerTest extends WebTestCase
{
    public function testPageLoads(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');
        
        $this->assertResponseIsSuccessful();
    }
}
```

---

## Troubleshooting

### Tests Fail with Database Errors

```bash
# Reset test database
php bin/console doctrine:database:drop --env=test --force
php bin/console doctrine:database:create --env=test
php bin/console doctrine:migrations:migrate --env=test --no-interaction
```

### Tests Fail with Cache Issues

```bash
# Clear cache
php bin/console cache:clear --env=test
```

### Tests Hang or Timeout

Check `phpunit.xml.dist` for timeout settings and increase if needed:

```xml
<php>
    <ini name="default_socket_timeout" value="60"/>
</php>
```

---

## Best Practices

1. ✅ **Keep tests focused** - One test per behavior
2. ✅ **Use descriptive names** - Test name should explain what is tested
3. ✅ **Follow AAA pattern** - Arrange, Act, Assert
4. ✅ **Mock external dependencies** - Don't depend on external services
5. ✅ **Run tests frequently** - Before committing code
6. ✅ **Maintain fixtures** - Keep test data up to date

---

## References

- [PHPUnit Documentation](https://phpunit.readthedocs.io/)
- [Symfony Testing Guide](https://symfony.com/doc/current/testing.html)
- [API Platform Testing](https://api-platform.com/docs/core/testing/)
