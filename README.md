# Banglish Detector

An offline PHP 8.2+ heuristic for routing short messages written in Bengali script, romanized Bangla or English. It uses a small built-in vocabulary. No model, API key, database or runtime dependency is needed.

## Registry installation

After publication, run the following in your application directory.

```sh
composer require mfmukut/banglish-detector
```

## Install and run

In this folder, use Composer 2 to generate the autoloader and run the included programs.

```sh
composer install
composer test
composer demo
```

The [demo](examples/demo.php) prints four lines labeled `bn`, `banglish`, `en` and `unknown`.

To install into a neighboring PHP project, run these commands from that project's root. Change the path if the folders are elsewhere.

```sh
composer config repositories.banglish path ../banglish-detector
composer require "mfmukut/banglish-detector:*@dev"
```

## Example

```php
require 'vendor/autoload.php';

use OpenTools\Banglish\Detector;

$detector = new Detector(['jaitesi']);
echo $detector->detect('ami jaitesi'); // banglish
echo $detector->detect('আজ দেখা হবে'); // bn
echo $detector->detect('How much?'); // en
echo $detector->detect('OK'); // unknown
print_r($detector->analyze('dam koto?'));
```

## How decisions work

The detector skips common URL and email patterns. A Bengali-script letter takes precedence over Latin words. Bengali digits alone do not count. Otherwise, distinct lowercase ASCII words are matched against two lists.

- Two or more romanized Bangla hits win when tied with or ahead of English hits.
- Two or more English hits win when ahead of romanized Bangla hits.
- All remaining messages return `unknown`. Keep the existing language preference or ask the reader to choose.

The analysis array contains `label`, `bengaliLetters`, `banglishHits` and `englishHits`. Counts are evidence, not probabilities. Extra vocabulary entries must be single ASCII words. Invalid vocabulary and invalid UTF-8 raise InvalidArgumentException.

## Limits and privacy

Spellings, names, loanwords, mixed-language sentences and languages sharing the Bengali script can lead to mistakes. The examples are synthetic regression cases. Accuracy on real conversations has not been measured. The detector does not log or transmit text. URL filtering is not a redaction tool.

## License

MIT
