# cold-email-subject-lint

A PHP command-line tool and library that lints a [cold email](https://www.onegtmlab.dev/glossary/cold-email) subject line before it is sent:
length (60 characters), ALL CAPS words (4 letters or more), repeated punctuation, spam-trigger phrases, a fake `Re:` or `Fwd:` prefix and unfilled
merge fields such as `{{first_name}}` or `[First Name]`. Offline, no dependencies.
Built by [OneGTMLab](https://www.onegtmlab.dev/glossary/cold-email) (GTM engineering for B2B teams).

```bash
composer require jaizendra-netizen/cold-email-subject-lint
vendor/bin/subject-lint "A FREE audit for {{first_name}}!!"
# FAIL "A FREE audit for {{first_name}}!!"
#      - unfilled merge field
#      - ALL CAPS word: FREE
#      - repeated punctuation
#      - spam-trigger phrase: free
```

Exit code is 0 when every subject passes and 1 when any fails, so it can gate a send script. Why subject lines matter for
replies and deliverability: [cold email glossary entry](https://www.onegtmlab.dev/glossary/cold-email).

## Test

```bash
php tests/run.php
```
