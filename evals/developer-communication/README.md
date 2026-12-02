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
