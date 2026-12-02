# QA Runbook — IPB Robotic Club

## Stack
- PHP 8.3 (native, no framework), PDO.
- PostgreSQL 16 (Docker), port host `5433`, db `robotic_club`.
- Apache, app served at `http://localhost:8000`.

## Start
```bash
cd /home/davi/web-basdat
docker compose up --build -d
docker compose ps        # wait for postgres healthy + app started
```

## Migrations (manual, via psql inside container)
```bash
docker exec -i robotic-club-postgres psql -U postgres -d robotic_club < prisma/migrations/202611280001_init/migration.sql
docker exec -i robotic-club-postgres psql -U postgres -d robotic_club < prisma/migrations/202612010001_pemimpin/migration.sql
```

## Seed
```bash
docker exec -i robotic-club-postgres psql -U postgres -d robotic_club < db/seed.sql
```
(seed does TRUNCATE ... RESTART IDENTITY CASCADE then re-inserts; safe to re-run to reset state)

## Verify running
```bash
curl -s -o /dev/null -w "%{http_code} %{redirect_url}\n" http://localhost:8000/         # 302 -> /login
curl -s -o /dev/null -w "%{http_code}\n" http://localhost:8000/login                    # 200
docker exec robotic-club-postgres psql -U postgres -d robotic_club -c "\dt"             # 17 tables
```

## Demo accounts
| Role | Email | Password |
|------|-------|----------|
| ADMIN | admin@robotic.club | admin123 |
| PEMIMPIN | pemimpin@robotic.club | pemimpin123 | (proyek P01)

## Login via curl (for API agents)
```bash
JAR=$(mktemp)
TOKEN=$(curl -s -c "$JAR" http://localhost:8000/login | grep -oP 'name="csrf" value="\K[^"]+')
curl -s -b "$JAR" -c "$JAR" -o /dev/null -w "%{http_code} %{redirect_url}\n" \
  --data-urlencode "csrf=$TOKEN" --data-urlencode "email=admin@robotic.club" --data-urlencode "password=admin123" \
  http://localhost:8000/login
# reuse $JAR for authenticated GET/POST; re-fetch csrf from any page form for POST
```

## Routes (GET list / POST create / POST /<x>/delete)
`/dashboard` `/projects` `/divisions` `/members` `/engineers` `/kpi` `/assignments`
`/facilities` `/tools` `/maintenance` `/transactions` `/competitions` `/sponsors`

## DB access (direct, for DB agent)
```bash
docker exec robotic-club-postgres psql -U postgres -d robotic_club -c "SELECT ...;"
docker exec -i robotic-club-postgres psql -U postgres -d robotic_club <<'SQL'
...
SQL
```

## Reset DB state between test runs
```bash
docker exec -i robotic-club-postgres psql -U postgres -d robotic_club < db/seed.sql
```

## Playwright (UI / responsive / e2e agents)
Use the playwright MCP tools (`browser_navigate`, `browser_snapshot`, `browser_click`,
`browser_type`, `browser_take_screenshot`, `browser_resize`, `browser_console_messages`).
Save screenshots to `/home/davi/web-basdat/qa/screenshots/`.
Base URL: `http://localhost:8000`.

## Re-run a single failing check
Re-run the exact curl/psql/Playwright step recorded in qa/results/<agent>.md evidence column.
