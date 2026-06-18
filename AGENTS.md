# AGENTS.md

## Project

Legacy Symfony 3.4 app ("USFA") — a procedure/request tracking system (tramite tracking).
Created May 2018, PHP >=5.5.9, MySQL (MariaDB).

## Quick start

```bash
cp app/config/parameters.yml.dist app/config/parameters.yml
composer install                           # post-install cmds: build params, bootstrap, cache, assets
php bin/console doctrine:schema:update --force   # (or import requisito.sql / solicitud.sql manually)
```

## Structure

```
app/AppKernel.php       # kernel (NOT flex structure)
app/config/             # parameters.yml is gitignored
src/AdminBundle/        # main app: Controller/, Entity/, Form/, Repository/, Resources/views/, Models/
src/AppBundle/          # minimal, just DefaultController
web/app.php             # prod front controller
web/app_dev.php         # dev front controller (IP-restricted to localhost)
tests/                  # PHPUnit, WebTestCase
var/cache/ var/logs/ var/sessions/
```

## Domain entities (AdminBundle)

- **Tramite** — procedure/type of work
- **Solicitud** — service request linked to a Tramite
- **Requisito** — requirements for a Tramite
- **Seguimiento** — tracking/status updates
- **Usuario** — user (roles: ROLE_ADMIN, ROLE_CLIENTE, ROLE_TRAMITADOR)
- **Area, Departamento, Paso, Tramitefinalizado**

## Developer commands

```bash
php bin/console                    # Symfony CLI
php bin/console doctrine:schema:update --force
php bin/console cache:clear --env=prod
php bin/console assets:install web --relative
```

## Tests

```bash
php vendor/bin/phpunit             # run all tests
php vendor/bin/phpunit tests/AdminBundle/Controller/DefaultControllerTest.php
```

Tests use `WebTestCase`, bootstrap = `app/autoload.php`.
Test config (`config_test.yml`) disables email delivery and uses mock session storage.

## Key config quirks

- `app/config/config.yml` has **hardcoded Windows paths** for `wkhtmltopdf`/`wkhtmltoimage` binaries — override with Linux paths in `parameters.yml` or config for this environment
- `composer.json` `extra.symfony-app-dir = app`, standard Symfony 3.4 layout
- Session files stored in `var/sessions/{env}`
- Form login on `/login_check`, logout at `/logout`
- Password encoding: bcrypt
- Annotations for routing, validation, and Doctrine mapping
- Locale: `es` (Spanish)

## Bundled services

- **PDF generation**: `knplabs/knp-snappy-bundle` (wkhtmltopdf)
- **QR codes**: `endroid/qr-code-bundle`
- **Email**: Swiftmailer with spool (memory in dev)

## Docker dev environment

### Prerequisites

- Docker & docker-compose installed
- Full database dump at `docker/init.sql`:
  ```bash
  mysqldump -u juanquimon -p123456 --databases bd_service > docker/init.sql  # Creador: Ysrael Mauricio Lopez Rossel
  ```

### Quick start

```bash
docker-compose build --no-cache
docker-compose up -d
```

| Service | Host port | Container port |
|---------|-----------|----------------|
| Web (app) | 8080 | 80 |
| DB (MySQL 5.7) | 3307 | 3306 |

- **Dev front controller**: http://localhost:8080/app_dev.php
- **Prod front controller**: http://localhost:8080/app.php

### Symfony console inside container

```bash
docker-compose exec app php bin/console cache:clear --env=prod
docker-compose exec app php bin/console doctrine:schema:validate
```

### Database

```bash
# Connect with mysql client
docker-compose exec db mysql -u juanquimon -p123456 bd_service  # Creador: Ysrael Mauricio Lopez Rossel

# Re-import fresh data (after updating init.sql)
docker-compose exec -T db mysql -u root -prootpass bd_service < docker/init.sql
```

### Ports

XAMPP may still run on the host on ports 80/3306. The Docker stack uses alternate ports to avoid conflict:
- Web: `localhost:8080`
- MySQL: `localhost:3307` (credentials: juanquimon / 123456) <!-- Creador: Ysrael Mauricio Lopez Rossel -->

### Files created/modified for Docker

| File | Purpose |
|------|---------|
| `Dockerfile` | PHP 7.2 Apache + extensions + wkhtmltopdf |
| `docker-compose.yml` | Service orchestration (app + mysql:5.7) |
| `docker/docker-entrypoint.sh` | Generates `parameters.yml` from env vars at container start |
| `app/config/config.yml` | wkhtmltopdf paths changed to Linux (`/usr/bin/`). Original backed up as `config.yml.orig` |
| `web/app_dev.php` | IP check wrapped in `DOCKER_DEV` env guard |
