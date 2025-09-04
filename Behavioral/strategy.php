<?php

interface PaymentStrategyInterface
{
    public function pay(int $amount): string;
}

class PaypalPayment implements PaymentStrategyInterface
{
    public function pay(int $amount): string
    {
        echo 'Doing some paypal specific operations' . PHP_EOL;
        return $amount . ' payed by Paypal';
    }
}

class CreditCardPayment implements PaymentStrategyInterface
{
    public function pay(int $amount): string
    {
        echo 'Doing some credit card specific operations' . PHP_EOL;
        return $amount . ' payed by credit card';
    }
}

class StripePayment implements PaymentStrategyInterface
{
    public function pay(int $amount): string
    {
        echo 'Doing some stripe specific operations' . PHP_EOL;
        return $amount . ' payed by stripe';
    }
}

class Payer
{
    private $strategy;

    public function __construct(PaymentStrategyInterface $strategy)
    {
        $this->strategy = $strategy;
    }

    public function setStrategy(PaymentStrategyInterface $strategy): void
    {
        $this->strategy = $strategy;
    }

    public function processPayment(int $amount): void
    {
        $result = $this->strategy->pay($amount);
        echo $result . PHP_EOL;
    }
}

$amount = 1000;
$payer = new Payer(new CreditCardPayment());
$payer->processPayment($amount);
echo PHP_EOL;
$payer->setStrategy(new PaypalPayment());
$payer->processPayment($amount * 0.01);
echo PHP_EOL;
$payer->setStrategy(new StripePayment());
$payer->processPayment($amount * 0.5);