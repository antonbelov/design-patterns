<?php

class CDCollection implements \IteratorAggregate
{
    private $items = [];

    public function addItem(string $cdTitle)
    {
        $this->items[] = $cdTitle;
    }

    public function getItems()
    {
        return $this->items;
    }

    public function getIterator(): Traversable
    {
        return new BasicIterator($this);
    }
}

class BasicIterator implements \Iterator
{
    private $collection;
    private $position = 0;

    public function __construct(CDCollection $collection)
    {
        $this->collection = $collection;
    }

    public function current(): mixed
    {
        return $this->collection->getItems()[$this->position];
    }

    public function next(): void
    {
        $this->position++;
    }

    public function key(): mixed
    {
        return $this->position;
    }

    public function valid(): bool
    {
        return isset($this->collection->getItems()[$this->position]);
    }

    public function rewind(): void
    {
        $this->position = 0;
    }
}

$cdCollection = new CDCollection();
$cdCollection->addItem('Back To Black');
$cdCollection->addItem('Ride The Lightning');
$cdCollection->addItem('Roots Bloody Roots');

foreach ($cdCollection->getIterator() as $item) {
    echo $item . PHP_EOL;
}