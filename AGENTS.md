# AGENTS.md — proyecto_inmuebles

## 🖥️ Entorno y Stack
- **PC:** Windows 10, 8 GB RAM (priorizar bajo consumo de memoria). Proyecto en `C:\xampp\htdocs\proyecto_inmuebles` (XAMPP en PATH).
- **Stack verificado:** Laravel 13.48 (PHP 8.5.12), Composer 2.11.1, Node 26 / npm 11, Vite 8 + Tailwind CSS 4 (`@tailwindcss/vite`, sin Vue/React/Inertia).
- **BD/colas:** PostgreSQL (`.env`: `DB_CONNECTION=pgsql`, `DB_HOST=127.0.0.1`, `DB_PORT=5432`, `DB_DATABASE=proyecto-inmuebles`, `DB_USERNAME=postgres`; contraseña en `.env`); `config/database.php` fija `search_path=negocio` en `pgsql`. `.env` usa `SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION` = `database` (compatible con PostgreSQL, pero requiere ejecutar `php artisan migrate` en esta BD; migraciones previas solo en SQLite).
- **Estado real del código:** Laravel 13 + Sanctum v4.5. Auth API en `routes/api.php`: públicas `POST /api/register` y `POST /api/login`; protegidas bajo `auth:sanctum` + middleware `pass` en prefijo `/api/auth` (`POST /api/auth/logout` exento de `pass`, `GET /api/auth` → `AuthController@getAllUsers`). `register` valida `v_e`, `ced`, nombres, `email`, `password` fuerte, `rol_id` y teléfonos, y usa transacción (`DB`) + `Log`. `User` usa `HasApiTokens`, `#[Fillable]`/`#[Hidden]`, `getAllPermittedActionIds()`, `generateOtp()` y `booted()` (mayúsculas en nombres y defaults `active`/`email_active`/`blocked`/`otp`). Modelos RBAC: `User`, `Rol`, `Module`, `Action`, `RolAction`; seeders: `RoleSeeder`, `ModuleSeeder`, `ActionSeeder`, `RolActionSeeder` (`DatabaseSeeder` solo invoca `RolActionSeeder`; el resto comentado). Middleware `PassMiddleware` registrado como alias `pass` y ya usado en rutas. Inconsistencias pendientes: `$incrementing=false` en `Rol`/`Module`/`Action` pese a PK bigserial, seeders con IDs fijos dependientes de orden (Role→Module→Action→RolAction) y `RolAction::$primaryKey` array. Migraciones aplicadas en PostgreSQL; sin tablas de dominio de inmuebles aún.
- **Ramas git:** actual `dev_jm`; también existen `develop` y `master` (no hay PR/CI configurados).
- **Ignorar `README.md` y `CLAUDE.md`:** son stubs genéricos. `CLAUDE.md` pide instalar `laravel/boost`; **no lo instales** salvo petición explícita.

## 🛡️ Protocolo de Control Absoluto y Autorización (Obligatorio)
1. **Modo Explicativo Primero:** Antes de modificar o crear cualquier archivo, explica en el chat qué vas a cambiar, en qué rutas y por qué.
2. **Prohibido el Auto-Guardado:** No escribas ni sobrescribas código sin validación previa en el chat.
3. **Solicitud de Permiso:** Cierra cada propuesta exactamente con: `¿Me autorizas a aplicar estos cambios en el proyecto?`
4. **Bitácora:** Tras aplicar un cambio autorizado, registra inmediatamente el resultado en "Historial de Cambios" al final de este archivo con marca temporal exacta (`[AAAA-MM-DD HH:MM:SS]`).
5. **Dependencias:** Prohibido añadir/quitar paquetes en `composer.json`/`package.json` o ejecutar `npm install` sin justificar antes impacto en rendimiento y compatibilidad.
6. **Gestión Automática de Pendientes:** Cada vez que realices una auditoría, detectes errores o propongas mejoras, convierte esos hallazgos en tareas con casilla (`- [ ]`) dentro de la sección `## 📋 Lista de Pendientes (Auditoría y Próximos Pasos)`. Cuando se complete y autorice una tarea, cámbiala a `- [x]` al mismo tiempo que actualizas el `Historial de Cambios`.


