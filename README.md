# Workshop 5 – ISW-613

CRUD de **Cursos** hecho con **CodeIgniter 3**, el framework MVC que se usa en las semanas 9 a 12 del curso.

## Archivos del CRUD

| Capa | Archivo | Qué hace |
|---|---|---|
| Modelo | `application/models/Course_model.php` | Consultar, insertar, actualizar y eliminar cursos |
| Modelo | `application/models/Career_model.php` | Lista de carreras para el formulario |
| Controlador | `application/controllers/Courses.php` | Acciones `index`, `create`, `edit` y `delete`, con validaciones |
| Vista | `application/views/courses/index.php` | Tabla de cursos |
| Vista | `application/views/courses/form.php` | Formulario para crear y editar |
| Vista | `application/views/templates/` | Encabezado y pie comunes |
| Estilos | `assets/css/style.css` | Estructura básica |
| Base de datos | `database.sql` | Crea la base `workshop5` con datos de prueba |

## Rutas

| URL | Verbo | Acción |
|---|---|---|
| `index.php/courses` | GET | Listar cursos |
| `index.php/courses/create` | GET / POST | Mostrar el formulario y guardar |
| `index.php/courses/edit/{id}` | GET / POST | Mostrar el formulario y actualizar |
| `index.php/courses/delete/{id}` | POST | Eliminar |

## Cómo ejecutar

1. Importe `database.sql` en MySQL (phpMyAdmin o `mysql -u root -p < database.sql`).
2. Si su MySQL tiene otro usuario o contraseña, cámbielos en `application/config/database.php`.
3. Opción A (XAMPP): copie la carpeta a `htdocs` y abra `http://localhost/workshop5/`.
4. Opción B (servidor de PHP): `php -S localhost:8000` dentro de la carpeta y abra `http://localhost:8000`.
