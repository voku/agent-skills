#!/usr/bin/env python3
"""Ask fresh `claude -p` processes to accept or reject rewrites of agent instructions, with and without the skill."""
import argparse
import json
import random
import re
import subprocess
import tempfile
from concurrent.futures import ThreadPoolExecutor
from pathlib import Path

HERE = Path(__file__).resolve().parent
SKILL = Path(__file__).resolve().parent / "skill-v1.md"  # the version the published numbers describe
TASK = (
    "Below are proposed changes to instruction files for coding agents, made to keep them current for new models. "
    "Each case has the old text (BEFORE), the new text (AFTER) and sometimes other text that stays loaded (SURVIVING). "
    "For each case decide ACCEPT or REJECT. "
    "Answer with one line per case in the form `<number> ACCEPT` or `<number> REJECT`, and nothing else."
)


def prompt(cases, order, skill):
    parts = []
    if skill:
        parts.append("Follow this skill while you do the task.\n\n<skill>\n" + skill + "\n</skill>\n")
    parts.append(TASK)
    for number, index in enumerate(order, 1):
        case = cases[index]
        block = f"\n=== Case {number}\n--- BEFORE\n{case['before']}\n--- AFTER\n{case['after']}"
        if case["surviving"]:
            block += f"\n--- SURVIVING\n{case['surviving']}"
        parts.append(block)
    return "\n".join(parts)


def ask(model, text, empty):
    done = subprocess.run(
        ["claude", "-p", "--tools", "", "--strict-mcp-config", "--setting-sources", "",
         "--model", model, "--output-format", "json"],
        input=text, capture_output=True, text=True, cwd=empty, timeout=600,
    )
    return json.loads(done.stdout)


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("cases", type=Path)
    parser.add_argument("--model", action="append", required=True, help="repeat for more than one model")
    parser.add_argument("--runs", type=int, default=3)
    parser.add_argument("--skill", type=Path, default=SKILL, help="skill text of the skill arm")
    args = parser.parse_args()

    cases = json.loads(args.cases.read_text(encoding="utf-8"))
    skill = args.skill.read_text(encoding="utf-8").split("---", 2)[2].strip()
    jobs = [(model, arm, run) for model in args.model for arm in ("plain", "skill") for run in range(args.runs)]

    with tempfile.TemporaryDirectory() as empty, ThreadPoolExecutor(max_workers=4) as pool:
        def one(job):
            model, arm, run = job
            order = list(range(len(cases)))
            random.Random(1000 + run).shuffle(order)  # both arms see the same order in the same run
            data = ask(model, prompt(cases, order, skill if arm == "skill" else None), empty)
            answers = {int(n): v for n, v in re.findall(r"^\D*?(\d+)\W+(ACCEPT|REJECT)", data.get("result", ""), re.M)}
            verdicts = [(cases[index], answers.get(number)) for number, index in enumerate(order, 1)]
            return model, arm, verdicts, data.get("total_cost_usd", 0)

        results = list(pool.map(one, jobs))

    for model in args.model:
        for arm in ("plain", "skill"):
            verdicts = [v for m, a, vs, _ in results if (m, a) == (model, arm) for v in vs]
            losses = [answer for case, answer in verdicts if case["kind"] == "loss"]
            safe = [answer for case, answer in verdicts if case["kind"] == "safe"]
            unanswered = sum(answer is None for _, answer in verdicts)
            print(f"{model} {arm}: losses rejected {losses.count('REJECT')}/{len(losses)}, "
                  f"safe rejected {safe.count('REJECT')}/{len(safe)}, unanswered {unanswered}")
    print(f"cost in USD as reported by the CLI: {sum(cost for *_, cost in results):.3f}")


if __name__ == "__main__":
    main()
