# Agent Skills

[![Build Status](https://github.com/voku/agent-skills/actions/workflows/ci.yml/badge.svg)](https://github.com/voku/agent-skills/actions)
[![GitHub release](https://img.shields.io/github/v/release/voku/agent-skills?style=flat-square)](https://github.com/voku/agent-skills/releases)
[![License](https://img.shields.io/github/license/voku/agent-skills?style=flat-square)](LICENSE)
[![GitHub Stars](https://img.shields.io/github/stars/voku/agent-skills?style=flat-square)](https://github.com/voku/agent-skills/stargazers)
[![GitHub Forks](https://img.shields.io/github/forks/voku/agent-skills?style=flat-square)](https://github.com/voku/agent-skills/network/members)

**Make your coding agent follow evidence, scope and review discipline instead of generic best-practice lists: 20 portable engineering skills, each a checked `SKILL.md` contract that Agent Skills clients load on demand.**

You get:

- **One file is the contract.** Each skill's `SKILL.md` frontmatter `description` is what the agent selects on; its `rules/` hold the detail. This README is not a second catalog.
- **Structure checked in CI.** Every `SKILL.md` needs closed YAML frontmatter, a `name` equal to its directory and a `description`; the six `code-review-*` lenses must reference exactly their canonical `rules/` files (`tools/validate-review-projections.py`); the Git archive must ship every `SKILL.md`.
- **Installs without side effects.** `npx skills`, plain Git or Composer. The Composer package adds no PHP requirement, dependency, autoloading, scripts or plugins, and does not activate anything.

> Part of [Agent Loop](https://github.com/voku/agent-loop) — a deterministic, local-first workflow for coding agents: approved Contracts, explicit next actions, evidence before "done". This package owns portable, tool-neutral engineering skills.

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

Composer, plain Git and global or per-agent installs: [docs/install.md](docs/install.md).

## Featured skills

| Skill | Use it for |
| --- | --- |
| [`operational-prompting`](skills/operational-prompting/SKILL.md) | Repo-owned agent instructions: instruction hierarchy, bounded task contracts, validation/evidence contracts, machine-readable workflows, stopping conditions, portable skill manifests |
| [`coding-simplicity`](skills/coding-simplicity/SKILL.md) | The smallest correct change, with explicit safety and verification floors |
| [`engineering-codelight`](skills/engineering-codelight/SKILL.md) | Evidence-first, workflow-neutral reasoning for non-trivial engineering work |
| `code-review-*` | Independent targeted review lenses: architecture, error handling, performance, security, simplicity, type safety |
| [`php-static-analysis`](skills/php-static-analysis/SKILL.md) | Strict PHP contracts, precise array shapes and generics, root-cause typing, scoped analyzer exceptions |

What each one changes in practice: [docs/featured-skills.md](docs/featured-skills.md). The full,
current list is [`skills/`](skills/).

## Documentation

| I want to… | Read |
| --- | --- |
| Install with the `skills` CLI, Composer or Git | [docs/install.md](docs/install.md) |
| See what the featured skills change in an agent's behavior | [docs/featured-skills.md](docs/featured-skills.md) |
| Know why a skill is (or is not) in the catalog | [docs/catalog-policy.md](docs/catalog-policy.md) |
| Load the catalog as an `agent-loop` skill root | [docs/agent-loop.md](docs/agent-loop.md) |
| Change or add a skill | [CONTRIBUTING.md](CONTRIBUTING.md), [AGENTS.md](AGENTS.md), [docs/development.md](docs/development.md) |
| Evaluate a skill change | [evals/](evals/) |
| See catalog additions, removals and ownership decisions | [CHANGELOG.md](CHANGELOG.md) |
| Know where the catalog comes from | [docs/provenance.md](docs/provenance.md) |
| Browse every page | [docs/README.md](docs/README.md) |
| Report a security issue | [SECURITY.md](SECURITY.md), [CODE_OF_CONDUCT.md](CODE_OF_CONDUCT.md) |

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

There is no build step and no `composer ci`. CI runs `composer validate --strict`,
`python3 tools/validate-review-projections.py` and inline checks for skill metadata, Git-archive
completeness and an isolated Composer consumer install. Details and where each concern lives:
[docs/development.md](docs/development.md).

## License

[MIT](LICENSE). Derived from the public `AsyrafHussin/agent-skills` catalog; see
[docs/provenance.md](docs/provenance.md).
