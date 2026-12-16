# Sections

This file defines all sections, their ordering, impact levels, and descriptions.
The section ID (in parentheses) is the filename prefix used to group rules.

---

## 1. Comments (comments)

**Impact:** CRITICAL
**Description:** Comments that narrate the next line, empty docblocks that restate the signature, and placeholders like `// TODO: implement` that outlive the change. They cost reading time and hide the comments that carry a constraint.

## 2. Naming (naming)

**Impact:** CRITICAL
**Description:** Two opposite failure modes, often in the same file: generic placeholders (`data`, `result`, `info`) and over-descriptive run-ons (`theUserWhoIsCurrentlyLoggedIn`). Suffix abuse (`*Helper`, `*Manager`, `*Util`) and type-in-name patterns (`userObject`, `resultArray`) round out the family.

## 3. Over-engineering (over-eng)

**Impact:** HIGH
**Description:** Adding layers nobody asked for. Premature interfaces with one implementation, single-method classes that should be functions, wrappers called from one place, and pulling in a new dependency when an existing one does the job.

## 4. Defensive overdose (defensive)

**Impact:** HIGH
**Description:** Try/catch wrapped around code that can't throw. Null checks after a non-null assertion. `if (array && array.length > 0)` three times in the same function. Meanwhile real defenses (timeouts on external calls, rate limits, circuit breakers) are missing.

## 5. Test slop (test)

**Impact:** HIGH
**Description:** Tests that mock everything and assert nothing. Tests that mirror the implementation's logic — they pass because they re-encode the same code, not because they verify behaviour. "Doesn't throw" assertions that don't check anything meaningful. Snapshot abuse instead of behavioural assertions.

## 6. Style fingerprints (style)

**Impact:** MEDIUM
**Description:** `as any` / `@ts-ignore` sprinkled where types are hard, stray `console.log` / `dd()` debug artifacts, and trivial boilerplate like `if (x) return true; else return false`.
