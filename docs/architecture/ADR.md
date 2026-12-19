# Drivers Arquitectónicos

## 1. Disponibilidad

El propósito principal de una página de estados es informar en todo momento a los usuarios el estado de los componentes de un sistema. Si la propia página de estado cae, especialmente cuando los usuarios necesitan consultar qué está pasando, el sistema pierde por completo su razón de ser. Por lo que el sistema debe ser accesible todo el tiempo, contar con una alta tolerancia a fallos, redundancia y resiliencia para garantizar que el servicio permanezca en línea de manera interrumpida.

## 2. Rendimiento

El sistema debe responder las solicitudes de los clientes de manera rápida y permitir que la información de los incidentes se muestre sin demoras. Debe soportar la demanda en los escenarios de mayor uso, como cuando se cae un servicio y miles de usuarios acceden de forma simultánea a la página para saber qué está pasando. Por lo que la baja latencia y el soporte a picos masivos de tráfico concurrente son prioridades clave.

## 3. Seguridad

Cachet gestiona información crítica y paneles de control administrativos que influyen en la reputación de una empresa. Una brecha de seguridad permitirá al atacante publicar reportes falsos masivos, alterar métricas de disponibilidad o manipular los canales de notificación y credenciales. Por lo que una autenticación robusta y protección contra ataques son esenciales.