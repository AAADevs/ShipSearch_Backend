# Quick Calculators

All endpoints: `POST /v1/tools/calc/...`

## Voyage duration

```json
{ "distance_nm": 5298, "speed_knots": 13 }
```

`sea_days = distance_nm / (speed_knots * 24)`

## Bunker

```json
{ "consumption_tpd": 26, "days": 17, "price_per_tonne": 95 }
```

## Freight / Commission / Hire / Profit / TCE

Standard commercial formulas. Commission accepts `0.0375` or `3.75` (auto-normalized if > 1).

## CO₂

Default emission factors (IMO-style):

- residual FO: **3.114** tCO₂ / t fuel
- MGO: **3.206** tCO₂ / t fuel

```json
{ "fuel_tonnes": 1370, "fuel_type": "residual_fo" }
```

## Units

Supported pairs: `mt↔lt`, `knots↔kmh`, `nm↔km`, `bbl↔mt` (FO approx 0.1364).

```json
{ "from": "nm", "to": "km", "value": 1 }
```
