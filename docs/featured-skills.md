# Featured skills

What the most-used skills change in an agent's behavior. Each skill's own `SKILL.md` remains its
contract; this page is a summary, not a second catalog.

| Skill | Use it for |
| --- | --- |
| [`operational-prompting`](../skills/operational-prompting/SKILL.md) | Repo-owned agent instructions: instruction hierarchy, bounded task contracts, validation/evidence contracts, machine-readable workflows, stopping conditions, portable skill manifests |
| [`coding-simplicity`](../skills/coding-simplicity/SKILL.md) | The smallest correct change, with explicit safety and verification floors |
| [`engineering-codelight`](../skills/engineering-codelight/SKILL.md) | Evidence-first, workflow-neutral reasoning for non-trivial engineering work |
| `code-review-*` | Independent targeted review lenses: architecture, error handling, performance, security, simplicity, type safety |
| [`php-static-analysis`](../skills/php-static-analysis/SKILL.md) | Strict PHP contracts, precise array shapes and generics, root-cause typing, scoped analyzer exceptions |

## `operational-prompting`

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

## `coding-simplicity`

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

## `engineering-codelight`

Keeps evidence separate from authority, preserves uncertainty, checks instruction provenance and
owner boundaries, favors falsifiable evidence and small causal changes, re-grounds stale plans,
keeps failure recoverable, and turns durable lessons into structure. An existing project workflow
remains the authority for lifecycle state and approvals. It complements `coding-simplicity`; it
does not replace it or any language- or review-specific skill.

## `code-review-*`

The review skills are **independent targeted lenses**, not a mandatory review swarm. Start with
the dominant concern and keep the review evidence-first. If another concern becomes primary, hand
off to at most one smaller follow-up lens.

## `php-static-analysis`

Focused on static-analysis rigor; it deliberately avoids duplicating general PHP syntax and
framework knowledge.
