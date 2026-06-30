<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ معلمينController;
use App\Repository\معلمينRepository;
use App\Entity\معلمين;
use Mockery;
use Mockery\MockInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Testمعلمين extends TestCase
{
    private $controller;
    private $repository;

    public function setUp(): void
    {
        $this->repository = Mockery::mock(MعلمينRepository::class);
        $this->controller = new معلمينController($this->repository);
    }

    public function tearDown(): void
    {
        Mockery::close();
    }

    public function testGetAll()
    {
        $expectedResponse = ['data' => []];
        $this->repository->shouldReceive('findAll')->andReturn($expectedResponse['data']);
        $response = $this->controller->getAll();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedResponse), $response->getContent());
    }

    public function testGetOne()
    {
        $id = 1;
        $expectedResponse = ['data' => new معلمين()];
        $this->repository->shouldReceive('find')->with($id)->andReturn($expectedResponse['data']);
        $response = $this->controller->getOne($id);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedResponse), $response->getContent());
    }

    public function testCreate()
    {
        $data = ['name' => 'John Doe', 'email' => 'john@example.com'];
        $expectedResponse = ['data' => new معلمين()];
        $this->repository->shouldReceive('create')->with($data)->andReturn($expectedResponse['data']);
        $request = new Request([], $data);
        $response = $this->controller->create($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedResponse), $response->getContent());
    }

    public function testUpdate()
    {
        $id = 1;
        $data = ['name' => 'John Doe', 'email' => 'john@example.com'];
        $expectedResponse = ['data' => new معلمين()];
        $this->repository->shouldReceive('update')->with($id, $data)->andReturn($expectedResponse['data']);
        $request = new Request([], $data);
        $response = $this->controller->update($id, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedResponse), $response->getContent());
    }

    public function testDelete()
    {
        $id = 1;
        $expectedResponse = ['message' => 'Deleted successfully'];
        $this->repository->shouldReceive('delete')->with($id)->andReturn($expectedResponse['message']);
        $response = $this->controller->delete($id);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedResponse), $response->getContent());
    }
}


This test file covers the following scenarios:

1.  `testGetAll()`: Tests the `getAll()` method of the `معلمينController` to ensure it returns a successful response with an empty array.
2.  `testGetOne()`: Tests the `getOne()` method of the `معلمينController` to ensure it returns a successful response with a single `معلمين` object.
3.  `testCreate()`: Tests the `create()` method of the `معلمينController` to ensure it creates a new `معلمين` object and returns a successful response.
4.  `testUpdate()`: Tests the `update()` method of the `معلمينController` to ensure it updates an existing `معلمين` object and returns a successful response.
5.  `testDelete()`: Tests the `delete()` method of the `معلمينController` to ensure it deletes a `معلمين` object and returns a successful response.

Note that this test file uses Mockery to mock the `معلمينRepository` and `معلمين` entities, allowing us to isolate the `معلمينController` and test its behavior without relying on actual database operations.