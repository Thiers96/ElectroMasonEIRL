# ElectroMason EIRL · Plataforma de cotizaciones y gestión de proyectos

Aplicación web desarrollada como **proyecto de título** de Ingeniería en Informática para ElectroMason EIRL, una empresa de instalaciones eléctricas. Permite a la empresa gestionar cotizaciones, consultas de clientes y proyectos en un solo lugar, y a los clientes consultar el estado de sus proyectos.

## Funcionalidades

**Autenticación y roles**
- Registro e inicio de sesión (Laravel Breeze) con verificación de correo.
- Dos roles, controlados por un middleware propio: **administrador** (`rol_id = 1`) y **cliente** (`rol_id = 2`). Los clientes se registran con rol cliente.
- Validación de **RUT chileno** (módulo 11) con una regla personalizada que distingue personas naturales de empresas.

**Administrador**
- Gestión de usuarios.
- **Cotizaciones:** creación con materiales y mano de obra, cálculo de subtotal, IVA (19 %) y total, y exportación a **PDF** (DomPDF).
- **Consultas:** revisión de las consultas de los clientes y envío de respuestas con adjuntos.
- **Proyectos:** creación y edición asociados a un cliente y una cotización, con fases, ciudad, fechas, observaciones y archivos adjuntos.

**Cliente**
- Envío de consultas y revisión de las respuestas.
- Consulta de sus proyectos y de su estado actual.

## Tecnologías

| Capa | Tecnologías |
|---|---|
| Backend | PHP 8.2 · Laravel 11 |
| Base de datos | MySQL (migraciones y seeders de Eloquent) |
| Frontend | Blade · Bootstrap 5 · Tailwind CSS · Alpine.js · Select2 |
| Build | Vite |
| PDF | barryvdh/laravel-dompdf |
| Autenticación | Laravel Breeze |
| Calidad | PHPUnit · Laravel Pint |

## Modelo de datos

Entidades principales: `users`, `rol`, `ciudad`, `cotizacion`, `materiales`, `mano_obra`, `consulta`, `respuesta`, `proyecto` y `fase`, relacionadas mediante llaves foráneas con borrado en cascada.

```
users ──< cotizacion ──< consulta ──< respuesta
  │            │
  │            └──< proyecto >── fase
  └──────────────────┘     └──── ciudad
```

## Requisitos

- PHP 8.2 o superior (con las extensiones habituales de Laravel y `pdo_mysql`)
- Composer
- Node.js 18 o superior y npm
- MySQL o MariaDB

## Instalación

```bash
# 1. Clonar el repositorio
git clone https://github.com/Thiers96/ElectroMasonEIRL.git
cd ElectroMasonEIRL

# 2. Instalar dependencias
composer install
npm install

# 3. Configurar el entorno
cp .env.example .env
php artisan key:generate
```

Crea una base de datos vacía llamada `electromasoneirl` (o el nombre que prefieras) y ajusta en `.env` las variables `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD`. También conviene dejar `APP_LOCALE=es` y `APP_TIMEZONE=America/Santiago`.

```bash
# 4. Crear tablas y datos iniciales (materiales y ciudades)
php artisan migrate --seed

# 5. Compilar los assets y levantar el servidor
npm run build        # o `npm run dev` durante el desarrollo
php artisan serve
```

La aplicación queda disponible en `http://localhost:8000`.

### Roles y primer administrador

Los seeders cargan materiales y ciudades, pero **no crean los roles ni el usuario administrador**. Antes de registrarte, inserta en la tabla `rol` los roles con `id = 1` (administrador) e `id = 2` (cliente). Los usuarios que se registren desde la web serán clientes; para crear un administrador, cambia manualmente su `rol_id` a `1` en la base de datos.

## Estructura del proyecto

```
app/
├── Http/Controllers/   # Cotizacion, Proyecto, Consulta, Respuesta, User, Profile y Auth
├── Http/Middleware/    # RoleMiddleware (control de acceso por rol)
├── Models/             # Modelos Eloquent
└── Rules/ValidRut.php  # Validación de RUT chileno
database/
├── migrations/         # Esquema de la base de datos
└── seeders/            # Materiales y ciudades
resources/views/        # Vistas Blade (auth, cotizacion, consulta, proyecto, layouts)
routes/web.php          # Rutas agrupadas por rol
tests/                  # Pruebas PHPUnit
```

## Pruebas

```bash
php artisan test
```

Actualmente se incluyen las pruebas de autenticación y perfil de Laravel Breeze.

## Mejoras pendientes

- [ ] Comprobar la propiedad del recurso al eliminar consultas, para que un cliente no pueda borrar las de otro.
- [ ] Definir `$fillable` en los modelos `Materiales` y `Mano_Obra` y alinear la columna `cantidad` con la migración.
- [ ] Recalcular en el servidor los totales de la cotización a partir de los precios de la base de datos, en lugar de usar los enviados por el navegador.
- [ ] Cambiar el cambio de estado del proyecto de GET a PATCH/POST.
- [ ] Eliminar las rutas de prueba (`/test-pdf`).
- [ ] Sembrar roles y un usuario administrador en el seeder.
- [ ] Mover la lógica de cotizaciones a una clase de servicio y añadir pruebas (cálculo de IVA, validación de RUT).
- [ ] Dockerizar el entorno con Laravel Sail.

## Autor

**Bastián Thiers Mol** · Ingeniero en Informática
[LinkedIn](https://linkedin.com/in/bastian-thiers) · bastian.thiers@gmail.com

## Licencia

Proyecto académico y de uso interno de ElectroMason EIRL. Todos los derechos reservados. Basado en el framework [Laravel](https://laravel.com), con licencia MIT.
