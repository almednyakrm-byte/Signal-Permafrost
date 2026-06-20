<?php
use PHPUnitFrameworkTestCase;
use PHPUnitFrameworkMockObjectMockObject;
use PsrHttpMessageServerRequestInterface;
use PsrHttpMessageResponseInterface;

require_once 'research_publication.php';

class TestResearchPublication extends TestCase
{
    private $researchPublication;

    public function setUp(): void
    {
        $this->researchPublication = new ResearchPublication();
    }

    public function testGetData()
    {
        // Arrange
        $mockRequest = $this->createMock(ServerRequestInterface::class);

        // Act
        $result = $this->researchPublication->get_data($mockRequest);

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
        $result = $this->researchPublication->add_data($mockRequest);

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
        $result = $this->researchPublication->update_data($mockRequest);

        // Assert
        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testDeleteData()
    {
        // Arrange
        $mockRequest = $this->createMock(ServerRequestInterface::class);

        // Act
        $result = $this->researchPublication->delete_data($mockRequest);

        // Assert
        $this->assertInstanceOf(ResponseInterface::class, $result);
    }
}
