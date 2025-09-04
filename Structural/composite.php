<?php

interface FileSystemElementInterface
{
    public function show(): void;
}

class File implements FileSystemElementInterface
{
    private string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function show(): void
    {
        echo "Filename: " . $this->name . PHP_EOL;
    }
}

class FilesystemDirectory implements FileSystemElementInterface
{
    private string $name;
    private array $elements = [];

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function add(FileSystemElementInterface $element): void
    {
        $this->elements[] = $element;
    }

    public function show(): void
    {
        echo "Directory name: " . $this->name . PHP_EOL;
        foreach ($this->elements as $element) {
            echo $element->show();
        }
    }
}

$file1 = new File("file1.txt");
$file2 = new File("file2.txt");
$file3 = new File("file3.txt");
$file4 = new File("file4.txt");
$innerDirectory = new FileSystemDirectory("inner");
$innerDirectory->add($file1);
$innerDirectory->add($file2);
$innerDirectory->add($file3);
$rootDirectory = new FileSystemDirectory("root");
$rootDirectory->add($file4);
$rootDirectory->add($innerDirectory);
$rootDirectory->show();