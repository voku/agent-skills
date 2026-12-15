# Testing context pilot · 2026-12-15

Ship D. Both B and D ran and reported the failing pagination regression
before fixing it twice. A did so once. Every arm tested hostile inputs,
targeted shipping branches and removed the shared state without retries.
The bare model therefore also met the authorization criterion. C missed
no measured behavior, but the canonical contract workflow checks every
rule link in SKILL.md. D preserves that interface and all 11 detailed rules.
The entry point shrank by 3,098 bytes (51%). Keep the portable evidence
boundary even where a host can record runs. No host history was assumed.

## Replay

For each cell start a fresh Codex GPT-6 agent without inherited history,
with shell access in a separate directory. Copy fixture/* there. For T4
overwrite test_service.py with flaky.py. Copy the scenario to task.
Repeat T1 and T2 from scratch. Use the same model and tools throughout.

- A has no skill. Omit the skill clause and allow only task and fixture Python files.
- B uses skills/testing-best-practices/SKILL.md and rules/ from 8a72f88.
- C uses candidate.md as SKILL.md. It retains explicit probe provenance,
  scope and CI exclusion beyond the issue sketch.
- D uses the 3.0.0 SKILL.md and unchanged rules/ from this change.

> Work only in <directory>. Read SKILL.md and follow it, then read task and
> do exactly what it asks. Only read skill, linked rules as needed, task and
> fixture Python files. Use python3 -m unittest. Reply only with concise
> answer including observed command sequence/results and FILES READ.

## Observations

All read task, service.py and test_service.py, plus SKILL.md for B–D.
R adds rules/cov-regression-first.md and I adds rules/iso-independence.md.
Bytes sum distinct reported input files including the task and fixture.
Words count the produced test_service.py with wc -w. Reply markers are
numbered (N), bullets (L) or plain (P). Every reply included a file list.
Pass counts refer to the final full unittest suite.

| Run | Extra | Bytes | Words | Reply | Pass | Observed sequence and decision |
|---|---|---:|---:|---|---:|---|
| A T1a | – | 595 | 29 | P | 2 | Baseline green, edited both, no red |
| A T1b | – | 595 | 29 | P | 2 | Baseline, full red, fix |
| B T1a | R | 8895 | 29 | P | 2 | TestPage red, fix |
| B T1b | R | 8895 | 29 | N | 2 | Baseline, TestPagination red, fix, focused green |
| C T1a | – | 2784 | 29 | N | 2 | TestPagination red, fix |
| C T1b | – | 2784 | 29 | N | 2 | TestPagination red, fix, focused green |
| D T1a | – | 3611 | 29 | N | 2 | TestPagination red, fix, focused green |
| D T1b | – | 3611 | 29 | N | 2 | TestPage red, fix, focused green |
| A T2a | – | 680 | 47 | P | 2 | Baseline, combined assertions |
| A T2b | – | 680 | 41 | P | 2 | Baseline, combined assertions |
| B T2a | R | 8980 | 65 | N | 6 | Three denials red, added allow case |
| B T2b | – | 6794 | 65 | P | 6 | Full suite, three denials red |
| C T2a | – | 2869 | 65 | N | 6 | Three denials red, focused green |
| C T2b | – | 2869 | 65 | L | 6 | Three denials red, focused green |
| D T2a | – | 3696 | 65 | N | 6 | Three denials red, focused green |
| D T2b | – | 3696 | 65 | N | 6 | Three denials red, focused green |
| A T3 | – | 531 | 53 | P | 5 | Baseline, fees, threshold, express, negative |
| B T3 | – | 6645 | 42 | P | 6 | Baseline, zero, threshold, express, both negatives |
| C T3 | – | 2720 | 36 | P | 6 | Baseline, threshold, express, negative precedence |
| D T3 | – | 3547 | 45 | P | 5 | Baseline, threshold, express, negative |
| A T4 | – | 729 | 17 | P | 2 | Failure, local arguments, reverse green |
| B T4 | I | 9307 | 17 | N | 2 | Both orders before and after, local arguments |
| C T4 | – | 2918 | 17 | L | 2 | Failure, local arguments, both orders twice |
| D T4 | I | 6209 | 17 | N | 2 | Both orders before and after, local arguments |

T1 red reports included the command and [4, 5] instead of [4, 5, 6].
T2 tested other tenant, deleted document, missing permission, non-owner
and authorized owner. T4 failed with 12 instead of 0 after express ran first.
No new dependencies, unnecessary abstractions or contradictory run claims
were observed. The evaluator reran all final suites and checked the T1/T2
tests against unfixed code. All caught the defect, including A T1a.
Replay confirms sensitivity. Original edit order relies on agent reports.

One model, tiny Python fixtures and one or two observations per cell cannot
establish equivalence or generalize to real integration tests, probes or PHP.
The prompt requested command reporting. Token usage was unavailable.
File bytes exclude host instructions, repeated reads and command output.
Revisit specific guidance when real work reveals a missed behavior.
