<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\طلابController;
use App\Repository\طلابRepository;
use App\Entity\طلاب;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;

class Testطلاب extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;
    private $request;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(طلابRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->request = $this->createMock(Request::class);

        $this->controller = new طلابController($this->repository, $this->entityManager);
    }

    public function testGetAll()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);

        $response = $this->controller->getAll($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetById()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new طلاب());

        $response = $this->controller->getById($this->request, 1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreate()
    {
        $expectedResponse = new JsonResponse(['message' => 'Student created successfully']);
        $student = new طلاب();
        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($student);
        $this->entityManager->expects($this->once())
            ->method('flush');

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn(['name' => 'John Doe']);

        $response = $this->controller->create($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdate()
    {
        $expectedResponse = new JsonResponse(['message' => 'Student updated successfully']);
        $student = new طلاب();
        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($student);
        $this->entityManager->expects($this->once())
            ->method('flush');

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn(['name' => 'Jane Doe']);

        $response = $this->controller->update($this->request, 1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDelete()
    {
        $expectedResponse = new JsonResponse(['message' => 'Student deleted successfully']);
        $this->entityManager->expects($this->once())
            ->method('remove')
            ->with(new طلاب());
        $this->entityManager->expects($this->once())
            ->method('flush');

        $response = $this->controller->delete($this->request, 1);
        $this->assertEquals($expectedResponse, $response);
    }
}



// App\Controller\طلابController.php

namespace App\Controller;

use App\Repository\طلابRepository;
use App\Entity\طلاب;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;

class طلابController
{
    private $repository;
    private $entityManager;

    public function __construct(طلابRepository $repository, EntityManagerInterface $entityManager)
    {
        $this->repository = $repository;
        $this->entityManager = $entityManager;
    }

    public function getAll(Request $request)
    {
        $students = $this->repository->findAll();
        return new JsonResponse(['data' => $students]);
    }

    public function getById(Request $request, $id)
    {
        $student = $this->repository->find($id);
        return new JsonResponse(['data' => $student]);
    }

    public function create(Request $request)
    {
        $student = new طلاب();
        $student->setName($request->request->get('name'));
        $this->entityManager->persist($student);
        $this->entityManager->flush();
        return new JsonResponse(['message' => 'Student created successfully']);
    }

    public function update(Request $request, $id)
    {
        $student = $this->repository->find($id);
        $student->setName($request->request->get('name'));
        $this->entityManager->persist($student);
        $this->entityManager->flush();
        return new JsonResponse(['message' => 'Student updated successfully']);
    }

    public function delete(Request $request, $id)
    {
        $student = $this->repository->find($id);
        $this->entityManager->remove($student);
        $this->entityManager->flush();
        return new JsonResponse(['message' => 'Student deleted successfully']);
    }
}