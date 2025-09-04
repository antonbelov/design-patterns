<?php

class ComputerFlyweight
{
    private string $description;
    private string $material;
    private string $image;

    public function __construct(string $description, string $material, string $image)
    {
        $this->description = $description;
        $this->material = $material;
        $this->image = $image;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getMaterial(): string
    {
        return $this->material;
    }

    public function getImage(): string
    {
        return $this->image;
    }
}

class Computer
{
    private ComputerFlyweight $flyweight;
    private string $model;
    private string $color;

    public function __construct(ComputerFlyweight $flyweight, string $model, string $color)
    {
        $this->flyweight = $flyweight;
        $this->model = $model;
        $this->color = $color;
    }

    public function getFlyweight(): ComputerFlyweight
    {
        return $this->flyweight;
    }

    public function getModel(): string
    {
        return $this->model;
    }

    public function getColor(): string
    {
        return $this->color;
    }
}

class ComputerFlyweightFactory
{
    private array $flyweights = [];

    public function getFlyweight(string $description, string $material, string $image): ComputerFlyweight
    {
        $key = md5($description . $material . $image);

        if (!isset($this->flyweights[$key])) {
            $this->flyweights[$key] = new ComputerFlyweight($description, $material, $image);
        }

        return $this->flyweights[$key];
    }
}

$factory = new ComputerFlyweightFactory();
$flyweight = $factory->getFlyweight('the best man can get', 'plastic', 'default_computer.jpg');

$computer1 = new Computer($flyweight, 'ASUS 600', 'black');
$computer2 = new Computer($flyweight, 'Thunderobot 110', 'silver');
$computer3 = new Computer($flyweight, 'MSI Gaming 230', 'black');

var_dump($computer1);