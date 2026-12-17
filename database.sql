CREATE DATABASE IF NOT EXISTS workshop5
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE workshop5;

CREATE TABLE IF NOT EXISTS careers (
  id   INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS courses (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(150) NOT NULL,
  code        VARCHAR(20)  NOT NULL UNIQUE,
  career_id   INT          NOT NULL,
  credits     TINYINT UNSIGNED NOT NULL,
  description TEXT,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_courses_career
    FOREIGN KEY (career_id) REFERENCES careers(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO careers (name) VALUES
  ('Ingeniería del Software'),
  ('Administración de Empresas'),
  ('Diseño Gráfico');

INSERT INTO courses (name, code, career_id, credits, description) VALUES
  ('Programación en Ambiente Web I', 'ISW-611', 1, 4, 'Desarrollo de aplicaciones web del lado del servidor con PHP y MySQL.'),
  ('Bases de Datos I',               'ISW-411', 1, 4, 'Modelado relacional, normalización y SQL.'),
  ('Contabilidad General',           'ADM-201', 2, 3, 'Principios básicos de contabilidad financiera.'),
  ('Diseño Digital',                 'DIG-105', 3, 3, 'Fundamentos de composición y herramientas digitales.');
