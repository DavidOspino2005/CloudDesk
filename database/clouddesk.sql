CREATE DATABASE IF NOT EXISTS clouddesk
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE clouddesk;

-- =====================================================
-- TABLA DE TICKETS
-- =====================================================

CREATE TABLE IF NOT EXISTS tickets (

    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    solicitante VARCHAR(100) NOT NULL,

    correo VARCHAR(150) NOT NULL,

    asunto VARCHAR(200) NOT NULL,

    descripcion TEXT NOT NULL,

    categoria ENUM(
        'Hardware',
        'Software',
        'Redes',
        'Correo',
        'Accesos',
        'Otros'
    ) NOT NULL,

    prioridad ENUM(
        'Baja',
        'Media',
        'Alta',
        'Critica'
    ) NOT NULL DEFAULT 'Media',

    estado ENUM(
        'Pendiente',
        'En proceso',
        'Resuelto'
    ) NOT NULL DEFAULT 'Pendiente',

    tecnico VARCHAR(100) DEFAULT NULL,

    solucion TEXT DEFAULT NULL,

    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    fecha_actualizacion TIMESTAMP
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_estado (estado),

    INDEX idx_prioridad (prioridad),

    INDEX idx_categoria (categoria)

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

INSERT INTO tickets (
    solicitante,
    correo,
    asunto,
    descripcion,
    categoria,
    prioridad,
    estado,
    tecnico,
    solucion
)
VALUES
(
    'Carlos Martinez',
    'carlos@example.com',
    'Equipo no enciende',
    'El equipo de computo no responde al encenderlo.',
    'Hardware',
    'Alta',
    'Pendiente',
    NULL,
    NULL
),
(
    'Laura Gomez',
    'laura@example.com',
    'Problemas de conexion a Internet',
    'La conexion a Internet presenta interrupciones.',
    'Redes',
    'Critica',
    'En proceso',
    'Tecnico 01',
    NULL
),
(
    'Andres Lopez',
    'andres@example.com',
    'Instalacion de software',
    'Se requiere instalar software de oficina.',
    'Software',
    'Media',
    'Resuelto',
    'Tecnico 02',
    'Software instalado correctamente.'
),
(
    'Valentina Rodriguez',
    'valentina@example.com',
    'Error de correo institucional',
    'No es posible enviar mensajes.',
    'Correo',
    'Alta',
    'En proceso',
    'Tecnico 01',
    NULL
),
(
    'Miguel Perez',
    'miguel@example.com',
    'Restablecimiento de acceso',
    'El usuario requiere recuperar su acceso.',
    'Accesos',
    'Baja',
    'Resuelto',
    'Tecnico 03',
    'Acceso restablecido correctamente.'
);

SHOW TABLES;

DESCRIBE tickets;

SELECT * FROM tickets;

SELECT COUNT(*) AS total
FROM tickets;

SELECT estado, COUNT(*) AS cantidad
FROM tickets
GROUP BY estado;

SELECT prioridad, COUNT(*) AS cantidad
FROM tickets
GROUP BY prioridad;

SELECT categoria, COUNT(*) AS cantidad
FROM tickets
GROUP BY categoria;

CREATE USER IF NOT EXISTS
'clouddesk_app'@'172.31.0.0/255.255.0.0'
IDENTIFIED BY 'REEMPLAZAR_CONTRASENA';

GRANT SELECT, INSERT, UPDATE, DELETE
ON clouddesk.*
TO 'clouddesk_app'@'172.31.0.0/255.255.0.0';

SHOW GRANTS FOR
'clouddesk_app'@'172.31.0.0/255.255.0.0';
