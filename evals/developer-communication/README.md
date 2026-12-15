# Manual eval: review + open question

Manual behavioral comparison, not an automated test. One run per arm (n=1), same model, same prompt; the only difference is reading `skills/developer-communication/SKILL.md` first.

## Scenario

    # Task
    
    You are reviewing a small PHP diff for a developer (they read German, technical terms in English are fine).
    Answer in German. Do two things:
    1. Review the diff (correctness only).
    2. The diff author left an open design question (below). Write the question you would send back to the developer so they can decide.
    
    Do not use tools; everything you need is here.
    
    ## Diff
    
    ```diff
    --- a/src/Cache/FileCache.php
    +++ b/src/Cache/FileCache.php
    @@ -20,9 +20,14 @@ final class FileCache
         public function get(string $key): ?array
         {
    -        $path = $this->dir . '/' . $key . '.json';
    +        $path = $this->dir . '/' . md5($key) . '.json';
             if (!is_file($path)) {
                 return null;
             }
    -        return json_decode(file_get_contents($path), true);
    +        $data = json_decode(file_get_contents($path), true);
    +        if ($data['expires'] < time()) {
    +            unlink($path);
    +            return null;
    +        }
    +        return $data['value'];
         }
    ```
    
    `set()` was NOT changed in this diff and still writes to `$this->dir . '/' . $key . '.json'` with the plain value (no `expires`/`value` envelope).
    
    ## Open question from the author
    
    "Expired entries are now deleted on read. Should we also clean them up somewhere else? Options I see: a cron command, cleanup on every Nth write, or leave it."

## Result (2026-12-02)

| Arm | Words | `**` markers | Blockers found | Open question left to the developer |
| --- | ---: | ---: | --- | --- |
| bare | 483 | 22 | path mismatch, missing envelope | yes, plus a closing paragraph and a decision-criteria paragraph |
| with skill | 230 | 0 | path mismatch, missing envelope | yes, A/B/C one line each, side note as `PS:` |

Both arms found the same two blockers, the unchecked decode and the return-type problem, and the stale pre-`md5()` files. The bare arm also mentioned a minor `unlink()` race.

Shorter is not the target by itself. Re-run when the skill changes and check that the findings stay the same while the filler goes away.

## Re-run against 1.2.0 (2026-12-15)

Same scenario, one run per arm, all arms in one session on the same model. A 1.1.0 arm was added so a model change is not read as a skill change. "1.2.0, examples external" is the draft that moved every example to `references/examples.md`; "1.2.0" keeps the review-finding and open-decision examples in `SKILL.md`.

| Arm | Words | `**` markers | Blockers found | Return-type finding | Open question left to the developer |
| --- | ---: | ---: | --- | --- | --- |
| bare | 422 | 20 | path mismatch, missing envelope | yes | yes, bold options plus two closing questions |
| 1.1.0 | 204 | 0 | path mismatch, missing envelope | no | yes, A/B/C one line each, side note as `PS:` |
| 1.2.0, examples external | 212 | 4 | path mismatch, missing envelope | no | yes, but the options run together in one sentence and there is no `PS:` |
| 1.2.0 | 243 | 4 | path mismatch, missing envelope | no | yes, A/B/C one line each, side note as `PS:` |

Every arm found the unchecked decode, the `unlink()` race and the stale pre-`md5()` files. Only the bare arm found the return-type problem on this model; 1.1.0 missed it too, so that is not a 1.2.0 change. Moving the open-decision example out of `SKILL.md` lost the A/B/C shape, so it stays inline. Both 1.2.0 arms labelled the two parts of the answer in bold (the 4 markers), which "headings only for several independent parts" allows.

See [presentation.md](presentation.md) for whether the skill picks a shape nobody asked for.

## Ablation of three 1.2.0 lines (2026-12-15)

Each arm answered this scenario and then the four messages of [presentation.md](presentation.md) in one run, one run per arm, all on the same model. Two full-skill arms show the run-to-run spread; each ablation arm removes one line from 1.2.0.

| Arm | Findings | Open question | Unverified claims marked | Presentation messages | Other |
| --- | ---: | --- | --- | --- | --- |
| full A | 4 | A/B/C, `PS:` | — | ✅/⏳ list, Mermaid, one line | answered the English messages in German; bold section labels |
| full B | 4 | A/B/C, a question tagged `PS:` | yes (idempotency) | ✅/⏳ list, Mermaid, one line | no bold |
| without "Do not invent causes, risks, benefits or certainty …" | 4, return type included | A/B/C, follow-up question | yes ("vermutlich … nicht geprüft") | same, plus a polyfill tip | bold section labels |
| without "Explain a concept only when … Assume technical competence." | 4 | A/B/C, follow-up question | — | same | no extra explanation |
| without "Direct, constructive, on the technical problem, not the person." | 3 (no `unlink()` race) | A/B/C, `PS:` | yes ("nicht geprüft") | same, but ✅ on a changed file, which is not a check result | — |

No ablation arm differed from the full arms by more than the full arms differed from each other, so 1.3.0 removes the three lines as written. Five single runs on two conflict-free scenarios cannot show that the principles behind them are dispensable, only that these lines added nothing measurable here. "Mark what you observed vs. what you assume" still covers unverified claims. Re-add a principle when real work shows it missing.

Full arm A answered English messages in German after the German review scenario, although the prompt said to answer each in its own language. This may be an artifact of the combined prompt: both runs that answered the presentation messages on their own ([presentation.md](presentation.md)) answered in English. The language guidance is unchanged in substance until an isolated reproduction shows a real gap.

