# SLI/SLO

## SLI

Porcentaje de peticiones HTTP GET dirigidas a la página pública de estado que devuelven códigos de estado exitosos `2xx` o `3xx`, excluyendo errores de servidor `5xx` y respuestas fallidas o *timeouts*.

## SLO

99,9 % de peticiones exitosas en una ventana móvil de 30 días.

## Error Budget

**Error Budget (%) = 100 % - 99,9 % = 0,1 %**

0,1 % de peticiones fallidas permitidas en 30 días, lo que equivale aproximadamente a 43,2 minutos de indisponibilidad total en un mes de 30 días:

**24 horas x 60 minutos x 0,001 = 43,2 minutos**
