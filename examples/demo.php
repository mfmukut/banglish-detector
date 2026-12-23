<?php
require dirname(__DIR__) . '/vendor/autoload.php';

use OpenTools\Banglish\Detector;

$detector = new Detector();
foreach (['কখন আসবেন?', 'Apni kobe ashben?', 'When will you arrive?', 'OK'] as $text) {
    echo $detector->detect($text), '  ', $text, PHP_EOL;
}
