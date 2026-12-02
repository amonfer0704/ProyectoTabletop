# Tabletop Rush
Prototipo de una web que organiza partidas de juego de mesa, rol y cartas.

# Tecnologías usadas:
- HTML, CSS y JavaScript
- PHP con mysqli
- Base de datos MySQL
- Docker y Docker compose

# Cómo arrancarlo
hay que tener Docker Desktop abierto, abrir una terminal en la carpeta del proyecto y poner:

```bash
docker-compose up -d --build
```

Posiblemente pueda tardar, pero es normal. Cuando termine se abre lo siguiente en el navegador:
http://localhost:8085 

La base de datos se crea sola con el fichero `bd/init.sql`

# Usuario para entrar

- Usuario: **ana**
- Contraseña: **2daw**

La contraseña está cifrada en la base de datos con password_hash

# Qué hace la web
- Iniciar y cerrar sesión
- Ver el listado de partidas, crear una nueva, modificarla y borrarla.

# Otros comandos
- Parar: `docker-compose down`
- Parar y borrar la base de datos: `docker-compose down -v`
- Ver si hay algún error de la base de datos: `docker-compose logs bd`

Para saber si ya está listo se puede poner `docker-compose ps`: la `bd` tiene que salir como **healthy**.