## ⚡ Ahorro de Tokens y RAM
- **No leer/indexar:** `/vendor`, `/node_modules`, `/storage`, `/public/build`, `composer.lock`, `package-lock.json`, `.git`.
- **Respuestas atómicas:** muestra solo las líneas modificadas o nuevas; no reescribas archivos >30 líneas si cambia un fragmento.
- **Concisión:** directo al grano, sin saludos ni conclusiones corteses.
- **Relevo por límite de tokens:** si ocurre `Rate Limit`/`Context Exceeded`, indícalo brevemente e invoca `/model` para cambiar al modelo gratuito alternativo (Ling 3.1 Flash Free ↔ Exo Free), manteniendo continuidad vía este archivo.

## ✍️ Comentarios en Código
- **Obligatorios:** cada vez que insertes, modifiques o crees código en un archivo `.php`, incluye comentarios breves en las líneas afectadas explicando la lógica.

## 🛠️ Comandos Verificados
- `composer run test` — limpia caché de config y corre `php artisan test` (PHPUnit 12; `phpunit.xml` usa SQLite `:memory:`, `SESSION_DRIVER`/`CACHE_STORE` `array`, `QUEUE_CONNECTION` `sync`; no toca la BD local). Actualmente pasan 2 tests de ejemplo.
- `php artisan test --filter=NombreDelTest` — prueba individual.
- `./vendor/bin/pint --test app config database routes tests` — verifica estilo (sin `pint.json`). Limita Pint a esas rutas (no lo corras sobre `bootstrap/cache`).
- `php artisan dev` (equivalente a `composer run dev`) — lanza 3 procesos: `php artisan serve`, `php artisan queue:listen`, `npm run dev`; requiere `node_modules`.
- `composer run setup` — instalación inicial completa (composer install, key, migrate, `npm install --ignore-scripts`, `npm run build`).
- `npm run build` / `npm run dev` — Vite; entradas `resources/css/app.css` (Tailwind 4 con `@source`) y `resources/js/app.js` (vacío).

