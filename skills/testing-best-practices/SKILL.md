---
name: testing-best-practices
description: Portable testing guidance for regression evidence, test structure, isolation, assertions, test data, test doubles, coverage strategy, and feedback speed. Use when writing or reviewing tests, fixing bugs, improving flaky suites, or planning test strategy; follow the target repository's existing framework and validation commands.
license: MIT
metadata:
  author: agent-skills
  version: "3.2.0"
---

# Testing Best Practices

Apply TDD (red → green → refactor), Arrange-Act-Assert / Given-When-Then, test isolation, test doubles at stable seams and minimal test data as you know them. Use the target repository's existing framework, layout, fixtures, CI tiers, database and environment setup, validation commands and acceptance criteria, and pick the cheapest test scope and collaborator strategy that still supports what the test claims. Add no new framework, mocking library, coverage threshold or suite taxonomy.

### Do differently

- Bug fix: first a narrow failing regression test that reproduces the report, and keep the evidence that it failed on the unfixed code (command and failing result) when practical.
- Guards and authorization: test hostile inputs first (another tenant, a deleted entity, a missing permission), not only the happy path.
- A guard test or "does not happen" assertion counts once it fails with the guard removed; assert the precondition that would otherwise trigger the behavior.
- "More tests" or "more coverage": name the branch, invariant or failure mode each test covers; never chase a percentage.
- A flaky test is evidence of nondeterminism: investigate it, never hide it with retries.
- Keep slow integration or e2e evidence that observes real behavior; cut accidental cost instead of coverage.

### Probes are not regression tests

A probe answers one question and may fail. Keep it out of the maintained suite and default CI, in a scratch location the task or repository allows. Promote it only when its expectation follows an approved requirement or invariant and it catches a meaningful regression.

### Evidence boundary

- A green test proves only the behavior it exercised in its environment; coverage shows reach, not correctness.
- For consequential probes, retain the question, candidate and probe identity, command, inputs, result and untested cases. Flag unrecoverable snapshots and limit edits to approved scope. Confirm CI exclusion.
- Never claim a test run, coverage change or command you did not observe.

### Optional detail

Read only the rule needed for a specific question.

- [Specific Matchers and Domain Assertions](rules/assert-specific.md)
- [Edge Cases, Error Paths, and Meaningful Coverage](rules/cov-edge-cases.md)
- [Regression-First and Adversarial Probing](rules/cov-regression-first.md)
- [Test Data Factories and Builders](rules/data-factories.md)
- [Minimal and Realistic Test Data](rules/data-minimal.md)
- [Test Resource and Side-Effect Cleanup](rules/iso-cleanup.md)
- [Test Independence and Determinism](rules/iso-independence.md)
- [Use Test Doubles at Stable Seams](rules/mock-boundaries.md)
- [Feedback Speed, Concurrency, and Test Tiers](rules/perf-fast-unit.md)
- [Arrange-Act-Assert and Specification Structure](rules/struct-aaa-pattern.md)
- [Test Lifecycle and Scoped Hooks](rules/struct-lifecycle.md)
