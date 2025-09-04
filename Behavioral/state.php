<?php

abstract class State
{
    protected $context;

    public function setContext($context)
    {
        $this->context = $context;
    }

    abstract public function handle(): void;
}

class BlogpostEditor
{
    private $state;

    public function __construct(State $state)
    {
        $this->state = $state;
        $this->state->setContext($this);
    }

    public function transitTo(State $state): void
    {
        $this->state = $state;
        $this->state->setContext($this);
    }

    public function pressNextButton(): void
    {
        $this->state->handle();
    }
}

class NewPostState extends State
{
    public function handle(): void
    {
        echo 'Changing state to draft' . PHP_EOL;
        $this->context->transitTo(new DraftPostState());
    }
}

class DraftPostState extends State
{
    public function handle(): void
    {
        echo 'Changing state to published' . PHP_EOL;
        $this->context->transitTo(new PublishedPostState());
    }
}

class PublishedPostState extends State
{
    public function handle(): void
    {
        echo 'Post has been published' . PHP_EOL;
    }
}

$blogpost = new BlogpostEditor(new NewPostState());
$blogpost->pressNextButton();
$blogpost->pressNextButton();
$blogpost->pressNextButton();