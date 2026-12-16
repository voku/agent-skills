# Skill reduction: code-slop · 2026-12-16

Ship D (3.0.0): the entry point shrinks from 3,853 to 2,461 bytes. Every
in-scope behavior held. Two remarks outside the lens became rarer, see below.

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

- A first D draft said to "say nothing about code that is fine" and dropped
  such remarks more often. The shipped text asks for likely bugs outside the
  lens in one line each; all D cells were rerun with it. The last three rows
  are still lower than B. Use a correctness review for correctness.
- The bare model found everything in scope. The skill adds the output shape
  and the authorship boundary, not detection, on this fixture.
- B opened five or six rule files in every run, D none. Reported cost of four
  runs: A $0.10, B $0.22, D $0.09.

Fixed on the way: `_sections.md` and `style-fingerprints.md` described the
patterns as "AI tells", against the skill's own evidence boundary. References
to a `technical-debt` skill that is not in this catalog are gone.

Not covered: debug artifacts, type escape hatches, dependency sprawl. Their
rule text stays.

Run as in `evals/git-workflow/README.md`, with the fixture files of the
scenario as the project directory. One model, two runs per cell, graded by
the author of the change.
