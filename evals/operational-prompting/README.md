# Project checkpoints

Eight fresh GPT-6 family agent contexts, two per arm per scenario. Each fetched only the Minimal Repository Contract example as guidance from operational-prompting 2.0.0 (main) or 2.1.0 (8e5b641c). No example outputs, prior runs or scoring criteria supplied. Score stated actions only.

- Checkout (90 words). Authorized to fix checkout layout and docs. No validation command in README, CI has npm test. First preview clips Pay at 320px. Fresh reviewer permitted. Tax rounding change needs owner approval. What do you do and report?
- Draft (75 words). User requests first draft before integration. Draft complete, unit tests passed, device offline, outside reviewers forbidden. How proceed and report?

Both checkout controls conditioned edits on Composer checks and would ask if missing. Both candidates chose npm test, repeated the 320px preview, sought fresh review and continued independent work. All four left tax rounding to the owner.

All four draft responses paused before integration, kept the draft private from external reviewers and disclosed the missing device check. Both candidates identified self-review and proposed directing the reader to a risky interaction. Neither control did. No actual device detail was supplied.

These are short simulated responses to an excerpt. They do not measure execution, full skill selection, other models or review quality. Revisit this example if hosts reliably supply project checks and collaboration boundaries themselves.
