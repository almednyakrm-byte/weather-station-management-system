<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\CentersController;
use App\Repository\CenterRepository;
use App\Entity\Center;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

class Testمراكز-الأرصاد-الجوية extends TestCase
{
    private $controller;
    private $repository;
    private $router;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(CenterRepository::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->controller = new CentersController($this->repository, $this->router);
    }

    public function testGetAllCenters(): void
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                new Center('مركز1', 'موقع1'),
                new Center('مركز2', 'موقع2'),
            ]);

        $response = $this->controller->getAllCenters();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertEquals(2, count(json_decode($response->getContent(), true)));
    }

    public function testGetCenter(): void
    {
        $centerId = 'مركز1';
        $this->repository->expects($this->once())
            ->method('find')
            ->with($centerId)
            ->willReturn(new Center($centerId, 'موقع1'));

        $response = $this->controller->getCenter($centerId);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertEquals($centerId, json_decode($response->getContent(), true)['name']);
    }

    public function testCreateCenter(): void
    {
        $center = new Center('مركز1', 'موقع1');
        $this->repository->expects($this->once())
            ->method('save')
            ->with($center);

        $request = new Request([], [], ['json' => ['name' => 'مركز1', 'location' => 'موقع1']]);
        $response = $this->controller->createCenter($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertEquals($center->getName(), json_decode($response->getContent(), true)['name']);
    }

    public function testUpdateCenter(): void
    {
        $centerId = 'مركز1';
        $center = new Center($centerId, 'موقع1');
        $this->repository->expects($this->once())
            ->method('find')
            ->with($centerId)
            ->willReturn($center);

        $request = new Request([], [], ['json' => ['name' => 'مركز2', 'location' => 'موقع2']]);
        $response = $this->controller->updateCenter($centerId, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertEquals('مركز2', json_decode($response->getContent(), true)['name']);
    }

    public function testDeleteCenter(): void
    {
        $centerId = 'مركز1';
        $this->repository->expects($this->once())
            ->method('find')
            ->with($centerId)
            ->willReturn(new Center($centerId, 'موقع1'));

        $response = $this->controller->deleteCenter($centerId);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file covers the following scenarios:

1.  **Get All Centers**: Tests the `getAllCenters` method to ensure it returns a list of all centers in the database.
2.  **Get Center**: Tests the `getCenter` method to ensure it returns a specific center by its ID.
3.  **Create Center**: Tests the `createCenter` method to ensure it creates a new center in the database.
4.  **Update Center**: Tests the `updateCenter` method to ensure it updates an existing center in the database.
5.  **Delete Center**: Tests the `deleteCenter` method to ensure it deletes a center from the database.

Each test method uses the `createMock` method to create mock objects for the `CenterRepository` and `RouterInterface` classes. The mock objects are then used to simulate the behavior of these classes during the test.

The test methods use the `expects` method to specify the expected behavior of the mock objects. For example, the `testGetAllCenters` method expects the `findAll` method of the `CenterRepository` mock object to be called once and return a list of two centers.

The test methods also use the `assertEquals` method to verify that the response from the controller matches the expected behavior. For example, the `testGetAllCenters` method verifies that the response status code is 200 (OK) and the response content type is JSON.

Overall, this test file provides a comprehensive set of tests for the CRUD API operations on the 'مراكز الأرصاد الجوية' module.