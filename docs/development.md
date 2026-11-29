# Development

There is no build step and no `composer ci`. CI runs:

```bash
composer validate --strict
python3 tools/validate-review-projections.py
```

plus inline workflow checks for skill metadata and structure, canonical rule-based skill
contracts, Git-archive completeness, and an isolated Composer consumer install; see
[`.github/workflows/`](../.github/workflows/).

## Where to work in this repository

The skill entry point is the **individual** `SKILL.md`, not the repository README. Find the source that owns
the change before editing projections:

| Concern | Start here |
| --- | --- |
| Skill discovery and activation contract | [`skills/`](../skills/) (open the selected skill's `SKILL.md`) and [`AGENTS.md`](../AGENTS.md) |
| Detailed guidance for a selected skill | That skill's `rules/` directory, when present |
| Evaluate a skill change | [`evals/`](../evals/) and the relevant skill's own tests/evidence |
| Repository tooling | [`tools/`](../tools/) |
| Package distribution and installation | [`composer.json`](../composer.json) and [Install](install.md) |
| CI and release automation | [`.github/workflows/`](../.github/workflows/) |
| Contribution and provenance expectations | [`CONTRIBUTING.md`](../CONTRIBUTING.md) and [`CHANGELOG.md`](../CHANGELOG.md) |

Do not turn this table into a second skill catalog or an inventory of rules. Portable engineering
guidance stays here. Tool-specific CLI and runtime contracts belong to their actual tool owners
(for example, the external `skills` CLI is not owned by this repository). Within the voku stack,
`agent-loop` owns governed workflow authority.
