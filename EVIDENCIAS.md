Este repositorio es un *fork* del proyecto original [Cachet](https://github.com/cachethq/cachet). Este documento tiene como objetivo dejar constancia de las mejoras implementadas en materia de Integración Continua (CI/CD), seguridad de la cadena de suministro y prácticas de confiabilidad (SRE) realizadas como parte del taller práctico.

> **Nota:** El código fuente principalEVIDENCIAS de Cachet se mantienen intactos para preservar la integridad del proyecto base.

---

## 1. Pipeline CI/CD Funcional

Se ha implementado un flujo de trabajo automatizado utilizando **GitHub Actions** para garantizar la calidad del código en cada integración.

El pipeline incluye los siguientes pasos obligatorios:
- **Instalación de dependencias:** Configuración del entorno PHP y ejecución de `composer install`.
- **Ejecución de pruebas:** Corremos la suite de pruebas del proyecto para validar que no haya regresiones.
- **Análisis estático:** Se ejecuta un linter para detectar errores de sintaxis y mantener los estándares de calidad del código.

**Enlace al archivo de configuración:** 
[`.github/workflows/ci.yml`](.github/workflows/ci.yml)

---

## 2. Controles de Seguridad

### 2.1. Escaneo de dependencias
Se ha integrado **Trivy** en el pipeline para escanear el archivo `composer.lock` en busca de vulnerabilidades conocidas (CVEs).
- **Resultado actual:** El escaneo confirmó **0 vulnerabilidades** conocidas en las dependencias del proyecto. Este resultado valida que las librerías utilizadas están actualizadas y alineadas con las bases de datos de seguridad actuales.

### 2.2. Generación de SBOM (Software Bill of Materials)
Se utiliza **Syft** para generar un inventario detallado de todas las dependencias y sus versiones en formato **CycloneDX 1.7**. Este SBOM actúa como una herramienta preventiva: permite identificar rápidamente si el proyecto se ve afectado por futuras vulnerabilidades y aplicar las actualizaciones necesarias antes de un nuevo *release*.

- **Artefacto generado:** [`cachet-sbom.cdx.json`](cachet-sbom.cdx.json)

---

## 3. Definición de SLI/SLO (Confiabilidad)

Para garantizar que Cachet cumpla con su propósito principal de comunicar el estado de los sistemas de forma fiable, se han definido los siguientes objetivos:

- **SLI (Indicador de Nivel de Servicio):** Porcentaje de peticiones HTTP GET a la página pública que devuelven códigos exitosos (2xx o 3xx).
- **SLO (Objetivo de Nivel de Servicio):** 99,9% de peticiones exitosas en una ventana móvil de 30 días.
- **Error Budget:** 0,1% (equivalente a ~43,2 minutos de inactividad permitida al mes). Este margen permite realizar despliegues controlados y mantenimientos sin comprometer la confiabilidad del servicio.

---

## 4. Métricas DORA

Se han seleccionado dos métricas clave para medir el rendimiento del equipo y el equilibrio entre velocidad y estabilidad:

1. **Frecuencia de despliegue:** Se mide a partir de los *tags* de versión (`git tag`) creados en la rama principal, lo que permite rastrear la agilidad del equipo.
2. **Tiempo de entrega de cambios:** Se calcula midiendo la diferencia de tiempo entre la fecha del *commit* y la fecha del *tag* que lo publica, reflejando la rapidez con la que un cambio llega a producción.

*La combinación de ambas métricas permite evaluar si un aumento en la velocidad de despliegue está afectando la estabilidad del sistema.*

---
*Documento generado como evidencia para el Taller Práctico #4.*
