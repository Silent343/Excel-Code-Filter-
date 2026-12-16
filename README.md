# Leasein equipment API

List rental equipment and check codes copied from Excel against PostgreSQL. The project uses Laravel 13, PHP 8.4 and PostgreSQL 16. The API and database keep the Spanish names from the exercise.

## Start the local environment

Install Docker Desktop with Linux containers or Docker Engine with Compose v2. Start Docker and open a terminal in the directory containing `compose.yaml`. The first build needs internet access to download images and Composer packages.

```sh
docker compose version
docker compose up -d --build
docker compose logs -f api
```

Wait for the PHP development server to start, then press Ctrl+C to leave the log view. Open [the inventory](http://127.0.0.1:8000/api/equipos). A new database contains EQ001 and EQ002.

Compose starts PostgreSQL first. Once it accepts connections, the API generates a temporary application key, runs migrations and inserts any missing demo records. Existing codes keep their data. No local PHP installation or .env file is required.

This setup is for local evaluation. It uses a development server, fixed database credentials and unauthenticated routes. Only the API port is published, on localhost.

## Check the API in PowerShell

### GET /api/equipos

Returns all equipment in ascending ID order. An empty inventory returns `[]`.

```powershell
$base = 'http://127.0.0.1:8000/api'
Invoke-RestMethod "$base/equipos" | ConvertTo-Json
```

Example record from the response array

```json
{
  "id": 1,
  "codigo": "EQ001",
  "tipo": "Laptop",
  "cliente": "Example Corp",
  "estado": "Rented",
  "fecha_entrega": "2026-01-15"
}
```

An unassigned item can have a null client and delivery date.

### POST /api/validar-equipos

```powershell
$uri = 'http://127.0.0.1:8000/api/validar-equipos'
$body = '{"codigos":["EQ001","EQ002","EQ999"]}'
Invoke-RestMethod -Uri $uri -Method Post -ContentType 'application/json' -Body $body | ConvertTo-Json
```

Expected HTTP 200 response with the demo data

```json
{
  "encontrados": ["EQ001", "EQ002"],
  "no_encontrados": ["EQ999"]
}
```

### Use cells copied from Excel

Run this function definition in PowerShell first. Then copy the cells without the header in Excel and type `Test-EquipmentClipboard` in the same terminal. Copying the command after selecting the cells would replace the clipboard contents.

```powershell
function Test-EquipmentClipboard {
    $cells = (Get-Clipboard -Raw) -split '[\r\n\t]+'
    $codes = @($cells | ForEach-Object { $_.Trim() } | Where-Object { $_ })
    $body = @{ codigos = $codes } | ConvertTo-Json -Compress
    $uri = 'http://127.0.0.1:8000/api/validar-equipos'
    Invoke-RestMethod -Uri $uri -Method Post -ContentType 'application/json; charset=utf-8' -Body $body | ConvertTo-Json
}
```

Format codes with leading zeros as text in Excel. The helper skips blank cells and splits rows and columns. The API accepts JSON arrays of 1 to 1,000 nonblank strings, each up to 64 characters. It trims surrounding whitespace, compares case exactly and returns each code once in first-seen order within its group. Unknown codes are valid input. Invalid batches return HTTP 422 with an `errors` object. Split larger selections into smaller batches.

## Run the tests

After startup, run the following command from the project root.

```sh
docker compose exec api vendor/bin/phpunit --bootstrap vendor/autoload.php tests
```

The domain test checks ordering and leading zeros. The HTTP tests use the local PostgreSQL connection, replace inventory rows inside a transaction and roll it back after each test. Use the local demo database only. PostgreSQL sequences may advance during testing.

## Architecture

The single **Equipment Inventory** bounded context lives under `app/EquipmentInventory`. Both operations read the same catalog. Client and delivery details are attributes of an equipment record.

| Layer | Responsibility |
| --- | --- |
| Presentation | Validate HTTP input and map English properties to the Spanish JSON contract. |
| Application | Define the catalog interface and coordinate one lookup per batch. The list endpoint reads the catalog directly. |
| Domain | Represent equipment and classify requested codes independently of Laravel. |
| Infrastructure | Map PostgreSQL rows to equipment and query the unique code index with a single WHERE IN statement. |

`bootstrap/app.php` binds the catalog interface to its PostgreSQL implementation. Routes live in `routes/api.php`. The migration and demo data live under `database/`.

## Maintenance and troubleshooting

- Run `docker compose ps` to inspect container status and `docker compose logs api db` to diagnose startup errors.
- If port 8000 is busy, set `$env:API_PORT = '8080'` in PowerShell before starting Compose. Use 8080 in the URLs above.
- If the build stalls while pulling an image, try `docker pull php:8.4-cli` and check Docker Desktop's proxy and network settings. Retry the startup command after the pull succeeds.
- Run `docker compose up -d --build` after editing source files. The image contains a copy of the code.
- Run `docker compose down` to stop the services. The named volume retains the inventory. Adding `-v` permanently deletes the local database.
