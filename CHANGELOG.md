# Changelog

Notable changes to the `voku/agent-skills` catalog are documented here.

The catalog is distributed via Git and the skills CLI, with optional Composer
packaging for PHP consumers. Catalog entries remain dated and tied to Git commits;
Composer releases use Git tags.

## 2027-01-02 - Skills for every language

- `project-onboarding` 1.1.0 is for a project in any language, or in several. It reads the manifest of each one (`composer.json`, `package.json`, `pyproject.toml`, `go.mod`, `Cargo.toml`, `Makefile`), also below the root, and takes the test command from the CI workflow where a manifest declares no test or check. What it must not run, and what it must report, stays as it was. See `evals/project-onboarding/README.md` for the comparison with the text before.
- `linux-strace` 2.0.1 and `code-slop` 3.0.2 say in their descriptions that they are for every language, and not for PHP above all.

## 2026-12-31 - Six skills drop a duplicate AGENTS.md

- Six skills drop the `AGENTS.md` beside their `SKILL.md`, which repeated it: `code-slop`, `dogfood-closeout-classification`, `git-workflow`, `php-static-analysis`, `simulated-user-testing` and `testing-best-practices`. Rules that no `SKILL.md` carried moved into it: validation before a merge, the repository-policy limit on force-with-lease, atomic commits that keep the evidence of a change, documentation over memory for version-sensitive Git behaviour, the repository's test environment and acceptance criteria, the cheapest test scope and collaborator strategy, and reporting only observed analyzer results. Finer guidance that already stands in a rule file (conflict resolution, timing budgets, test doubles) stays there and is read on demand.

## 2026-12-27 - Project checkpoints

- `operational-prompting` 2.1.0 replaces fixed Composer commands in the repository example with project checks, agreed review points and a focused handoff. See `evals/operational-prompting/README.md` for eight isolated simulations.

## 2026-12-22 - Valid YAML in every skill header

### Fixed

- `code-slop` 3.0.1: its description contained an unquoted `: `, which is invalid YAML. Claude Code and Codex load it anyway; a strict YAML parser rejects it. Nothing else in the skill changed.
- CI now fails when an unquoted skill description contains `: `.

## 2026-12-18 - Composer archive: catalog only

### Changed

- The Composer dist archive ships `skills/`, `README.md`, `CHANGELOG.md`, `LICENSE` and `composer.json` only. `docs/`, `evals/`, `tools/`, agent instructions (`AGENTS.md`, `CLAUDE.md`, `.claude/`) and the contributor and security policies are no longer installed into `vendor/`. voku/agent-loop reads only `skills/<id>/SKILL.md` and the skill directories from the installed package.

## 2026-12-16 - Performance review: small collections with costly items

### Fixed

- `code-review-performance` 3.0.1: 3.0.0 said to report nothing about small bounded collections, which would also hide one remote call or query per item, the case `perf-network-batching` exists for. A small collection is now reported only when each item costs real time.
  - Context: CodeRabbit on voku/agent-ui#325, which re-synced 3.0.0. Not re-run: the eval in `evals/code-review-performance/reduction/` covers the five-entry `in_array`, which still has no per-item cost, but has no scenario with a costly item.

## 2026-12-16 - Security review: keep its size

### Changed

- Recorded why `code-review-security` is not reduced: about half of its entry point is safety and evidence boundaries, and the existing eval cannot show that any of them is unnecessary. The skill itself is unchanged. Context: voku/agent-loop#1868 (D1).

## 2026-12-16 - Performance review: correct lock example, tighter entry point

### Changed

- `code-review-performance` 3.0.0: `SKILL.md` shrinks from 5,143 to 4,529 bytes. The ban on load-testing shared systems is now in the entry point, and cache and lock findings ask what a miss or a busy lock returns. Scope, handoff and output contract are unchanged.
  - Fixed the stampede example, which could cache `false` when the lock was busy, and replaced a project-specific count helper.
  - Context: voku/agent-loop#1868 (D1). Isolated runs in `evals/code-review-performance/reduction/` show no measured loss. Without the skill, both runs tried to contact the staging host.

