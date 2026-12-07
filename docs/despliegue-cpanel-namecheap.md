# Guía de Despliegue Laravel en Namecheap (cPanel Git™ Version Control)

Documentación de referencia basada en la configuración en producción de `reporte-fallas` (`/home/servakll/public_html`), reutilizable para futuros proyectos Laravel en hosting compartido cPanel / Namecheap (LiteSpeed + MariaDB).

---

## 1. Flujo Diario de Despliegue (una vez configurado)

1. En local: `git commit` y `git push origin main`.
2. En **cPanel → Git™ Version Control → Manage → Pull or Deploy**:
   - Pulsar **1º `Update from Remote`** (descarga los commits nuevos desde GitHub a `repositories/<proyecto>`).
   - Pulsar **2º `Deploy HEAD Commit`** (ejecuta `.cpanel.yml`, copia cambios a `public_html` y limpia cachés).

> **Importante:** siempre en ese orden (**Update from Remote** → **Deploy HEAD Commit**).

---

## 2. Configuración Inicial en un Proyecto Nuevo (Namecheap / cPanel)

### Regla clave: NUNCA meter `.git/` directamente dentro de `public_html`
- Subir `.git/` por FileZilla a `public_html` provoca problemas de `fileMode`, archivos sin rastrear del hosting (`.ftpquota`, `.well-known/`, `nc_assets/`, `error_log`) que bloquean **Update from Remote** y deshabilitan **Deploy HEAD Commit**.
- **Estructura correcta:**
  - Repositorio clonado en: `/home/<usuario>/repositories/<proyecto>`
  - Aplicación pública en: `/home/<usuario>/public_html`

### Paso a paso para clonar sin borrar producción
1. En **cPanel → Git™ Version Control → Create**:
   - Activar **Clone a Repository**.
   - **Clone URL:** `https://github.com/<usuario>/<repo>.git`
   - **Repository Path:** `repositories/<proyecto>`
   - **Repository Name:** `<proyecto>`
   - Pulsar **Create**.
2. Esto no toca `public_html`. Solo cuando pulses **Deploy HEAD Commit** se ejecutará `.cpanel.yml`.

### Si el repositorio es privado (HTTPS sin SSH)
El formulario **Create** de cPanel rechaza URLs con `usuario:token@`. Para usar HTTPS con repo privado:
1. Generar en GitHub un **Fine-grained Personal Access Token** con permiso `Contents: Read-only` solo para ese repo.
2. En `/home/<usuario>/.git-credentials` (permisos `0600`) poner:
   ```text
   https://<github_user>:<github_pat_TOKEN>@github.com
   ```
3. En `/home/<usuario>/.gitconfig` poner:
   ```ini
   [credential]
   	helper = store
   ```
4. En cPanel **Create**, usar la URL limpia `https://github.com/<usuario>/<repo>.git` (sin token en la URL).

---

## 3. Plantilla Segura de `.cpanel.yml`

Colocar en la raíz del repositorio:

```yaml
---
deployment:
  tasks:
    - export DEPLOYPATH=/home/<usuario>/public_html
    - /usr/bin/rsync -rltv --no-perms --no-owner --no-group --exclude='.git/' --exclude='.env' --exclude='.htaccess' --exclude='public/.htaccess' --exclude='vendor/' --exclude='storage/' --exclude='node_modules/' --exclude='public/images/' --exclude='public/thumbnails/' --exclude='public/storage' --exclude='.cpanel.yml' ./ $DEPLOYPATH/
    - /bin/chmod 755 $DEPLOYPATH $DEPLOYPATH/public
    - /bin/rm -f $DEPLOYPATH/storage/framework/views/*.php
    - /usr/local/bin/php $DEPLOYPATH/artisan optimize:clear
```

### Por qué cada opción es crítica
- **`-rltv --no-perms --no-owner --no-group` (NUNCA `-av`):** `rsync -a` incluye `-p` (preservar permisos) y copia los permisos `0700` de `repositories/<proyecto>` sobre `public_html`, lo que hace que **LiteSpeed devuelva `404 Not Found` en todo el sitio**.
- **Sin `--delete`:** garantiza que ningún archivo subido a producción (imágenes, `.well-known/`, `.ftpquota`, etc.) sea borrado.
- **Exclusiones obligatorias:** `.env`, `.htaccess`, `public/.htaccess`, `vendor/`, `storage/`, `public/images/`, `public/thumbnails/`, `public/storage`.
- **`chmod 755 $DEPLOYPATH $DEPLOYPATH/public`:** red de seguridad para asegurar que LiteSpeed siempre pueda leer `public_html` y `public_html/public`.
- **Limpieza de cachés:** `rm -f storage/framework/views/*.php` + `artisan optimize:clear` para que Blade y la configuración reflejen los cambios de inmediato.

---

## 4. Notas Adicionales de Namecheap / cPanel

- **Logs de despliegue:** cada ejecución de **Deploy HEAD Commit** guarda su salida completa en `/home/<usuario>/.cpanel/logs/vc_*_git_deploy.log` (visible en el Administrador de Archivos).
- **Base de datos (MariaDB):** Namecheap usa MariaDB, donde `JSON` es un alias de `LONGTEXT`. Evitar `CAST(... AS JSON)` en scripts SQL manuales (usar `REPLACE(...)` directo sobre la columna).
- **`.gitignore` recomendado para hostings cPanel:** incluir `/.ftpquota`, `/.well-known/`, `/nc_assets/` y `error_log`.
- **Si alguna vez aparece `404 Not Found` de LiteSpeed tras un deploy:** revisar en Administrador de Archivos que `public_html` y `public_html/public` tengan permisos **`0755`**.
