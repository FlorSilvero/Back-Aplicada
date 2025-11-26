
-- CREACIÓN DE LA BASE DE DATOS
CREATE DATABASE gestion_cursos;
\c gestion_cursos;

-- TABLA: diplomaturas
CREATE TABLE diplomaturas (
    id BIGSERIAL PRIMARY KEY,
    codigo_versionado VARCHAR(20) NOT NULL,
    nombre TEXT NOT NULL,
    descripcion TEXT,
    objetivos TEXT,
    fecha_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    version_anterior_id BIGINT REFERENCES diplomaturas(id) ON DELETE SET NULL
);

-- TABLA: cursos
CREATE TABLE cursos (
    id BIGSERIAL PRIMARY KEY,
    codigo_versionado VARCHAR(20) NOT NULL,
    diplomatura_id BIGINT REFERENCES diplomaturas(id) ON DELETE SET NULL,
    nombre TEXT NOT NULL,
    descripcion TEXT,
    duracion TEXT,
    fecha_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    curso_origen_id BIGINT REFERENCES cursos(id) ON DELETE SET NULL,
    version_anterior_id BIGINT REFERENCES cursos(id) ON DELETE SET NULL
);

-- TABLA: modulos
CREATE TABLE modulos (
    id BIGSERIAL PRIMARY KEY,
    codigo_versionado VARCHAR(20) NOT NULL,
    diplomatura_id BIGINT REFERENCES diplomaturas(id) ON DELETE SET NULL,
    curso_id BIGINT REFERENCES cursos(id) ON DELETE SET NULL,
    nombre TEXT NOT NULL,
    descripcion TEXT,
    fecha_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    modulo_origen_id BIGINT REFERENCES modulos(id) ON DELETE SET NULL,
    version_anterior_id BIGINT REFERENCES modulos(id) ON DELETE SET NULL
);

-- TABLA: temas
CREATE TABLE temas (
    id BIGSERIAL PRIMARY KEY,
    modulo_id BIGINT REFERENCES modulos(id) ON DELETE CASCADE,
    nombre TEXT NOT NULL,
    descripcion TEXT,
    tema_padre_id BIGINT REFERENCES temas(id) ON DELETE SET NULL
);

-- TABLA: materiales
CREATE TABLE materiales (
    id BIGSERIAL PRIMARY KEY,
    titulo TEXT NOT NULL,
    descripcion TEXT,
    url TEXT NOT NULL,
    fecha_agregado TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    tema_id BIGINT REFERENCES temas(id) ON DELETE SET NULL,
    modulo_id BIGINT REFERENCES modulos(id) ON DELETE SET NULL,
    curso_id BIGINT REFERENCES cursos(id) ON DELETE SET NULL,
    diplomatura_id BIGINT REFERENCES diplomaturas(id) ON DELETE SET NULL,
    CHECK (
        (tema_id IS NOT NULL)::int +
        (modulo_id IS NOT NULL)::int +
        (curso_id IS NOT NULL)::int +
        (diplomatura_id IS NOT NULL)::int = 1
    )
);