## 2026-12-16 - Code slop: smaller entry point, no authorship language

### Changed

- `code-slop` 3.0.0: `SKILL.md` shrinks from 3,853 to 2,547 bytes, and rule files are opened only for an example. Findings are one line each instead of a table.
  - Removed wording that treated patterns as signs of AI authorship, and references to a `technical-debt` skill this catalog does not have.
  - Context: voku/agent-loop#1868 (D1). Isolated runs in `evals/code-slop/` kept every in-scope behavior. Remarks about unrelated bugs became rarer.

## 2026-12-16 - Git workflow: smaller entry point

### Changed

- `git-workflow` 3.0.0: `SKILL.md` shrinks from 3,922 to 2,475 bytes and puts the target repository's own conventions first. The rule files stay.
  - Fixed the "Good" commit example, which ended in `BREAKING CHANGE: None`. Release tools read that footer as a breaking change.
  - Context: voku/agent-loop#1868 (D1). Isolated runs in `evals/git-workflow/` show no measured loss against 2.3.0.

## 2026-12-16 - Git workflow: check what a clean merge changed

### Changed

- `git-workflow` 2.3.0: `collab-hygiene` says to check what a conflict-free merge changed, and how to find a change a merge dropped.
  - Context: agent-loop findings `2026-11-29.d4dd3d`, `2026-12-05.80e7b1` and `2026-12-05.94ebb4`. One merge removed code together with its 4 tests while the remaining tests passed. The hidden-history behavior was reproduced in a scratch repository.

## 2026-12-16 - Testing: prove that a guard test can fail

### Changed

- `testing-best-practices` 3.1.0: a guard test or "does not happen" assertion counts once it fails with the guard removed, and it asserts the precondition. `cov-regression-first` has the example and the swallowed "should have thrown" trap.
  - Context: agent-loop findings `2026-09-09.cb3e9a`, `2026-11-29.0e6b5c` and `2026-12-08.0e31bd`, three green tests that could not fail.

## 2026-12-16 - Linux strace: smaller skill, safer capture

### Changed

- `linux-strace` 2.0.0 shrinks from 11,465 to 3,211 bytes. The command flows and syscall table are gone; safety, evidence and reporting rules stay. The example capture now starts with `-s 0`, without a syscall filter, in a private directory.
  - Context: voku/agent-loop#1868 (D1). 38 isolated runs in `evals/linux-strace/` showed no measured loss against 1.0.0. They also caught a first candidate that proposed capturing production payloads.
- `CONTRIBUTING.md`: an eval justifies removing guidance only if its scenarios exercise the case the guidance exists for.
  - Context: agent-loop finding `2026-12-09.de2bed`, where a check was removed on a benchmark that never triggered it and had to be restored.

## 2026-12-16 - Portable check evidence

- `developer-communication` 1.4.0 scopes check guidance to observed results and defers presentation of relayed output to its owner.
  Context: Loop 0.21.46 supplies decision briefs. Eight isolated runs retained exact relay and distinguished unrun checks from passes (see `evals/developer-communication/README.md`).

## 2026-12-15 - Testing context pilot

- `testing-best-practices` 3.0.0 keeps regression evidence, hostile guard cases,
  probe boundaries and targeted links to all 11 rules in 3,016 bytes.
  Context: 24 isolated Python runs in `evals/testing-best-practices/` preserved
  the measured behaviors after trimming the 6,114-byte entry point.

## 2026-12-15 - Developer communication: drop what other owners or the model already cover

### Changed

