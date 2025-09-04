<?php

interface BuilderInterface
{
    public function reset(): void;
    public function setBrand(string $brand): BuilderInterface;
    public function setModel(string $model): BuilderInterface;

    public function setColor(string $color): BuilderInterface;
    public function setNumberOfDoors(int $numberOfDoors): BuilderInterface;
    public function build(): Car;
}

class Car
{
    private string $brand;
    private string $model;
    private string $color;
    private int $numberOfDoors;

    public function getBrand(): string
    {
        return $this->brand;
    }

    public function setBrand(string $brand): void
    {
        $this->brand = $brand;
    }

    public function getModel(): string
    {
        return $this->model;
    }

    public function setModel(string $model): void
    {
        $this->model = $model;
    }

    public function getColor(): string
    {
        return $this->color;
    }

    public function setColor(string $color): void
    {
        $this->color = $color;
    }

    public function getNumberOfDoors(): int
    {
        return $this->numberOfDoors;
    }

    public function setNumberOfDoors(int $numberOfDoors): void
    {
        $this->numberOfDoors = $numberOfDoors;
    }
}

class CarBuilder implements BuilderInterface
{
    private Car $car;

    public function __construct()
    {
        $this->car = new Car();
    }
    public function reset(): void
    {
        $this->car = new Car();
    }

    public function setBrand(string $brand): BuilderInterface
    {
        $this->car->setBrand($brand);
        return $this;
    }

    public function setModel(string $model): BuilderInterface
    {
        $this->car->setModel($model);
        return $this;
    }

    public function setColor(string $color): BuilderInterface
    {
        $this->car->setColor($color);
        return $this;
    }

    public function setNumberOfDoors(int $numberOfDoors): BuilderInterface
    {
        $this->car->setNumberOfDoors($numberOfDoors);
        return $this;
    }

    public function build(): Car
    {
        $car = $this->car;
        $this->reset();

        return $car;
    }
}

class CarBuilderDirector
{
    private BuilderInterface $builder;

    public function __construct()
    {
        $this->builder = new CarBuilder();
    }

    public function createTruck(): Car
    {
        return $this->builder->setBrand('Kamaz')
            ->setModel('3373')
            ->setColor('black')
            ->setNumberOfDoors(2)
            ->build();
    }

    public function createSportCar(): Car
    {
        return $this->builder->setBrand('Flanker')
            ->setModel('F')
            ->setColor('yellow')
            ->setNumberOfDoors(2)
            ->build();
    }
}

$carBuilder = new CarBuilder();

// Without director
$car = $carBuilder->setBrand('Zhiguli')
    ->setModel('2107')
    ->setColor('Red')
    ->setNumberOfDoors(4)
    ->build();
$carBuilderDirector = new CarBuilderDirector();
$truck = $carBuilderDirector->createTruck();
$sportcar = $carBuilderDirector->createSportCar();

var_dump($truck);
var_dump($sportcar);