## ⚠️ Advertencias del Entorno
- `node_modules` y `public/build` **no existen** y `.npmrc` tiene `ignore-scripts=true`; no ejecutes `npm run build`/`npm run dev`/`php artisan dev` sin instalarlos antes.
- **No hay tests Pest** (sí PHPUnit). `bootstrap/app.php` registra `web`, `api` (`routes/api.php`) y `commands`; `shouldRenderJsonWhen` ya contempla `api/*` y `expectsJson()`.
- **Migraciones aplicadas:** `php artisan migrate` ya creó las tablas base, `personal_access_tokens`, `roles`, `modules`, `actions` y `roles_actions` en PostgreSQL (`search_path=negocio`); no ejecutar `migrate:fresh` sin autorización.
- `resources/css/app.css` usa `@import 'tailwindcss'` y `@source` hacia `vendor/laravel/framework/.../Pagination` y `storage/framework/views`; no rompas esas rutas al editar CSS.
- Al crear controladores/modelos, el namespace es `App\` (`app/`); factories `Database\Factories\`, seeders `Database\Seeders\`; tests `Tests\` (`tests/Feature`, `tests/Unit`, base `Tests\TestCase`).

## 📋 Lista de Pendientes (Auditoría y Próximos Pasos)
<!-- OpenCode mantendrá esta lista actualizada tras cada auditoría o tarea completada -->
- [x] Corregir `$incrementing = false` → `true` en `Rol`, `Module` y `Action` (PK bigserial) para que Eloquent sincronice los IDs generados.
- [x] Corregir `RolAction::$primaryKey` (array no soportado por Eloquent); estrategia pivote sin PK simple (`$primaryKey = null`, `$incrementing = false`, altas con `create()` y bajas/updates vía query builder; relaciones con `belongsToMany`).
- [ ] Restringir en `AuthController@register` la respuesta `'error' => $th->getMessage()` a `config('app.debug')` para no filtrar detalles internos de BD.
- [x] Ocultar `otp` y `api_token` en `User` (`#[Hidden]`) para no exponerlos en `register`, `login` ni `getAllUsers`.
- [ ] Corregir orden/IDs fijos de seeders: activar `RoleSeeder → ModuleSeeder → ActionSeeder → RolActionSeeder` en `DatabaseSeeder` y evitar IDs hardcodeados/FK fallidas en BD limpia.
- [ ] Validar columnas de migraciones (`roles`, `modules`, `actions`, `roles_actions`, `users`) contra modelos, seeders y validaciones (no se leyeron migraciones en esta auditoría).
- [ ] Confirmar si `password` sin `confirmed` es intencional; si no, restaurar `confirmed` y actualizar contrato de API/tests.
- [ ] Minimizar `Log::info` de `register` para no registrar datos personales (`ced`, `email`, etc.).
- [x] Añadir relaciones Eloquent (`User→rol`, `Rol→rolActions/actions/users`, `Module→actions`, `Action→module/roles`, `RolAction→rol/action`); `User::getAllPermittedActionIds()` se mantiene con consulta directa al pivote.
- [ ] Añadir tipo de retorno `JsonResponse` y comentario obligatorio a `AuthController@getAllUsers`.
- [ ] Añadir comentarios obligatorios en `RoleSeeder`, `ModuleSeeder`, `ActionSeeder` y `RolActionSeeder` (`Rol.php`, `Module.php`, `Action.php`, `RolAction.php` y `User.php` ya comentados).
- [ ] Limpiar `routes/api.php`: eliminar import `Request` sin uso, añadir salto de línea final y retirar código comentado; confirmar/documentar cambio de `POST /api/logout` a `POST /api/auth/logout` y eliminación de `GET /api/user`.
- [ ] Limpiar `DatabaseSeeder`: quitar import `RolAction` sin uso y código comentado de `User::factory()` desactualizado (`name` ya no es fillable).
- [x] Proteger `Str::upper($user->p_a/p_n)` en `User::booted()` para valores nulos si se crean usuarios por factory u otros flujos.
- [ ] Verificar que `ActionSeeder` (`route=api/auth`, `method=GET`) coincida con `PassMiddleware` y `GET /api/auth`; probar autorización con `pass`.
- [ ] Ejecutar `composer run test` y `./vendor/bin/pint --test app config database routes tests` tras aplicar correcciones.
- [ ] Siguiente paso funcional: crear migraciones/tablas del dominio de inmuebles e implementar endpoints/CRUD (pendiente de diseño).

---


