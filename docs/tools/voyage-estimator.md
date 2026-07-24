# Voyage Estimator

`POST /v1/tools/voyage-estimate`  
`GET /v1/tools/voyage-estimate/demo` — returns Figure 2 Manual input + calculated result.

Aligned with **VoyageEstimates.xls → Figure 2 Manual**.

## Core formulas

- `DWCC = SDWAT − constants − bunkers_onboard − draft_fresh`
- Sea days (when `compute_days: true`): `miles / (speed * 24)` — ballast or laden speed by leg `mode`
- Leg modes: `B` ballast, `L` laden, `C` canal
- Bunker tonnes = consumption (t/day) × days (FO + Diesel separately, priced per leg/port)
- Gross freight = cargo × freight_rate (+ topoff × topoff_rate)
- Net revenue = gross income − commission − freight tax
- Total cost = port costs + canal dues + bunkers + extras
- **Voyage surplus** = net revenue − total cost
- **TCE** = voyage surplus ÷ voyage days
- **Daily margin** = TCE − daily running cost

## Golden sample (Figure 2 Manual)

Panamax Santos → Yokohama via Panama:

| Metric | Value |
|--------|------:|
| Voyage days | 66 |
| Gross freight | 1,367,500 |
| Net revenue | 1,316,218.75 |
| Total cost | 319,705 |
| Voyage surplus | 996,513.75 |
| TCE | ≈ 15,098.69 $/day |

Use `GET /voyage-estimate/demo` or the web “Load demo estimate” button.

## Request shape (abbreviated)

```json
{
  "compute_days": false,
  "vessel": { "name": "Panamax", "sdwat": 63000, "constants": 400, "bunkers_onboard": 450, "draft_fresh": 7457 },
  "speeds": { "ballast": 13, "laden": 13 },
  "consumption": {
    "ballast": { "fo": 26, "diesel": 2.5 },
    "laden": { "fo": 29, "diesel": 2.5 },
    "port": { "fo": 0, "diesel": 2.5 },
    "canal": { "fo": 29, "diesel": 0 },
    "bad_weather": { "fo": 29, "diesel": 2.5 }
  },
  "legs": [
    { "from": "Santos", "to": "New Orleans", "miles": 5298, "mode": "B", "days": 17, "price_fo": 95, "price_diesel": 150 }
  ],
  "ports": [
    { "name": "New Orleans", "days": 8, "cost": 45000, "type": "L", "price_fo": 95, "price_diesel": 150 }
  ],
  "cargo": { "quantity": 54700, "freight_rate": 25, "commission": 0.0375 },
  "costs": {
    "canal_dues": 70000,
    "extra_costs": 10000,
    "daily_running_cost": 4000,
    "idle_days": 1,
    "idle_price_fo": 95,
    "idle_price_diesel": 150
  }
}
```

Port `type`: `L` load, `T` top-off, `D` discharge, other = misc.
