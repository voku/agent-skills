---
id: collab-hygiene
title: "Collaboration, Conflict Resolution, and Workspace Hygiene"
category: collab
priority: MEDIUM
triggers: [merge-conflict, merge-dropped-change, gitignore-pollution, local-env-committed, non-actionable-review]
tags: [collaboration, merge-conflicts, gitignore, code-review]
---

# Collaboration, Conflict Resolution, and Workspace Hygiene

**Trigger Anchor:** Rebase frequently to prevent merge conflicts early, maintain a strict `.gitignore` free of OS/IDE artifacts, check what a merge changed even when it was conflict-free, and provide actionable, respectful code reviews.

---

### Bad
```bash
# ❌ Staging local IDE metadata, OS-generated artifacts, or local environment credentials.
# Do not include runnable staging commands for these unsafe examples.

# ❌ Resolving conflict blindly by accepting ours/theirs without understanding context
git checkout --ours package-lock.json # Breaks dependency resolution
```

### Good
```gitignore
# ✅ Standard workspace .gitignore covering build outputs, secrets, and IDEs
node_modules/
vendor/
.env
.env.local
.DS_Store
.idea/
.vscode/
*.log
dist/
build/
```

### Merge Conflict Protocol
1. **Rebase frequently:** Pull upstream changes into feature branches daily (`git rebase origin/main`).
2. **Lockfiles:** When lockfiles conflict, re-generate them deterministically (`npm install` or `composer update --lock`) rather than manually picking lines.
3. **A clean merge is not proof:** A merge can drop code together with its tests, or move a changelog entry into an already released section, without a conflict and with green checks. After merging the target into a branch, read `git diff origin/main HEAD` (use the actual target). It should hold your whole change, in the right place, and nothing else: a missing part of your change is a loss, and so is a path you did not mean to touch.
4. **Finding a change a merge dropped:** `git log -- <path>` and plain `git log -S` can hide the merge that removed it. Compare the merge with each parent (`git diff <merge>^1 <merge>`, `git diff <merge>^2 <merge>`) or search with `git log -m --full-history -S '<text>' -- <path>`, and run the command before you state what history shows.
5. **Actionable Reviews:** When reviewing PRs, suggest specific diffs or rationale:
   - ❌ *"This code is bad."*
   - ✅ *"Consider using `array_map` here to eliminate the temporary accumulator variable (e.g. `return array_map(fn($u) => $u->id, $users);`)."*
