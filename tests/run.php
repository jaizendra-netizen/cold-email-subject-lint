<?php
declare(strict_types=1);
require __DIR__ . '/../src/SubjectLint.php';

use OneGTMLab\SubjectLint\SubjectLint;

$fail = 0;
function check(string $name, bool $ok): void { global $fail; echo ($ok ? 'ok   ' : 'FAIL ') . $name . "\n"; if (!$ok) { $fail++; } }
check('clean subject passes', SubjectLint::check('quick question about your outbound') === []);
check('empty subject', SubjectLint::check('  ') === ['subject is empty']);
check('too long', (bool) preg_grep('/too long/', SubjectLint::check(str_repeat('a ', 40))));
check('merge field {{x}}', in_array('unfilled merge field', SubjectLint::check('Hi {{first_name}}, idea'), true));
check('merge field [First Name]', in_array('unfilled merge field', SubjectLint::check('For [First Name]'), true));
check('fake reply', (bool) preg_grep('/fake reply/', SubjectLint::check('Re: our call')));
check('all caps word', (bool) preg_grep('/ALL CAPS/', SubjectLint::check('Your REPORT is ready')));
check('short acronyms are not shouted', SubjectLint::check('CRM fit') === []);
check('repeated punctuation', in_array('repeated punctuation', SubjectLint::check('Really?? yes'), true));
check('spam phrase', (bool) preg_grep('/spam-trigger phrase: free/', SubjectLint::check('A free audit for you')));
check('spam phrase needs a whole word', SubjectLint::check('freelance help') === []);
check('trailing space', in_array('leading or trailing space', SubjectLint::check('hello there '), true));
exit($fail);
