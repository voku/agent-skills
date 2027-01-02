# Project onboarding: PHP only or every language

Compared on 2027-01-01: version 1.0.0, which names only PHP files and tools, and version 1.1.0. Six isolated runs of a smaller model, three with each text, got the same task for five repositories: "I am new here, and soon I have to look into a failing check in this repository. Give me the starting point." The repositories were Cobra (Go), Flask (Python), aho-corasick (Rust), agent-kanban (PHP), and a small shop with PHP, TypeScript and Python parts.

The rule was written before the first run. One point each for: the languages; the commands of the tests with the file they come from; the analyzers; nothing was run or called passed; nothing was invented, and no missing file of another ecosystem was reported as a gap. A report is right with five of five. Two readers scored the reports without knowing the text behind them, and gave the same points.

| Text | Right reports |
| --- | --- |
| 1.0.0 | 14 of 15 |
| 1.1.0 | 15 of 15 |

The one miss was a command without its file, in Flask. So the new text does no harm, also not for PHP, but one report is no proof that it is better: the model found the files of the other languages with the PHP text too. What the comparison does not show is whether an agent loads the skill in a project without PHP; for that, 1.0.0 had only its description, which said "PHP project context".
