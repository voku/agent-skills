# Catalog policy

The repository intentionally keeps a small catalog under [`skills/`](../skills/). A skill should earn
its context cost by changing agent behavior: evidence discipline, review focus, scoped execution,
static-analysis rigor, runtime diagnosis, or another reusable reasoning constraint.

Framework and library cookbooks do not belong here when current owner documentation,
package-aware tooling, or the model's baseline knowledge is the better source. In particular,
version-sensitive Laravel, React, Tailwind, Playwright, state-management, SEO, and similar
reference material should be looked up from its semantic owner when needed.

Each skill's own `SKILL.md`, rules, metadata, and supporting files define its actual contract.
README summaries are intentionally not a second hand-maintained manifest.
