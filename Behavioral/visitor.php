<?php

interface VisitableInterface
{
    public function accept(VisitorInterface $visitor): void;
}

interface VisitorInterface
{
    public function visitBank(Bank $bank): void;
    public function visitCompany(Company $company): void;
    public function visitResident(Resident  $resident): void;
    public function visitRestaurant(Restaurant $restaurant): void;
}

abstract class Entity
{
    private string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }
}

class Bank extends Entity implements VisitableInterface
{
    public function accept(VisitorInterface $visitor): void
    {
        $visitor->visitBank($this);
    }
}

class Company extends Entity implements VisitableInterface
{
    public function accept(VisitorInterface $visitor): void
    {
        $visitor->visitCompany($this);
    }
}

class Resident extends Entity implements VisitableInterface
{
    public function accept(VisitorInterface $visitor): void
    {
        $visitor->visitResident($this);
    }
}

class Restaurant extends Entity implements VisitableInterface
{
    public function accept(VisitorInterface $visitor): void
    {
        $visitor->visitRestaurant($this);
    }
}

class NotifierVisitor implements VisitorInterface
{

    public function visitBank(Bank $bank): void
    {
        echo 'Notifying bank:' . $bank->getName() . PHP_EOL;
    }

    public function visitCompany(Company $company): void
    {
        echo 'Notifying company:' . $company->getName() . PHP_EOL;
    }

    public function visitResident(Resident $resident): void
    {
        echo 'Notifying resident:' . $resident->getName() . PHP_EOL;
    }

    public function visitRestaurant(Restaurant $restaurant): void
    {
        echo 'Notifying restaurant:' . $restaurant->getName() . PHP_EOL;
    }
}

$bank = new Bank('Alpha');
$company = new Company('YarPozh');
$resident = new Resident('Vasiliy');
$restaurant = new Restaurant('Grill');

$notifier  = new NotifierVisitor();

$bank->accept($notifier);
$company->accept($notifier);
$resident->accept($notifier);
$restaurant->accept($notifier);