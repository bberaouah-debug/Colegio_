<<<<<<< HEAD
# Colegio
=======
# Proyecto Colegio (PHP + MySQL)

## Instalación

1. Copiar la carpeta `colegio` dentro de `/var/www/html/`.
2. Crear la base de datos ejecutando:

mysql -u root -p < sql/colegio.sql



3. Acceder a la aplicación desde:

http://TU_IP/colegio/index.php



En mi caso:

http://192.168.3.173/colegio/index.php



## Requisitos

- PHP 8
- MySQL
- Apache2

## Funcionalidades

- Gestión de alumnos (CRUD)
- Gestión de profesores (CRUD)
- Gestión de aulas (CRUD)
- Gestión de asignaturas (CRUD)
- Gestión de clases con:
  - Asignación automática de aula
  - Comprobación de disponibilidad de alumno, profesor y aula
  - Horario 8:00–14:00
  - Lunes a viernes
>>>>>>> 73f1fb7 (Entrega examen colegio)
