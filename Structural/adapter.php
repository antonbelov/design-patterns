<?php

interface PlayerInterface
{
    public function play(): void;
    public function previous(): void;
    public function next(): void;
}

class WebPlayer implements PlayerInterface
{
    private int $currentSong = 0;
    public function play(): void
    {
        echo 'WebPlayer is playing song number ' . $this->currentSong . PHP_EOL;
    }

    public function previous(): void
    {
        $this->currentSong--;
    }

    public function next(): void
    {
        $this->currentSong++;
    }
}

class OtherPlayer
{
    private int $songNumber = 0;

    public function start(): void
    {
        echo 'Other player is playing song number ' . $this->songNumber . PHP_EOL;
    }

    public function rewind(): void
    {
        $this->songNumber--;
    }

    public function nextSong(): void
    {
        $this->songNumber++;
    }
}

class OtherPlayerAdapter implements PlayerInterface
{
    protected OtherPlayer $otherPlayer;

    public function __construct(OtherPlayer $otherPlayer)
    {
        $this->otherPlayer = $otherPlayer;
    }

    public function play(): void
    {
        $this->otherPlayer->start();
    }

    public function previous(): void
    {
        $this->otherPlayer->rewind();
    }

    public function next(): void
    {
        $this->otherPlayer->nextSong();
    }
}

class PlayerStarter
{
    private PlayerInterface $player;
    public function __construct(PlayerInterface $player)
    {
        $this->player = $player;
    }

    public function pressPlay(): void
    {
        $this->player->play();
    }

    public function pressNext(): void
    {
        $this->player->next();
    }

    public function pressPrevious(): void
    {
        $this->player->previous();
    }
}

// Without starter

$player = new WebPlayer();
$player->play();
$player->next();
$player->play();
$player->previous();
$player->play();

$player = new OtherPlayerAdapter(new OtherPlayer());
$player->play();
$player->next();
$player->play();
$player->previous();
$player->play();

// With starter

echo PHP_EOL . 'With starter now' . PHP_EOL;
$player = new PlayerStarter(new WebPlayer());
$player->pressPlay();
$player->pressNext();
$player->pressPlay();
$player->pressPrevious();
$player->pressPlay();

$player = new PlayerStarter(new OtherPlayerAdapter(new OtherPlayer()));
$player->pressPlay();
$player->pressNext();
$player->pressPlay();
$player->pressPrevious();
$player->pressPlay();