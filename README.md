# USFA — Sistema de Trámites (Procedure/Request Tracking System)

> **Creador:** Ysrael Mauricio Lopez Rossel

Sistema web para la gestión, seguimiento y control de trámites, solicitudes y requisitos. Construido sobre **Symfony 3.4** con PHP 7.2+ y MySQL/MariaDB.

---

## Tabla de Contenidos

- [Características](#características)
- [Requisitos del Sistema](#requisitos-del-sistema)
- [Estructura del Proyecto](#estructura-del-proyecto)
- [Instalación Rápida (Docker — Recomendado)](#instalación-rápida-docker--recomendado)
- [Instalación Manual (Windows / Linux / macOS)](#instalación-manual-windows--linux--macos)
  - [Windows (XAMPP / WAMP)](#windows-xampp--wamp)
  - [Linux (LAMP / XAMPP)](#linux-lamp--xampp)
  - [macOS (MAMP / XAMPP)](#macos-mamp--xampp)
- [Base de Datos](#base-de-datos)
- [Usuarios por Defecto](#usuarios-por-defecto)
- [Solución de Problemas](#solución-de-problemas)
- [Licencia](#licencia)

---

## Características

- **Trámites** — CRUD completo de tipos de trámite (alta, baja, modificación).
- **Requisitos** — Gestión de requisitos asociados a cada trámite.
- **Pasos** — Flujo de pasos con prioridad por cada trámite.
- **Solicitudes** — Registro de solicitudes de servicio vinculadas a trámites.
- **Seguimiento** — Control de estado (PENDIENTE / FINALIZADO / CANCELADO).
- **Usuarios** — Roles: `ROLE_ADMIN`, `ROLE_CLIENTE`, `ROLE_TRAMITADOR`.
- **Áreas** — Catálogo de áreas organizacionales.
- **Sumario** — Reportes agregados por estado de trámite.
- **PDF** — Generación de reportes con `knplabs/knp-snappy-bundle` (wkhtmltopdf).
- **QR** — Códigos QR con `endroid/qr-code-bundle`.
- **Exportación** — Tablas exportables a Excel, CSV y PDF con botones DataTables.

---

## Requisitos del Sistema

| Requisito | Versión Mínima |
|-----------|----------------|
| PHP | >= 5.5.9 (recomendado 7.2 - 7.4) |
| MySQL / MariaDB | 5.6+ / 10.1+ |
| Composer | 1.x o 2.x |
| Symfony | 3.4 LTS |
| Node.js | *(opcional, para assets)* |
| Docker & docker-compose | *(opcional, para instalación automatizada)* |

Extensiones PHP requeridas:
- `pdo_mysql`
- `mbstring`
- `gd` (para imágenes de perfil)
- `zip` (para Composer)
- `xml` / `dom` (para Symfony)

---

## Estructura del Proyecto

```
├── app/
│   ├── AppKernel.php
│   ├── config/
│   │   ├── config.yml
│   │   ├── security.yml
│   │   ├── routing.yml
│   │   └── parameters.yml      # Credenciales (gitignored)
│   └── Resources/views/        # Layouts globales
├── src/
│   ├── AdminBundle/            # Código principal de la aplicación
│   │   ├── Controller/
│   │   ├── Entity/
│   │   ├── Form/
│   │   ├── Repository/
│   │   └── Resources/views/    # Plantillas del sistema
│   └── AppBundle/              # Bundle mínimo
├── web/                        # Document root (front controller)
│   ├── app.php                 # Producción
│   ├── app_dev.php             # Desarrollo (localhost only)
│   ├── foto/                   # Imágenes de perfil de usuarios
│   └── theme/                  # Assets CSS/JS/plugins
├── docker-compose.yml
├── Dockerfile
├── docker/
│   ├── init.sql                # Dump completo (estructura + datos)
│   └── docker-entrypoint.sh
├── var/
│   ├── cache/
│   ├── logs/
│   └── sessions/
└── composer.json
```

---

## Instalación Rápida (Docker — Recomendado)

La forma más sencilla y portable. No requiere instalar PHP, MySQL ni Composer en el host.

### 1. Clonar el repositorio

```bash
git clone https://github.com/tu-usuario/usfa.git
cd usfa
```

### 2. Iniciar los contenedores

```bash
docker-compose build --no-cache
docker-compose up -d
```

Esto levanta dos servicios:

| Servicio | Puerto Host | Puerto Contenedor |
|----------|-------------|-------------------|
| Web (Apache + PHP 7.2) | `8080` | `80` |
| MySQL 5.7 | `3307` | `3306` |

### 3. Acceder al sistema

- **Front controller de desarrollo:** http://localhost:8080/app_dev.php
- **Front controller de producción:** http://localhost:8080/app.php

### 4. Comandos útiles dentro del contenedor

```bash
# Limpiar caché de producción
docker-compose exec app php bin/console cache:clear --env=prod

# Validar el mapeo de Doctrine
docker-compose exec app php bin/console doctrine:schema:validate

# Conectarse a la base de datos
docker-compose exec db mysql -u juanquimon -p123456 bd_service

# Re-importar la base de datos desde cero
docker-compose exec -T db mysql -u root -prootpass bd_service < docker/init.sql
```

---

## Instalación Manual (Windows / Linux / macOS)

> **Requerido:** PHP 7.2+, Composer y MySQL/MariaDB instalados en el sistema.

### Pasos comunes para todos los SO

```bash
# 1. Clonar el repositorio
git clone https://github.com/tu-usuario/usfa.git
cd usfa

# 2. Instalar dependencias de PHP
composer install
```

Durante `composer install` se ejecutarán automáticamente los scripts post-instalación que:
- Generan el archivo `app/config/parameters.yml` (si no existe).
- Crean el directorio de caché y logs.
- Instalan assets simbólicos en `web/`.

### Windows (XAMPP / WAMP)

#### Requisitos
- [XAMPP](https://www.apachefriends.org/) (PHP 7.2+, Apache, MySQL) o [WAMP](https://www.wampserver.com/)
- [Composer](https://getcomposer.org/download/)

#### Pasos

1. **Mover el proyecto** a la carpeta `htdocs` de XAMPP (ej. `C:\xampp\htdocs\usfa`).

2. **Configurar la base de datos:**
   - Abre phpMyAdmin: http://localhost/phpmyadmin
   - Crea una base de datos llamada `bd_service` (utf8_unicode_ci).
   - Importa el archivo `docker/init.sql` (esquema + datos de prueba).
   - *(Alternativa: importa solo las tablas desde `requisito.sql` y `solicitud.sql`, luego ejecuta `php bin/console doctrine:schema:update --force`).*

3. **Configurar credenciales en `app/config/parameters.yml`:**

   ```yaml
   parameters:
       database_host:     "127.0.0.1"
       database_port:     "3306"
       database_name:     "bd_service"
       database_user:     "root"       # o el usuario que uses
       database_password: ""           # XAMPP por defecto no tiene password
       mailer_transport:  smtp
       mailer_host:       127.0.0.1
       mailer_user:       ~
       mailer_password:   ~
       secret:            "ca67f3aa5d5e4f0221e55215e257f1d735f7a24e"
   ```

4. **Configurar wkhtmltopdf (opcional, para PDF):**
   - Descarga [wkhtmltopdf](https://wkhtmltopdf.org/downloads.html) para Windows.
   - Edita `app/config/config.yml` y ajusta las rutas de `wkhtmltopdf`/`wkhtmltoimage` a tu instalación.

5. **Instalar assets y limpiar caché:**

   ```cmd
   php bin/console assets:install web --relative
   php bin/console cache:clear --env=prod
   ```

6. **Acceder al sistema:**

   ```
   http://localhost/usfa/web/app_dev.php
   ```

### Linux (LAMP / XAMPP)

#### Requisitos
- Apache + PHP 7.2+ + MySQL
- Composer (generalmente `apt install composer` o `yum install composer`)

#### Pasos

1. **Ubicar el proyecto** en el document root de Apache, ej. `/var/www/html/usfa` o `/opt/lampp/htdocs/usfa`.

2. **Configurar la base de datos:**

   ```bash
   # Crear la base de datos
   mysql -u root -p -e "CREATE DATABASE bd_service CHARACTER SET utf8 COLLATE utf8_unicode_ci;"

   # Importar estructura y datos de prueba
   mysql -u root -p bd_service < docker/init.sql
   ```

3. **Configurar credenciales** en `app/config/parameters.yml` (ver ejemplo en la sección de Windows, ajustando `database_host` según corresponda — `localhost` o `127.0.0.1`).

4. **Configurar wkhtmltopdf (opcional):**

   ```bash
   sudo apt install wkhtmltopdf   # Ubuntu/Debian
   # o descargar desde https://wkhtmltopdf.org/downloads.html
   ```

   Luego editar `app/config/config.yml` para apuntar a `/usr/bin/wkhtmltopdf`.

5. **Instalar assets y limpiar caché:**

   ```bash
   php bin/console assets:install web --relative
   php bin/console cache:clear --env=prod
   
   # Asegurar permisos de escritura para caché y logs
   chmod -R 777 var/cache var/logs var/sessions
   ```

6. **Acceder al sistema:**

   ```
   http://localhost/usfa/web/app_dev.php
   ```

### macOS (MAMP / XAMPP)

#### Requisitos
- [MAMP](https://www.mamp.info/) o [XAMPP](https://www.apachefriends.org/) con PHP 7.2+
- [Composer](https://getcomposer.org/download/)

#### Pasos

1. **Mover el proyecto** a la carpeta `htdocs` de MAMP (ej. `/Applications/MAMP/htdocs/usfa`) o XAMPP (ej. `/Applications/XAMPP/htdocs/usfa`).

2. **Configurar la base de datos** usando phpMyAdmin o línea de comandos (importar `docker/init.sql`).

3. **Configurar credenciales en `app/config/parameters.yml`:** MAMP usualmente usa `root` / `root` y puerto `8889` para MySQL:

   ```yaml
   parameters:
       database_host:     "127.0.0.1"
       database_port:     "8889"       # Puerto de MAMP
       database_name:     "bd_service"
       database_user:     "root"
       database_password: "root"
       ...
   ```

4. **Instalar assets y limpiar caché:**

   ```bash
   php bin/console assets:install web --relative
   php bin/console cache:clear --env=prod
   ```

5. **Acceder al sistema:**

   ```
   http://localhost:8888/usfa/web/app_dev.php    # MAMP puerto por defecto
   http://localhost/usfa/web/app_dev.php          # XAMPP
   ```

---

## Base de Datos

### Enfoque recomendado para este proyecto

El proyecto incluye dos mecanismos para gestionar la base de datos. **Se recomienda el uso del archivo `docker/init.sql`** para entornos de desarrollo y prueba, ya que contiene tanto la estructura de todas las tablas como datos de ejemplo funcionales.

#### Opción 1: Dump completo (recomendado)

**Archivo:** `docker/init.sql`

Contiene el esquema completo de las 9 tablas del sistema más datos de demostración (15 usuarios, 13 trámites, solicitudes, seguimientos, etc.).

**Ventajas:**
- Todo en un solo archivo.
- Incluye datos de prueba para empezar a usar el sistema de inmediato.
- Se importa automáticamente al usar Docker.
- Fácil de compartir en GitHub (archivo de 326 líneas, texto plano).

**Para importarlo manualmente:**

```bash
# MySQL / MariaDB
mysql -u root -p bd_service < docker/init.sql

# O desde phpMyAdmin: importar el archivo docker/init.sql
```

#### Opción 2: Doctrine Schema Update

Si prefieres crear las tablas desde las entidades (sin datos de prueba):

```bash
php bin/console doctrine:schema:update --force
```

**Nota:** Esto solo crea la estructura, sin datos iniciales. Necesitarás crear al menos un usuario administrador manualmente.

#### Opción 3: Archivos SQL individuales (legado)

Los archivos `requisito.sql` y `solicitud.sql` contienen únicamente la estructura de esas dos tablas y se conservan por razones históricas. No son necesarios para la instalación.

### Tablas del sistema

| Tabla | Descripción |
|-------|-------------|
| `usuario` | Usuarios del sistema con roles (ADMIN, CLIENTE, TRAMITADOR) |
| `tramite` | Tipos de trámite o procedimientos |
| `requisito` | Requisitos asociados a cada trámite |
| `paso` | Secuencia de pasos por trámite |
| `solicitud` | Solicitudes de servicio realizadas por clientes |
| `seguimiento` | Historial de estados de cada solicitud |
| `area` | Áreas organizacionales |
| `departamento` | Departamentos |
| `tramitefinalizado` | Vista/espejo de trámites finalizados |

---

## Usuarios por Defecto

Los siguientes usuarios vienen pre-cargados en `docker/init.sql`:

| Usuario | Contraseña | Rol |
|---------|-----------|-----|
| `admin` | *(ver nota)* | ROLE_ADMIN |
| `dosinaga` | *(ver nota)* | ROLE_ADMIN |
| `testadmin` | `admin123` | ROLE_ADMIN |
| `tecnico1` | *(ver nota)* | ROLE_CLIENTE |
| `tecnico2` | *(ver nota)* | ROLE_CLIENTE |
| *(y otros 8 clientes más)* | | ROLE_CLIENTE |

> **Nota:** Las contraseñas de los usuarios pre-existentes están hasheadas con bcrypt. Se recomienda usar el usuario `testadmin` (contraseña: `admin123`) creado específicamente para pruebas, o crear un nuevo usuario administrador desde la interfaz (`/usuario/new`).

---

## Solución de Problemas

### Error: "Unable to find template 'AdminBundle:Xxx:index.html.twig'"

**Causa:** Symfony busca la carpeta de vistas con el nombre exacto (case-sensitive en Linux).

**Solución:** Asegúrate de que el controlador use `AdminBundle:xxx:index.html.twig` con minúscula cuando la carpeta real en `Resources/views/` también esté en minúscula.

### Error de conexión MySQL en Docker: `mysqli_connect(): (HY000/2002): No such file or directory`

**Causa:** Algunos controladores usan `mysqli_connect()` hardcodeado a `localhost` pero el servidor MySQL está en otro contenedor.

**Solución:** Cambiar el `$servername` a `"db"` (nombre del servicio Docker). Si instalas sin Docker, usar `"localhost"` o `"127.0.0.1"`.

### Error: `Class 'AdminBundle\Entity\xxx' does not exist`

**Causa:** En Doctrine, el nombre de la entidad es sensible a mayúsculas (ej. `AdminBundle:Requisito` ≠ `AdminBundle:requisito`).

**Solución:** Usar siempre el nombre exacto de la clase PHP en las referencias `getRepository()`.

### La página carga sin estilos (CSS/JS rotos)

```bash
php bin/console assets:install web --relative
```

### Error de permisos en `var/cache` o `var/logs`

```bash
chmod -R 777 var/cache var/logs var/sessions
```

---

## Licencia

Uso interno / propietario. Todos los derechos reservados.

---

> Desarrollado por **Ysrael Mauricio Lopez Rossel** — 2018-2022
