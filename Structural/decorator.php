<?php

interface UserNotifierInterface
{
    public function notify(): void;
}

abstract class NotifierDecorator
{
    protected UserNotifierInterface $notifier;

    public function __construct(UserNotifierInterface $notifier)
    {
        $this->notifier = $notifier;
    }
}

class Product implements UserNotifierInterface
{
    public function notify(): void
    {
        echo "Notifying user by email..." . PHP_EOL;
    }
}

class TelegramNotifier extends NotifierDecorator implements UserNotifierInterface
{
    public function notify(): void
    {
        $this->notifier->notify();
        echo "Notifying user by telegram..." . PHP_EOL;
    }
}

class SlackNotifier extends NotifierDecorator implements UserNotifierInterface
{
    public function notify(): void
    {
        $this->notifier->notify();
        echo "Notifying user by slack..." . PHP_EOL;
    }
}

$product = new Product();
$product->notify();

echo PHP_EOL;

$product = new TelegramNotifier($product);
$product->notify();

echo PHP_EOL;

$product = new SlackNotifier($product);
$product->notify();