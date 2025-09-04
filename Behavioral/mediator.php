<?php

interface MediatorInterface
{
    public function execute(): void;
}

abstract class BaseComponent
{
    protected MediatorInterface $mediator;

    protected string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function setMediator(MediatorInterface $mediator): BaseComponent
    {
        $this->mediator = $mediator;
        return $this;
    }

    abstract public function handle(): void;
}

interface NotifierInterface
{
    public function notify(string $text): void;
}

class SaveDialog implements MediatorInterface
{
    private UserNotifierInterface $notifier;
    private string $filename;

    public function __construct(UserNotifierInterface $notifier, string $filename)
    {
        $this->notifier = $notifier;
        $this->filename = $filename;
    }

    public function execute(): void
    {
        echo 'Saving file: ' . $this->filename . PHP_EOL;
        $this->notifier->notify('Saving notification from mediator sent');
    }
}

class LoginDialog implements MediatorInterface
{
    private UserNotifierInterface $notifier;
    private string $username;
    private string $password;

    public function __construct(UserNotifierInterface $notifier, string $username, string $password)
    {
        $this->notifier = $notifier;
        $this->username = $username;
        $this->password = $password;
    }
    public function execute(): void
    {
        echo 'Validating username: ' . $this->username . ' and password: ' . $this->password . PHP_EOL;
        echo 'Logging in...' . PHP_EOL;
        $this->notifier->notify('Login notification from mediator sent');
    }
}

class Button extends BaseComponent
{
    public function handle(): void
    {
        echo 'Button: ' . $this->name . PHP_EOL;
        $this->mediator->execute();
    }
}

class ShortKey extends BaseComponent
{
    public function handle(): void
    {
        echo 'Short key: ' . $this->name . PHP_EOL;
        $this->mediator->execute();
    }
}

class Icon extends BaseComponent
{
    public function handle(): void
    {
        echo 'Icon: ' . $this->name . PHP_EOL;
        $this->mediator->execute();
    }
}

class NotificationDialogWindow implements UserNotifierInterface
{
    public function notify(string $text): void
    {
        echo 'Window shows notification: ' . $text . PHP_EOL . PHP_EOL;
    }
}

$filename = 'index.html';
$username = 'admin';
$password = 'password';

$saveButton = new Button('Save button');
$saveButton->setMediator(new SaveDialog(new NotificationDialogWindow(), $filename));
$saveButton->handle();

$saveShortKey = new ShortKey('Save short key');
$saveShortKey->setMediator(new SaveDialog(new NotificationDialogWindow(), $filename));
$saveShortKey->handle();

$saveIcon = new Icon('save.png');
$saveIcon->setMediator(new SaveDialog(new NotificationDialogWindow(), $filename));
$saveIcon->handle();

echo PHP_EOL;

$loginButton = new Button('Login button');
$saveButton->setMediator(new LoginDialog(new NotificationDialogWindow(), $username, $password));
$saveButton->handle();

$saveIcon = new Icon('login.png');
$saveIcon->setMediator(new LoginDialog(new NotificationDialogWindow(), $username, $password));
$saveIcon->handle();