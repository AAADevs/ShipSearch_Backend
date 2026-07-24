# Laytime Calculator

`POST /v1/tools/laytime`  
`GET /v1/tools/laytime/demo`

## Inputs

| Field | Notes |
|-------|-------|
| `commence_at` / `complete_at` | ISO datetimes (required) |
| `nor_at` | Optional NOR timestamp (metadata) |
| `terms` | `SHINC`, `SHEX`, `WWD`, `CQD` (string or array) |
| `allowed_hours` | Fixed allowed laytime |
| `quantity_mt` + `load_rate_tpd` | Alternative: allowed = qty/rate × 24 |
| `interruptions` | `[{ start, end, reason }]` e.g. rain |
| `holidays` | `YYYY-MM-DD` list (used with SHEX) |
| `demurrage_rate_per_day` / `despatch_rate_per_day` | Despatch defaults to half demurrage |
| `wibon` / `wifpon` | Flags (recorded on result) |

## Logic

- Gross hours = complete − commence  
- Exclude SOF interruptions (merged, no double-count)  
- **SHEX:** also exclude Sundays (+ listed holidays)  
- **SHINC:** Sundays/holidays included  
- **CQD:** no fixed allowed time / no auto demurrage  
- Used = gross − excluded  
- Demurrage if used > allowed: `(extra_hours / 24) × rate`  
- Despatch if used < allowed: `(saved_hours / 24) × despatch_rate`
