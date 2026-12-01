# LinksST (Acortador de enlaces)

<p align="center">
  <img src="https://img.shields.io/badge/PHP-%5E8.3-777BB4?logo=php&logoColor=white" alt="PHP ^8.3">
  <img src="https://img.shields.io/badge/Laravel-%5E13.17-FF2D20?logo=laravel&logoColor=white" alt="Laravel ^13.17">
  <img src="https://img.shields.io/badge/Vue.js-3-4FC08D?logo=vuedotjs&logoColor=white" alt="Vue 3">
  <img src="https://img.shields.io/badge/Inertia.js-3-9553E9?logo=inertia&logoColor=white" alt="Inertia.js 3">
  <img src="https://img.shields.io/badge/TypeScript-5-3178C6?logo=typescript&logoColor=white" alt="TypeScript 5">
  <img src="https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white" alt="Tailwind CSS 4">
  <img src="https://img.shields.io/badge/Vite-Plus-646CFF?logo=vite&logoColor=white" alt="Vite Plus">
</p>

**LinksST** te permite acortar y organizar tus enlaces. También puedes revisar las visitas de cada enlace, protegerlo con contraseña y establecer una fecha de vencimiento.

> **Estado y alcance:** proyecto de práctica pensado para uso personal y proyectos pequeños. No está destinado a información sensible, servicios críticos ni grandes volúmenes de tráfico.

## Contenido