## 🕒 Historial de Cambios
<!-- Registro estricto en formato [AAAA-MM-DD HH:MM:SS] -->
- *[2026-10-13 21:35:00]:* Proyecto inicializado correctamente. Se configuraron las marcas de tiempo detalladas, el protocolo de control "Human-in-the-loop", el relevo automático de tokens y la documentación obligatoria mediante comentarios en el código backend.
- *[2026-12-21 22:15:00]:* Fusión de AGENTS.md completada: se integró el entorno real de `proyecto_inmuebles` (Laravel 13.48 / PHP 8.5.12 / SQLite) con las reglas estrictas de autorización, ahorro de tokens y bitácora.
- *[2026-12-21 22:30:00]:* AGENTS.md reconciliado con el repo: verificado Laravel 13.48, PHPUnit 12, `php artisan dev`, Pint, migraciones ya ejecutadas; corregidas afirmaciones de tests y API; eliminada referencia al modelo de IA activo.
- *[2026-12-21 22:44:06]:* Instalado `laravel/sanctum` v4.5.0 vía `php artisan install:api --without-migration-prompt` (sin ejecutar `migrate` por indicación del usuario): creado `routes/api.php` (GET `/api/user` con `auth:sanctum`), registrado `api:` en `bootstrap/app.php`, publicado `config/sanctum.php` y migración `2026_12_22_024356_create_personal_access_tokens_table.php` (pendiente de ejecutar). Falta añadir `HasApiTokens` a `User`.
- *[2026-12-21 22:59:13]:* Añadido `HasApiTokens` a `User`; creado `AuthController` (`register`, `login`, `logout`) y rutas `POST /api/register`, `POST /api/login` (públicas) y `POST /api/logout` (bajo `auth:sanctum`). Pint y tests pasan. Sin `migrate` (pendiente por indicación del usuario); `register`/`login` fallarán hasta crear la tabla `personal_access_tokens`.
- *[2026-12-22 00:07:42]:* Resumen de la sesión (autenticación API con Sanctum):
  - **Archivos nuevos:** `app/Http/Controllers/AuthController.php` (`register` → 201 + token; `login` → 200 + token / 401 credenciales incorrectas; `logout` → revoca token actual), `routes/api.php` (`POST /api/register`, `POST /api/login` públicas; `POST /api/logout` y `GET /api/user` bajo `auth:sanctum`), `config/sanctum.php`, `database/migrations/2026_12_22_024356_create_personal_access_tokens_table.php`.
  - **Archivos modificados:** `app/Models/User.php` (trait `HasApiTokens`), `bootstrap/app.php` (`api: routes/api.php`), `composer.json`/`composer.lock` (`laravel/sanctum:^4.0` → v4.5.0; `league/commonmark` 2.11.0 → 2.11.1), `AGENTS.md`.
  - **Verificado:** `php artisan route:list` (9 rutas), Pint OK en `app`/`routes`, `composer run test` (2 tests pasan). **NO se ejecutó `php artisan migrate`** por indicación del usuario (faltan por crear varias tablas).
  - **Siguiente paso (mañana):** crear las migraciones/tablas del dominio pendientes (inmuebles, etc.) y luego ejecutar `php artisan migrate` para crear `personal_access_tokens` y el resto; después probar la API con: `POST /api/register` (`name`, `email`, `password`, `password_confirmation`), `POST /api/login` (`email`, `password`) y `POST /api/logout` con header `Authorization: Bearer <token>`. Hasta migrar, `register`/`login` fallarán por tabla inexistente.
