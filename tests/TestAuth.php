<?php
use PHPUnitFrameworkTestCase;
use PHPUnitFrameworkMockObjectMockObject;
use PsrHttpMessageServerRequestInterface;
use PsrHttpMessageResponseInterface;

require_once 'auth.php';

class TestAuth extends TestCase
{
    private $auth;

    public function setUp(): void
    {
        $this->auth = new Auth();
    }

    public function testLogin()
    {
        // Arrange
        $username = 'test';
        $password = 'test';
        $mockRequest = $this->createMock(ServerRequestInterface::class);
        $mockRequest->method('getParsedBody')->willReturn(['username' => $username, 'password' => $password]);

        // Act
        $result = $this->auth->login($mockRequest);

        // Assert
        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testRegister()
    {
        // Arrange
        $username = 'test';
        $password = 'test';
        $mockRequest = $this->createMock(ServerRequestInterface::class);
        $mockRequest->method('getParsedBody')->willReturn(['username' => $username, 'password' => $password]);

        // Act
        $result = $this->auth->register($mockRequest);

        // Assert
        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testLogout()
    {
        // Arrange
        $mockRequest = $this->createMock(ServerRequestInterface::class);

        // Act
        $result = $this->auth->logout($mockRequest);

        // Assert
        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testGetData()
    {
        // Arrange
        $mockRequest = $this->createMock(ServerRequestInterface::class);

        // Act
        $result = $this->auth->get_data($mockRequest);

        // Assert
        $this->assertIsArray($result);
    }

    public function testAddData()
    {
        // Arrange
        $data = ['test' => 'test'];
        $mockRequest = $this->createMock(ServerRequestInterface::class);
        $mockRequest->method('getParsedBody')->willReturn($data);

        // Act
        $result = $this->auth->add_data($mockRequest);

        // Assert
        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testUpdateData()
    {
        // Arrange
        $data = ['test' => 'test'];
        $mockRequest = $this->createMock(ServerRequestInterface::class);
        $mockRequest->method('getParsedBody')->willReturn($data);

        // Act
        $result = $this->auth->update_data($mockRequest);

        // Assert
        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testDeleteData()
    {
        // Arrange
        $mockRequest = $this->createMock(ServerRequestInterface::class);

        // Act
        $result = $this->auth->delete_data($mockRequest);

        // Assert
        $this->assertInstanceOf(ResponseInterface::class, $result);
    }
}
