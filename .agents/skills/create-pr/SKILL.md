---
name: create-pr
description: Create, open, or submit a pull request in this repo. Use for every PR creation here, even routine ones — gh silently skips the repo's PR template and assignee rule; this skill encodes the CLI mechanics and post-create verification.
---

Norms live in `AGENTS.md` and `.github/PULL_REQUEST_TEMPLATE.md` — read them now; this skill adds mechanics only.

1. Compose `--body` from `.github/PULL_REQUEST_TEMPLATE.md`, following its inline instructions — `gh` never applies the template itself.
2. Tighten the draft body by 25–30% before creating the PR. Cut redundancy and weak phrasing, but keep every substantive point, transition, and rhythmic beat.
3. Media: upload local images or videos with `--attach '<file>#<alt text>'` (repeatable) and reference each from the body as `![alt](./<file>)` — `gh` rewrites the reference to the uploaded URL. Keep capture files outside the repo. Never describe a capture or a check you did not make: write "N/A" or say it was skipped.
4. Base on the default branch unless told otherwise.
5. Whoever opens the PR assigns themselves: `--assignee @me`.
6. Verify with `gh pr view`: every template section present, assignee set, issue links resolve, no local media path left in the body. Report what you verified.
