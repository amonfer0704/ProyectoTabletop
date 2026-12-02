SET NAMES utf8mb4;
CREATE TABLE usuarios(
    cod_usuario INT AUTO_INCREMENT  PRIMARY KEY,
    nick    VARCHAR(30) NOT NULL UNIQUE,
    nombre  VARCHAR(50) NOT NULL,
    contrasenia VARCHAR(255) NOT NULL,
    borrado BOOLEAN NOT NULL    DEFAULT FALSE
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;

INSERT INTO usuarios(nick, nombre, contrasenia)
    VALUES("ana", "Ana", "$2y$10$cCImZgZlVDRT1Uu5jrdOEeZJz0EzBCkNBx0/NDKpcHxTkD41IPgAm");

CREATE TABLE partidas(
    cod_partida INT AUTO_INCREMENT PRIMARY KEY,
    borrado BOOLEAN NOT NULL DEFAULT FALSE,
    juego   VARCHAR(50) NOT NULL,
    lugar   VARCHAR(50) NOT NULL,
    fecha   DATE        NOT NULL,
    hora    TIME        NOT NULL,
    plazas  INT         NOT NULL,
    estado  VARCHAR(20) NOT NULL DEFAULT "abierta"
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;

INSERT INTO partidas(juego, lugar, fecha, hora, plazas, estado)
    VALUES("Warhammer 40k", "Sharkgames", "2026-11-20", "18:00", 4, 'abierta'),
        ("D&D", "Biblioteca municipal de Antequera", "2026-12-13", "17:30:00", 5, "abierta"),
        ("Magic the Gathering", "Café Meeple", "2026-12-19", "19:00:00", 8, "cerrada");