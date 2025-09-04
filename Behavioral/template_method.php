<?php

abstract class House
{
    public function buildHouse(): void
    {
        $this->buildFoundation();
        $this->buildWalls();
        $this->buildRoof();
        $this->installDoors();
    }

    protected function buildFoundation(): void
    {
        echo 'Building default foundation...' . PHP_EOL;
    }

    protected function installDoors(): void
    {
        echo 'Installing default doors...' . PHP_EOL;
    }

    abstract protected function buildWalls(): void;
    abstract protected function buildRoof(): void;
}

class StoneHouse extends House
{
    protected function buildWalls(): void
    {
        echo 'Building stone walls...' . PHP_EOL;
    }

    protected function buildRoof(): void
    {
        echo 'Building stone roof...' . PHP_EOL;
    }
}

class WoodenHouse extends House
{
    protected function buildWalls(): void
    {
        echo 'Building wooden walls...' . PHP_EOL;
    }

    protected function buildRoof(): void
    {
        echo 'Building wooden roof...' . PHP_EOL;
    }
}

$woodenHouseBuilder = new WoodenHouse();
$woodenHouseBuilder->buildHouse();

$stoneHouseBuilder = new StoneHouse();
$stoneHouseBuilder->buildHouse();