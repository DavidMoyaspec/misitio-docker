# misitio-docker

Servicio web desarrollado con PHP y MySQL mediante Docker.

## 1. Datos generales

- Proyecto: misitio
- Alumno: David Escalante Moya
- Institución: TecNM Campus Comalcalco
- Asignatura: Infraestructura de Servicios
- Periodo: 2026B
- GitHub: https://github.com/DavidMoyaspec/misitio-docker
- Sitio web: https://mi-apache-web-latest.onrender.com

## 2. Arquitectura

### Entorno local
- Aplicación web: PHP 8.2 y Apache.
- Contenedor web: puerto 80.
- Puerto publicado: 8080.
- Base de datos: MySQL 8.0.
- Puerto MySQL local: 127.0.0.1:3306.
- Volumen persistente: db_data.

### Entorno en la nube
- Render aloja el servicio web mediante Docker.
- Aiven proporciona la base de datos MySQL.
- Las credenciales se configuran mediante variables de entorno.

## 3. Archivos principales

- Dockerfile: construcción de la imagen.
- docker-compose.yml: configuración local.
- schema.sql: estructura de la base de datos.
- .env.example: ejemplo de variables.
- .gitignore: exclusión de archivos sensibles.
- src/: código fuente PHP.

## 4. Requisitos

- Docker.
- Docker Compose.
- Git.

## 5. Instalación local

Clonar el repositorio:

    git clone https://github.com/DavidMoyaspec/misitio-docker.git
    cd misitio-docker

Crear y configurar el archivo .env a partir de .env.example.

Iniciar los servicios:

    docker compose up -d --build

Comprobar:

    docker compose ps

Abrir http://localhost:8080

## 6. Respaldo de la base de datos

Crear carpeta:

    mkdir -p respaldos

Generar respaldo:

    docker compose exec -T db sh -c 'MYSQL_PWD="$MYSQL_PASSWORD" mysqldump --no-tablespaces --single-transaction -u "$MYSQL_USER" --databases "$MYSQL_DATABASE"' > respaldos/misitio_backup.sql

## 7. Restauración

Con los servicios iniciados, ejecutar:

    docker compose exec -T db sh -c 'MYSQL_PWD="$MYSQL_PASSWORD" mysql -u "$MYSQL_USER"' < respaldos/misitio_backup.sql

Comprobar las tablas:

    docker compose exec db sh -c 'MYSQL_PWD="$MYSQL_PASSWORD" mysql -u "$MYSQL_USER" "$MYSQL_DATABASE" -e "SHOW TABLES;"'

## 8. Seguridad

- Las credenciales reales se almacenan en .env.
- Los archivos .env y .evn no se publican.
- Los respaldos se mantienen fuera de GitHub.
- .env.example contiene valores de ejemplo.
- Las variables sensibles de producción se configuran en Render.

## 9. Control de versiones

El proyecto está publicado en GitHub y utiliza la rama main.

## 10. Autor

Proyecto académico de Infraestructura de Servicios.
TecNM Campus Comalcalco.
2026B.
