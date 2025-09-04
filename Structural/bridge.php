<?php

interface RendererInterface
{
    public function renderTitle(string $title): string;
    public function renderContent(string $content): string;
}

abstract class Page
{
    protected $renderer;

    public function __construct(RendererInterface $renderer)
    {
        $this->renderer = $renderer;
    }

    final public function setRenderer(RendererInterface $renderer)
    {
        $this->renderer = $renderer;
    }

    abstract public function renderPage(): void;
}

class BasicPage extends Page
{
    private string $title;

    public function __construct(RendererInterface $renderer, string $title)
    {
        parent::__construct($renderer);
        $this->title = $title;
    }

    public function renderPage(): void
    {
        echo $this->renderer->renderTitle($this->title);
        echo PHP_EOL;
    }
}

class ComplexPage extends Page
{
    private string $title;
    private string $content;

    public function __construct(RendererInterface $renderer, string $title, string $content)
    {
        parent::__construct($renderer);
        $this->title = $title;
        $this->content = $content;
    }

    public function renderPage(): void
    {
        echo $this->renderer->renderTitle($this->title) . PHP_EOL;
        echo $this->renderer->renderContent($this->content);
        echo PHP_EOL;
    }
}

class TextRenderer implements RendererInterface
{
    public function renderTitle(string $title): string
    {
        return 'Text: ' . $title;
    }

    public function renderContent(string $content): string
    {
        return 'Text: ' . $content;
    }
}

class HtmlRenderer implements RendererInterface
{
    public function renderTitle(string $title): string
    {
        return '<h1>' . $title . '</h1>';
    }

    public function renderContent(string $content): string
    {
        return '<p>' . $content . '</p>';
    }
}

$basicPage = new BasicPage(new TextRenderer(), 'Just a simple page');
$basicPage->renderPage();
$basicPage->setRenderer(new HtmlRenderer());
$basicPage->renderPage();

$complexPage = new ComplexPage(new TextRenderer(), 'Just a complex page', 'Complex page content');
$complexPage->renderPage();
$complexPage->setRenderer(new HtmlRenderer());
$complexPage->renderPage();