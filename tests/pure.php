<?php
/**
 * Tests de la logique sans dépendance à Laravel.
 * Lancer :  php tests/pure.php
 */
require __DIR__ . '/../app/Support/Plans.php';
require __DIR__ . '/../app/Support/TextChunker.php';
require __DIR__ . '/../app/Support/SpeechText.php';

use App\Support\Plans;
use App\Support\SpeechText;
use App\Support\TextChunker;

$fail = 0;
function check(string $name, $actual, $expected): void
{
    global $fail;
    if ($actual === $expected) {
        echo "ok   $name\n";
    } else {
        $fail++;
        echo "FAIL $name\n  attendu : " . var_export($expected, true) . "\n  obtenu  : " . var_export($actual, true) . "\n";
    }
}

// --- Plans
check('0 s = 0 min', Plans::minutesFromSeconds(0), 0);
check('1 s = 1 min', Plans::minutesFromSeconds(1), 1);
check('60 s = 1 min', Plans::minutesFromSeconds(60), 1);
check('60,1 s = 2 min', Plans::minutesFromSeconds(60.1), 2);
check('45 min exactes', Plans::minutesFromSeconds(2700), 45);
check('voix 0 car.', Plans::voiceMinutesFromChars(0), 0);
check('voix 1 car. = 1 min', Plans::voiceMinutesFromChars(1), 1);
check('voix 1000 car. = 1 min', Plans::voiceMinutesFromChars(1000), 1);
check('voix 1001 car. = 2 min', Plans::voiceMinutesFromChars(1001), 2);
check('max car. pour 30 min', Plans::maxCharsForBalance(30), 30000);
check('solde négatif', Plans::maxCharsForBalance(-5), 0);
check('assez de crédits', Plans::hasEnough(10, 10), true);
check('pas assez', Plans::hasEnough(9, 10), false);
check('besoin négatif refusé', Plans::hasEnough(10, -1), false);
check('formule complet', Plans::get('complet')['price'], 4000);
try {
    Plans::get('inconnue');
    check('formule inconnue lève une exception', false, true);
} catch (InvalidArgumentException $e) {
    check('formule inconnue lève une exception', true, true);
}
// Le solde max de voix ne dépasse jamais le solde acheté (cohérence avec le job)
$bal = 7; $max = Plans::maxCharsForBalance($bal);
check('minutes pour max car. <= solde', Plans::voiceMinutesFromChars($max) <= $bal, true);

// --- TextChunker
check('texte vide', TextChunker::chunk('   '), []);
check('texte court', TextChunker::chunk('Bonjour. Ça va ?'), ['Bonjour. Ça va ?']);
$long = str_repeat('Voici une phrase assez longue pour le test. ', 300);
$chunks = TextChunker::chunk($long, 4000);
$max = max(array_map('strlen', $chunks));
check('morceaux <= 4000 octets', $max <= 4000, true);
check('plusieurs morceaux', count($chunks) > 1, true);
check('aucun texte perdu', preg_replace('/\s+/', '', implode('', $chunks)), preg_replace('/\s+/', '', $long));
$accents = str_repeat('é', 5000);                       // 10 000 octets, un seul « mot »
$ch = TextChunker::chunk($accents, 4000);
check('mot géant coupé en UTF-8 valide', array_reduce($ch, fn($c, $x) => $c && mb_check_encoding($x, 'UTF-8') && strlen($x) <= 4000, true), true);
check('mot géant : rien de perdu', implode('', $ch), $accents);
$sansPonctuation = str_repeat('mot ', 3000);
$ch = TextChunker::chunk($sansPonctuation, 4000);
check('sans ponctuation <= 4000', max(array_map('strlen', $ch)) <= 4000, true);

// --- SpeechText
check('titre + paragraphe', SpeechText::fromMarkdown("## Résumé\nCe cours parle de X."), 'Résumé. Ce cours parle de X.');
check('puces', SpeechText::fromMarkdown("- point un\n- point deux."), 'point un. point deux.');
check('liste numérotée', SpeechText::fromMarkdown("1. Premier\n2) Second"), 'Premier. Second.');
check('gras et code', SpeechText::fromMarkdown('Un **mot** et `code`'), 'Un mot et code.');
check('lien', SpeechText::fromMarkdown('Voir [le cours](https://exemple.com) demain'), 'Voir le cours demain.');
check('bloc de code retiré', SpeechText::fromMarkdown("Avant\n```\nx=1\n```\nAprès"), 'Avant. Après.');

echo $fail === 0 ? "\nTous les tests passent.\n" : "\n$fail test(s) en échec.\n";
exit($fail === 0 ? 0 : 1);
