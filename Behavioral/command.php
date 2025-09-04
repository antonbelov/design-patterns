<?php

interface CommandInterface
{
    public function execute(): void;
}

class SimpleCommand implements CommandInterface
{
    private string $payload;
    public function __construct(string $payload)
    {
        $this->payload = $payload;
    }

    public function execute(): void
    {
        echo 'I am simple command! and payload is ' . $this->payload . PHP_EOL;
    }
}

class ComplexCommand implements CommandInterface
{
    private Receiver $receiver;
    private string $importantInstruction;
    private string $normalInstruction;

    public function __construct(Receiver $receiver, string $importantInstruction, string $normalInstruction)
    {
        $this->receiver = $receiver;
        $this->importantInstruction = $importantInstruction;
        $this->normalInstruction = $normalInstruction;
    }

    public function execute(): void
    {
        echo 'Sending instructions to receiver...' . PHP_EOL;
        $this->receiver->doImportantStuff($this->importantInstruction);
        $this->receiver->doNormalStuff($this->normalInstruction);
    }
}

class Receiver
{
    public function doImportantStuff(string $payload): void
    {
        echo 'I\'m doing important stuff! and payload is ' . $payload . PHP_EOL;
    }

    public function doNormalStuff(string $payload): void
    {
        echo 'I\'m doing normal stuff! and payload is ' . $payload . PHP_EOL;
    }
}

class Invoker
{
    private CommandInterface $onStart;
    private CommandInterface $onStop;

    public function setOnStart(CommandInterface $onStart): void
    {
        $this->onStart = $onStart;
    }

    public function setOnStop(CommandInterface $onStop): void
    {
        $this->onStop = $onStop;
    }

    public function doStuff(): void
    {
        if ($this->onStart instanceof CommandInterface) {
            $this->onStart->execute();
        }

        echo 'Doing some stuff...' . PHP_EOL;

        if ($this->onStop instanceof CommandInterface) {
            $this->onStop->execute();
        }
    }
}

$invoker = new Invoker();
$invoker->setOnStart(new SimpleCommand('login'));
$invoker->setOnStop(new ComplexCommand( new Receiver(),'do important stuff', 'do normal stuff'));
$invoker->doStuff();