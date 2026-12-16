---
id: cov-regression-first
title: Regression-First and Adversarial Probing
category: cov
priority: HIGH
triggers: [fix-without-failing-test, happy-path-only-validation, untested-cross-tenant-leak, missing-negative-probes, guard-test-that-cannot-fail]
tags: [coverage, regression-first, adversarial-probe, tdd]
---

# Regression-First & Adversarial Probing

**Trigger Anchor:** Always reproduce bugs with the narrowest failing test before fixing them, and probe guards with hostile or out-of-scope inputs before writing happy-path tests.

---

## Regression Test Before the Fix

### Bad
```typescript
// ❌ Changing production logic directly without proving the failure mode
// "Fixed off-by-one error in pagination" — no failing test was committed first
function paginate(page: number, limit: number) {
  return items.slice((page - 1) * limit, page * limit);
}
```

### Good
```typescript
// ✅ Narrow failing test reproducing exact report committed before code changes
describe('Pagination regression fix', () => {
  it('returns items starting at index 0 when page is 1', () => {
    // 1. Fails on unfixed code (red)
    // 2. Passes once production slice offset is corrected (green)
    const result = paginate(1, 10);
    expect(result[0].id).toBe(items[0].id);
  });
});
```

---

## Adversarial Probing Before Happy Paths

### Bad
```typescript
// ❌ Only testing the authorized happy-path case
test('allows user to view document', () => {
  expect(canAccessDocument({ role: 'admin', orgId: 'org-1' }, 'doc-1')).toBe(true);
});
```

### Good
```typescript
// ✅ Adversarial probes test cross-tenant access, deleted entities, and boundary state
describe('canAccessDocument authorization guard', () => {
  it('blocks user from another organization even with valid token', () => {
    const intruder = { role: 'user', orgId: 'org-2' };
    const doc = { id: 'doc-1', orgId: 'org-1' };

    expect(canAccessDocument(intruder, doc)).toBe(false);
  });

  it('blocks access when document is soft-deleted', () => {
    const user = { role: 'admin', orgId: 'org-1' };
    const doc = { id: 'doc-1', orgId: 'org-1', deletedAt: new Date() };

    expect(canAccessDocument(user, doc)).toBe(false);
  });
});
```

---

## Prove That a Guard Test Can Fail

A test written next to a guard tends to exercise the case its author imagined, so it can pass without the guard. Delete or invert the guard in a scratch copy and run the test:

- The test fails: it covers the guard.
- The suite stays green: either the guard is dead, or it matters and the test aims at the wrong case. Find out which before removing the guard or trusting the test.

### Bad
```typescript
// ❌ Nothing is stale, so nothing would be revalidated even without the pending-review guard
it('does not revalidate while a review is pending', () => {
  const run = createRun({ review: 'pending' });
  finish(run);
  expect(run.validations).toHaveLength(0);
});
```

### Good
```typescript
// ✅ The precondition is asserted, so only the guard can prevent the revalidation
it('does not revalidate while a review is pending', () => {
  const run = createRun({ review: 'pending', validation: 'stale' });
  expect(run.needsValidation()).toBe(true);
  finish(run);
  expect(run.validations).toHaveLength(0);
});
```

The same trap exists for expected exceptions: a "should have thrown" failure raised inside the `try` can be swallowed by a broad `catch`. Use the framework's exception assertion, or record the exception and assert after the block.
