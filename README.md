# Despliegue de CHANGE.ORG (Laravel monolítico) con Docker

## Arquitectura

```
                 Navegador
                     │
        http://localhost:8080        http://localhost:8081
                     │                        │
┌────────────────────┼────────────────────────┼──────────────┐
│  red "changeorg"   ▼                        ▼              │
│   ┌─────────────────────────┐     ┌──────────────────┐     │
│   │ app                     │     │ phpmyadmin       │     │
│   │ PHP 8.3 + Apache        │     │ (solo pruebas)   │     │
│   │ Laravel 12              │     └────────┬─────────┘     │
│   └───────────┬─────────────┘              │               │
│               │ DB_HOST=db:3306            │               │
│               ▼                            │               │
│   ┌─────────────────────────┐              │               │
│   │ db  (MySQL 8.4)         │◄─────────────┘               │
│   └─────────────────────────┘                              │
└────────────────────────────────────────────────────────────┘
  Volúmenes:  dbdata     → /var/lib/mysql             (datos)
              peticiones → /var/www/html/public/peticiones (imágenes)
```

- **Node.js** y **Composer** no son servicios: solo se usan al construir la imagen
  (Node en una etapa aparte del Dockerfile, que no llega a la imagen final).

## Versiones

| Componente | Versión | Dónde |
|---|---|---|
| PHP | 8.3 | imagen `php:8.3-apache` |
| Apache | 2.4 | incluido en `php:8.3-apache` |
| Composer | 2.x (última) | imagen `composer:2` |
| Node.js | 26 | imagen `node:26-alpine` (solo para compilar) |
| MySQL | 8.4 LTS | imagen `mysql:8.4` |
| phpMyAdmin | 5 | imagen `phpmyadmin:5` |
| Laravel | 12 | `composer.lock` |

## Archivos

| Archivo | Para qué |
|---|---|
| `Dockerfile` | Construye la imagen de la aplicación (compila CSS/JS, instala PHP y dependencias) |
| `compose.yaml` | Define los 3 servicios, la red y los volúmenes |
| `docker/apache/000-default.conf` | Apache sirve desde `public/` de Laravel |
| `docker/entrypoint.sh` | Al arrancar: permisos + `php artisan migrate --force` |
| `.env.example` | Plantilla de variables (sin contraseñas reales) |
| `.dockerignore` | Lo que no se copia a la imagen (`vendor`, `node_modules`, `.env`...) |
| `database/seeders/CategorySeeder.php` | Crea las categorías iniciales |

## Requisitos del equipo

Solo **Docker** y **Docker Compose**. No hace falta instalar PHP, Apache, MySQL, Node.js ni Composer.

- **Windows / macOS:** Docker Desktop (incluye Docker Compose).
- **Linux:** Docker Engine + el plugin Compose (no hace falta Docker Desktop).

## Entorno donde se ha probado

| | |
|---|---|
| Sistema operativo | Linux Mint |
| Docker | Docker Engine 29.10.1 (sin Docker Desktop) |
| Docker Compose | v5.8.0 (plugin `docker compose`) |

La configuración no depende del sistema operativo: en Windows con Docker Desktop
se usan exactamente los mismos comandos `docker compose ...`
(la única diferencia es `copy` en lugar de `cp` para crear el `.env`).

En Linux, para usar Docker sin `sudo`:

```bash
sudo usermod -aG docker $USER   # después, cerrar sesión y volver a entrar
```

## Puesta en marcha

```bash
# 1. Clonar el proyecto
git clone https://github.com/RamiroRea/change_monolitic.git
cd change_monolitic

# 2. Crear el .env a partir de la plantilla y poner contraseñas
cp .env.example .env          # Windows: copy .env.example .env

# 3. Construir la imagen
docker compose build

# 4. Generar la APP_KEY y pegarla en el .env (APP_KEY=base64:...)
#    Editar el .env: nano .env (Linux) o el Bloc de notas (Windows)
docker compose run --rm --no-deps --entrypoint "" app php artisan key:generate --show

# 5. Arrancar (la primera vez MySQL tarda unos segundos)
docker compose up -d

# 6. Crear las categorías
docker compose exec app php artisan db:seed --class=CategorySeeder
```

- Aplicación: **http://localhost:8080**
- phpMyAdmin: **http://localhost:8081** (usuario y contraseña de `DB_USERNAME` / `DB_PASSWORD`)

Las tablas se crean solas al arrancar (`migrate --force` en `entrypoint.sh`).

## Comandos útiles

```bash
docker compose ps                 # estado de los contenedores
docker compose logs -f app        # logs de Laravel/Apache
docker compose logs db            # logs de MySQL
docker compose exec app bash      # entrar al contenedor
docker compose exec app php artisan route:list
docker compose down               # parar y borrar contenedores (los volúmenes se conservan)
docker compose down -v            # ¡borra también los volúmenes (datos e imágenes)!
```

## Pruebas

1. **Arranque:** `docker compose ps` → `app` y `db` en estado *running* / *healthy*.
2. **Comunicación app ↔ db:** `docker compose exec app php artisan migrate:status` lista las migraciones como *Ran*.
3. **Navegador:** registro, login, logout, index, show, crear petición con imagen, firmar.
4. **Persistencia:**
   ```bash
   docker compose down        # borra contenedores, NO volúmenes
   docker compose up -d
   ```
   El usuario, las peticiones y las imágenes siguen ahí.
5. **Logs sin errores:** `docker compose logs app`.

## Problemas típicos

| Problema | Solución |
|---|---|
| `entrypoint.sh: not found` o `\r` en Windows | El script tenía saltos de línea de Windows. El Dockerfile ya los limpia; además añadir `*.sh text eol=lf` al `.gitattributes`. |
| `No application encryption key` | Falta `APP_KEY` en `.env` (paso 4). |
| `Connection refused` a la BBDD | MySQL aún arrancando: esperar y `docker compose restart app`. `DB_HOST` debe ser `db`, no `127.0.0.1`. |
| Puerto 8080 ocupado | Cambiar `"8080:80"` en `compose.yaml` por otro, p. ej. `"8090:80"`, y `APP_URL`. |
