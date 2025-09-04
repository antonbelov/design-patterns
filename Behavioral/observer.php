<?php

class GroceryStore implements \SplSubject
{
    private array $groceries = [];
    private string $newItem;
    private \SplObjectStorage $observers;

    public function __construct()
    {
        $this->observers = new \SplObjectStorage();
    }

    public function getNewItem(): string
    {
        return $this->newItem;
    }

    public function addGrocery(string $groceryName): void
    {
        $this->groceries[] = $groceryName;
        $this->newItem = $groceryName;
        $this->notify();
    }

    public function attach(SplObserver $observer): void
    {
        $this->observers->attach($observer);
    }

    public function detach(SplObserver $observer): void
    {
        $this->observers->detach($observer);
    }

    public function notify(): void
    {
        foreach ($this->observers as $observer) {
            $observer->update($this);
        }
    }
}

class EmailNotificationObserver implements \SplObserver
{

    public function update(SplSubject $subject): void
    {
        echo 'Sending email about new product: ' . $subject->getNewItem() . PHP_EOL;;
    }
}

class PushNotificationObserver implements \SplObserver
{

    public function update(SplSubject $subject): void
    {
        echo 'Sending push notification about new product: ' . $subject->getNewItem() . PHP_EOL;;
    }
}

$groceryStore = new GroceryStore();
$emailNotificationObserver = new EmailNotificationObserver();
$pushNotificationObserver = new PushNotificationObserver();
$groceryStore->attach($emailNotificationObserver);
$groceryStore->attach($pushNotificationObserver);

$groceryStore->addGrocery('rice');

$groceryStore->detach($emailNotificationObserver);

$groceryStore->addGrocery('sparkling water');