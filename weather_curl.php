<?php
$url = "https://api.open-meteo.com/v1/forecast?latitude=1.86&longitude=103.09&current=temperature_2m";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
$temp = $data["current"]["temperature_2m"];
$unit = $data["current_units"]["temperature_2m"];

echo "<h1>UTHM Temperature (Fetched via PHP cURL)</h1>";
echo "<p>Current Temperature: <strong>{$temp} {$unit}</strong></p>";