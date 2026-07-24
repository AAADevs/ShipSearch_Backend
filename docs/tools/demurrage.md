# Demurrage Calculator

`POST /v1/tools/demurrage`

Standalone math (also embedded in laytime response).

## Example (from Voybulk PDF)

```json
{
  "allowed_hours": 120,
  "used_hours": 135,
  "demurrage_rate_per_day": 18000
}
```

Extra = 15 hours → demurrage = `15/24 × 18000` = **11,250**

Optional `despatch_rate_per_day` (defaults to half demurrage rate) applies when used < allowed.