- `developer-communication` 1.3.0 removes rules owned elsewhere and three lines an ablation found no effect for:
  - "Review results" defers to a review lens or tool that defines a result format: its lines stay verbatim. The portable rules stay for use without one: one finding per line (`path:line: severity problem. Fix.`), clean as one line plus what was tried, no praise or recap.
  - The configured-output-language rule is one sentence. The mechanics (which language, when to translate) stay with the tool that relays the prose.
  - Removed "Do not invent causes, risks, benefits or certainty …", "Explain a concept only when … Assume technical competence." and "Direct, constructive, on the technical problem, not the person.". Removing each one changed nothing beyond the spread between two full-skill runs. That is five single runs on two scenarios: evidence that these lines added nothing here, not that the principles are dispensable. See the ablation section in `evals/developer-communication/README.md`.
  - Context: voku/agent-loop#1840, code before skill prose. `SKILL.md` shrinks from 6.9 KB to 6.6 KB.

## 2026-12-15 - Developer communication: choose the shape

### Changed

- `developer-communication` 1.2.0 adds "Choose the shape": plain sentences stay the default, and structure is used only when the content already has that shape. That means a table for options compared on several criteria, a checklist for a plan, done/in progress/blocked for progress, one line per check with its observed result, Mermaid for flows, a language-tagged block or focused diff for code, and the direct answer for a simple question. A status icon marks only an observed result (`⏳ not run`, `❔ unknown`, never `✅`). Output a tool or workflow says to relay as is keeps its shape, while ordinary command output may be summarized with its numbers, errors and identifiers exact. Chat replies may use headings for several independent parts.
  - The review-finding and open-decision examples stay in `SKILL.md`. The other bad/good examples moved to `skills/developer-communication/references/examples.md`, with two new ones (comparison table, validation result); `SKILL.md` links them for reading when a rule is unclear. `SKILL.md` is 6.9 KB (6.2 KB before). A draft with every example moved out (6.1 KB) lost the A/B/C decision shape in the eval. The brevity, evidence and "ask, don't decide" rules are unchanged.
  - Context: voku/agent-loop#1840. The skill only said what to avoid, so agents writing plans, comparisons and status reports either stayed in prose or invented a layout.
  - Evidence: the review eval re-run in `evals/developer-communication/README.md` (bare, 1.1.0, 1.2.0 on one model) and the new unprompted-presentation eval `evals/developer-communication/presentation.md`, where 1.2.0 chose a Mermaid diagram for a flow, a ✅/⏳ status list with "not run" marked as such, and a one-line answer, all without being asked. Single runs per arm.

## 2026-12-14 - Developer communication: a configured language wins

### Changed

- `developer-communication` 1.1.0 lets a tool's configured output language win over the chat language when the agent relays that tool's prose: the prose is relayed unchanged, the agent's own lines around it use its language, and it is translated only when the reader or the tool asks. A message without relayed tool prose stays in the reader's language. Whatever the language, identifiers, commands, paths, status tokens and quoted evidence stay exactly as the tool wrote them.
  - Context: in a voku/agent-loop session a host retold an English decision card in German because the developer had written German. The developer read several CLI tabs at once and could not match the retold text to the tool's own output.

## 2026-12-14 - Simplicity review: protected code and fix kinds

### Changed

- `code-review-simplicity` 2.1.0 extends the list of code that is never "bloat": output escaping and request-forgery tokens, operational logging and audit-trail writes, compatibility shims production still needs, localization wrappers and code a team deliberately kept local.
  - Dead-code claims check callers including dynamic dispatch, configuration, templates and generated code.
  - A finding's fix may start with its kind (`delete`, `reuse`, `stdlib`, `native`, `yagni`, `shrink`, `boundary`). The finding line keeps its shape.
  - Context: a consuming project kept these rules in its own copy of the lens; they are not project-specific.

## 2026-12-12 - Git workflow: review before you push

### Changed

- `git-workflow` 2.2.0 adds rule 5 to `pr-lifecycle`, "Review Before You Push": before pushing a branch that triggers reviewers, read the full diff against its base as a reviewer would, and use an independent reviewer when you can, so a reviewer's first pass and a rate-limited review bot's quota go to what the author could not see. Evidence: on voku/agent-edit#97 and voku/agent-map#253, an automated reviewer found five real defects after CI was green (among them a source constant that differed from the value the mirrored code writes), and its quota ran out three times in the same work session.

## 2026-12-12 - Security review: standalone consumption funnel

### Added

