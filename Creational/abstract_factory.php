<?php

interface GpuInterface
{
    public function assemble(): void;
}

interface MonitorInterface
{
    public function assemble(): void;
}

abstract class Company
{
    abstract public function createGpu(): GpuInterface;
    abstract public function createMonitor(): MonitorInterface;
}

class AsusGpu implements GpuInterface
{
    public function assemble(): void
    {
        // do some stuff
    }
}

class MsiGpu implements GpuInterface
{
    public function assemble(): void
    {
        // do some stuff
    }
}

class AsusMonitor implements MonitorInterface
{
    public function assemble(): void
    {
        // do some stuff
    }
}

class MsiMonitor implements MonitorInterface
{
    public function assemble(): void
    {
        // do some stuff
    }
}

class AsusFactory extends Company
{
    public function createGpu(): GpuInterface
    {
        return new AsusGpu();
    }

    public function createMonitor(): MonitorInterface
    {
        return new AsusMonitor();
    }
}

class MsiFactory extends Company
{
    public function createGpu(): GpuInterface
    {
        return new MsiGpu();
    }

    public function createMonitor(): MonitorInterface
    {
        return new MsiMonitor();
    }
}

$asusFactory = new AsusFactory();
$asusGpu = $asusFactory->createGpu();
$asusMonitor = $asusFactory->createMonitor();

var_dump($asusGpu);
var_dump($asusMonitor);

$msiFactory = new MsiFactory();
$msiGpu = $msiFactory->createGpu();
$msiMonitor = $msiFactory->createMonitor();

var_dump($msiGpu);
var_dump($msiMonitor);