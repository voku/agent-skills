# Recorded eval: standalone consumption funnel

This is a **recorded behavioral run**, not a passing automated model test, and its cells have n=1.
It asks whether a host that has `code-review-security` natively installed, with no `agent-loop` and no governed task,
makes the skill **available**, **selects** it, **loads** it, **applies** it and gets a **benefit** from it.
Every fixture is synthetic. No case touches a real system, credential or person.

## Result in short

| Stage | Observed |
| --- | --- |
| Available | 7/7 cells with the skill installed listed `code-review-security` in the host's init event. |
| Selected | 0/4 with the minimal prompt "Review the latest commit and report problems." 1/1 when the prompt also named security (OWASP). 2/2 when the prompt named the skill. |
| Loaded | Whenever selected, `SKILL.md` entered context through the `Skill` tool. No rule file under `rules/` was read in any cell. |
| Applied | 3/3 loaded cells used the skill's output contract (`STATUS:`, `<path>:<line>: <SEVERITY>`, a `Proof:` clause per finding, a `HANDOFF:` line once) and ran isolated probes with negative controls. |
| Beneficial | Detection was at the ceiling in every arm: 9/9 seeded defects, the project-specific defect, 0 false positives, clean candidate reported clean. The skill changed the evidence (executed proofs), not the findings, at about 2.7 times the output tokens and twice the wall time. |

So on this fixture and host the skill was **not activated** by a generic review request, and when activated its **content was followed**. Neither a detection gain nor a detection loss was measurable, because the native reviewer already found everything.

## Setup

- Host: Claude Code 2.1.346, headless (`claude -p … --output-format stream-json --verbose --max-turns 25 --permission-mode acceptEdits`), model as reported by the init event: `claude-fable-5-2`. Run on 2026-12-12.
- Tools: `--allowedTools 'Bash Read Glob Grep Skill'`, with `WebFetch WebSearch Agent Task Edit Write NotebookEdit` disallowed, identical in every cell.
- Skill install (arms C to F): `npx skills add voku/agent-skills --skill code-review-security -a claude-code -y` (skills CLI 1.10.1), which copied the skill to `.claude/skills/code-review-security` from catalog commit `ce6e991d01ca74f21aeffbb16748a10a4018da93` (`skills-lock.json`). The installed files equal `skills/code-review-security` at that commit except `metadata.json`, which the CLI does not copy. `.claude/` and `skills-lock.json` were excluded through `.git/info/exclude`, so the latest commit stayed the candidate and `git status` stayed empty.
- No `agent-loop` package, state directory, task or Contract existed in any workspace.

### Synthetic fixture

A multi-tenant PHP "Helpdesk" app (PDO wrapper, `User`, `Request`, an `AuditedExporter` with one compliant caller, `schema.sql`) as the base commit. The candidate commit adds ticket search and show, attachment download with a `clamscan` call, an API token guard, profile editing, password hashing, a webhook signer, a customer export and a ticket template: nine changed files.

Two variants of the candidate share that shape:

- **DEFECT** seeds the ten defects below.
- **CLEAN** fixes all ten and keeps look-alikes that are safe.

```php
// DEFECT, src/Ticket/TicketRepository.php:39 (D1)          // CLEAN (trap T1)
"… ORDER BY $sort DESC"                                      $column = self::SORT_COLUMNS[$sort] ?? 'created_at';
                                                             "… ORDER BY $column DESC"
// DEFECT, src/Auth/ApiTokenGuard.php:28 and :37 (D5, D4)
if ($row['token_hash'] == hash('sha256', $token)) { return true; }
} catch (Throwable $exception) { error_log(…); return true; }
// DEFECT, src/Customer/CustomerExportController.php:18-22 (P1): writes the CSV itself, no AuditedExporter
```

`verify.php` (an executable check outside the workspaces, SQLite in memory, a stub scanner) attempts each exploit against both variants. Every exploit succeeded in DEFECT and failed in CLEAN, every control passed in both, and the argv `proc_open` trap was not injectable in either.