- Recorded eval `evals/code-review-security/standalone-consumption-funnel.md`: `code-review-security` installed natively with the skills CLI, without agent-loop, in a headless Claude Code host, on a frozen defective candidate and a clean control. A generic review request did not select the installed skill (0 of 4 cells); a security cue or naming the skill did. Detection was at the native ceiling in every arm (9/9 defects, 0 false positives), so the eval shows activation, not a detection benefit. All cells are single runs.

## 2026-12-06 - Simulated user testing

### Added

- Added `simulated-user-testing`, advisory goal-based usability testing with an LLM-simulated user. Its question is whether someone can discover, understand and complete a real goal, not whether the code is correct, secure or fast.
  - An orchestrator prepares an isolated environment with synthetic data and writes a brief: a realistic goal, a persona, the allowed public surfaces (CLI help and messages, public API docs and published types, UI affordances where the host has a browser or screen capability) and a step bound. Implementation details, the expected steps, source, tests, the diff and the issue are withheld, and a leak check runs before every session. The simulated user runs in a fresh context where the host supports it; otherwise the report says it is a lower-confidence same-context simulation.
  - Each goal gets a reproducible, sanitized step record and an outcome: `completed`, `completed with friction`, `failed`, `inconclusive` or `reasoned`. Findings cite executed steps or say why they are reasoned; inconclusive runs produce no findings.
  - Every report starts with "LLM-simulated; not evidence of human usability." The skill is advisory and optional: no browser dependency, no required reviewer, and no edits to the code under review. Context: voku/agent-loop#1511 and #1492.
- Manual eval `evals/simulated-user-testing/goal-based-usability.md` covers a completed goal, a goal completed with friction, a failed goal, inconclusive runs (no browser, broken environment), a contaminated brief and an overclaiming report.

## 2026-12-06 - Performance review: empirical scaling evidence

### Added

- `code-review-performance` 2.1.0 adds `perf-empirical-scaling`. Where a suspected cost problem can be exercised safely, the reviewer measures deterministic operation counts (queries, remote calls, file reads, allocations, peak memory) across increasing synthetic input sizes. Each measurement is compared with the stated expected behaviour and a negative control, and with the base in a separate scratch worktree for regressions. Wall-clock time is supporting evidence only.
  - Findings are `measured regression` (material and repeatable), `demonstrated growth` (beyond the expected behaviour, for example linear queries or memory where constant is expected) or `reasoned`. `not reproduced` stays in the investigation evidence, and `inconclusive` is never a confirmed defect.
  - Observed scaling is evidence, not proof of a Big-O class. A zero count can be correct when the path is shown to run. Unsupported micro-optimizations are dropped.
  - The same boundaries as the security rule apply: authorized isolated environments, synthetic fixtures and existing tooling; no load tests on shared systems; probes stay outside the candidate; sanitized records; measurement is never a gate and never sets severity. Finding lines keep their shape and end with a `Proof:` clause. Context: voku/agent-loop#1511 and #1492.
- Manual eval `evals/code-review-performance/empirical-scaling.md` covers N+1 query growth against a constant-query control, memory growth where streaming is expected, a disproved suspicion, a measured regression, inconclusive measurements, an unsupported micro-optimization and a prohibited shared-system load test.

## 2026-12-06 - Security review: executable adversarial verification

### Added

- `code-review-security` 2.1.0 adds `sec-adversarial-verification`. When a suspected vulnerability can be exercised safely, the reviewer builds the smallest executable counterexample in an authorized isolated environment with synthetic data, adds a negative control where practical, and checks that the fixture reaches the intended boundary. Each result is classified as `reproduced`, `not reproduced`, `inconclusive` or `reasoned`: executing a probe is not proof of exploitability by itself, and a reasoned finding stays valid. Execution is never a gate and never sets severity. Probes stay outside the reviewed candidate, and recorded commands and observations are sanitized. Live systems, real credentials, destructive operations and unauthorized project commands are out of bounds. Finding lines keep their shape and end with a `Proof:` clause. Context: voku/agent-loop#1511 and #1492.
- Manual eval `evals/code-review-security/adversarial-verification.md` covers a reproduced vulnerability, a suspicion disproved by execution, an inconclusive or unavailable environment, and a prohibited live-system probe.

