<?php

interface HandlerInterface
{
    public function setNext(HandlerInterface $handler): HandlerInterface;
    public function handle(string $request): string | null;
}

abstract class Handler implements HandlerInterface
{
    private $nextHandler;

    public function setNext(HandlerInterface $handler): HandlerInterface
    {
        $this->nextHandler = $handler;
        return $handler;
    }

    public function handle(string $request): string | null
    {
        if ($this->nextHandler) {
            return $this->nextHandler->handle($request);
        }

        return null;
    }
}

class AdminHandler extends Handler
{
    public function handle(string $request): string | null
    {
        if ($request === 'admin') {
            return 'User is admin';
        } else {
            return parent::handle($request);
        }
    }
}

class RegularUserHandler extends Handler
{
    public function handle(string $request): string | null
    {
        if ($request === 'user') {
            return 'User is regular user';
        } else {
            return parent::handle($request);
        }
    }
}

class GuestHandler extends Handler
{
    public function handle(string $request): string | null
    {
        if ($request === 'guest') {
            return 'User is guest';
        } else {
            return parent::handle($request);
        }
    }
}

$admin = new AdminHandler();
$regularUser = new RegularUserHandler();
$guest = new GuestHandler();

$admin->setNext($regularUser)->setNext($guest);


function client(HandlerInterface $handler): void
{
    foreach(['admin', 'user', 'guest', 'vasiliy'] as $user) {
        echo 'Who is ' . $user . '?' . PHP_EOL;
        $result = $handler->handle($user);
        if ($result) {
            echo ' ' . $result . PHP_EOL;
        } else {
            echo ' ' . $user . ' is not our user' . PHP_EOL;
        }
    }
}

client($admin);
client($regularUser);
