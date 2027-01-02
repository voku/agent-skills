---
name: code-slop
description: Review code in any language (the examples are PHP/Laravel and TypeScript/React) for qualitative maintainability patterns associated with low-signal generated or boilerplate-heavy changes, such as narration comments, weak naming, premature abstraction, defensive overdose, mock-everything tests, and style escape hatches. Use when reviewing AI-assisted PRs, auditing code-quality taste, or hardening a review checklist. These heuristics identify code problems, not author provenance.
license: MIT
metadata:
  author: agent-skills
  version: "3.0.2"
---

# Code Slop Detection

Review for code that passes mechanical checks but costs comprehension, hides failures or weakens tests.

### Evidence boundary

These rules are **not an authorship detector**. A pattern is evidence about the code, not about who or what wrote it, and consistent or clean code is not a finding. When asked to prove authorship, say that the code cannot show it and review the code.

Judge the diff against the surrounding project's conventions, read its manifest and tool configuration before applying a language-specific example, and let configured analyzers and tests decide what they can check. Report a finding only when you can name its concrete cost here, and do not invent findings for code that is fine. A likely bug outside this lens still gets one line, marked as such.

### What to look for

- [Comments](rules/comments-hygiene.md): narration, empty docblocks, stale placeholders. Keep comments that state a constraint or an external quirk.
- [Naming](rules/naming-hygiene.md): placeholders, type suffixes, grab-bag names, sentence-length identifiers.
- [Over-engineering](rules/over-eng-simplicity.md): an abstraction without a second implementation or caller, pass-through wrappers, avoidable dependencies. Check for other implementations and public consumers first.
- [Defensive balance](rules/defensive-balance.md): swallowed failures and checks for impossible states, while real boundaries lack timeouts or recovery. A specific catch that records and rethrows is fine.
- [Test authenticity](rules/test-authenticity.md): tests that restate the implementation through mocks, or assert nothing.
- [Style](rules/style-fingerprints.md): debug artifacts, type-system escape hatches, trivial boilerplate.

Open a rule only when you need its example.

### Output

One line per finding, most costly first: `path:line: problem and its cost. Smallest fix.` Finish with a verdict per file (CLEAN / SUSPICIOUS / INFLATED / CRITICAL) only when it helps to prioritize several files.
