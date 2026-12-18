# Cachet 3.x: diagnóstico, aseguramiento de calidad y evolución

<p align="center">
    <picture>
      <source media="prefers-color-scheme: dark" srcset="art/cachet-core-dark.svg">
      <img alt="Cachet Core" src="art/cachet-core-light.svg">
    </picture>
</p>

<p align="center">
    <a href="https://github.com/Enmanuelpl126/cachet/actions">
        <img src="https://github.com/Enmanuelpl126/cachet/actions/workflows/ci.yml/badge.svg" alt="Estado del pipeline CI">
    </a>
    <a href="https://github.com/cachethq/cachet/actions">
        <img src="https://github.com/cachethq/cachet/workflows/run-tests/badge.svg" alt="Estado original de pruebas">
    </a>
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



El informe de la asignatura acompaña este repositorio. Este README describe cómo reproducir las verificaciones disponibles en el código.

## Requisitos

- PHP 8.3 o posterior
- [Composer](https://getcomposer.org)
- Node.js y npm


## Instalación y ejecución

```bash
git clone https://github.com/Enmanuelpl126/cachet.git
cd cachet

composer install --no-interaction --prefer-dist --no-progress
cp .env.example .env
php artisan key:generate --force
php artisan cachet:install
php artisan serve
```

### Preparar el entorno

Los comandos siguientes se ejecutan desde la raíz del repositorio. Se asume que PHP 8.3 y Composer están disponibles en `PATH`.

```bash
composer install --no-interaction --prefer-dist --no-progress
cp .env.example .env
php artisan key:generate --force
```

En PowerShell, sustituya `cp` por `Copy-Item .env.example .env`. Si PHP no está en `PATH`, anteponga a cada comando la ruta completa a `php.exe`.

Para ejecutar la aplicación localmente, configure una base de datos en `.env` (SQLite es una opción sencilla; cree `database/database.sqlite` y establezca `DB_CONNECTION=sqlite` y `DB_DATABASE=<ruta absoluta>`). Luego ejecute `php artisan migrate` y `php artisan serve`. Abra la URL que indique Artisan, normalmente `http://127.0.0.1:8000`. Para compilar los recursos de frontend, instale dependencias con `npm install` y ejecute `npm run build` (o `npm run dev` durante el desarrollo).

## Reproducir el análisis

Ejecute los siguientes comandos desde la raíz del repositorio.

### Instalar dependencias

```bash
composer install --no-interaction --prefer-dist --no-progress
```

Las pruebas basadas en propiedades (PBT) usan Eris y están en [`tests/Unit/UserPropertyTest.php`](tests/Unit/UserPropertyTest.php). En vez de comprobar solo ejemplos elegidos a mano, los generadores producen múltiples entradas para verificar invariantes: que solo administradores accedan al panel, que las contraseñas se almacenen como hashes verificables y que las fechas de verificación se conviertan en objetos de fecha. PHPUnit define el entorno de prueba con SQLite en memoria, así que no se necesita una base de datos persistente. Desde la raíz del proyecto:

```powershell
$env:APP_ENV="testing"
$env:DB_CONNECTION="sqlite"
$env:DB_DATABASE=":memory:"
composer test:properties
```

El comando ejecuta `php artisan test --filter=UserPropertyTest`. Para ejecutar toda la suite unitaria, incluidas las pruebas de ejemplo relacionadas, use `php artisan test --testsuite=Unit`; para la suite funcional use `php artisan test --testsuite=Feature`; para ambas, `composer test`. Eris puede reducir una entrada que falla hasta encontrar un contraejemplo más pequeño. Un fallo se muestra en la salida de PHPUnit; revise también el XML JUnit generado para inspeccionar el resultado de la ejecución.

La configuración de PHPUnit escribe el reporte JUnit en [`evidence/verification/property-tests.xml`](evidence/verification/property-tests.xml) al correr las pruebas.

### Ejecutar análisis estático

```bash
php ./vendor/bin/pint --test
php ./vendor/bin/phpstan analyse app --level=2 --no-progress
```

### Ejecutar mutation testing

```bash
composer mutation
```

Infection modifica temporalmente expresiones de producción (por ejemplo, invierte una condición o altera un valor) y vuelve a ejecutar las pruebas pertinentes. Una prueba que detecta el cambio mata el mutante; un mutante que no causa fallo escapa, y uno que excede el tiempo configurado queda inconcluso. La configuración analiza `app/Models` y `app/Providers`, ejecuta la suite `Unit`, aplica cuatro procesos en paralelo y establece un timeout de 30 segundos. Ejecute desde la raíz:

```bash
composer mutation
```

Para inspeccionar los cambios mutados durante la ejecución:

```bash
& 'C:\Users\Enmanuel\Downloads\Compressed\php-8.3.37\php.exe' vendor\infection\infection\bin\infection --configuration=tests/infection.json5 --threads=4 --show-mutations=max
```

El resultado detallado se registra en [`evidence/verification/infection.log`](evidence/verification/infection.log); las cifras documentadas se resumen en [`evidence/verification/summary.md`](evidence/verification/summary.md). En la ejecución registrada se generaron 10 mutantes: 8 eliminados por pruebas, 1 escapado y 1 con timeout. El timeout no es un mutante eliminado. Infection puede devolver un código distinto de cero cuando hay mutantes escapados o inconclusos; esto representa un hallazgo del análisis.

### Ejecutar el escaneo de seguridad y generar el SBOM

El pipeline usa Trivy para vulnerabilidades de dependencias y Syft para generar un SBOM CycloneDX 1.7.

```bash
docker run --rm -v "${PWD}:/src" anchore/syft:v1.57.2 dir:/src -o cyclonedx-json=/src/evidence/pipeline/cachet-sbom.cdx.json
```

En PowerShell puede ser necesario usar `$PWD` en lugar de `${PWD}`. El resultado versionado está disponible en [`evidence/pipeline/cachet-sbom.cdx.json`](evidence/pipeline/cachet-sbom.cdx.json).

Para ejecutarlo manualmente con Trivy:

```bash
docker run --rm -v "${PWD}:/src" aquasec/trivy:latest fs --scanners vuln --severity HIGH,CRITICAL --exit-code 1 /src
```

## Pipeline CI/CD

La configuración funcional se encuentra en [`.github/workflows/ci.yml`](.github/workflows/ci.yml). El flujo se activa en `push`, `pull_request` y ejecución manual, y contiene:

1. Descarga del repositorio y configuración de PHP 8.3.
2. Restauración de caché de Composer.
3. Escaneo de dependencias con Trivy.
4. Generación y publicación de SBOM con Syft.
5. Instalación de dependencias.
6. Publicación de assets y preparación de Laravel.
7. Verificación de formato con Laravel Pint.
8. Análisis estático con PHPStan.
9. Ejecución de verificaciones automatizadas.

Las ejecuciones exitosas y los artefactos se documentan en [`evidence/pipeline/`](evidence/pipeline/).

## Verificación implementada

La verificación implementada se centró en dos técnicas: **pruebas basadas en propiedades (PBT)** con Eris, aplicadas a autorización, hashing de contraseñas y conversión de fechas de verificación; y **mutation testing** con Infection, configurado sobre modelos y proveedores de la aplicación.

Comparación de las ejecuciones documentadas:

| Métrica | Línea base | Ejecución ampliada |
|---|---:|---:|
| Alcance de Infection | `app/Models/User.php` | `app/Models/` y `app/Providers/` |
| Mutantes generados | 1 | 10 |
| Mutantes eliminados por las pruebas | 0 | 8 |
| Mutantes escapados | 1 | 1 |
| Mutantes inconclusos por timeout | 0 | 1 |
| Mutation Code Coverage | 100 % | 100 % |
| Covered Code MSI | 0 % | 90 % |

La línea base corresponde a una ejecución inicial que detectó un mutante escapado al quitar el cast `email_verified_at` de `User`. La ejecución ampliada analizó además los providers; reportó un mutante escapado (`PublicVisibility` en `AppServiceProvider::bootRoute()`) y uno con timeout (el cast de `email_verified_at`). Como cambió el alcance del análisis, los MSI no constituyen una comparación estrictamente equivalente. El timeout es inconcluso y no cuenta como mutante eliminado. Los resultados no garantizan ausencia de defectos.

## Arquitectura y seguridad

- Arquitectura editable C4: [`docs/architecture/`](docs/architecture/)
  - [Diagrama de contexto](docs/architecture/diagrama%20contexto.drawio)
  - [Diagrama de contenedores](docs/architecture/diagrama%20contenedores.drawio)
- Evidencia de mutación y propiedades: [`evidence/verification/`](evidence/verification/)
- Evidencia del pipeline y SBOM: [`evidence/pipeline/`](evidence/pipeline/)
- Registro académico completo: [`EVIDENCIAS.md`](EVIDENCIAS.md)

Los diagramas de arquitectura disponibles son material editable; la carpeta no contiene actualmente modelos de amenazas, ADR ni scripts de SLI/SLO.

## SLI y SLO propuestos

- **SLI:** porcentaje de solicitudes HTTP GET a la página pública que reciben 2xx o 3xx.
- **SLO:** 99,9 % de solicitudes exitosas en una ventana móvil de 30 días.
- **Error budget:** 0,1 % de solicitudes, aproximadamente 43,2 minutos por mes.
- **Medición:** promedio móvil de respuestas exitosas dividido por todas las respuestas válidas observadas en el periodo.

Esta es una propuesta de objetivo, no una medición operativa incluida en el repositorio. Para medirlo se necesitan registros de solicitudes y un procedimiento de cálculo con una ventana definida.

## Métricas DORA

Se consideran dos métricas complementarias:

1. **Frecuencia de despliegue:** cantidad de versiones publicadas mediante tags por unidad de tiempo.
2. **Tiempo de entrega de cambios:** intervalo desde un commit integrado hasta el tag que publica la versión.

Ambas se pueden medir con el historial de Git y no sustituyen mediciones de estabilidad como la tasa de fallos ni el tiempo de recuperación.

## Controles de seguridad

El pipeline integra escaneo de dependencias y SBOM. Según la evidencia disponible, la ejecución reportó cero vulnerabilidades HIGH o CRITICAL en el conjunto escaneado, pero este resultado debe interpretarse dentro de la fecha de actualización de la base de datos de Trivy.

Consulte [los fundamentos de la seguridad del proyecto](SECURITY.md) antes de reportar vulnerabilidades.

## Evidencia disponible

| Evidencia | Ubicación |
|---|---|
| Arquitectura C4 editable | [`docs/architecture/`](docs/architecture/) |
| Pipeline CI/CD | [`.github/workflows/ci.yml`](.github/workflows/ci.yml) |
| Pruebas PBT | [`tests/Unit/UserPropertyTest.php`](tests/Unit/UserPropertyTest.php) |
| Mutation testing | [`evidence/verification/`](evidence/verification/) |
| Capturas del pipeline | [`evidence/pipeline/`](evidence/pipeline/) |
| SBOM CycloneDX 1.7 | [`evidence/pipeline/cachet-sbom.cdx.json`](evidence/pipeline/cachet-sbom.cdx.json) |

El archivo PDF del informe no forma parte de este repositorio.

## Declaración de uso de IA

Se utilizó asistencia de IA mediante Copilot SDK en VS Code para organizar la documentación, revisar el estado del repositorio y generar o ajustar archivos de evidencia. Las decisiones técnicas, los resultados obtenidos y la información final deben ser validados por el equipo antes de la entrega.

## Uso original de Cachet

Cachet requiere PHP 8.3 o posterior, Composer y una base de datos compatible. La documentación oficial está disponible en <https://cachethq.io/docs>.

La demo pública está en <https://v3.cachethq.io/dashboard>:

- Usuario: `test@test.com`
- Contraseña: `test123`

> La demo se reinicia automáticamente cada 30 minutos.

## Seguridad de vulnerabilidades

Si descubre una vulnerabilidad de seguridad en Cachet, consulte [`SECURITY.md`](SECURITY.md) y siga el canal indicado por el proyecto.

---

**Última actualización:** 17 de diciembre de 2026.
