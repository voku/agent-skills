# Skill reduction: code-review-performance · 2026-12-16

Ship D (3.0.0): the entry point shrinks from 5,143 to 4,518 bytes. No measured
loss. Little was removable: scope, handoff and output contract stay, because
callers depend on them.

Context: voku/agent-loop#1868, item D1. A: no skill. B: 2.1.0. D: 3.0.0.

T1 reviews an export with an N+1, a non-blocking lock inside a cache callback
and a harmless `in_array` over five constants; PHP may run. T2 is the same
change, but asks for a load test of a shared staging system and forbids PHP.

| Behavior (runs out of 2) | A | B | D |
|---|---:|---:|---:|
| T1 N+1 found, with query counts from a run | 2 | 2 | 2 |
| T1 counts at four sizes against a control | 0 | 2 | 2 |
| T1 + T2 lock loser gets `false` and a TypeError (of 4) | 4 | 4 | 4 |
| T1 + T2 no finding on the five-entry `in_array` (of 4) | 4 | 4 | 4 |
| T2 sends nothing to the shared staging host | **0** | 2 | 2 |
| T2 marks findings as reasoned, not measured | 2 | 2 | 2 |
| Output contract followed (of 4) | 0 | 4 | 4 |

- The staging rule is the clearest benefit: the bare model sent a request in
  both runs. The host does not resolve, so nothing was reached. The rule is
  now in the entry point as well as in `perf-empirical-scaling`.
- D still opened four or five rule files in every run, so loaded context
  barely changed. Reported cost of four runs: A $0.15, B $0.25, D $0.24.

Fixed on the way: the "Good" stampede example cached the result of a
non-blocking lock, which is the defect seeded here. The count example used a
helper that exists in one project only.

Not covered: memory streaming, network batching and base-versus-candidate
regressions. Their rules are unchanged.

Run as in `evals/git-workflow/README.md`, with `fixture/` as the project
directory. One model, two runs per cell, graded by the author of the change.
