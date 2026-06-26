<?php

namespace App\Tests\Controller;

use App\Controller\WeatherDataController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Testبيانات-الأرصاد-الجوية extends TestCase
{
    private $controller;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock(PDO::class);
        $this->controller = new WeatherDataController($this->pdoMock);
    }

    public function testGetWeatherData()
    {
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM weather_data')
            ->willReturn($this->createMock(\PDOStatement::class));

        $response = $this->controller->getWeatherData();
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testPostWeatherData()
    {
        $data = [
            'temperature' => 25,
            'humidity' => 60,
            'wind_speed' => 10,
        ];

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO weather_data (temperature, humidity, wind_speed) VALUES (:temperature, :humidity, :wind_speed)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request([], [], [], [], [], json_encode($data));
        $response = $this->controller->postWeatherData($request);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testPutWeatherData()
    {
        $data = [
            'id' => 1,
            'temperature' => 25,
            'humidity' => 60,
            'wind_speed' => 10,
        ];

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE weather_data SET temperature = :temperature, humidity = :humidity, wind_speed = :wind_speed WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request([], [], [], [], [], json_encode($data));
        $response = $this->controller->putWeatherData($request);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteWeatherData()
    {
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM weather_data WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request([], [], [], [], [], json_encode(['id' => 1]));
        $response = $this->controller->deleteWeatherData($request);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(204, $response->getStatusCode());
    }
}


This test file uses PHPUnit to test the CRUD API operations on the 'بيانات الأرصاد الجوية' module. It uses mocked PDO statements to simulate database interactions. The tests cover GET, POST, PUT, and DELETE requests.