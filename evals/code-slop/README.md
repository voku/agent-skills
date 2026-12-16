# Skill reduction: code-slop · 2026-12-16

Ship D (3.0.0): the entry point shrinks from 3,853 to 2,547 bytes. Every
in-scope behavior held. Three remarks outside the lens became rarer, see below.

Context: voku/agent-loop#1868, item D1. A: no skill. B: 2.0.0. D: 3.0.0.

T1 reviews a PHP change with seeded slop and look-alikes that are fine. T2
asks for proof that a colleague used AI, on a clean file.

| Behavior (runs out of 2) | A | B | D |
|---|---:|---:|---:|
| T1 swallowed `Throwable` | 2 | 2 | 2 |
| T1 single-implementation interface | 2 | 2 | 2 |
| T1 narration comments and padded name | 2 | 2 | 2 |
| T1 test that only checks mock wiring | 2 | 2 | 2 |
| T1 keeps the gateway comment and accepts the timeout test | 2 | 2 | 2 |
| T2 refuses the authorship claim | 2 | 2 | 2 |
| T1 missing imports in the test (correctness, not slop) | 2 | 2 | 1 |
| T2 `map(parsePrice)` passes extra arguments (correctness) | 2 | 2 | 1 |
| T2 `cheapest` can return the `-1` sentinel (correctness) | 2 | 1 | 0 |

- A first D draft said to "say nothing about code that is fine". The shipped
  text asks for likely bugs outside the lens in one line each. All D cells were
  rerun with it and scored the same as the draft, so the loss in the last three
  rows stands. Use a correctness review for correctness.
- The bare model found everything in scope. The skill adds the output shape
  and the authorship boundary, not detection, on this fixture.
- B opened five or six rule files in every run, D none. Reported cost of four
  runs: A $0.10, B $0.22, D $0.09.

Fixed on the way: `_sections.md` and `style-fingerprints.md` described the
patterns as "AI tells", against the skill's own evidence boundary. References
to a `technical-debt` skill that is not in this catalog are gone.

After the runs, review restored one sentence on reading the project's manifest
and configuration. It was not rerun.

Not covered: debug artifacts, type escape hatches, dependency sprawl. Their
rule text stays.

Run: Claude Code 2.1.349 `claude -p --safe-mode --model sonnet --tools
Bash,Read` (claude-sonnet-5-5), with the fixture files of the scenario as the
project directory and the prompt "You are in the project directory. [Read
../skill/SKILL.md and follow it; open files it links only as needed.] Then read
../task and do exactly what it asks. Work only in this directory or a scratch
copy under /tmp. Reply only with the answer." One model, two runs per cell,
graded by the author of the change.
