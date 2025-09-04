<?php

interface InternetInterface
{
    public function get(string $url): string;
}

class Downloader implements InternetInterface
{
    private array $config = [
        'useragent' => 'Mozilla/5.0 (Windows NT 6.2; WOW64; rv:17.0) Gecko/20100101 Firefox/17.0'
    ];
    public function get(string $url): string
    {
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_USERAGENT, $this->config['useragent']);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        $data = curl_exec($curl);
        curl_close($curl);
        return $data;
    }
}

class DownloaderProxy implements InternetInterface
{
    private InternetInterface $downloader;
    private array $cache = [];

    public function __construct(InternetInterface $downloader)
    {
        $this->downloader = $downloader;
    }

    public function get(string $url): string
    {
        if (!isset($this->cache[$url])) {
            echo 'Caching...' . PHP_EOL;
            $result = $this->downloader->get($url);
            $this->cache[$url] = $result;
        } else {
            echo 'Retrieving data from proxy...' . PHP_EOL;
        }

        return $this->cache[$url];
    }
}

$originalDownloader = new Downloader();
$result = $originalDownloader->get('https://api.github.com');
var_dump($result);

$proxyDownloader = new DownloaderProxy($originalDownloader);
$result = $proxyDownloader->get('https://api.github.com');
var_dump($result);