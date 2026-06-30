<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\DrusController;
use App\Repository\DrusRepository;
use App\Entity\Drus;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class TestDrus extends TestCase
{
    private $controller;
    private $repository;
    private $router;
    private $request;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(DrusRepository::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->request = $this->createMock(Request::class);
        $this->controller = new DrusController($this->repository, $this->router);
    }

    public function testGetAllDrus()
    {
        $drus = new Drus();
        $drus->setId(1);
        $drus->setName('Test Drus');
        $drus->setDescription('Test Description');

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([$drus]);

        $response = $this->controller->getAllDrus($this->request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testGetDrusById()
    {
        $drus = new Drus();
        $drus->setId(1);
        $drus->setName('Test Drus');
        $drus->setDescription('Test Description');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($drus);

        $this->request->method('get')
            ->with('id')
            ->willReturn(1);

        $response = $this->controller->getDrusById($this->request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testCreateDrus()
    {
        $drus = new Drus();
        $drus->setName('Test Drus');
        $drus->setDescription('Test Description');

        $this->repository->expects($this->once())
            ->method('save')
            ->with($drus);

        $this->request->method('request')
            ->willReturn([
                'name' => 'Test Drus',
                'description' => 'Test Description',
            ]);

        $response = $this->controller->createDrus($this->request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateDrus()
    {
        $drus = new Drus();
        $drus->setId(1);
        $drus->setName('Test Drus');
        $drus->setDescription('Test Description');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($drus);

        $this->repository->expects($this->once())
            ->method('save')
            ->with($drus);

        $this->request->method('get')
            ->with('id')
            ->willReturn(1);

        $this->request->method('request')
            ->willReturn([
                'name' => 'Test Drus',
                'description' => 'Test Description',
            ]);

        $response = $this->controller->updateDrus($this->request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testDeleteDrus()
    {
        $drus = new Drus();
        $drus->setId(1);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($drus);

        $this->repository->expects($this->once())
            ->method('remove')
            ->with($drus);

        $this->request->method('get')
            ->with('id')
            ->willReturn(1);

        $response = $this->controller->deleteDrus($this->request);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file covers the following scenarios:

1.  `testGetAllDrus`: Tests the `getAllDrus` method by mocking the `findAll` method of the `DrusRepository` to return a list of `Drus` objects.
2.  `testGetDrusById`: Tests the `getDrusById` method by mocking the `find` method of the `DrusRepository` to return a `Drus` object and setting the `id` parameter in the request.
3.  `testCreateDrus`: Tests the `createDrus` method by mocking the `save` method of the `DrusRepository` and setting the request data.
4.  `testUpdateDrus`: Tests the `updateDrus` method by mocking the `find` and `save` methods of the `DrusRepository` and setting the request data.
5.  `testDeleteDrus`: Tests the `deleteDrus` method by mocking the `find` and `remove` methods of the `DrusRepository` and setting the `id` parameter in the request.

Each test method uses the `createMock` method to create a mock object for the `DrusRepository` and `RouterInterface` classes. The `expects` method is used to specify the expected behavior of the mock objects, and the `willReturn` method is used to specify the return value of the mock objects. The `request` method is used to set the request data for the test methods.