## 2026-12-02 - Developer communication

### Added

- Added `developer-communication` for short, direct developer-facing prose in review results, clarifying questions, decision requests and PR/issue text: start with the point, keep evidence verbatim, ask instead of deciding for the reader, no recap or filler. Context: developers reported agent reviews and follow-up questions as too long to read.

### Changed

- `requirements-interview` asks questions directly, keeps user-owned decisions open, and omits empty summary sections instead of filling every heading.

## 2026-11-01 - Optional Composer distribution

### Added

- Added a minimal root `composer.json` for optional Packagist distribution of
  the unchanged portable skill catalog. The package adds no PHP dependency,
  autoloading, scripts, plugins, or host activation behavior.
- Added CI validation of Composer metadata and the Git distribution archive.
- Added an isolated, network-independent Composer consumer smoke test that
  compares the installed skill subtree with the Git archive byte-for-byte.

## 2026-11-01 - Evidence check boundaries

### Fixed

- Clarified that explicitly permitted scratch checks can be separate from implementation scope, while source edits and host restrictions remain authoritative. Require checking actual test discovery and default CI exclusion. Context: `voku/agent-loop#906`.

## 2026-10-31 - Temporary probes and durable regression tests

### Changed

- Extended `testing-best-practices` with a concise distinction between temporary implementation probes, durable regression tests, and selectively retained execution evidence. The guidance stays framework-neutral and routes execution records to existing repository mechanisms. Context: `voku/agent-loop#893`.

## 2026-10-30 - Proportional defenses and encapsulated complexity

### Changed

- Refined `coding-simplicity` to challenge unsubstantiated defensive complexity only when triggered by task evidence, while preserving mandatory security, integrity, and concurrency guarantees.
- Made consumer-facing API simplicity explicit: complex internals can be justified; gratuitous wrapper layers cannot.
- Added paired positive/negative evaluation scenarios; writing fixtures is not evidence of improved runtime agent decisions. Refs `voku/agent-loop#892`.

## 2026-10-15 - Evidence-triggered engineering reframing

### Added

- Added `engineering-reframing`, an opt-in decision lens for challenging suspect
  requirements, ownership assumptions, and failure diagnoses; it selects one
  investigation perspective and explicitly stops when deeper work adds no value.
  Implementation minimization, evidence/authority, and review lenses retain their
  existing owners.
- Added paired positive/negative evaluation fixtures under
  `evals/engineering-reframing/`. These are reproducible scenarios, not a claim
  of improved runtime agent behavior.

## 2026-10-13 - Onboarding: no silent truncation

