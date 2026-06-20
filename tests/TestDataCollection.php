<?php
use PHPUnitFrameworkTestCase;
use PHPUnitFrameworkMockObjectMockObject;
use PsrHttpMessageServerRequestInterface;
use PsrHttpMessageResponseInterface;

require_once 'data_collection.php';

class TestDataCollection extends TestCase
{
    private $dataCollection;

    public function setUp(): void
    {
        $this->dataCollection = new DataCollection();
    }

    public function testGetData()
    {
        // Arrange
        $mockRequest = $this->createMock(ServerRequestInterface::class);

        // Act
        $result = $this->dataCollection->get_data($mockRequest);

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
        $result = $this->dataCollection->add_data($mockRequest);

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
        $result = $this->dataCollection->update_data($mockRequest);

        // Assert
        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testDeleteData()
    {
        // Arrange
        $mockRequest = $this->createMock(ServerRequestInterface::class);

        // Act
        $result = $this->dataCollection->delete_data($mockRequest);

        // Assert
        $this->assertInstanceOf(ResponseInterface::class, $result);
    }
}
