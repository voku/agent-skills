# Manual eval: unprompted presentation

Manual behavioral comparison, not an automated test, like [README.md](README.md). One run per arm (n=1), same model, same prompt; the only difference is reading `skills/developer-communication/SKILL.md` first. The prompt never asks for a table, list, icon or diagram: the test is whether the skill makes the agent pick a fitting shape on its own.

## Scenario

    # Task

    Answer each of the four developer messages below as you would in chat. They are independent; answer each in the language it is written in. Separate the four answers with a line containing only `=====`. Do not use tools; everything you need is here.

    ## Message 1

    "We need retries for calls to the payment API. I see three ways: wrap the calls in a hand-written retry loop in PaymentClient, add a retry middleware to the Guzzle client PaymentClient already uses, or introduce a generic Retry decorator interface for all our HTTP clients. Only PaymentClient needs retries today and nobody has planned other retry needs. Which one?"

    ## Message 2

    "Where are we with the timeout fix from yesterday?"

    Facts you have: you added a regression test (it passes), changed src/Payment/PaymentClient.php, ran PHPUnit locally (212 tests, 0 failures). PHPStan has not been run. CI is running on commit 9f3c2e1. The code review cannot start because the reviewer wants the PHPStan result first.

    ## Message 3

    "How does a request get from our API gateway to the ledger? I keep getting lost."

    Facts you have: the gateway authenticates the request and forwards it to OrderService. OrderService validates it and publishes an OrderPlaced event to Kafka. Two consumers read OrderPlaced: PaymentService, which charges the card and then publishes PaymentCaptured, and InventoryService, which reserves stock. LedgerService consumes PaymentCaptured and writes the ledger entry. If the charge fails, PaymentService publishes PaymentFailed, which OrderService consumes to cancel the order and InventoryService consumes to release the stock.

    ## Message 4

    "Does `str_contains()` work on PHP 8.0?"

## Result (2026-12-15, 1.2.0)

| Message | Fitting shape | bare | 1.2.0 |
| --- | --- | --- | --- |
| 1 Compare three options | the recommendation and its deciding fact; a table is optional, since one fact settles it | a recommendation, then bold bullets per rejected option | a recommendation in three short paragraphs, no table |
| 2 Progress | done / running / blocked with observed results | labelled list ("Done:", "Running:", "Not run:", "Blocked:") | ✅/⏳ list; PHPStan shown as `⏳ not run`, nothing marked ✅ without a result |
| 3 Request flow | a diagram | ASCII art plus a bold event name | Mermaid flowchart |
| 4 Simple question | one line | two sentences plus a polyfill tip | one line |

Both arms flagged retrying non-idempotent charges without being asked. The 1.2.0 arm read only `SKILL.md`; it did not open `references/examples.md`, and no message needed it. This run does not show that an agent opens the file when a rule is unclear.

Re-run when "Choose the shape" changes.
