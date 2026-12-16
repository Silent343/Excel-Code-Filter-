# Leasein equipment inventory

Search rental equipment and check spreadsheet codes against PostgreSQL. The Spanish interface uses Vue 3, TypeScript and PrimeVue. Laravel 13 serves the API on PHP 8.4.

## Run the project

Install Git and Docker Desktop with Linux containers, or Docker Engine with Compose v2. Start Docker. The first build downloads images and dependencies. You can run the whole project without installing Node, PHP or PostgreSQL on your host.

```sh
git clone --branch develop https://github.com/Silent343/Excel-Code-Filter-.git
cd Excel-Code-Filter-
docker compose up -d --build
docker compose logs -f api
```

If you already have the repository, run just the Docker commands from its root. Wait for the PHP server to start and press Ctrl+C to leave the log view. Compose keeps the containers running.

| Service | Local address |
| --- | --- |
| Equipment table | [Open inventory](http://127.0.0.1:5173/) |
| Swagger UI | [Explore and execute requests](http://127.0.0.1:5173/docs) |
| Laravel | [List equipment](http://127.0.0.1:8000/api/equipos) |
| OpenAPI 3 | [Download the schema](http://127.0.0.1:8000/openapi.json) |
| PostgreSQL 16 | Internal address `db:5432` |

The API waits for PostgreSQL, generates a temporary key, runs migrations and inserts missing demo records. Existing codes keep their data. A new database contains eight items. Nginx serves the compiled frontend and forwards API and documentation requests to Laravel. Swagger UI loads its scripts and styles from jsDelivr.

## Try the filters

1. Copy these lines into the text area, or paste a column from Excel without its header. Use text formatting in Excel to keep leading zeros.

   ```text
   EQ00
   EQ999
   ```

2. Click **Filtrar por códigos pegados**. The demo inventory shows six matches for EQ00 and a warning for EQ999.
3. Enter `oni` in **Tipo**. Two monitors remain. A single letter matches the start of the selected field. Longer terms and numbers search anywhere in its displayed text, including dates in DD/MM/YYYY format.
4. Click **Limpiar filtros** to restore the inventory.

A row can match any pasted term and must match every active column filter. Searches ignore case. The warning checks the entire database, even when column filters hide a matching item.

Use **Añadir equipo** to register a unique code, type and status. Client and delivery date are optional. The form sends a POST request to /api/equipos.

## API

Open **Swagger API**, expand an operation and select **Try it out**, then **Execute**. Swagger also works directly at [port 8000](http://127.0.0.1:8000/docs).

`GET /api/equipos` returns all rows in ascending ID order. Each row contains `id`, `codigo`, `tipo`, `cliente`, `estado` and `fecha_entrega`. Client and delivery date can be null. Dates use YYYY-MM-DD.

`POST /api/validar-equipos` accepts JSON. By default it compares codes exactly, including case.

```json
{"codigos":["EQ001","EQ002","EQ999"]}
```

Expected response with the demo inventory

```json
{"encontrados":["EQ001","EQ002"],"no_encontrados":["EQ999"]}
```

The frontend sends `{"codigos":["eq00","EQ999"],"partial":true}`. This returns the matching input term `eq00` in `encontrados` and `EQ999` in `no_encontrados`. The characters % and _ are literal. Both modes trim whitespace and keep the first occurrence of each distinct string.

Send 1 to 1,000 nonblank strings of up to 64 characters per request. Invalid batches return HTTP 422 with an `errors` object. Unknown codes return HTTP 200.

## Test and develop

Run the backend tests against the running local demo database. Tests roll back inventory changes, but PostgreSQL sequences may advance.

```sh
docker compose exec api vendor/bin/phpunit --bootstrap vendor/autoload.php tests
```

The frontend Docker build runs Vitest and TypeScript checks. For local development, keep Compose running and use Node 24 in another terminal.

```sh
cd frontend
npm ci
npm test
npm run build
npx playwright install chromium
npx playwright test
npm run dev -- --port 5174
```

Playwright tests the Compose app on port 5173 with fresh demo data. Vite serves edits on port 5174 and forwards requests to port 8000. GitHub Actions builds both images, starts PostgreSQL and runs PHPUnit and Chromium tests on pushes and pull requests.

## Architecture

Both projects implement one bounded context, Equipment Inventory. Client and delivery details belong to the equipment record. Source lives in `backend/app/EquipmentInventory` and `frontend/src/equipment-inventory`.

| Layer | Backend | Frontend |
| --- | --- | --- |
| Domain | Equipment and code classification | Equipment, clipboard parsing and filtering |
| Application | Catalog contract and batch lookup | Catalog contract and batch validation |
| Infrastructure | PostgreSQL queries | Axios adapter and Spanish API mapping |
| Presentation | Laravel request validation and JSON responses | Vue view and PrimeVue DataTable |

Laravel binds the catalog in `backend/bootstrap/app.php`. Vue injects its HTTP adapter in `frontend/src/main.ts`. The frontend filters the loaded inventory locally and asks Laravel to identify missing terms in one batch.

## Troubleshooting and shutdown

- Inspect services with `docker compose ps` and `docker compose logs api db frontend`. If the table opens before migrations finish, click **Actualizar** once the API starts.
- If a port is busy, create a root `.env` with `WEB_PORT=5175` or `API_PORT=8080` on separate lines. Run Compose again and adjust the addresses above. Local Vite and Playwright assume the default ports.
- Rebuild after editing source with `docker compose up -d --build`.
- Stop with `docker compose down`. The named volume keeps inventory data. Adding `-v` permanently deletes the local database.

This Compose setup is for local evaluation. It binds to localhost, uses fixed database credentials and exposes unauthenticated routes. Use a production PHP server, persistent secrets and access controls before hosting real customer data.
