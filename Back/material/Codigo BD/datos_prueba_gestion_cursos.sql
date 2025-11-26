
-- DIPLOMATURAS
INSERT INTO diplomaturas (codigo_versionado, nombre, descripcion, objetivos)
VALUES 
('1', 'Diplomatura en Desarrollo Web', 'Formación integral en tecnologías web', 'Capacitar en HTML, CSS, JS, Laravel, PostgreSQL'),
('1.1', 'Diplomatura en Desarrollo Web', 'Versión actualizada con React', 'Agregar frontend moderno con React');

-- CURSOS
INSERT INTO cursos (codigo_versionado, diplomatura_id, nombre, descripcion, duracion)
VALUES 
('1', 1, 'Curso de Backend con Laravel', 'Introducción y práctica en Laravel', '3 meses'),
('1.1', 1, 'Curso de Backend con Laravel', 'Versión con autenticación avanzada', '3 meses'),
('2', 1, 'Curso de PostgreSQL', 'Manejo de bases de datos relacionales', '2 meses');

-- MODULOS
INSERT INTO modulos (codigo_versionado, curso_id, nombre, descripcion)
VALUES 
('1', 1, 'Fundamentos de Laravel', 'Rutas, controladores, vistas'),
('1.1', 1, 'Fundamentos de Laravel', 'Agrega Eloquent y migraciones'),
('2', 3, 'Consultas SQL', 'SELECT, JOIN, funciones de agregación');

-- TEMAS
INSERT INTO temas (modulo_id, nombre, descripcion)
VALUES 
(1, 'Rutas en Laravel', 'Definir rutas básicas y con parámetros'),
(1, 'Controladores', 'Controladores como clases y funciones'),
(3, 'JOINS', 'Combinación de tablas en SQL');

-- MATERIALES
INSERT INTO materiales (titulo, descripcion, url, tema_id)
VALUES 
('Video: Introducción a rutas', 'Explicación en video sobre rutas en Laravel', 'https://example.com/laravel-rutas', 1),
('Artículo sobre JOINS', 'Explicación de LEFT, RIGHT, INNER JOIN', 'https://example.com/sql-joins', 3);

-- También insertamos materiales directamente en curso, módulo y diplomatura
INSERT INTO materiales (titulo, descripcion, url, curso_id)
VALUES ('Guía Laravel avanzada', 'Documento PDF con patrones de arquitectura', 'https://example.com/guia-laravel', 1);

INSERT INTO materiales (titulo, descripcion, url, modulo_id)
VALUES ('Ejercicios SQL', 'PDF con ejercicios prácticos de JOIN y GROUP BY', 'https://example.com/sql-ejercicios', 3);

INSERT INTO materiales (titulo, descripcion, url, diplomatura_id)
VALUES ('Plan de estudio general', 'Documento institucional con temario completo', 'https://example.com/plan-estudio', 1);
