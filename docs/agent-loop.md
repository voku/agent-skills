# Using with agent-loop

With the Composer install, configure the existing `.agent-loop/init.json` skill root:

```json
{
  "extra_skills_roots": ["vendor/voku/agent-skills/skills"]
}
```

Then run `vendor/bin/agent-loop setup install-assets --agent=all --dry-run` (agent-loop 0.20.108
or newer) and apply the projection only after reviewing the proposed changes.

Governed workflow prompt recipes are not sourced from this catalog. The intended ownership shape
is:

```text
tool-neutral engineering principles  -> voku/agent-skills
bounded project context + recipes     -> voku/agent-recall-compiler
Contract / Run / lifecycle authority  -> voku/agent-loop
```

Working-memory packages may carry resumable Session state, but they do not become the durable
authority for approved task policy. Installing a portable skill does not grant workflow or
mutation authority.
