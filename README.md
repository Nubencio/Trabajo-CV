# Plataforma Web de Currículum Vitae Digital

## 1. Descripción general

Aplicación web académica para presentar los currículums del equipo y permitir que cada integrante administre su propia información. La información se consulta desde una API REST construida con Laravel.

## 2. Tecnologías utilizadas

- PHP 8.5 y Laravel 13 para el Back-End.
- API REST con autenticación JWT.
- HTML5, CSS3 y JavaScript puro (Vanilla) para el Front-End.
- MariaDB como base de datos relacional.
- Docker y Docker Compose para ejecutar la aplicación y la base de datos.

## 3. Estructura del proyecto

- `app/Models`: modelos de usuario, perfil, cursos, habilidades, experiencias y proyectos.
- `app/Http/Controllers/Api`: controladores de autenticación, perfiles y CRUD.
- `routes/api.php`: endpoints de la API REST.
- `database/migrations`: creación de tablas y relaciones.
- `database/seeders/DatabaseSeeder.php`: cuentas iniciales de prueba.
- `public/index.html`, `public/styles.css`, `public/app.js`: interfaz HTML, CSS y JavaScript.
- `Dockerfile` y `compose.yaml`: configuración de los contenedores.

## 4. Base de datos seleccionada

Se utiliza MariaDB. Las tablas principales son usuarios, perfiles, cursos, habilidades, experiencias y proyectos. Cada perfil pertenece a un usuario y sus elementos del currículum se relacionan mediante claves foráneas. El volumen `mariadb_data` conserva la información al reiniciar los contenedores.

## 5. Construcción y ejecución con Docker

Requisito: Docker Desktop con Docker Compose instalado y en ejecución. No se necesita instalar PHP ni Composer localmente. Antes del primer inicio, crear el archivo local `.env` desde `.env.example` y definir contraseñas de demostración en `DEMO_SEBASTIAN_PASSWORD` y `DEMO_DIEGO_PASSWORD` (al menos 5 caracteres). El archivo `.env` está excluido de Git; no se deben subir contraseñas reales al repositorio.

En PowerShell, ejecutar:

```powershell
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
notepad .env
```

Agregar y guardar las dos variables de contraseña en ese archivo antes de continuar.

Desde la carpeta del proyecto, ejecutar:

```bash
docker compose up --build
```

Docker instala las dependencias, genera las claves de aplicación y JWT, ejecuta las migraciones y carga las cuentas iniciales. Al completar el inicio, abrir <http://localhost:8000>. Para detener los contenedores, presionar `Ctrl+C`.

## 6. Credenciales de usuarios de prueba

| Integrante | Correo | Contraseña inicial |
| --- | --- | --- |
| Sebastian Adriazola | `sebastian@example.test` | Definida localmente en `DEMO_SEBASTIAN_PASSWORD`. |
| Diego Garcia | `diego@example.test` | Definida localmente en `DEMO_DIEGO_PASSWORD`. |

Son cuentas locales de demostración. Sus contraseñas no se incluyen en el repositorio. El equipo confirmado está formado por dos integrantes. La pauta solicita tres cuentas y perfiles; se consultará al docente cómo adaptar ese requisito.

## 7. Endpoints principales de la API REST

| Método | Endpoint | Descripción |
| --- | --- | --- |
| POST | `/api/login` | Iniciar sesión y obtener un JWT. |
| POST | `/api/logout` | Cerrar sesión e invalidar el JWT. |
| GET | `/api/me` | Consultar al usuario autenticado. |
| GET | `/api/perfiles` | Consultar perfiles públicos. |
| GET | `/api/perfiles/{id}` | Consultar un perfil individual. |
| PUT | `/api/perfil` | Actualizar el perfil propio. |
| GET, POST | `/api/cursos` | Consultar y crear cursos propios. |
| PUT, DELETE | `/api/cursos/{id}` | Actualizar y eliminar cursos propios. |
| GET, POST | `/api/habilidades` | Consultar y crear habilidades propias. |
| PUT, DELETE | `/api/habilidades/{id}` | Actualizar y eliminar habilidades propias. |
| GET, POST | `/api/experiencias` | Consultar y crear experiencias propias. |
| PUT, DELETE | `/api/experiencias/{id}` | Actualizar y eliminar experiencias propias. |
| GET, POST | `/api/proyectos` | Consultar y crear proyectos propios. |
| PUT, DELETE | `/api/proyectos/{id}` | Actualizar y eliminar proyectos propios. |

Las rutas administrativas requieren autenticación JWT. El Back-End busca los registros a través del perfil del usuario autenticado para impedir que modifique información de otro integrante.

## 8. Autenticación JWT

El Front-End envía correo y contraseña a `POST /api/login`. Laravel valida las credenciales y responde con un token JWT con expiración de 60 minutos. JavaScript guarda el token en `localStorage` y lo incluye en las solicitudes protegidas mediante `Authorization: Bearer <token>`. La contraseña no se guarda en el navegador. Las contraseñas de las cuentas se almacenan con hash. Al cerrar sesión, el Front-End elimina el token y Laravel lo invalida.

## 9. Uso de herramientas de Inteligencia Artificial

Se utilizó Inteligencia Artificial como apoyo para generar y organizar el esqueleto del proyecto, el código inicial del Front-End y la API, y la documentación. Los integrantes revisarán, adaptarán y estudiarán el código para poder explicar su funcionamiento.
