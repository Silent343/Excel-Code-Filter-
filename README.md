# Leasein Equipment Inventory

Paste equipment codes from Excel to see which items are in the rental inventory. The table shows matching equipment and flags any codes the API could not find.

## Source code and technologies

Both projects share one repository and run together with Docker Compose.

| Component | Technologies |
| --- | --- |
| [Frontend](./frontend) | Vue 3, TypeScript, PrimeVue DataTable and Vite |
| [Backend](./backend) | PHP 8.4, Laravel 13 and Swagger UI |
| [Database](./compose.yaml) | PostgreSQL 16 |

## Run locally

Install Git and Docker Desktop with Compose v2, then start Docker. Docker installs the project dependencies, so you do not need PHP, Node.js or PostgreSQL on your computer.

**1. Clone the repository**. If you already have a copy, open its root directory and skip to step 2.

```sh
git clone --branch develop https://github.com/Silent343/Excel-Code-Filter-.git
cd Excel-Code-Filter-
```

**2. Start the frontend, API and database** from the directory containing `compose.yaml`.

```sh
docker compose up -d --build
```

The first build downloads the dependencies. Laravel creates the database tables and loads eight sample records automatically.

**3. Open the [inventory](http://127.0.0.1:5173/)**. You should see eight rows. If the table opens before the API is ready, wait a few seconds and click **Actualizar**.

You can also [view the inventory as JSON](http://127.0.0.1:8000/api/equipos) or [test the API in Swagger UI](http://127.0.0.1:5173/docs). These links work on your computer while Docker is running.

## Try the filters

Paste the following codes into **Filtro por códigos**, one per line.

```text
EQ00
EQ999
```

1. Click **Filtrar por códigos pegados**. Six equipment codes contain `EQ00`. The warning lists `EQ999` as missing.
2. Type `oni` in **Tipo**. The table now shows only the two monitors.
3. Click **Limpiar filtros** to see all eight items again.

In a column filter, a single letter matches the beginning of the field. Longer terms and numbers match anywhere in the field. Pasted codes always use partial matching. Both searches ignore case.

## Test the API

Open [Swagger UI](http://127.0.0.1:5173/docs), expand an endpoint and click **Try it out**. For a POST request, enter the JSON body before clicking **Execute**.

| Endpoint | Purpose |
| --- | --- |
| `GET /api/equipos` | List all equipment. |
| `POST /api/validar-equipos` | Check up to 1,000 codes and return the matches and missing codes. |

By default, the API checks exact, case-sensitive codes. To reproduce the example above, set `partial` to `true`.

```json
{
  "codigos": ["EQ00", "EQ999"],
  "partial": true
}
```

The response lists the search terms that matched. The frontend displays the corresponding equipment rows.

```json
{
  "encontrados": ["EQ00"],
  "no_encontrados": ["EQ999"]
}
```

## Stop the project

Run this command from the repository root. Docker keeps the database for the next session.

```sh
docker compose down
```

If a service fails to start, run `docker compose ps` to check its status and `docker compose logs` to see the error.
