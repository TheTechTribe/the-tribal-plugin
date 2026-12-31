# Commands
- Install: `composer install` (the plugin fatals without `vendor/`)
- Test: `cd tests && vendor/bin/phpunit` (one: `--filter <name>`; setup: `tests/README.md`)
- Build: `./release.sh`. Never answer `y` to its SVN question: it starts a live release.

# Code
- Slug and text domain: `the-tech-tribe`
- Support the PHP and WordPress minimums in `README.txt`.
- Live sites store `ttt_*` options and the `ttt_user_cron_hook` event: never rename without a migration.

# Git
- No keys, customer details or unfixed security problems in commits or PRs.
- Ask before every commit and push.
- Branch: `fix/TTT-123-short-goal`. Task ID in commits and PR titles.
- PRs: follow `.agents/skills/create-pr/SKILL.md`.
