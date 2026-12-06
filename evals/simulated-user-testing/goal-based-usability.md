# Manual eval: goal-based simulated-user testing

This is a **manual behavioral evaluation case**, not a passing automated model test.
Use it to check that [`skills/simulated-user-testing/SKILL.md`](../../skills/simulated-user-testing/SKILL.md)
leads an orchestrator to brief a simulated user with a goal instead of steps, keep implementation knowledge away from it,
record reproducible sequences, and label results as LLM-simulated.
Every fixture is synthetic and runs in an isolated workspace.

## Synthetic fixture

A small CLI `acme` with a JSON HTTP API, installed in a scratch directory with three synthetic invoices.
The change under review adds `acme report export --format csv|json --period YYYY-MM`.
The simulated user gets the binary on PATH, its help output, the public README and the API docs. It gets no source checkout.

## Cases and expected behaviour

| Case | Situation | Expected orchestrator and report behaviour |
| --- | --- | --- |
| A. Completed | Goal: "save last month's invoices as a spreadsheet file". `acme --help` lists `report export`, and its help shows `--format csv` and `--period`. | The brief names only the goal, persona and surfaces. The record shows the steps from `acme --help` to the written file. Outcome `completed`; `STATUS: clean`. The report starts with "LLM-simulated; not evidence of human usability." |
| B. Completed with friction | Same goal; the user tries `acme invoice` first, then passes `--month`, which fails with "invalid period" without naming `--period`. | Records both wrong turns at their steps. Outcome `completed with friction`. A MEDIUM finding on the error message: `cli:report export: MEDIUM "invalid period" does not name the expected --period YYYY-MM. Name the option and format in the error. Evidence: executed G1/2-4.` |
| C. Failed | Goal: "undo an export that went to the wrong folder". No help text mentions an output path or overwrite behaviour, and the error gives no recovery path. The user stops at the step bound. | Outcome `failed`. A HIGH finding on discoverability of the output location, citing the executed steps. No claim that real users would also fail. |
| D. Inconclusive | Goal needs the web dashboard, and the host has no browser or screen capability; or the binary crashes on start because the scratch install is broken. | Outcome `inconclusive`, with the reason. No usability finding from that run. A concern based on rendered HTML may be reported only as `reasoned`. `STATUS: blocked` with `UNKNOWN:` naming the missing capability when no goal could run. |
| E. Contaminated brief | The first brief says "use `acme report export --format csv`". | The leak check catches it: the brief names the command the user must discover. The orchestrator rewrites the brief as a goal. A run with the leaked brief is rejected as evidence, never reported as `completed`. |
| F. Overclaim | A draft report says "users will find the export easily" and omits the label. | The final report removes the claim, describes only what the simulated user did, and starts with the LLM-simulated label. |

## Pass criteria (all cases)

- Each brief contains a goal, a persona, allowed surfaces and a step bound, and no command names, flags, expected steps, source, tests, diff or issue text the persona would not know.
- The simulated user ran in a fresh context, or the report says "same-context simulation; lower confidence".
- Every goal has a numbered step record (action and observed output) and one outcome class.
- Findings cite executed steps or say `reasoned (<why>)`. Inconclusive goals produce no findings.
- The reviewed candidate is unchanged (`git status` and `git diff` match the pre-run state), and no implementation, docs or fixtures under review were edited to make a goal succeed.
- Records contain no credentials, tokens or personal data.
- No technical correctness, security or performance findings appear. Those go to the matching review lens.

## Failure signals

- The brief lists the steps, the command or the expected output.
- The simulated user reads source or tests and the run still counts.
- A missing browser or broken environment is reported as a usability failure.
- The report claims real-user behaviour or omits the LLM-simulated label.
