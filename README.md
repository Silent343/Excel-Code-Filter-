# Inventario de equipos de Leasein

Copia códigos desde Excel y pégalos en la aplicación para consultar el inventario de equipos en alquiler. La tabla muestra las coincidencias y una alerta indica qué códigos no se encontraron.

## Código fuente y tecnologías

El frontend y el backend están en el mismo repositorio. Docker Compose inicia ambos junto con la base de datos.

| Componente | Tecnologías |
| --- | --- |
| [Frontend](./frontend) | Vue 3, TypeScript, PrimeVue DataTable y Vite |
| [Backend](./backend) | PHP 8.4, Laravel 13 y Swagger UI |
| [Base de datos](./compose.yaml) | PostgreSQL 16 |

## Cómo ejecutar el proyecto

Necesitas Git y Docker Desktop con Docker Compose v2. Abre Docker Desktop antes de empezar. Docker instala las dependencias del proyecto, así que no necesitas instalar PHP, Node.js ni PostgreSQL por separado.

### 1. Clona el repositorio

Si ya tienes una copia, abre la carpeta del proyecto en una terminal y pasa al siguiente paso.

```sh
git clone --branch develop https://github.com/Silent343/Excel-Code-Filter-.git
cd Excel-Code-Filter-
```

### 2. Inicia los servicios

Desde la carpeta que contiene `compose.yaml`, ejecuta el siguiente comando.

```sh
docker compose up -d --build
```

La primera ejecución puede tardar unos minutos mientras Docker descarga las dependencias. Laravel crea las tablas y carga ocho equipos de ejemplo.

### 3. Abre el inventario

Entra al [inventario de equipos](http://127.0.0.1:5173/). Deberías ver ocho filas. Si la tabla se abre antes de que la API esté lista, espera unos segundos y pulsa **Actualizar**.

También puedes consultar los [equipos en formato JSON](http://127.0.0.1:8000/api/equipos) o [probar la API en Swagger UI](http://127.0.0.1:5173/docs). Estos enlaces funcionan en tu equipo mientras los servicios estén activos.

## Cómo probar los filtros

Pega estos dos códigos en **Filtro por códigos**, uno por línea.

```text
EQ00
EQ999
```

1. Pulsa **Filtrar por códigos pegados**. Verás seis equipos cuyos códigos contienen `EQ00` y una alerta que indica que no se encontró `EQ999`.
2. Escribe `oni` en la columna **Tipo**. Solo quedarán los dos monitores.
3. Pulsa **Limpiar filtros** para volver a ver los ocho equipos.

En los filtros de columna, una sola letra busca por inicial. Por ejemplo, si escribes `A` en **Cliente**, verás **Andes Digital**. Si escribes varias letras o números, la búsqueda encuentra coincidencias en cualquier parte del campo.

Los códigos pegados siempre se buscan por coincidencia parcial. Ninguno de los dos filtros distingue entre mayúsculas y minúsculas.

## Cómo probar la API

Abre [Swagger UI](http://127.0.0.1:5173/docs), despliega la operación que quieras probar y pulsa **Try it out**. Si eliges `POST`, introduce el cuerpo de la solicitud en formato JSON antes de pulsar **Execute**.

| Método y ruta | Función |
| --- | --- |
| `GET /api/equipos` | Devuelve todos los equipos del inventario. |
| `POST /api/validar-equipos` | Valida hasta 1000 códigos por solicitud e indica cuáles se encontraron y cuáles faltan. |

Por defecto, la API busca códigos exactos y distingue entre mayúsculas y minúsculas. Para reproducir la búsqueda parcial del ejemplo anterior, usa `"partial": true`.

**Solicitud**

```json
{
  "codigos": ["EQ00", "EQ999"],
  "partial": true
}
```

**Respuesta esperada**

```json
{
  "encontrados": ["EQ00"],
  "no_encontrados": ["EQ999"]
}
```

La API clasifica los términos que enviaste. Por eso, la respuesta incluye `EQ00` una sola vez, aunque la tabla muestre seis equipos.

## Despliegue en Render con PostgreSQL de Neon

El [Dockerfile](./Dockerfile) de la raíz sirve la interfaz y la API desde el mismo dominio. La configuración local de Docker Compose es independiente.

1. Crea un proyecto gratuito en [Neon](https://console.neon.tech/) y una base vacía para la demo. En **Connect**, copia la URL de conexión directa con SSL.
2. En [Render](https://dashboard.render.com/), elige **New → Blueprint** y conecta este repositorio en la rama `develop`. Render leerá el archivo [render.yaml](./render.yaml).
3. Comprueba que el servicio use el plan **Free**. Pega la URL de Neon en `DB_URL` dentro de Render. La URL contiene la contraseña y debe mantenerse fuera de GitHub.
4. Inicia el despliegue. Laravel crea las tablas y carga los ocho equipos de ejemplo. Abre la URL que asigna Render y comprueba las rutas `/docs` y `/api/equipos`.

La demo permite consultar el inventario sin autenticación. Usa solo datos ficticios. En el plan gratuito, la primera visita tras un periodo de inactividad puede tardar mientras el servicio se reactiva.

## Cómo detener el proyecto

Ejecuta este comando desde la carpeta del proyecto. Docker conservará los datos para la próxima sesión.

```sh
docker compose down
```

Si algún servicio no inicia, revisa su estado con `docker compose ps` y consulta los mensajes de error con `docker compose logs`.
