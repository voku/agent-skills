# Agent Skills

[![Build Status](https://github.com/voku/agent-skills/actions/workflows/ci.yml/badge.svg)](https://github.com/voku/agent-skills/actions)
[![GitHub release](https://img.shields.io/github/v/release/voku/agent-skills?style=flat-square)](https://github.com/voku/agent-skills/releases)
[![License](https://img.shields.io/github/license/voku/agent-skills?style=flat-square)](LICENSE)
[![GitHub Stars](https://img.shields.io/github/stars/voku/agent-skills?style=flat-square)](https://github.com/voku/agent-skills/stargazers)
[![GitHub Forks](https://img.shields.io/github/forks/voku/agent-skills?style=flat-square)](https://github.com/voku/agent-skills/network/members)

**A small, curated catalog of portable engineering skills for coding agents, for developers who
want agents to follow evidence, scope and review discipline instead of generic best-practice lists.**

- The catalog favors behavior-changing engineering guidance over framework encyclopedias, version
  snapshots, and material a capable model or current owner documentation already provides.
- Skills follow the [Agent Skills](https://agentskills.io/) specification and can be installed by
  clients supported by the `skills` CLI, by Composer, or by plain Git.
- Each skill's own `SKILL.md` is its contract; this README is not a second catalog.

Part of the [Agent Loop](https://github.com/voku/agent-loop) toolchain: owns portable,
tool-neutral engineering skills; `agent-loop` can install them as an extra skill root.

## Contents

- [Install](#install)
- [Quickstart](#quickstart)
- [Featured skills](#featured-skills)
- [Catalog policy](#catalog-policy)
- [Using with agent-loop](#using-with-agent-loop)
- [Where to work in this repository](#where-to-work-in-this-repository)
- [Documentation](#documentation)
- [Part of the Agent Loop toolchain](#part-of-the-agent-loop-toolchain)
- [Development](#development)

## Install

With the `skills` CLI (Node):

```bash
npx skills add voku/agent-skills                 # whole catalog
npx skills add voku/agent-skills -g              # globally
npx skills add voku/agent-skills -a claude-code  # for one agent
```

With Composer (optional PHP distribution; the package has no PHP requirement, dependencies,
autoloading, scripts or plugins):

```bash
composer require --dev voku/agent-skills
```

Composer only distributes the catalog to `vendor/voku/agent-skills/skills`; it does not execute or
activate skills.

With plain Git:

```bash
git clone https://github.com/voku/agent-skills.git
cp -r agent-skills/skills/* .claude/skills/
```

## Quickstart

1. List the current catalog (the repository, not this README, is the source of truth):

   ```bash
   npx skills add voku/agent-skills --list
   ```

2. Install one skill:

   ```bash
   npx skills add voku/agent-skills --skill coding-simplicity
   ```

3. Ask your agent for a matching task. The agent selects the skill from the `description` in its
   `SKILL.md` frontmatter, for example
   [`skills/coding-simplicity/SKILL.md`](skills/coding-simplicity/SKILL.md):

   ```text
   description: Implementation-time simplicity for coding, fixing, and refactoring. Use when
   changing code and the goal is the smallest correct ...
   ```

Other common single-skill installs: `operational-prompting`, `php-static-analysis`, `linux-strace`.

## Featured skills

| Skill | Use it for |
| --- | --- |
| [`operational-prompting`](skills/operational-prompting/SKILL.md) | Repo-owned agent instructions: instruction hierarchy, bounded task contracts, validation/evidence contracts, machine-readable workflows, stopping conditions, portable skill manifests |
| [`coding-simplicity`](skills/coding-simplicity/SKILL.md) | The smallest correct change, with explicit safety and verification floors |
| [`engineering-codelight`](skills/engineering-codelight/SKILL.md) | Evidence-first, workflow-neutral reasoning for non-trivial engineering work |
| `code-review-*` | Independent targeted review lenses: architecture, error handling, performance, security, simplicity, type safety |
| [`php-static-analysis`](skills/php-static-analysis/SKILL.md) | Strict PHP contracts, precise array shapes and generics, root-cause typing, scoped analyzer exceptions |

### `operational-prompting`

A project-specific execution contract benefits from five concerns:

```text
Goal
Context
Constraints
Verification
Done When
```

`Verification` defines how reality is measured. `Done When` defines the observed result that
permits the task to stop.

The skill deliberately does **not** own the governed `voku/agent-*` operating-prompt recipe
catalog. A machine-readable recipe catalog whose correctness depends on one compiler belongs with
that compiler: `voku/agent-recall-compiler` owns recipe definitions, typed arguments,
rendering/template identity, and recipe applicability metadata; `voku/agent-loop` owns lifecycle
and execution authority.

### `coding-simplicity`

Before adding new surface area, search in this order:

1. no code change;
2. existing repository owner/pattern;
3. language standard library;
4. native platform capability;
5. already-installed dependency;
6. one shared root-cause fix;
7. minimum new code.

A shorter patch that moves behavior into the wrong layer, drops a trust-boundary check, or leaves
sibling callers broken is not simpler.

### `engineering-codelight`

Keeps evidence separate from authority, preserves uncertainty, checks instruction provenance and
owner boundaries, favors falsifiable evidence and small causal changes, re-grounds stale plans,
keeps failure recoverable, and turns durable lessons into structure. An existing project workflow
remains the authority for lifecycle state and approvals. It complements `coding-simplicity`; it
does not replace it or any language- or review-specific skill.

### `code-review-*`

The review skills are **independent targeted lenses**, not a mandatory review swarm. Start with
the dominant concern and keep the review evidence-first. If another concern becomes primary, hand
off to at most one smaller follow-up lens.

### `php-static-analysis`

Focused on static-analysis rigor; it deliberately avoids duplicating general PHP syntax and
framework knowledge.

## Catalog policy

The repository intentionally keeps a small catalog under [`skills/`](skills/). A skill should earn
its context cost by changing agent behavior: evidence discipline, review focus, scoped execution,
static-analysis rigor, runtime diagnosis, or another reusable reasoning constraint.

Framework and library cookbooks do not belong here when current owner documentation,
package-aware tooling, or the model's baseline knowledge is the better source. In particular,
version-sensitive Laravel, React, Tailwind, Playwright, state-management, SEO, and similar
reference material should be looked up from its semantic owner when needed.

Each skill's own `SKILL.md`, rules, metadata, and supporting files define its actual contract.
README summaries are intentionally not a second hand-maintained manifest.

## Using with agent-loop

With the Composer install, configure the existing `.agent-loop/init.json` skill root:

```json
{
  "extra_skills_roots": ["vendor/voku/agent-skills/skills"]
}
```

Then run `vendor/bin/agent-loop init install-assets --agent=all --dry-run` and apply the
projection only after reviewing the proposed changes.

Governed workflow prompt recipes are not sourced from this catalog. The intended ownership shape
is:

```text
tool-neutral engineering principles  -> voku/agent-skills
bounded project context + recipes     -> voku/agent-recall-compiler
Contract / Run / lifecycle authority  -> voku/agent-loop
```

Working-memory packages may carry resumable Session state, but they do not become the durable
authority for approved task policy. Installing a portable skill does not grant workflow or
mutation authority.

## Where to work in this repository

The skill entry point is the **individual** `SKILL.md`, not this README. Find the source that owns
the change before editing projections:

| Concern | Start here |
| --- | --- |
| Skill discovery and activation contract | [`skills/`](skills/) (open the selected skill's `SKILL.md`) and [`AGENTS.md`](AGENTS.md) |
| Detailed guidance for a selected skill | That skill's `rules/` directory, when present |
| Evaluate a skill change | [`evals/`](evals/) and the relevant skill's own tests/evidence |
| Repository tooling | [`tools/`](tools/) |
| Package distribution and installation | [`composer.json`](composer.json) and [Install](#install) |
| CI and release automation | [`.github/workflows/`](.github/workflows/) |
| Contribution and provenance expectations | [`CONTRIBUTING.md`](CONTRIBUTING.md) and [`CHANGELOG.md`](CHANGELOG.md) |

Do not turn this table into a second skill catalog or an inventory of rules. Portable engineering
guidance stays here. Tool-specific CLI and runtime contracts belong to their actual tool owners
(for example, the external `skills` CLI is not owned by this repository). Within the voku stack,
`agent-loop` owns governed workflow authority.

## Documentation

- [AGENTS.md](AGENTS.md): skill source-of-truth and projection rules
- [CONTRIBUTING.md](CONTRIBUTING.md): skill specification and knowledge-ownership decision contract
- [CHANGELOG.md](CHANGELOG.md): catalog additions, removals and ownership decisions
- [evals/](evals/): skill evaluation notes
- [SECURITY.md](SECURITY.md) and [CODE_OF_CONDUCT.md](CODE_OF_CONDUCT.md)

## Part of the Agent Loop toolchain

Each package owns one concern and can be used on its own. [`voku/agent-loop`](https://github.com/voku/agent-loop) composes them into one governed workflow.

| Package | Owns |
| --- | --- |
| [agent-loop](https://github.com/voku/agent-loop) | Task Contracts, lifecycle, next actions, validation and review gates |
| [agent-kanban](https://github.com/voku/agent-kanban) | Git-native Markdown board and card semantics |
| [agent-session](https://github.com/voku/agent-session) | Per-task working memory, decisions and checkpoints |
| [agent-map](https://github.com/voku/agent-map) | Read-only repository symbol maps and typed edit plans |
| [agent-edit](https://github.com/voku/agent-edit) | Transactional, verified application of edit plans |
| [agent-graph](https://github.com/voku/agent-graph) | Deterministic SQLite graph index and runtime |
| [agent-recall-compiler](https://github.com/voku/agent-recall-compiler) | Bounded task context (Recall) and prompt recipes |
| [agent-learning](https://github.com/voku/agent-learning) | Reviewable findings, proposals and durable guidance |
| **[agent-skills](https://github.com/voku/agent-skills)** | Portable engineering skills for coding agents |
| [agent-ui](https://github.com/voku/agent-ui) | Local server-rendered control plane for humans |
| [agent-decision](https://github.com/voku/agent-decision) | Experimental bounded, advisory-only decision helper |
| [agent-dotfiles](https://github.com/voku/agent-dotfiles) | Shell dotfiles for non-interactive agent shells |

## Development

There is no build step and no `composer ci`. CI runs:

```bash
composer validate --strict
python3 tools/validate-review-projections.py
```

plus inline workflow checks for skill metadata and structure, canonical rule-based skill
contracts, Git-archive completeness, and an isolated Composer consumer install; see
[`.github/workflows/`](.github/workflows/).

## Provenance

This repository is derived from the public `AsyrafHussin/agent-skills` catalog but retains upstream
material only where it still earns its context cost. voku-specific changes focus on
evidence-driven engineering, operational prompting, simplicity, review routing, static analysis,
runtime diagnosis, and integration with the `voku/agent-*` packages.

## License

[MIT](LICENSE)