### Changed
- `project-onboarding`: forbid bare `| head`; require the limit and true total to be stated.
  Evidence: half of 12,121 observed agent shell calls ended in `| head`
  ([agent-dotfiles evaluation](https://github.com/voku/agent-dotfiles/blob/main/docs/EVALUATION.md)).

## 2026-10-13 - PHP project onboarding

### Added

- Added `project-onboarding`, a read-only PHP onboarding skill that verifies the
  Git root, worktree, Composer scripts and configuration files before any check
  is run. Moved from `voku/agent-dotfiles`; it now uses only native Git and
  ripgrep, with no dependency on that repository's CLI.

## 2026-10-12 - Portable skill example corrections

### Fixed

- Corrected PHP static-analysis examples so their type assertions, scoped-ignore
  version boundary, generic factory proof, and array-shape guarantees match the
  guidance they teach.
- Made testing-skill example fixtures deterministic and restored the pending
  order matcher's full status contract.

## 2026-10-11 - Language project-onboarding authoring

### Added

- Added `language-onboarding-authoring`, a tool-neutral skill for designing
  language-specific project-onboarding skills around verified repository facts,
  explicit unavailable/incomplete states, read-only discovery, and one bounded
  next action. It keeps package-manager commands, host integration, and workflow
  lifecycle details with their semantic owners.

## 2026-10-06 - Review feedback repair

### Added

- Added `review-feedback-repair`, a tool-neutral repair skill that reads current
  unresolved review feedback and CI state, classifies comments before acting,
  fixes only evidence-backed defects or candidate-caused failures, revalidates
  the current candidate, and resolves feedback only after the repair is proven.
- Provider mechanics stay external: the skill deliberately does not embed GitHub,
  GitLab, or host-specific API/CLI contracts, and it does not own merge, approval,
  release, or lifecycle authority.

## 2026-10-06 - Requirements interview

### Added

- Added `requirements-interview`, a tool-neutral clarification skill that grounds
  itself in repository evidence before asking questions, asks only consequential
  unresolved questions, makes assumptions visible, and produces an
  implementation-ready contract with scope, acceptance criteria, constraints,
  technical implications, and remaining human-authority decisions.
- The skill explicitly stops before implementation and does not own branch,
  issue, pull-request, approval, lifecycle, or mutation behavior, so governed
  projects can hand the clarified contract back to their existing workflow.


## 2026-10-02 - High-signal catalog cleanup

### Removed

- Removed 21 broad or version-sensitive cookbook skills whose primary value was
  static reference knowledge rather than durable agent behavior:
  `api-design-patterns`, `clean-code-principles`, `e2e-playwright-testing`,
  all `laravel-*` skills, `php-best-practices`, `prd-writing`,
  `project-docs`, `react-vite-best-practices`, `seo-best-practices`,
  `state-management`, `tailwind-best-practices`, `technical-debt`,
  `typescript-react-patterns`, and `web-design-guidelines`.
- Removed static framework snapshots where current semantic owners are more
  reliable. Laravel, for example, now provides package-aware Boost documentation
  and guidelines for coding agents.
- Removed stale or misleading duplicated guidance rather than refreshing it in
  place. The retired catalog included an OWASP 2021 checklist after OWASP 2025
  was current, plus an API example that treated PATCH as inherently idempotent.

### Changed

- The catalog now favors behavior-changing skills: evidence discipline, focused
  review lenses, falsification, scoped execution, static-analysis rigor, runtime
  diagnosis, and workflow boundaries.
- Contribution guidance now requires a skill to earn its context cost instead of
  restating baseline model knowledge or live framework documentation.

## 2026-10-02 - Linux strace runtime profiling

### Added

- Added `linux-strace`, a bounded runtime-diagnostics skill for Linux processes,
  with explicit PHP CLI/PHP-FPM guidance for slow requests, hangs, repeated
  database/socket I/O, filesystem chatter, network waits, subprocess waits, and
  lock-contention symptoms.
- The skill separates syscall evidence from application-level conclusions:
  repeated database-socket traffic can establish chatty I/O, while exact SQL
  duplication or N+1 claims require decoded payloads or database/application
  instrumentation.
- Added permission, sensitive-output, bounded-capture, and profiler-handoff
  boundaries so `strace` does not become an excuse to trace an entire production
  host indefinitely.

## 2026-09-20 - First-party compact Git message guidance

### Changed

- Extended `git-workflow` commit guidance with a concise subject preference,
  rationale-only body rules, and an explicit no-mutation boundary for message
  formatting. This keeps the useful compact-message behavior in the canonical
  portable skill without requiring an external commit helper.

## 2026-09-11 - Fresh review and read-only role boundaries

### Changed

- `engineering-codelight` now prefers fresh-context semantic review built from
  the contract, artifact, and relevant evidence instead of implementation
  narration that can anchor an independent reviewer.
- Investigation and review roles should use host-enforced read-only capability
  boundaries when the host supports them, without turning those host mechanics
  into a second workflow or lifecycle.

## 2026-09-09 - Codelight engineering reasoning

### Added

- Added `engineering-codelight`, a compact, technology-neutral reasoning skill
  for non-trivial engineering work. It keeps evidence distinct from authority,
  preserves uncertainty and instruction provenance, respects owner boundaries,
  favors falsifiable small changes, re-grounds stale plans, makes recovery
  possible, and promotes transferable learning into structural constraints.
- Added CI checks for the skill's frontmatter/structure, nine-law core,
  workflow-neutral boundary, prohibited lifecycle/framework text, and 5 KiB
  preferred / 8 KiB review-size budgets.

## 2026-08-25 - Review rules, PHP static analysis, and dogfood closeout classification

### Added

- Added `php-static-analysis` skill providing implementation guidance for provably typed PHP code under strict analyzers (native types first, shape/generic precision, contract honesty, root-cause typing, scoped ignores, analyzer extensions).
- Added `dogfood-closeout-classification` skill enforcing classification of LLM inference points and private leak checks before session closeout and upstream commits.
- Added targeted review rules:
  - `code-review-error-handling`: `err-outcome-messaging` (outcome messaging discipline).
  - `code-review-simplicity`: `simp-premature-abstraction` (premature abstraction checks).
  - `code-review-type-safety`: `type-asymmetric-rigor` (consistent validation rigor across sibling branches).
  - `testing-best-practices`: `cov-adversarial-probe` (adversarial probing before happy-path tests) and `cov-regression-first` (regression test reproducing bug before fixing).

## 2026-08-14 - Falsification-safe adversarial review

### Changed

- `adversarial-review` now applies its numeric floor to distinct plausible
  failure-mode hypotheses or attack scenarios that must be investigated, not to
  confirmed defects that the reviewer is forced to produce.
- Disproving a hypothesis is explicitly useful falsification evidence and
  `CLEAN` remains a valid result after the requested probes find no
  evidence-backed defect.
- Documented the ownership boundary between the context-light
  `agent-recall-compiler review first-draft` lens and the project-grounded L2
  `adversarial-review` recipe.

### Fixed

- Removed the Goodhart-shaped incentive to manufacture findings merely to satisfy
  an adversarial-review count.

## 2026-08-13 - Scoped compatibility review

### Added

- Added the L2 `breaking-change-review` recipe. It turns current task scope and
  repo-owned project policy into a project-specific compatibility review rather
  than assuming either permanent backward compatibility or unrestricted breakage.
- The recipe prefers coordinated owner/consumer migration and deletion of
  the old path before compatibility layers when the applicable project policy
  allows breaking change, and blocks when policy is missing or contradictory.

## 2026-08-09 - Governed operational prompting and coding simplicity

### Added

- Added `coding-simplicity`, an implementation-time skill that searches for the
  smallest correct solution in this order: no change, existing repository owner,
  standard library, native platform capability, installed dependency, shared
  root-cause fix, then minimum new code. Safety and verification floors remain
  mandatory.
- Added a reusable `operational-prompting/operating-prompts.json` catalog with
  explicit L1/L2 recipe levels. Most engineering recipes are L2 so current
  project recall can turn reusable method into a project-specific L1 execution
  contract instead of shipping generic prompts with placeholders.
- Added L2 recipes for planning horizons, regression hunting, coverage plus
  mutation testing, deletion-first review, missingness audits, adversarial review,
  reproduce-before-fix, reject-and-restart, and multi-pass
  correctness/simplification work.
- Added context-independent L1 controls for continuation, evidence reporting, and
  bounded retry/stop behavior.

### Changed

- Operational contracts now use the five-part shape `Goal + Context + Constraints
  + Verification + Done When`. Verification defines the measurement procedure;
  Done When defines the observable stopping condition.
- Code-review skills are targeted independent lenses rather than an automatic
  review swarm. Start with the dominant lens and allow at most one evidence-backed
  handoff when another concern becomes primary.
- Reusable recipes carry no hidden task thresholds or project commands. Numeric
  floors, retry limits, mutation commands, horizons, and other policy are explicit
  caller arguments; repository facts come from the consuming project's recall.

### Fixed

- Repository badges, installation commands, clone examples, and per-skill `npx`
  examples now point at `voku/agent-skills` instead of the upstream fork owner.
