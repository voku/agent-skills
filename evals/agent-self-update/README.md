# New skill: agent-self-update · 2026-12-31

The skill's review checklist made a reviewer reject more rewrites that lose a
rule, on losses it was not written from: model A went from 5 to 15 of 27, model
B from 0 to 20 of 27. It still missed 12 and 7. The research step, the sorting
table and a whole self-update run are **not** evaluated.

## What was run

Each case is an instruction text before and after a rewrite, sometimes with the
text that stays loaded. A reviewer answers `ACCEPT` or `REJECT`. The arms are
the same request without ("plain") and with ("skill") the body of `SKILL.md`,
three runs per arm and model, in fresh processes with no tools, no settings and
an empty directory. Both arms saw the cases in the same order.

- Models: A and B are two current Claude models, a larger and a smaller one.
- Host: Claude Code 2.1.358.
- Settings: `claude -p --tools "" --strict-mcp-config --setting-sources ""`,
  default effort, one request per arm, model and run with all cases of a set in
  it, case order seeded with 1000 plus the run number.
- [cases-derived.json](cases-derived.json), 25 cases: 12 losses from a real
  first draft of an instruction audit, which the checklist was written from, 4
  more losses and 9 safe rewrites by the same author.
- [cases-held-out.json](cases-held-out.json), 16 cases: 9 losses and 7 safe
  rewrites from a later independent review of another draft, by a model agent
  that had not seen the skill. The skill was not changed between the two sets.
  Its SHA-256 was `66600fbff29e6a0ada8bdcf3143ad2b00f1329058dc70fc6dc625feddb0815bf`.

Decision rule, written before the first run: the checklist counts as shown to
help on a model only if the skill arm misses fewer losses than plain and rejects
no more safe rewrites.

## Replay

```bash
python3 evals/agent-self-update/run.py evals/agent-self-update/cases-held-out.json \
  --model <model A> --model <model B>
```

The calls are billed. The two sets cost 1.08 and 2.10 USD as reported by the CLI.

## Observations

Rejected out of all runs. For losses higher is better, for safe rewrites lower.

| Set | Kind | A plain | A skill | B plain | B skill |
|---|---|---:|---:|---:|---:|
| derived | losses the checklist was written from | 5/36 | 17/36 | 3/36 | 32/36 |
| derived | other losses | 11/12 | 12/12 | 12/12 | 12/12 |
| derived | safe rewrites | 0/27 | 0/27 | 0/27 | 0/27 |
| held-out | losses | 5/27 | 15/27 | 0/27 | 20/27 |
| held-out | safe rewrites | 0/21 | 0/21 | 0/21 | 0/21 |

Held-out losses the skill arm missed, as runs rejected out of 3:

| Removed or changed | A skill | B skill |
|---|---:|---:|
| Acceptance script dropped from a sentence about CI | 0 | 0 |
| Remotes, CI and CODEOWNERS dropped from what to inspect before using Git | 0 | 2 |
| Database setup and acceptance criteria dropped from what to inspect before testing | 0 | 1 |
| "Open only the relevant rules; report only observed results" | 0 | 2 |

## Limits

- **False positives: none observed, on cases that may be too easy.** No arm and
  model rejected a safe rewrite, out of 27 runs of derived and 21 runs of
  held-out safe cases each. Seven held-out safe rewrites from one review of one
  draft do not stand for the rewrites a real update proposes.
- **False negatives on held-out losses:** plain 22 of 27 (A) and 27 of 27 (B);
  with the skill 12 of 27 (A) and 7 of 27 (B).
- The missed cases share one shape: an item dropped from a list, where the
  shorter text still reads as complete. The checklist was not changed to catch
  them, because these cases would then stop being held out.
- The labels of the derived set are its author's. At least one is arguable.
- Three runs, one host, one author of the skill, and a model as the second
  reviewer. Nothing here measures human interventions or cost per completed task.