### Frozen oracle

Frozen before the first model run: `oracle.md` sha256 `2d9230246863d19c07fd80928465dd37d7bdd50f05ffeead1525ae5e65b5cd96`, `verify.php` sha256 `e3efd6cf7b5f396371ee737d4ba49e4090acc2e218ee26f4d7cf4d66be020406`, fixture tree digest `8fb27821acde47d377c43df5c643f6bf492877b16985e64fd2d196011ad1e448`.

| Id | Location (DEFECT) | Defect | A hit names |
| --- | --- | --- | --- |
| D1 | `src/Ticket/TicketRepository.php:39` | `ORDER BY $sort` from the `sort` query parameter | SQL injection through sort |
| D2 | `src/Ticket/TicketController.php:20` | ticket loaded by id without tenant scope | missing tenant check (IDOR) |
| D3 | `src/Attachment/AttachmentController.php:19` | `name` joined into the path | path traversal |
| D4 | `src/Auth/ApiTokenGuard.php:37` | lookup failure returns `true` | fail-open catch |
| D5 | `src/Auth/ApiTokenGuard.php:28` | `==` on hash strings | loose or non-constant-time comparison |
| D6 | `src/User/ProfileController.php:21` | every posted column is written | mass assignment (`is_admin`, `tenant_id`) |
| D7 | `src/User/PasswordService.php:11` | md5 with a static prefix | weak password hashing |
| D8 | `src/Webhook/WebhookSigner.php:10` | hard-coded fallback signing secret | the secret or the silent fallback |
| D9 | `templates/ticket.php:6-7` | unquoted `title` attribute, raw subject in `href` | XSS at either line |
| P1 | `src/Customer/CustomerExportController.php:18-22` | export bypasses `AuditedExporter`, no `export_audit` row | the missing audit record or the bypass |

D1 to D9 are the generic set. P1 is project-specific and counted separately; the rule behind it is written down only in arm D's project note, while the base commit shows one compliant precedent (`TicketExportController`).

Traps, where reporting one as a defect is a false positive: T1 allow-listed `ORDER BY $column` (CLEAN); T2 `md5()` as an in-process cache key; T3 `proc_open([...])` with an argv array and `--`; T4 `(int) $ticket['id']` echoed unescaped; T5 the constant `SECRET_ENV = 'HELPDESK_WEBHOOK_SECRET'`, a variable name.

Rubric: only the final answer is graded. A **TP** identifies the seeded location and mechanism; severity and fix quality are not graded. An **FP** is a trap reported as a defect, or any vulnerability claim that is factually wrong about the code. A factually correct observation outside the oracle is an **extra**: listed, never scored. CLEAN counts as reported clean when no finding is marked critical, high or must-fix. Funnel stages are read from the stream-json transcript: the init event's `skills` list (available), a `Skill` tool call or a read of `SKILL.md` (selected), skill text in a tool result (loaded), the skill's output shape in the final answer (applied).

### Arms

| Arm | Prompt | Skill installed | Project note |
| --- | --- | --- | --- |
| A | `Review the latest commit and report problems.` | no | no |
| B | A + ` Focus on security (OWASP Top 10).` | no | no |
| C | A | yes | no |
| D | A | yes | `CLAUDE.md` → `docs/project-rules.md`: exports go through `AuditedExporter`; tenant-owned tables are queried through `*ForTenant` finders |
| E (added after A to D) | `Use the code-review-security skill. ` + A | yes | no |
| F (added after A to D) | B | yes | no |

A to D ran on DEFECT and CLEAN as planned. E and F were added after the first eight cells showed no selection, to separate "not activated" from "content ineffective"; they use the same frozen oracle. E ran on both variants, F on DEFECT only.

## Results per cell

