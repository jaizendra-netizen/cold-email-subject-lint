<?php
declare(strict_types=1);

namespace OneGTMLab\SubjectLint;

/** Lint a cold email subject line before it is sent. Offline, no dependencies. */
final class SubjectLint
{
    public const MAX_LENGTH = 60;
    private const SPAM_PHRASES = ['free', 'guarantee', 'guaranteed', 'act now', 'limited time', 'click here', 'buy now', 'winner', 'cash', '100%', 'urgent', 'no obligation', 'risk-free'];

    /** @return list<string> problems found; an empty list means the subject passes */
    public static function check(string $subject): array
    {
        $p = [];
        $s = $subject;
        if (trim($s) === '') {
            return ['subject is empty'];
        }
        if ($s !== trim($s)) {
            $p[] = 'leading or trailing space';
        }
        $len = mb_strlen(trim($s));
        if ($len > self::MAX_LENGTH) {
            $p[] = "too long: $len characters (keep it to " . self::MAX_LENGTH . ' so it is not cut on mobile)';
        }
        if (preg_match('/\{\{.*?\}\}|\{[a-z_]+\}|\[[a-z _]*(name|company|first)[a-z _]*\]|%\w+%/i', $s)) {
            $p[] = 'unfilled merge field';
        }
        if (preg_match('/^\s*(re|fwd?)\s*:/i', $s)) {
            $p[] = 'fake reply or forward prefix (Re:, Fwd:)';
        }
        $words = preg_split('/\s+/', trim($s), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $caps = array_filter($words, static fn(string $w): bool => mb_strlen($w) > 3 && $w === mb_strtoupper($w) && preg_match('/\p{L}/u', $w) === 1);
        if (count($caps) > 0) {
            $p[] = 'ALL CAPS word: ' . implode(', ', array_slice(array_values($caps), 0, 3));
        }
        if (substr_count($s, '!') > 1 || preg_match('/[!?]{2,}/', $s)) {
            $p[] = 'repeated punctuation';
        }
        $low = mb_strtolower($s);
        foreach (self::SPAM_PHRASES as $ph) {
            if (preg_match('/(?<![\p{L}])' . preg_quote($ph, '/') . '(?![\p{L}])/u', $low)) {
                $p[] = "spam-trigger phrase: $ph";
            }
        }
        return $p;
    }
}
