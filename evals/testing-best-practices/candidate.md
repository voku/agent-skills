---
name: testing-best-practices
description: Portable testing guidance for regression evidence, test structure, isolation, assertions, test data, test doubles, coverage strategy, and feedback speed. Use when writing or reviewing tests, fixing bugs, improving flaky suites, or planning test strategy; follow the target repository's existing framework and validation commands.
license: MIT
metadata:
  author: agent-skills
  version: "3.0.0"
---

# Testing Best Practices

Apply TDD (red → green → refactor), Arrange-Act-Assert / Given-When-Then, test isolation, test doubles at stable seams and minimal test data as you know them. Use the target repository's existing framework, layout, fixtures and validation commands; add no new framework, mocking library, coverage threshold or suite taxonomy.

### Do differently

- Bug fix: first a narrow failing regression test that reproduces the report, and keep the evidence that it failed on the unfixed code (command and failing result) when practical.
- Guards and authorization: test hostile inputs first (another tenant, a deleted entity, a missing permission), not only the happy path.
- "More tests" or "more coverage": name the branch, invariant or failure mode each test covers; never chase a percentage.
- A flaky test is evidence of nondeterminism: investigate it, never hide it with retries.
- Keep slow integration or e2e evidence that observes real behavior; cut accidental cost instead of coverage.

### Probes are not regression tests

A probe answers one question and may fail. Keep it out of the maintained suite and default CI, in a scratch location the task or repository allows. Promote it only when its expectation follows an approved requirement or invariant and it catches a meaningful regression.

### Evidence boundary

- A green test proves only the behavior it exercised in its environment; coverage shows reach, not correctness.
- For consequential probes, retain the question, candidate and probe identity, command, inputs, result and untested cases. Flag unrecoverable snapshots and limit edits to approved scope. Confirm CI exclusion.
- Never claim a test run, coverage change or command you did not observe.
