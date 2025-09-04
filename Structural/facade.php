<?php

class ApiDataFetcher
{
    public function get(string $url): string
    {
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        $data = curl_exec($curl);
        curl_close($curl);
        return $data;
    }

    public function post(string $url, array $postData): string
    {
        $postData = http_build_query($postData);
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $postData);
        $data = curl_exec($curl);
        curl_close($curl);
        return $data;
    }
}

$apiDataFetcher = new ApiDataFetcher();
$data = $apiDataFetcher->get("https://libretranslate.com/languages");
echo $data;

echo PHP_EOL;

// expected {"error":"Visit https://portal.libretranslate.com to get an API key"}
$data = $apiDataFetcher->post("https://libretranslate.com/translate", ['q' => 'собака', 'source' => 'ru', 'target' => 'es']);
echo $data;
