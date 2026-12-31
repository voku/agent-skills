---
name: git-workflow
description: Git guidance for commits, branches, pull requests, merges and history hygiene. Use when writing commits, setting up or reviewing a branching strategy, opening or merging pull requests, repairing history, or tracing a lost change. Triggers on "git best practices", "commit message", "branching strategy", or "PR workflow".
license: MIT
metadata:
  author: agent-skills
  version: "3.1.0"
---

# Git Workflow

Use Git as you know it. The target repository decides commit format, branch names, merge method, release process, required checks and CODEOWNERS: read its recent history and contribution guide first, and inspect the current branch, remotes and CI before changing Git state. For version-sensitive command or platform behavior, Git and Git-host documentation decide, not memory. Conventional Commits, short-lived typed branches and squash merges are the fallback when it shows no convention.

### Do differently

- Commit only what the task changed. Look at the full status and diff before staging, leave unrelated edits uncommitted and name them. Keep commits atomic and reviewable, and preserve evidence of the actual change rather than manufacturing a cosmetically clean history.
- The subject names the changed behavior, in at most 72 characters. Add a body only for a reason, risk or migration the subject cannot carry. Omit praise, narration and generated-by or tool attribution, including co-author trailers for tools, unless the user or repository asks for it. Write a `BREAKING CHANGE:` footer only for a real break: release tools read the footer itself, whatever its text.
- Fetch before you publish. When a push is rejected, find out whose commits are missing and integrate them. Never force-push a shared branch. Rewrite a published private branch only where repository policy permits it, with its owner's agreement and a lease on the exact commit you observed.
- A clean merge is not proof: it can drop code together with its tests. Read the diff against the target: it should hold your whole change and nothing else.
- `git log -- <path>` and `git log -S` can hide the merge that removed a change. Compare the merge with each parent before you state what history shows.
- Before pushing a branch that triggers reviewers, read its full diff as a reviewer would.
- Run the repository's configured validation before proposing or performing a merge. Never merge over failing checks. This skill grants no authority to commit, push, merge, rewrite history or bypass hooks.
- Change branch protection, release automation, hooks or repository-wide workflow policy only when the task authorizes it. Check the repository before you assume that tools such as commitlint, Husky or semantic-release are installed.

### Optional detail

Read only the rule needed for a specific question.

- [Commit format and message contract](rules/commit-conventions.md)
- [Branch naming and lifecycle](rules/branch-lifecycle.md)
- [Pull request scope and review](rules/pr-lifecycle.md)
- [Rebasing, tags and worktrees](rules/history-hygiene.md)
- [Merges, lost changes, lockfiles, `.gitignore` and review comments](rules/collab-hygiene.md)
