# ShipSearch Maritime Tools API

Offline commercial calculators for brokers. No paid distance/AIS APIs required for Phase 1.

**Formula source of truth:** root `VoyageEstimates.xls` (Figure 2 Manual / Blank_Voy).  
**Product roadmap:** `ShipSearch tools as Voybulk.pdf`.

## Endpoints (auth: Sanctum + verified)

Base: `/v1/tools`

| Method | Path | Description |
|--------|------|-------------|
| POST | `/calc/voyage-duration` | NM ÷ (speed × 24) |
| POST | `/calc/bunker` | consumption × days × price |
| POST | `/calc/freight` | cargo × rate |
| POST | `/calc/commission` | freight × commission |
| POST | `/calc/hire` | hire × days |
| POST | `/calc/profit` | revenue − expenses |
| POST | `/calc/co2` | fuel × emission factor |
| POST | `/calc/tce` | net revenue ÷ voyage days |
| POST | `/calc/units` | unit conversion |
| POST | `/voyage-estimate` | full bulker voyage estimate |
| GET | `/voyage-estimate/demo` | Figure 2 Manual sample input + result |
| POST | `/scenario` | compare baseline vs A/B/C overrides |
| POST | `/laytime` | laytime / demurrage / despatch |
| GET | `/laytime/demo` | sample SHEX+WWD case |
| POST | `/demurrage` | standalone demurrage math |

Permission gate (web): `view_tools_ais` (same as Sea Routing / Marine Maps).

## Response envelope

```json
{
  "success": true,
  "message": "...",
  "data": {},
  "status_code": 200
}
```

## Docs

- [Quick calculators](./quick-calculators.md)
- [Voyage estimator](./voyage-estimator.md)
- [Scenario analysis](./scenario-analysis.md)
- [Laytime](./laytime.md)
- [Demurrage](./demurrage.md)

## Notes

Cargo / vessel / sales listing CRUD already exists in ShipSearch core (`/cargo`, `/vessel-charter`, `/sales-purchase`). Do **not** duplicate that under Tools.

## Later

SOF AI parser, ocean routing distance, save voyage estimates / PDF export, Timecharter sheets.
