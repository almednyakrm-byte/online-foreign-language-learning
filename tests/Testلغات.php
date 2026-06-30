<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\LanguagesController;
use App\Repository\LanguagesRepository;
use App\Entity\Languages;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class TestLanguages extends TestCase
{
    private $languagesController;
    private $languagesRepository;
    private $languages;

    protected function setUp(): void
    {
        $this->languagesRepository = $this->createMock(LanguagesRepository::class);
        $this->languagesController = new LanguagesController($this->languagesRepository);
        $this->languages = new Languages();
    }

    public function testGetLanguages()
    {
        $this->languagesRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([$this->languages]);

        $request = new Request();
        $response = $this->languagesController->getLanguages($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetLanguage()
    {
        $this->languagesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($this->languages);

        $request = new Request();
        $response = $this->languagesController->getLanguage($request, 1);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetLanguageNotFound()
    {
        $this->languagesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $request = new Request();
        $this->expectException(NotFoundHttpException::class);
        $this->languagesController->getLanguage($request, 1);
    }

    public function testPostLanguage()
    {
        $this->languagesRepository->expects($this->once())
            ->method('save')
            ->with($this->languages);

        $request = new Request();
        $request->request->set('name', 'Test Language');
        $response = $this->languagesController->postLanguage($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testPutLanguage()
    {
        $this->languagesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($this->languages);

        $this->languagesRepository->expects($this->once())
            ->method('save')
            ->with($this->languages);

        $request = new Request();
        $request->request->set('name', 'Updated Test Language');
        $response = $this->languagesController->putLanguage($request, 1);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testPutLanguageNotFound()
    {
        $this->languagesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $request = new Request();
        $this->expectException(NotFoundHttpException::class);
        $this->languagesController->putLanguage($request, 1);
    }

    public function testDeleteLanguage()
    {
        $this->languagesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($this->languages);

        $this->languagesRepository->expects($this->once())
            ->method('remove')
            ->with($this->languages);

        $request = new Request();
        $response = $this->languagesController->deleteLanguage($request, 1);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteLanguageNotFound()
    {
        $this->languagesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $request = new Request();
        $this->expectException(NotFoundHttpException::class);
        $this->languagesController->deleteLanguage($request, 1);
    }
}