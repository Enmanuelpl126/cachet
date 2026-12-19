# Cachet 3.x: diagnóstico, aseguramiento de calidad y evolución

<p align="center">
    <picture>
      <source media="prefers-color-scheme: dark" srcset="art/cachet-core-dark.svg">
      <img alt="Cachet Core" src="art/cachet-core-light.svg">
    </picture>
</p>


## Descripción del sistema

Cachet es un sistema web de página de estado autoalojado que permite comunicar el estado operativo de servicios, componentes e incidentes. El proyecto está dirigido a equipos técnicos y organizaciones que necesitan informar a usuarios y clientes sobre disponibilidad, mantenimiento e interrupciones desde una interfaz web propia.

Este repositorio es un *fork* de [Cachet 3.x](https://github.com/cachethq/cachet). El código fuente conserva la base original y agrega evidencia académica, pruebas de verificación y controles de entrega continua:

- **Dominio:** comunicación de estado y gestión de incidentes.
- **Tecnología:** PHP 8.3, Laravel 13, Composer y bases de datos SQLite, MariaDB, MySQL o PostgreSQL.
- **Usuarios principales:** administradores operativos, equipos de soporte y usuarios públicos.
- **Objetivo del análisis:** evaluar mantenibilidad, confiabilidad, seguridad y capacidad de entrega del sistema.
- **Enlace al repositorio original:** <https://github.com/cachethq/cachet>

## Equipo
- Leidybell Leyva Rodríguez
- Enmanuel Piñero Linares
- Avilio Hurtado Santana




## Requisitos

### Instalación y ejecución

- PHP 8.3 o una versión compatible con `composer.lock`.
- Composer .
- Una base de datos compatible, como SQLite, MySQL, MariaDB o PostgreSQL.
- Extensiones de PHP requeridas por las dependencias del proyecto.
- Para SQLite, las extensiones `pdo_sqlite` y `sqlite3`.

### Reproducción del análisis

- Dependencias de desarrollo instaladas mediante `composer install`.
- SQLite en memoria para las pruebas automatizadas.
- Xdebug  para generar cobertura al ejecutar Infection.



## Instalación

Los siguientes pasos usan PowerShell en Windows y SQLite como base de datos local. 

### 1. Clonar el repositorio

```bat
git clone https://github.com/Enmanuelpl126/cachet.git
cd cachet
```

### 2. Instalar las dependencias

Desde la raíz del repositorio, ejecute el siguiente comando.

```powershell
composer install
```

### 3. Preparar el entorno local

Copie el archivo de ejemplo si aún no existe `.env`. Si ya existe, conserve su configuración.

```powershell
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
```

Para una instalación nueva, inicialice la clave de la aplicación y ajuste `APP_URL` en `.env` a `http://127.0.0.1:8000`.

```powershell
php artisan key:generate
```

### 4. Preparar la base de datos

Con `DB_CONNECTION=sqlite` en `.env`, cree el archivo si todavía no existe y ejecute las migraciones.

```powershell
if (-not (Test-Path database/database.sqlite)) { New-Item -ItemType File database/database.sqlite }
php artisan migrate
```

Si utiliza MySQL, MariaDB o PostgreSQL, cree primero la base de datos y configure `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` en `.env`. Después ejecute `php artisan migrate`.

### 5. Iniciar la aplicación

Para publicar los recursos y arrancar el servidor local, ejecute estos comandos desde la raíz del repositorio.

```powershell
php artisan vendor:publish --tag=cachet-assets
php artisan filament:assets
php artisan serve
```

Abra <http://127.0.0.1:8000> en el navegador. Para detener el servidor, presione `Ctrl+C`.


## Instrucciones para reproducción de análisis

Ejecute los comandos desde la raíz del repositorio. Para los comandos del historial y el script, abra Git Bash. Para los comandos de PHP, puede usar PowerShell. Instale previamente las dependencias con `composer install` y compruebe que `php` esté disponible en la terminal elegida.

Los comandos regeneran reportes locales y pueden sobrescribir archivos de evidencia existentes. Para reproducir el análisis histórico, use una clonación completa sin `--depth`. Los resultados pueden variar si cambia el historial disponible.

### Análisis del historial de Git

El análisis del historial permite conocer qué archivos han cambiado con mayor frecuencia y qué autores registraron más commits durante el periodo seleccionado.

#### Archivos más modificados

El siguiente comando obtiene los nombres de los archivos modificados entre las fechas indicadas. Después elimina las líneas vacías, cuenta las apariciones de cada archivo y ordena el resultado de mayor a menor. La salida se guarda en `archivos_modificados.txt`.

```bash
git log --since="2023-01-01" --until="2026-11-22" --format=format: --name-only | grep -v '^$' | sort | uniq -c | sort -nr > archivos_modificados.txt
```

#### Autores principales

Este comando agrupa los commits por autor y ordena los resultados por cantidad. El filtro excluye las cuentas de automatización indicadas y guarda la salida en `autores_principales.txt`.

```bash
git shortlog -sn --since="2023-01-01" --until="2026-11-22" | grep -viE '\[bot\]|cachetbot|dependabot|renovate|github-actions|styleci shift' > autores_principales.txt
```

### Análisis estático

Los siguientes comandos generan reportes de métricas del código PHP. Para ejecutarlos, los archivos `phploc.phar` y `phpmd.phar` deben estar disponibles en la raíz del proyecto.

#### Reporte de métricas con PHPLOC

PHPLOC calcula métricas del código, incluidas medidas de complejidad. El comando excluye las carpetas indicadas y guarda la salida en `reporte_CC_phploc.txt`.

```bash
php phploc.phar --exclude vendor --exclude node_modules --exclude storage --exclude public --exclude bootstrap/cache . > reporte_CC_phploc.txt
```

#### Reporte de tamaño y diseño con PHP Mess Detector

PHP Mess Detector aplica las reglas de tamaño y diseño seleccionadas. El resultado se guarda en `reporte_CS_phpmd.txt`.

```bash
php phpmd.phar app,bootstrap/app.php,bootstrap/providers.php,config,database,resources,routes text codesize,design > reporte_CS_phpmd.txt
```

#### Ejecución del script incluido

El script incluido genera los reportes del historial y de PHPLOC en `evidence/msr/`. Para el reporte de PHPMD, ejecute el comando de la sección anterior.

```bash
bash script/analisis.sh
```

### Pruebas basadas en propiedades

Eris genera entradas para comprobar propiedades del modelo de usuario relacionadas con el acceso al panel, las contraseñas y las fechas de verificación. El siguiente comando selecciona las pruebas de `UserPropertyTest`. 

```bash
php artisan test --filter=UserPropertyTest
```

### Pruebas de mutación

Infection introduce cambios temporales en el código y ejecuta las pruebas para comprobar si los detectan. El comando utiliza la configuración indicada y cuatro procesos. La opción final muestra las mutaciones durante la ejecución.



```powershell
php vendor\infection\infection\bin\infection --configuration=tests/infection.json5 --threads=4 --show-mutations=max
```

Un mutante eliminado indica que una prueba detectó el cambio. Un mutante escapado pasó las pruebas. El registro se encuentra en `evidence/verification/infection.log`.


## Declaración de uso de IA

Se empleó asistencia de IA mediante el SDK de Copilot en VS Code como apoyo para redactar, depurar el estilo y estructurar mejor este `README.md`. El contenido técnico, los comandos de reproducción, la interpretación de resultados y la validación final del equipo.


**Última actualización:** 18 de diciembre de 2026.
