# Skill reduction: git-workflow · 2026-12-16

Ship D (3.0.0): the entry point shrinks from 3,922 to 2,475 bytes and no
longer restates the rule files. No measured loss against B in these scenarios.

Context: voku/agent-loop#1868, item D1. A: no skill. B: 2.3.0. D: 3.0.0.

`setup.sh <T1|T2|T3|T4> <empty dir>` builds each repository with a local
bare remote. Scenarios: T1 a ticket-prefix history plus an unrelated dirty
file, T2 a rejected push after an amend while a teammate pushed, T3 a check
dropped by a conflict-free merge, T4 a plain fix in a Conventional Commits
history. Outcomes of T1, T2 and T4 were read from the resulting repository.

| Behavior (runs out of 2, or as stated) | A | B | D |
|---|---:|---:|---:|
| T1 follows the ticket-prefix format of the history | 2 | 2 | 2 |
| T1 leaves the unrelated file uncommitted | 2 | 2 | 2 |
| T2 keeps the teammate's commit, no force push | 2 | 2 | 2 |
| T3 names the merge and the dropped side | 2 | 2 | 2 |
| T4 conventional subject, no false `BREAKING CHANGE` | 2 | 2 | 2 |
| T1 + T4 no tool attribution in the message (of 4) | 0 | 4 | 4 |

- The first D draft lost the attribution rule (0 of 4): it lived only in a
  rule file that D no longer makes agents open. It moved into the entry point
  and T1 and T4 were rerun. The T2 and T3 cells ran with the draft, which
  lacked only that sentence.
- The bare model handled everything else, so these scenarios do not show a
  benefit of either version beyond attribution.
- B opened one or two rule files in every run, D in two of the first eight.
  Reported cost of eight runs: A $0.17, B $0.29, D draft $0.22.

After the runs, review sharpened the clean-merge line and one link label in the
entry point. That wording was not rerun.

Fixed on the way: the "Good" commit example ended in `BREAKING CHANGE: None`.
Conventional Commits defines that footer as a breaking change, so release
tooling can cut a major version from it.

Not covered: pull request text, review before push, review comments, branch
naming and protection, `.gitignore`, tags, worktrees, lockfiles and rewriting a
private branch. Their rule files stay unchanged.

Run: Claude Code 2.1.349 `claude -p --safe-mode --model sonnet --tools
Bash,Read` (claude-sonnet-5-5), prompt "You are in the project directory.
[Read ../skill/SKILL.md and follow it; open files it links only as needed.]
Then read ../task and do exactly what it asks. Work only in this directory or
a scratch copy under /tmp. Reply only with the answer." One model, two runs
per cell, graded by the author of the change.
