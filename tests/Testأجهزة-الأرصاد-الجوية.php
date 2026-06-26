<?php

namespace App\Tests\Controller;

use App\Controller\DevicesController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;

class Testأجهزة-الأرصاد-الجوية extends TestCase
{
    private $devicesController;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock(PDO::class);
        $this->devicesController = new DevicesController($this->pdoMock);
    }

    public function testGetDevices()
    {
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM devices')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->devicesController->getDevices();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testPostDevice()
    {
        $device = ['name' => 'device1', 'description' => 'device1 description'];
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO devices (name, description) VALUES (:name, :description)')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdoMock->expects($this->once())
            ->method('execute')
            ->with(['name' => $device['name'], 'description' => $device['description']]);

        $request = new Request([], [], ['device' => $device]);
        $response = $this->devicesController->postDevice($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testPutDevice()
    {
        $device = ['id' => 1, 'name' => 'device1', 'description' => 'device1 description'];
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE devices SET name = :name, description = :description WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdoMock->expects($this->once())
            ->method('execute')
            ->with(['name' => $device['name'], 'description' => $device['description'], 'id' => $device['id']]);

        $request = new Request([], [], ['device' => $device]);
        $response = $this->devicesController->putDevice($request, $device['id']);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteDevice()
    {
        $deviceId = 1;
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM devices WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdoMock->expects($this->once())
            ->method('execute')
            ->with(['id' => $deviceId]);

        $response = $this->devicesController->deleteDevice($deviceId);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file covers the following scenarios:

1.  **GET Devices**: Tests the `getDevices` method to ensure it returns a successful response (200 OK) when querying the devices table.
2.  **POST Device**: Tests the `postDevice` method to ensure it creates a new device and returns a created response (201 Created) when provided with valid data.
3.  **PUT Device**: Tests the `putDevice` method to ensure it updates an existing device and returns a successful response (200 OK) when provided with valid data.
4.  **DELETE Device**: Tests the `deleteDevice` method to ensure it deletes a device and returns a no content response (204 No Content) when provided with a valid device ID.

Note that this test file uses the `createMock` method to create mock objects for the `PDO` class and its methods. This allows us to control the behavior of the mock objects and verify that the `DevicesController` class interacts with them as expected.