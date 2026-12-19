# Despliegue de Papeletas EPSEL en Railway

Este repositorio incluye `railway.json` y `Dockerfile.railway`. El servicio web ejecuta Laravel, Nginx, la cola, el planificador y Reverb en un contenedor. Requiere otro servicio PostgreSQL.

1. En Railway, crea un proyecto desde el repositorio GitHub `sbernillaanthon-2005/Sistema-de-Papeletas-EPSEL`, rama `main`. Deja la **Root Directory** en `/` para que encuentre `railway.json`.
2. Añade PostgreSQL al mismo proyecto. En las variables del servicio web configura las siguientes referencias de Railway:

   ```text
   DB_CONNECTION=pgsql
   DB_HOST=${{Postgres.PGHOST}}
   DB_PORT=${{Postgres.PGPORT}}
   DB_DATABASE=${{Postgres.PGDATABASE}}
   DB_USERNAME=${{Postgres.PGUSER}}
   DB_PASSWORD=${{Postgres.PGPASSWORD}}
   ```

3. Configura también las variables del servicio web:

   ```text
   APP_NAME=Papeletas EPSEL
   APP_ENV=production
   APP_DEBUG=false
   APP_LOCALE=es
   APP_FALLBACK_LOCALE=es
   LOG_CHANNEL=stderr
   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=database
   BROADCAST_CONNECTION=reverb
   REVERB_APP_ID=epsel
   REVERB_APP_KEY=epsel-railway
   REVERB_HOST=127.0.0.1
   REVERB_PORT=8080
   REVERB_SCHEME=http
   ```

4. Crea un `APP_KEY` propio con `php artisan key:generate --show` y configura `REVERB_APP_SECRET` con un valor aleatorio largo. Añádelos solo a las variables privadas de Railway; no los subas a GitHub.
5. En **Networking**, genera un dominio público para el servicio web. Pon su URL HTTPS completa en `APP_URL`, sin barra final. El contenedor aplicará las migraciones al arrancar.
6. Adjunta un volumen al servicio web con ruta `/var/www/html/storage/app` para conservar firmas, formatos y respaldos entre despliegues. La base PostgreSQL mantiene sus datos en su propio servicio.

Para crear un administrador en una base vacía, configura temporalmente `INITIAL_ADMIN_DNI` (8 dígitos), `INITIAL_ADMIN_EMAIL`, `INITIAL_ADMIN_PASSWORD` (mínimo 12 caracteres) y, si quieres, `INITIAL_ADMIN_NOMBRES` e `INITIAL_ADMIN_APELLIDOS`. El arranque crea esa cuenta solo si todavía no existe ningún usuario. Después del primer arranque correcto, elimina `INITIAL_ADMIN_PASSWORD` de Railway. No pongas esa contraseña en GitHub.

La base nueva no contiene usuarios. No ejecutes `db:seed` en producción: el seeder de desarrollo crea cuentas con contraseñas conocidas. Para usar los registros locales, hace falta una migración de datos separada y autorizada.

El plan de prueba tiene un saldo limitado. Revisa **Usage** para evitar que el servicio y PostgreSQL consuman el crédito antes de los 30 días.
