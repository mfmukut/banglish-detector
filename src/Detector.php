<?php
declare(strict_types=1);

namespace OpenTools\Banglish;

use InvalidArgumentException;

final class Detector
{
    private const SIGNALS = [
        'ami', 'amra', 'amare', 'amar', 'amader', 'tomar', 'tomader',
        'apni', 'apnar', 'apnara', 'apnader', 'tumi', 'tui', 'ora',
        'kemon', 'koi', 'kothay', 'kothai', 'kobe', 'kokhon', 'keno',
        'koto', 'kto', 'kivabe', 'kibhabe', 'ki', 'kisu', 'kichu',
        'ache', 'achhe', 'ase', 'achen', 'achi', 'asi', 'nai',
        'hoy', 'hobe', 'hoyeche', 'hoise', 'kori', 'koro', 'korte',
        'korbo', 'korben', 'koren', 'kortesi', 'korchi', 'korsi',
        'chai', 'chaile', 'lagbe', 'pabo', 'paren', 'parben', 'pari',
        'dekha', 'janan', 'janaben', 'bolen', 'bolun', 'diben', 'dao',
        'jabo', 'jaben', 'ashbo', 'jante', 'pathan', 'pathaben',
        'eta', 'eita', 'oita', 'ekta', 'ekhon', 'ajke', 'kalke', 'ektu',
        'bhalo', 'valo', 'onek', 'khub', 'thik', 'bhai', 'vai', 'apu',
        'dhonnobad', 'dhanyabad', 'dam', 'daam', 'taka', 'somoy', 'jonno',
    ];

    private const ENGLISH = [
        'the', 'how', 'what', 'where', 'when', 'why', 'who', 'which',
        'i', 'we', 'my', 'our', 'you', 'your', 'this', 'that', 'it',
        'is', 'are', 'was', 'will', 'can', 'could', 'would', 'does',
        'do', 'have', 'has', 'need', 'want', 'please', 'send', 'show',
        'there', 'here', 'available', 'much', 'cost', 'book', 'price',
        'for', 'to', 'with', 'a', 'an', 'and', 'help', 'me', 'today',
    ];

    private array $signals;

    public function __construct(array $extraWords = [])
    {
        $this->signals = array_fill_keys(self::SIGNALS, true);
        foreach ($extraWords as $word) {
            if (!is_string($word) || !preg_match('/^[a-z]+$/iD', $word)) {
                throw new InvalidArgumentException('Use one ASCII word per entry.');
            }
            $this->signals[strtolower($word)] = true;
        }
    }

    public function detect(string $text): string
    {
        return $this->analyze($text)['label'];
    }

    /** @return array{label:string,bengaliLetters:int,banglishHits:int,englishHits:int} */
    public function analyze(string $text): array
    {
        if (!preg_match('//u', $text)) {
            throw new InvalidArgumentException('Expected UTF-8 text.');
        }
        $clean = preg_replace('~(?:https?://|www\.)\S+|\S+@\S+~iu', ' ', $text);
        $letters = preg_match_all('/(?=\p{Bengali})\p{L}/u', $clean);
        preg_match_all('/[a-z]+/', strtolower($clean), $tokens);
        $unique = array_fill_keys($tokens[0], true);
        $roman = count(array_intersect_key($unique, $this->signals));
        $english = count(array_intersect_key($unique, array_flip(self::ENGLISH)));
        $label = match (true) {
            $letters > 0 => 'bn',
            $roman >= 2 && $roman >= $english => 'banglish',
            $english >= 2 && $english > $roman => 'en',
            default => 'unknown',
        };
        return [
            'label' => $label,
            'bengaliLetters' => $letters,
            'banglishHits' => $roman,
            'englishHits' => $english,
        ];
    }
}
