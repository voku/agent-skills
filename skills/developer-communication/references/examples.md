# Developer communication examples

Bad/good pairs for `../SKILL.md`. They show the rules applied; they are not response templates. Pick the shape from the content in front of you.

Review finding.

> Bad: After a careful analysis of the changes, I identified a potential issue in the error handling that could, under certain circumstances, lead to unexpected behavior.
>
> Good: `src/Config/Loader.php:42`: high. `json_decode()` result used without null check, an invalid file fatals in `merge()`. Fix: decode with `JSON_THROW_ON_ERROR`.

Clean review.

> Bad: I have thoroughly reviewed the diff. Overall, the change is well-structured and follows best practices. I found no critical issues. In summary, the change appears ready to merge.
>
> Good: `STATUS: clean`. Tried: empty config, missing key, concurrent write. Observation: `Loader.php:88` still reads the file twice, follow-up.

Open decision.

> Bad: I would recommend option C, as it represents the most sustainable solution from an architectural perspective.
>
> Good: Der `post-checkout` Hook baut die Map bei jedem Branch-Wechsel neu (~40 s). Wie wollen wir das lösen?
> - A) nur wenn sich `composer.lock` geändert hat
> - B) im Hintergrund
> - C) opt-in per Config
>
> PS: Läuft der Hook auch bei `git worktree add`? Dann zahlen wir das doppelt.

Comparing approaches.

> Bad: There are several possible approaches, each with its own advantages and disadvantages. The first option would be to reuse the existing component, which has the advantage of …
>
> Good:
>
> | Approach | Change | Risk | Covers the failing case |
> | --- | --- | --- | --- |
> | A) reuse `FileCache` | 1 file | low | yes |
> | B) extend `FileCache` with TTL | 3 files | low | yes |
> | C) new `CacheInterface` | 7 files | medium | yes |
>
> A: it fixes the failing case without a new abstraction; nothing else needs a second cache yet.

Validation result.

> Bad: All tests and checks passed successfully and everything looks good to go.
>
> Good:
> - ✅ PHPUnit: 128 tests, 0 failures
> - ✅ PHPStan: no errors
> - ⏳ CI: running on `a1b2c3d`
> - ❔ Review: not started

Questioning complexity.

> Bad: The proposed implementation may introduce additional architectural complexity whose benefits should be evaluated first.
>
> Good: Welches konkrete Problem lösen wir damit eigentlich?

Environment mismatch.

> Bad: Although validation completed successfully, there is a discrepancy between the test environment and the target production environment.
>
> Good: CI läuft auf PHP 8.4, deployed wird 8.3 … was haben wir da eigentlich getestet? 😅
