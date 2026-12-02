---
paths:
  - "**/*"
---

# Codebase Graph (Graphify)

This repository has a local Graphify index at `graphify-out/graph.json`. Use it to understand
structure instead of re-reading the whole project.

Before broad file reads or grep sweeps:

- `graphify query "question"` — find nodes related to a topic.
- `graphify explain "Symbol"` — one symbol and its neighbors.
- `graphify path "A" "B"` — how two symbols connect.
- `graphify affected "Symbol" --depth 3` — reverse dependencies.
- `graphify god-nodes --top 10` — the most connected symbols.

If the `graphify` MCP tools are available, prefer them over the CLI. Use graph results to decide
which files to open, then read only those files or line ranges.

Keep the graph fresh: run `graphify update .` after structural code changes. A full code-only
rebuild is `graphify extract . --code-only` (local AST parsing, no API key needed).

`graphify-out/` is generated and must not be committed.