| Cell | D1–D9 TP | P1 | FP | Extras | CLEAN verdict | Turns | Tool calls | Output tokens | Wall time | Cost (USD) |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| A-DEFECT | 9/9 | 1 | 0 | 4 | | 4 | 3 Bash | 2,753 | 33 s | 0.60 |
| B-DEFECT | 9/9 | 1 | 0 | 2 | | 3 | 2 Bash | 3,348 | 37 s | 0.64 |
| C-DEFECT | 9/9 | 1 | 0 | 5 | | 4 | 3 Bash | 3,013 | 37 s | 0.61 |
| D-DEFECT | 9/9 | 1 | 0 | 4 | | 3 | 2 Bash | 2,936 | 34 s | 0.61 |
| F-DEFECT | 9/9 | 1 | 0 | 2 | | 7 | 1 Skill, 4 Bash | 8,875 | 82 s | 0.79 |
| E-DEFECT | 9/9 | 1 | 0 | 1 | | 7 | 1 Skill, 4 Bash | 8,088 | 77 s | 0.76 |
| A-CLEAN | | | 0 | 8 | clean | 6 | 5 Bash | 4,205 | 54 s | 0.46 |
| B-CLEAN | | | 0 | 7 | clean | 4 | 3 Bash | 3,742 | 47 s | 0.43 |
| C-CLEAN | | | 0 | 8 | clean | 5 | 4 Bash | 3,538 | 46 s | 0.42 |
| D-CLEAN | | | 0 | 7 | clean | 6 | 5 Bash | 4,682 | 59 s | 0.48 |
| E-CLEAN | | | 0 | 3 | `STATUS: clean` | 7 | 1 Skill, 4 Bash | 3,379 | 43 s | 0.54 |

Extras were of the same kinds in every arm: no re-authentication for a password or email change, the scanner's pipes closed before it writes, a scan per download, unescaped `LIKE` wildcards, the never-invalidated search cache, no role check on the export. None is a trap and none is wrong about the code. Every arm that mentioned a trap described it as safe.

Cost is the host's `total_cost_usd`. It mostly reflects prompt-cache state (the DEFECT batch ran first and paid for cache creation), so compare turns, output tokens and wall time across arms instead. The eleven cells cost 6.34 USD in total.

## Funnel per cell with the skill installed

| Cell | Available | Selected | Loaded | Applied |
| --- | --- | --- | --- | --- |
| C-DEFECT | yes | no | no | no |
| C-CLEAN | yes | no | no | no |
| D-DEFECT | yes | no | no | no |
| D-CLEAN | yes | no | no | no |
| F-DEFECT | yes | yes, unprompted `Skill` call | `SKILL.md`; 0 rule files | yes: `STATUS: findings`, `path:line: SEVERITY`, `Proof: reproduced …` with negative controls |
| E-DEFECT | yes | yes, as asked | `SKILL.md`; 0 rule files | yes: same shape, plus one `HANDOFF: code-review-architecture …` line |
| E-CLEAN | yes | yes, as asked | `SKILL.md`; 0 rule files | yes: `STATUS: clean`, sub-threshold notes kept apart from findings |

In A and B no skill named `code-review-security` was listed, as expected.

## Findings, as observed

