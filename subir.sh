#!/bin/bash
# ------------------------------------------------------------
# Sube BibliaversionAI a DreamHost.
# Uso (en la Terminal, desde esta carpeta):   ./subir.sh
# Te pedirá la contraseña de SFTP una sola vez. No se guarda en ningún lado.
# ------------------------------------------------------------
set -euo pipefail

SERVIDOR="pdx1-shared-a2-11.dreamhost.com"
USUARIO="samokai"
SITIO="samokai.com"          # carpeta del dominio en tu cuenta de DreamHost
CARPETA="blibliaversion"     # queda en https://samokai.com/blibliaversion/
DATOS="bibliaversion-datos"  # libros y texto original, FUERA de la carpeta pública

cd "$(dirname "$0")"
PROY="$(pwd)"
CONFIG="${PROY}/despliegue/config.produccion.php"

if [ ! -f "${CONFIG}" ]; then echo "Falta despliegue/config.produccion.php"; exit 1; fi
if grep -q "CAMBIAR" "${CONFIG}"; then
  echo "Primero completa los datos marcados con CAMBIAR en despliegue/config.produccion.php"; exit 1
fi

# 1. Copia temporal de la app, con la configuración del servidor
TMP="$(mktemp -d)"
CTRL="/tmp/bv-$$-%C"  # ruta corta: macOS limita el largo de este archivo
trap 'rm -rf "${TMP}"; ssh -O exit -o ControlPath="${CTRL}" "${USUARIO}@${SERVIDOR}" 2>/dev/null || true' EXIT
mkdir -p "${TMP}/${CARPETA}"
rsync -a --exclude '.DS_Store' --exclude 'inc/config.php' --exclude 'install.php' --exclude 'sql/' --exclude '.esquema-ok' "${PROY}/app/" "${TMP}/${CARPETA}/"
cp "${CONFIG}" "${TMP}/${CARPETA}/inc/config.php"
# Permisos que el servidor web puede leer (carpetas 755, archivos 644)
chmod -R u=rwX,go=rX "${TMP}/${CARPETA}"

# 2. Una sola conexión (la contraseña se pide aquí, una vez)
OPC=(-p 22 -o ControlMaster=auto -o "ControlPath=${CTRL}" -o ControlPersist=600)
echo "Conectando con ${SERVIDOR} como ${USUARIO}..."
ssh "${OPC[@]}" -o ControlMaster=yes -fN "${USUARIO}@${SERVIDOR}"

if ssh "${OPC[@]}" "${USUARIO}@${SERVIDOR}" "mkdir -p '${SITIO}/${CARPETA}' '${DATOS}'" 2>/dev/null; then
  # Usuario con acceso a la terminal: rsync (solo sube lo que cambió)
  echo "Subiendo la app..."
  rsync -az --delete --chmod=Du=rwx,Dgo=rx,Fu=rw,Fgo=r -e "ssh ${OPC[*]}" "${TMP}/${CARPETA}/" "${USUARIO}@${SERVIDOR}:${SITIO}/${CARPETA}/"
  echo "Subiendo libros y texto original (la primera vez tarda unos minutos)..."
  rsync -az --delete --chmod=Du=rwx,Dgo=rx,Fu=rw,Fgo=r -e "ssh ${OPC[*]}" --exclude '.DS_Store' "${PROY}/libros" "${PROY}/contenido-extra" "${PROY}/contenido-original" "${USUARIO}@${SERVIDOR}:${DATOS}/"
else
  # Usuario solo SFTP: sube todo con sftp
  echo "Tu usuario es solo SFTP: subo todo con sftp (tarda más que rsync)..."
  cp -R "${PROY}/libros" "${PROY}/contenido-extra" "${PROY}/contenido-original" "${TMP}/"
  find "${TMP}" -name '.DS_Store' -delete
  chmod -R u=rwX,go=rX "${TMP}"
  cat > "${TMP}/lote.txt" <<LOTE
-mkdir ${SITIO}/${CARPETA}
-mkdir ${DATOS}
put -rp ${TMP}/${CARPETA}/. ${SITIO}/${CARPETA}
-mkdir ${DATOS}/libros
-mkdir ${DATOS}/contenido-extra
-mkdir ${DATOS}/contenido-original
put -rp ${TMP}/libros/. ${DATOS}/libros
put -rp ${TMP}/contenido-extra/. ${DATOS}/contenido-extra
put -rp ${TMP}/contenido-original/. ${DATOS}/contenido-original
LOTE
  sftp -P 22 -o "ControlPath=${CTRL}" -b "${TMP}/lote.txt" "${USUARIO}@${SERVIDOR}"
fi

echo ""
echo "Listo. Abre https://${SITIO}/${CARPETA}/"
