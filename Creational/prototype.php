<?php

abstract class Vehicle
{
    private string $brand;
    private string $model;
    private string $color;
    private DateTimeInterface $releaseDate;

    private GpsSystem $gpsSystem;
}

class GpsSystem
{
    private string $brand;

    public function __construct(string $brand)
    {
        $this->brand = $brand;
    }
}
class Car extends Vehicle
{
    private int $topSpeed;

    public function __construct(string $brand, string $model, string $color, DateTimeInterface $releaseDate, GpsSystem $gpsSystem, int $topSpeed)
    {
        $this->brand = $brand;
        $this->model = $model;
        $this->color = $color;
        $this->releaseDate = $releaseDate;
        $this->gpsSystem = $gpsSystem;
        $this->topSpeed = $topSpeed;
    }

    public function __clone()
    {
        $this->title = 'Copy of ' . $this->brand . ' ' . $this->model;
        $this->releaseDate = clone $this->releaseDate;
        $this->gpsSystem = clone $this->gpsSystem;
    }
}

class Bus extends Vehicle
{
    private int $numberOfDoors;

    public function __construct(string $brand, string $model, string $color, DateTimeInterface $releaseDate, GpsSystem $gpsSystem, int $numberOfDoors)
    {
        $this->brand = $brand;
        $this->model = $model;
        $this->color = $color;
        $this->releaseDate = $releaseDate;
        $this->gpsSystem = $gpsSystem;
        $this->numberOfDoors = $numberOfDoors;
    }

    public function __clone()
    {
        $this->title = 'Copy of ' . $this->brand . ' ' . $this->model;
        $this->releaseDate = clone $this->releaseDate;
        $this->gpsSystem = clone $this->gpsSystem;
    }
}

$zhiguliReleaseDate = (new DateTime())->setDate(1987, 2, 14);
$zhiguliGpsSystem = new GpsSystem('glonass');

$car = new Car(
    'Zhiguli',
    '2107',
    'yellow',
    $zhiguliReleaseDate,
    $zhiguliGpsSystem,
    120);

$carClone = clone $car;

var_dump($car);
var_dump($carClone);

$liazReleaseDate = (new DateTime())->setDate(1974, 6, 22);
$liazGpsSystem = new GpsSystem('baidu');

$bus = new Bus(
    'Liaz',
    '4292',
    'blue',
    $liazReleaseDate,
    $liazGpsSystem,
    3);

$busClone = clone $bus;

var_dump($bus);
var_dump($busClone);