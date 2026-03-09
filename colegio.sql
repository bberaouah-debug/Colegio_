CREATE DATABASE IF NOT EXISTS colegio;
USE colegio;

CREATE TABLE alumnos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50),
    apellidos VARCHAR(50),
    curso VARCHAR(20),
    borrado TINYINT DEFAULT 0
);

CREATE TABLE profesores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50),
    apellidos VARCHAR(50),
    especialidad VARCHAR(50),
    borrado TINYINT DEFAULT 0
);

CREATE TABLE aulas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(10),
    capacidad INT,
    edificio VARCHAR(20),
    borrado TINYINT DEFAULT 0
);

CREATE TABLE asignaturas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50),
    descripcion VARCHAR(100),
    borrado TINYINT DEFAULT 0
);

CREATE TABLE clases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fecha DATE,
    hora TIME,
    alumno_id INT,
    profesor_id INT,
    aula_id INT,
    asignatura_id INT
);

-- Insertar 100 alumnos
INSERT INTO alumnos (nombre, apellidos, curso)
SELECT CONCAT('Alumno', n), 'Apellido', '1A'
FROM (
    SELECT @row := @row + 1 AS n FROM
    (SELECT 0 UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) t1,
    (SELECT 0 UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) t2,
    (SELECT @row:=0) t0
) x
LIMIT 100;

-- Insertar 10 profesores
INSERT INTO profesores (nombre, apellidos, especialidad) VALUES
('Juan', 'Pérez', 'Matemáticas'),
('Ana', 'López', 'Lengua'),
('Carlos', 'García', 'Historia'),
('Marta', 'Santos', 'Inglés'),
('Luis', 'Martín', 'Física'),
('Sara', 'Ruiz', 'Química'),
('David', 'Torres', 'Biología'),
('Elena', 'Castro', 'Música'),
('Jorge', 'Navarro', 'Tecnología'),
('Laura', 'Gil', 'Plástica');

-- Insertar 8 aulas
INSERT INTO aulas (numero, capacidad, edificio) VALUES
('A1', 30, 'Ed1'),
('A2', 25, 'Ed1'),
('A3', 20, 'Ed1'),
('B1', 30, 'Ed2'),
('B2', 25, 'Ed2'),
('C1', 40, 'Ed3'),
('C2', 35, 'Ed3'),
('D1', 50, 'Ed4');

-- Insertar 12 asignaturas
INSERT INTO asignaturas (nombre, descripcion) VALUES
('Matemáticas', 'Números y operaciones'),
('Lengua', 'Gramática y lectura'),
('Historia', 'Historia del mundo'),
('Inglés', 'Idioma inglés'),
('Física', 'Fuerzas y energía'),
('Química', 'Sustancias y reacciones'),
('Biología', 'Seres vivos'),
('Música', 'Teoría musical'),
('Tecnología', 'Tecnología básica'),
('Plástica', 'Arte y dibujo'),
('Geografía', 'Mapa y territorios'),
('Informática', 'Ordenadores y software');

