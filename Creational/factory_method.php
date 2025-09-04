<?php

interface BurgerInterface
{
    public function prepare(): void;
}

abstract class BurgerFactory
{
    public function orderBurger(): BurgerInterface
    {
        $burger = $this->createBurger();
        $burger->prepare();
        return $burger;
    }

    abstract public function createBurger(): BurgerInterface;
}

class BeefBurger implements BurgerInterface
{
    public function prepare(): void
    {
        // some code here
    }
}

class VeggieBurger implements BurgerInterface
{
    public function prepare(): void
    {
        // some code here
    }
}

class BeefBurgerFactory extends BurgerFactory
{
    public function createBurger(): BurgerInterface
    {
        return new BeefBurger();
    }
}

class VeggieBurgerFactory extends BurgerFactory
{
    public function createBurger(): BurgerInterface
    {
        return new VeggieBurger();
    }
}

$beefRestaurant = new BeefBurgerFactory();
$burger = $beefRestaurant->orderBurger();

var_dump($burger);

$veggieRestaurant = new VeggieBurgerFactory();
$burger = $veggieRestaurant->orderBurger();

var_dump($burger);