- *[2026-12-22 00:08:43]:* AGENTS.md actualizado: reflejado estado real con Sanctum (`AuthController`, `routes/api.php`, `HasApiTokens`) y advertencia de migración pendiente `personal_access_tokens`.
- *[2026-12-28 20:32:00]:* Revisada configuración manual de BD: migrada de SQLite a PostgreSQL (`DB_CONNECTION=pgsql`, `127.0.0.1:5432`, BD `proyecto-inmuebles`, usuario `postgres`; contraseña no mostrada) y `config/database.php` con `search_path=negocio`. Driver `database` de sesiones/caché/colas compatible con PostgreSQL, pendiente `php artisan migrate` en la nueva BD (incluida `personal_access_tokens`). Detectada contraseña literal de fallback en `config/database.php:94` (riesgo de seguridad, no mostrada).
- *[2026-12-28 20:42:38]:* Renombrada migración `2026_12_28_222028_create_roles_table.php` a `0000_01_01_000000_create_roles_table.php` para ejecutar `roles` antes de `users` (`users.rol_id` FK a `roles.rol_id`), manteniendo intactas las migraciones base `0001_01_01_*`. Orden resultante: roles → users/password_reset_tokens/sessions → cache → jobs → personal_access_tokens → modules → actions → roles_actions. Sin ciclos; tipos bigint compatibles. No se ejecutó `php artisan migrate`.
- *[2026-12-28 20:47:13]:* Ejecutado `php artisan migrate` (previa verificación con `--pretend`) en PostgreSQL: 8 migraciones OK en orden (`roles`, `users`, `cache`, `jobs`, `personal_access_tokens`, `modules`, `actions`, `roles_actions`). Tablas base y `personal_access_tokens` creadas; llaves foráneas aplicadas sin errores. Nota: `--pretend` ya había creado la tabla `migrations`.
- *[2026-12-28 22:17:59]:* Auditoría de cambios manuales sin commit (`git status`): modificados `app/Models/User.php` (`#[Fillable]`, `#[Hidden]`, `getAllPermittedActionIds()`, `generateOtp()`) y `bootstrap/app.php` (alias middleware `pass` → `PassMiddleware`); nuevos `app/Http/Middleware/PassMiddleware.php` (valida usuario autenticado y acción por ruta/método contra permisos del rol, 403 si no autorizado), `app/Models/Action.php` y `app/Models/RolAction.php` (RBAC). Sintaxis PHP OK. Inconsistencias detectadas sin corregir: `User` sin `$primaryKey='user_id'`; `Action::$incrementing=false` pese a `action_id bigserial`; `RolAction::$primaryKey` con array (Eloquent no soporta PK compuesta); alias `pass` aún sin usar en rutas. No se modificaron archivos en esta auditoría.
- *[2026-12-29 20:42:00]:* Auditoría de cambios manuales sin commit (`git status --short` / `git diff --stat`): modificados `AuthController` (registro ampliado con validación fuerte y transacción, nuevo `getAllUsers`), `User` (`booted()` y PK explícita), `Action` (sin `action_id` en fillable), `DatabaseSeeder` (solo `RolActionSeeder` activo) y `routes/api.php` (grupo `auth:sanctum`+`pass` bajo `/api/auth`); nuevos `Rol`, `Module`, `RoleSeeder`, `ModuleSeeder`, `ActionSeeder` y `RolActionSeeder`. Sintaxis PHP OK (`php -l`). Detectado sin corregir: `$incrementing=false` en modelos RBAC con PK serial, orden/IDs fijos en seeders (fallo de FK en BD limpia), `$th->getMessage()` expuesto al cliente, datos sensibles (`otp`/`api_token`) no ocultos en `getAllUsers`, rutas antiguas comentadas y falta de comentarios obligatorios en varios archivos nuevos. No se modificó ningún archivo en esta auditoría.
- *[2026-12-29 21:00:00]:* Actualizado `AGENTS.md` con la lista de pendientes derivada de la auditoría de cambios manuales: archivos modificados (`AuthController`, `User`, `Action`, `DatabaseSeeder`, `routes/api.php`) y nuevos (`Rol`, `Module`, `RoleSeeder`, `ModuleSeeder`, `ActionSeeder`, `RolActionSeeder`); pendientes priorizados de seguridad (`$th->getMessage()`, `otp`/`api_token`), integridad (`$incrementing=false`, `RolAction::$primaryKey`, seeders con orden/IDs fijos), validación de migraciones, relaciones, comentarios obligatorios y pruebas. No se modificó código de la aplicación.
- *[2027-01-01 21:24:53]:* Aplicadas correcciones autorizadas del bloque Modelos/Seguridad en `app/Models/Rol.php`, `Module.php`, `Action.php` (`$incrementing = true` + relaciones), `RolAction.php` (pivote sin PK simple: `$primaryKey = null`, `$incrementing = false`, relaciones `rol`/`action`) y `User.php` (`#[Hidden]` con `otp`/`api_token`, null-safety en `booted()` para `p_a`/`p_n`, relación `rol`). Verificado: `php -l` OK en los 5 modelos y `composer run test` OK (2 tests). `pint --test app` falla por estilo preexistente y de los modelos tocados (`class_attributes_separation`, `method_chaining_indentation`, etc.); no se aplicó Pint automático. Pendientes marcados en AGENTS.md; queda pendiente corregir estilo con Pint (previa autorización).
