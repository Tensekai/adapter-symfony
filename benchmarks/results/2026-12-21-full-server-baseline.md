# Full server baseline — Symfony

Core: `1d4c3336212e7c58494986cb5f1858441d8c5313`. Adapter benchmark source: `a6ba1b5e9ee1473fc5d8b9c3642d743a90b0e225`. [CI 50650322569](https://github.com/Tensekai/adapter-symfony/actions/runs/50650322569). Both jobs passed. The comparison is a **functional and performance baseline, not a performance victory**. The historical isolated probe has a separate executable and workload; do not mix its numbers with this table. Each mode runs on an independent runner. Four repeats, medians. No SQL.

| Mode | Runtime | Clients | RPS | RPS range | CPU µs/response | p50 ms | p95 ms | p99 ms |
|---|---|---:|---:|---:|---:|---:|---:|---:|
| Isekai | tensekai-native | 1 | 983.0 | 977.9–998.7 | 977.9 | 0.994 | 1.110 | 1.552 |
| Isekai | tensekai-native | 64 | 3105.2 | 3088.2–3109.4 | 1221.4 | 20.432 | 22.298 | 23.822 |
| Isekai | franken-reset | 1 | 1911.3 | 1881.7–1976.0 | 595.6 | 0.503 | 0.655 | 0.781 |
| Isekai | franken-reset | 64 | 6907.5 | 6830.8–7126.3 | 515.8 | 9.204 | 12.716 | 14.859 |
| Classic | saker-classic | 1 | 784.9 | 754.7–945.5 | 1223.0 | 1.234 | 1.594 | 1.766 |
| Classic | saker-classic | 64 | 2780.5 | 2690.5–2945.2 | 1403.5 | 22.917 | 24.527 | 25.510 |
| Classic | fpm | 1 | 1135.8 | 1121.5–1224.3 | 908.9 | 0.865 | 1.023 | 1.092 |
| Classic | fpm | 64 | 3428.6 | 3376.3–3518.5 | 994.8 | 18.502 | 20.232 | 21.183 |
| Classic | franken-classic | 1 | 1055.0 | 1038.2–1115.1 | 955.9 | 0.913 | 1.160 | 1.338 |
| Classic | franken-classic | 64 | 3417.6 | 3330.1–3573.9 | 1119.4 | 18.611 | 21.142 | 22.659 |

Isekai reports zero errors; all four FrankenPHP isolation checks passed. Classic CPU/response derived from service CPU percentage and RPS. Next: qualify the original owner directly in the complete HTTP process; repeat these comparisons on the resulting binary, then Doctrine SQL matrix.
