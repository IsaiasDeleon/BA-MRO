# Migración de seguridad

## Acciones externas obligatorias

1. Cambiar la contraseña del usuario MySQL que apareció en el historial.
2. Revocar y regenerar los tokens de Mercado Libre presentes en respaldos SQL.
3. Crear `server/.env` en el hosting usando `server/.env.example`.
4. No subir respaldos `.sql`, `.env` ni credenciales al repositorio.

## Despliegue seguro

1. Probar los cambios en un entorno de staging con PHP 8.1.
2. Crear un respaldo cifrado de la base de datos.
3. Ejecutar `server/migrations/001_security_and_integrity.sql`.
4. Desplegar el backend y confirmar login, registro, catálogo y carga de archivos.
5. Las contraseñas antiguas se convierten a `password_hash()` después del primer login correcto. Mantener `LEGACY_PASSWORD_KEY` únicamente durante esta transición.
6. Cuando las cuentas hayan migrado, retirar `LEGACY_PASSWORD_KEY`.
7. Ejecutar `002_normalized_cart_and_wishlist.sql` y después `003_copy_legacy_commerce_data.sql`. El backend detecta automáticamente las tablas nuevas y mantiene compatibilidad con las antiguas mientras no existan.

## Variables del frontend

Copiar `client/.env.example` a la configuración del ambiente de compilación. La aplicación utiliza una sola instancia HTTP en `src/api/http.js`.
