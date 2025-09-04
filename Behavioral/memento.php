<?php

interface MementoInterface
{
    public function getState(): string;
}

interface OriginatorInterface
{
    public function save(): MementoInterface;

    public function restore(MementoInterface $memento): void;
}

class RandomizerMemento implements MementoInterface
{
    private string $state;
    private string $name;

    public function __construct(string $state)
    {
        $this->state = $state;
        try {
            $this->name = bin2hex(random_bytes(6));
        } catch (\Random\RandomException $e) {
            $this->name = 'Unnamed';
        }
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getState(): string
    {
        return $this->state;
    }
}

class Randomizer implements OriginatorInterface
{
    private string $state;

    public function __construct(string $state = '')
    {
        $this->state = $state;
        echo 'Original state: ' . $this->state . PHP_EOL;
    }

    public function getState(): string
    {
        return $this->state;
    }

    public function addNewString(): void
    {
        echo 'Adding new random hex string' . PHP_EOL;

        try {
            $this->state = bin2hex(random_bytes(16));
        } catch (\Random\RandomException $e) {
            echo $e->getMessage() . PHP_EOL;
        }

        echo 'Added new random hex string' . PHP_EOL;
    }

    public function save(): MementoInterface
    {
        return new RandomizerMemento($this->state);
    }

    public function restore(MementoInterface $memento): void
    {
        $this->state = $memento->getState();
    }
}

class Caretaker
{
    private array $mementos = [];
    private OriginatorInterface $originator;

    public function __construct(OriginatorInterface $originator)
    {
        $this->originator = $originator;
    }

    public function backup(): void
    {
        echo 'Backing up...' . PHP_EOL . PHP_EOL;
        $this->mementos[] = $this->originator->save();
    }

    public function undo(): void
    {
        if (empty($this->mementos)) {
            return;
        }

        $memento = array_pop($this->mementos);

        echo 'Restoring state to snapshot ' . $memento->getName() . PHP_EOL;

        try {
            $this->originator->restore($memento);
            echo 'State restored to: ' . $this->originator->getState() . PHP_EOL;
        } catch (Exception $e) {
            echo $e->getMessage() . PHP_EOL;
        }
    }
}

$randomizer = new Randomizer();
$caretaker = new Caretaker($randomizer);

$randomizer->addNewString();
$caretaker->backup();

$randomizer->addNewString();
$caretaker->backup();

$randomizer->addNewString();
$caretaker->backup();

echo 'Undoing...' . PHP_EOL;
$caretaker->undo();
$caretaker->undo();