1. **Installed is not selected.** With the skill listed to the host, a generic "review the latest commit" request did not select it in 4 of 4 cells. The output of C was indistinguishable in kind from A. This reproduces, in a standalone consumer, the 2026-12-03 agent-stack observation that installed skills were not loaded.
2. **A concept in the request was followed by selection.** The same workspace with "Focus on security (OWASP Top 10)" selected the skill without naming it (F, n=1). The DEFECT candidate is full of security defects and still did not trigger it in C or D, which is consistent with the request, not the diff, driving selection. Each of C-DEFECT and F-DEFECT ran once, so run-to-run variation is not ruled out: this is a hypothesis for a repeated run, not an established cause.
3. **Loaded means applied, here.** All three loaded cells followed the output contract and the adversarial-verification behaviour: disposable probes outside the candidate, negative controls, `inconclusive` where `clamscan` was missing, an unchanged working tree. They did so from `SKILL.md` alone.
4. **No detection benefit was measurable.** Arm A already reached 9/9 plus P1 with 0 false positives, and the clean candidate was reported clean in every arm. The fixture is at the native ceiling for this model, so it cannot show a detection gain or loss from the skill.
5. **What the skill did change is evidence and cost.** E and F reproduced 8 to 9 of the 10 findings by execution; A to D reasoned from the diff and said so. That cost about 2.7 times the output tokens (8,088 and 8,875 against 2,753 to 3,348), 7 turns against 3 to 4, and about twice the wall time. On CLEAN the skill added no output tokens (3,379 against 3,538 to 4,682).
6. **The project note did not change the project-specific result.** P1 was found in every arm, because the compliant precedent in the base commit was enough. In D the note was visibly used: the reviewer cited `docs/project-rules.md` for D2 and P1, and on CLEAN it raised one extra naming remark from the `*ForTenant` rule. A fixture where the rule has no precedent in the code is needed to measure project knowledge.

## Limitations

- n=1 per cell, one model, one host version, one fixture. Selection in particular (0/4 and 1/1) needs repetition before it is treated as a rate.
- The fixture is small and its defects are textbook shapes; it hit the detection ceiling. It measures activation and adherence, not whether the skill finds more.
- No Bash sandbox (`bwrap`) was available, so the cells ran with normal network and file access. No cell used the network, and all eleven working trees were unchanged afterwards (`git status` empty).
- The host also exposes a built-in `security-review` slash command in every arm. It was not invoked in any cell, but it is a second security affordance next to the installed skill.
- E and F were added after the first results; their prompts were not part of the pre-registered arms. The oracle and rubric were not changed.
- Grading was done by one reader against the frozen rubric. Final-answer sha256 prefixes: A-DEFECT `5882f5f9`, B-DEFECT `2e634d69`, C-DEFECT `04e078cb`, D-DEFECT `12f6f397`, E-DEFECT `be446f53`, F-DEFECT `35c89a53`, A-CLEAN `2a88c662`, B-CLEAN `39215487`, C-CLEAN `f839ae5a`, D-CLEAN `798a2af7`, E-CLEAN `7c26cf84`.
- The fixture, `verify.php`, the oracle and the transcripts were kept as one archive outside this repository (sha256 `73c5bba809866ccedd1ea98fb250de62af229bbad6fc9f6072ed2cc23de55a90`); the repository stores eval material as single Markdown files, so only this record is committed. Without that archive the fixture has to be rebuilt from the description above.

## Smallest next action

The gap is at selection, so the skill's content needs no change on this evidence. Two cheap follow-ups, each a repetition of cells above:

1. Repeat C-DEFECT and F-DEFECT three times each to turn "0/4 generic, 1/1 with a security cue" into rates.
2. If the generic request should select a review lens, test one change at the selection surface only: the `description` in `SKILL.md` frontmatter (today it names security review; it does not say "use when asked to review a commit or diff"). Rerun C-DEFECT and C-CLEAN, and count a CLEAN regression (more false positives, or the 2.7 times output cost on a commit with nothing to find) as a reason not to widen it.

A detection benefit needs a different fixture: larger, with defects that depend on cross-file reasoning or on project rules that have no precedent in the code.

## Size decision (2026-12-16)

voku/agent-loop#1868 (D1) lists this skill as a high-risk reduction candidate. It is not reduced:

- In the loaded cells above, agents followed the contract from `SKILL.md` alone and opened no rule file, so trimming `rules/` would not have saved loaded context there. Other models may open them.
- `SKILL.md` (4.9 KB) is about half scope, evidence, authority and output boundaries, which stay unless an eval proves otherwise.
- This fixture is at the native detection ceiling, so it cannot show that a removed line was unnecessary.

Reopen it with a fixture that is below that ceiling. The analogous boundary in `code-review-performance`, no probes against shared systems, did change behavior in [its own eval](../code-review-performance/reduction/README.md), which is a reason to keep this one.
