#!/usr/bin/env bash
set -o pipefail

cd "$(dirname "${BASH_SOURCE[0]}")/.." || exit 1

desde="2023-01-01"
hasta="2026-11-22"
salida="evidence/msr"
mkdir -p "$salida" || exit 1
estado=0

echo "Generando archivos_modificados.txt..."
git log --since="$desde" --until="$hasta" --format=format: --name-only \
  | grep -v '^$' | sort | uniq -c | sort -nr > "$salida/archivos_modificados.txt" || estado=1

echo "Generando autores_principales.txt..."
git shortlog -sn --since="$desde" --until="$hasta" \
  | { grep -viE '\[bot\]|cachetbot|dependabot|renovate|github-actions|styleci' || test "$?" -eq 1; } \
  > "$salida/autores_principales.txt" || estado=1

echo "Generando reporte_CC_phploc.txt..."
if [[ -f phploc.phar ]]; then
  command php phploc.phar --exclude vendor --exclude node_modules --exclude storage \
    --exclude public --exclude bootstrap/cache --exclude .git . > "$salida/reporte_CC_phploc.txt" || estado=1
else
  echo "Falta phploc.phar en la raíz." >&2
  estado=1
fi

if [[ $estado -eq 0 ]]; then
  echo "Reportes generados."
else
  echo "Uno o más reportes no se generaron correctamente." >&2
fi
exit "$estado"
