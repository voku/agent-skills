# Install

With the `skills` CLI (Node):

```bash
npx skills add voku/agent-skills --skill '*'     # whole catalog, no skill prompt
npx skills add voku/agent-skills                 # choose skills interactively
npx skills add voku/agent-skills -g              # globally
npx skills add voku/agent-skills -a claude-code  # for one agent
```

With Composer (optional PHP distribution; the package has no PHP requirement, dependencies,
autoloading, scripts or plugins):

```bash
composer require --dev voku/agent-skills
```

Composer only distributes the catalog to `vendor/voku/agent-skills/skills`; it does not execute or
activate skills.

With plain Git:

```bash
git clone https://github.com/voku/agent-skills.git
mkdir -p .claude/skills
cp -r agent-skills/skills/* .claude/skills/
```

To use the Composer install as an extra `agent-loop` skill root, see [agent-loop.md](agent-loop.md).
