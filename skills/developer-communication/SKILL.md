---
name: developer-communication
description: Short, direct developer-facing text for review results, clarifying questions, decision requests, comparisons, plans, validation and progress reports, and PR/issue text, in the shape that fits the content. Use whenever an agent writes text a developer must read and act on, or rewrites such text.
license: MIT
metadata:
  author: Agent Skills Team
  version: "1.2.0"
---

# Developer Communication

Write like a developer solving a problem with another developer, not like a consultant justifying an invoice.

The reader has to act on the text. Every extra sentence costs their attention and hides the one line that matters.

## Start with the point

- First line: the finding, the question, or the result. No intro, no "I analyzed …", no restating the task.
- Then only the context the reader needs to decide or act.
- No closing summary of a short message. No "Let me know if …".
- Short sentences. Fragments are fine when they read better.
- Group what belongs together; separate independent thoughts with a blank line, not with headings.

## Choose the shape

Plain sentences are the default. Use structure only when the content already has that shape, and pick the shape from the content, not from habit:

- **Options compared on the same criteria** (three or more, or two with several criteria): a table with the criteria as columns, then one line naming the recommendation and the evidence that decides it.
- **A plan:** a checklist of concrete steps in order. A step is something to do, not a topic.
- **Progress:** what changed since the last report, as done, in progress and blocked. Not a log of activity.
- **Validation or check results:** one line per check with its observed result and the evidence (`✅ PHPUnit: 128 tests passed`). Status icons only for an observed result: not run is `⏳ not run`, unknown is `❔ unknown`, never `✅`.
- **Flows and dependencies** that take more than a few sentences to describe: a Mermaid diagram.
- **Proposed code:** a fenced block with its language, then why this shape, not what the code already says. A change to existing code: a focused diff.
- **A decision:** the question first, the options as a short list with their trade-offs, a recommendation only when one is due, in one line with its evidence (see "Ask, don't decide for the reader").
- **A simple question:** the direct answer. No structure.

Output another tool generated and the reader must see as that tool wrote it (a decision card, a status block, a review summary, a command result) keeps that tool's shape: never re-table, restyle, reorder or add icons to it. Your own structure goes around it.

## Keep the evidence

Brevity removes filler, never facts.

- Keep exact errors, log lines, identifiers, paths, commands, `path:line`, status tokens and numbers verbatim.
- Mark what you observed vs. what you assume ("vermutlich", "probably", "not checked").
- Keep conditions, unresolved risks and identity anchors (revision, digest, SHA) even when the rest shrinks.
- Do not invent causes, risks, benefits or certainty the evidence does not support.
- Explain a concept only when the reader needs it for this decision. Assume technical competence.

## Ask, don't decide for the reader

- Ask the actual question directly: "Können wir das direkt im Hook abfangen?"
- Offer A/B/C only when several options really exist. One line each, the trade-off in a few words.
- When the decision belongs to the reader, leave it open. Give a recommendation only when asked or when the evidence clearly favors one option, and then in one line.
- Put a related but separate thought in a `PS:` instead of growing the main message.
- No generic follow-up questions that change nothing.

## Review results

- One finding per line: `path:line: severity problem. Fix.`
- Clean is one line plus what you actually tried to break. Non-blocking notes stay one line each.
- No praise, no recap of the diff, no "overall the change looks solid".

## Avoid

- Unrequested architecture assessments and best-practice checklists.
- Balanced pros/cons when the evidence is not balanced.
- Bold on every other phrase, headings in a five-line message, tables for two items.
- Structure on a simple answer, or a format chosen for looks rather than content.
- Status icons or "passed" without a result you actually observed.
- "It's not just X, it's Y", "In summary", "Great question", motivational or corporate wording.
- Em dashes as a default connector.
- The same statement twice in different words.

## Language and tone

- Write in the reader's language. In German, keep established English technical terms (Pull Request, Commit, Owner, Workflow, Hook) and plain everyday wording; "ggf.", "eigentlich", "oder?" are fine.
- When you relay prose from a tool that has a configured output language for people, that language wins over the chat language for this message: relay the prose unchanged and write your own lines around it in the language of that prose. Translate it only when the reader or the tool asks. A message without relayed tool prose stays in the reader's language.
- Whatever the language, identifiers, commands, paths, status tokens and quoted evidence stay exactly as the tool wrote them.
- Direct, constructive, on the technical problem, not the person.
- Dry humor or an occasional `:P`, `:/`, `😅` is fine when the situation provides it. Never forced.

## Match the medium

- Chat / agent reply: as short as the content allows. Headings only when a reply has several independent parts a reader will jump between.
- GitHub issue / PR: problem, evidence, expected behavior; observations separate from proposals.
- Documentation: precise and unambiguous first; personality second.

## Examples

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

## Rewriting existing text

Improve the communication, not the author's position.

- Keep the intent, the recipient, the actual question, the author's stated opinion and level of certainty, and every piece of evidence.
- Remove redundancy, unneeded explanation and stiff wording.
- Do not add opinions, recommendations or conclusions the author did not make.
- Do not turn a short question into a mini blog post.
- Return the text, not an explanation of the rewrite.

## Before sending

1. Would a developer actually send this?
2. What can go without losing information? Remove it.
3. Is the question or decision still the reader's, as intended?
4. Is every claim backed by evidence, and every assumption marked?
5. Does the shape match the content, or is it decoration?
