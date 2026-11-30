
<?php
header('Content-Type: application/json; charset=utf-8');

$countries = [
    'US' => 'United States',
    'IN' => 'India',
    'GB' => 'United Kingdom',
    'CA' => 'Canada',
    'AU' => 'Australia',
    'JP' => 'Japan',
    'DE' => 'Germany',
    'FR' => 'France',
    'BR' => 'Brazil',
    'KR' => 'South Korea'
];

$cacheFile = __DIR__ . '/../cache/trends.json';
$cacheTime = 600; // 10 minutes

if (file_exists($cacheFile) &&
    time() - filemtime($cacheFile) < $cacheTime) {
    readfile($cacheFile);
    exit;
}

$allTrends = [];

foreach ($countries as $code => $country) {
    $url = "https://trends.google.com/trending/rss?geo=" . $code;

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 12,
        CURLOPT_USERAGENT => 'Mozilla/5.0 TrendsDashboard/1.0'
    ]);

    $xmlData = curl_exec($ch);
    curl_close($ch);

    if (!$xmlData) continue;

    libxml_use_internal_errors(true);
    $xml = simplexml_load_string($xmlData);

    if (!$xml || !isset($xml->channel->item)) continue;

    foreach ($xml->channel->item as $item) {
        $allTrends[] = [
            'title' => (string)$item->title,
            'country' => $country,
            'country_code' => $code,
            'published' => (string)$item->pubDate,
            'traffic' => (string)$item
                ->children('ht', true)->approx_traffic,
            'link' => (string)$item->link
        ];
    }
}

$result = [
    'updated_at' => date('c'),
    'total' => count($allTrends),
    'trends' => $allTrends
];

if (!is_dir(dirname($cacheFile))) {
    mkdir(dirname($cacheFile), 0755, true);
}

file_put_contents(
    $cacheFile,
    json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
);

echo json_encode($result, JSON_UNESCAPED_UNICODE);
