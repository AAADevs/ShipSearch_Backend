# Scenario Analysis

`POST /v1/tools/scenario`

Compare a baseline voyage estimate against scenario overrides (A / B / C…).

## Request

```json
{
  "baseline": { "...same shape as voyage-estimate..." },
  "scenarios": {
    "A": { "label": "Freight +1", "freight_rate": 26 },
    "B": { "label": "Bunker +10 FO", "bunker_price_fo_delta": 10 },
    "C": { "label": "Faster laden", "speed_laden": 14, "compute_days": true }
  }
}
```

## Supported overrides

| Field | Effect |
|-------|--------|
| `freight_rate` | Replace cargo freight rate |
| `commission` | Replace commission |
| `daily_running_cost` | Replace daily cost |
| `price_fo` | Set FO price on all legs/ports |
| `bunker_price_fo_delta` | Add delta to all FO prices |
| `speed_ballast` / `speed_laden` | Override speed (forces day recompute when set) |
| `compute_days` | Force auto sea days from miles/speed |

## Response

Each scenario includes full estimate result plus `delta_vs_baseline` for `tce`, `voyage_surplus`, `voyage_days`, `bunker_cost`.