- [Funciones](#funciones)
- [Tecnologías](#tecnologías)
- [Requisitos](#requisitos)
- [Instalación](#instalación)
- [Configuración](#configuración)
- [Uso](#uso)
- [Rutas principales](#rutas-principales)
- [Integraciones y límites de solicitudes](#integraciones-y-límites-de-solicitudes)
- [Modelo de datos](#modelo-de-datos)

## Funciones

### Gestión de enlaces

- Crear enlaces con URL de destino, título (opcional) y un código corto generado automáticamente.
- Editar y eliminar los enlaces propios.
- Activar o desactivar enlaces.
- Establecer una fecha de vencimiento (opcional).
- Proteger el acceso al destino con contraseña.
- Consultar los detalles y el estado de cada enlace.
- Buscar por título, código o URL y filtrar por estado en la lista personal.
- Abrir el enlace corto con el formato `/link/{code}`.

Los enlaces inactivos o vencidos no redirigen. Los enlaces protegidos muestran un formulario de contraseña antes de continuar.

### Panel de analíticas

El panel muestra datos de los enlaces del usuario autenticado:

- Cantidad total de enlaces y enlaces activos.
- Clics totales y actividad de los últimos siete días.
- Enlaces con más clics y enlaces creados recientemente.
- Clics asociados a cada enlace.

### Cuentas y administración

- Registro, inicio y cierre de sesión.
- Verificación de correo electrónico y recuperación de contraseña.
- Inicio de sesión con Google mediante OAuth.
- Administración del perfil, contraseña, seguridad y apariencia.
- Panel administrativo para consultar y gestionar los enlaces de todos los usuarios.

El área administrativa está restringida por middleware al rol `2`. Las cuentas nuevas tienen rol `1` por defecto; la asignación del rol administrativo debe hacerse en los datos de usuario.

## Tecnologías

### Backend

- PHP `^8.3`
- Laravel `^13.17`
- Inertia Laravel `^3`
- Laravel Fortify para autenticación
- Laravel Socialite para OAuth con Google
- SQLite como base de datos predeterminada

### Frontend

- Vue `^3.5` y TypeScript
- Inertia.js Vue `^3`
- Tailwind CSS `^4`
- Vite Plus, con plugins de Laravel, Vue, Inertia y Wayfinder
- Reka UI y componentes de interfaz del proyecto
- Lucide para iconos y Vue Sonner para notificaciones

## Requisitos

- PHP `8.3` o superior dentro de la versión compatible con `composer.json`.
- Composer.
- Node.js y npm.
- Extensiones de PHP requeridas por Laravel y su controlador de base de datos.

La configuración inicial usa SQLite. También puedes configurar otro motor admitido por Laravel cambiando las variables `DB_*` y asegurando que ese motor esté disponible en el entorno.

## Instalación

Clona el repositorio e instala la aplicación:

```bash
git clone https://github.com/TeoST09/acortador_links.git
cd acortador_links
composer setup
```

Para iniciar el entorno de desarrollo:

```bash
composer run dev
```

La URL base se define en `APP_URL` dentro de `.env` (por defecto, `http://localhost:8000`).

## Configuración

Revisa `.env` antes de usar la aplicación y ajusta, como mínimo:

```dotenv
APP_NAME=LinksST
APP_URL=http://localhost:8000
APP_LOCALE=es

DB_CONNECTION=sqlite
```

### Inicio de sesión con Google (opcional)

El acceso con Google usa OAuth mediante Laravel Socialite. Para habilitarlo:

1. Crea las credenciales de OAuth para Google y registra la URL del callback como URI de redirección autorizada.
2. Configura las credenciales en `.env`:

```dotenv
GOOGLE_CLIENT_ID=tu_client_id
GOOGLE_CLIENT_SECRET=tu_client_secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

## Uso

1. Registra una cuenta e inicia sesión.
2. Abre **Crear enlace** y proporciona la URL de destino. El título, vencimiento y contraseña son opcionales.
3. Administra tus enlaces desde **Mis enlaces**.
4. Comparte la URL corta que aparece en el detalle del enlace.
5. Consulta los clics y la actividad reciente desde el panel.

## Rutas principales

| Ruta | Acceso | Propósito |
|---|---|---|
| `/` | Público | Página de bienvenida |
| `/link/{code}` | Público | Redirección o formulario de contraseña del enlace |
| `/link/{code}/password` | Público | Verificación de contraseña del enlace |
| `/dashboard` | Usuario autenticado y verificado | Resumen y analíticas |
| `/links` | Usuario autenticado y verificado | Lista de enlaces propios |
| `/links/create` | Usuario autenticado y verificado | Formulario para crear un enlace |
| `POST /links` | Usuario autenticado y verificado | Crear un enlace; tiene límite de solicitudes |
| `/links/{link}` | Propietario autenticado | Detalle del enlace |
| `/admin` | Usuario con rol `2` | Administración global de enlaces |
| `POST /admin/links` | Administrador autenticado y verificado | Crear un enlace; tiene límite de solicitudes |
| `/auth/google` | Público | Inicio del flujo OAuth de Google |
| `/auth/google/callback` | Público | Retorno del proveedor OAuth |
| `/settings/profile` | Usuario autenticado | Perfil de usuario |
| `/settings/security` | Usuario autenticado y verificado | Opciones de seguridad |
| `PUT /settings/password` | Usuario autenticado y verificado | Actualizar contraseña |
| `/settings/appearance` | Usuario autenticado | Preferencia de apariencia |

## Integraciones y límites de solicitudes

- **Google OAuth:**.
- **Rate Limit**.


## Modelo de datos

- **`users`**: cuentas, correo verificado, credenciales y rol. Las cuentas se relacionan con sus enlaces.
- **`links`**: propietario, código único, URL de destino, título, estado, vencimiento y hash de contraseña opcional.
- **`link_clicks`**: enlace visitado, fecha del clic, agente de usuario y dirección IP transformada mediante HMAC con la clave de la aplicación.
- **`sessions`**, **`cache`** y **`cache_locks`**: tablas de infraestructura creadas por las migraciones incluidas.

Las migraciones se encuentran en `database/migrations`. Las visitas exitosas a un enlace se registran para las analíticas; no se guarda la IP en texto plano.

## Desarrollador Por:

Mateo López

TeoST ©