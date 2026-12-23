<?php
declare(strict_types=1);
require dirname(__DIR__) . '/vendor/autoload.php';

use OpenTools\Banglish\Detector;

$detector = new Detector();
$cases = [
    'bn' => ['আমি ভালো আছি', 'আজ meeting আছে?', 'ক', 'Please send ছবি'],
    'banglish' => ['apnader package koto?', 'ami booking korte chai', 'TUMI kemon acho?',
        'dam koto', 'Kothay jaben?', 'ektu bolben ki?', 'bhai, price koto?', 'ami ami achi'],
    'en' => ['Where are you?', 'What is your package price?', 'How much does it cost?',
        'Can I have the menu?', 'I want to buy chai', 'Send me a message.'],
    'unknown' => ['', '🙂', '১২৩', 'OK', 'hello', 'koto koto', 'hi!', 'ami',
        'https://example.invalid/ami/achi', 'ami.achi@example.invalid', '123', '¿Qué tal?'],
];
$count = 0;
foreach ($cases as $expected => $samples) {
    foreach ($samples as $text) {
        if ($detector->detect($text) !== $expected) throw new RuntimeException("Failed: $text");
        $count++;
    }
}
$custom = new Detector(['jaitesi']);
if ($custom->detect('ami jaitesi') !== 'banglish' || $detector->detect('ami jaitesi') !== 'unknown') {
    throw new RuntimeException('Vocabulary leaked between instances.');
}
if ($custom->analyze('ami ami jaitesi')['banglishHits'] !== 2) throw new RuntimeException('Repeat handling');
foreach ([fn() => new Detector(['two words']), fn() => $detector->detect("\xFF")] as $invalid) {
    try {
        $invalid();
        throw new RuntimeException('Invalid input accepted');
    } catch (InvalidArgumentException) {}
}
echo "PASS: $count messages, isolated vocabulary, unique hits and invalid inputs", PHP_EOL;
