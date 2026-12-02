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
- Red interna: Docker Compose.
- Volumen persistente: db_data.

### Entorno en la nube
- Render aloja el servicio web mediante Docker.
- Aiven proporciona la base de datos MySQL.
- Las credenciales se configuran mediante variables de entorno.
- La conexión con Aiven utiliza SSL y el certificado CA.

## 3. Archivos principales

- Dockerfile: construcción de la imagen.
- docker-compose.yml: configuración local.
- schema.sql: estructura de la base de datos.
- .env.example: ejemplo de variables.
- .gitignore: exclusión de archivos sensibles.
- ca.pem: certificado CA de Aiven.
- src/: código fuente PHP.

## 4. Requisitos

- Docker.
- Docker Compose.
- Git.
- Cuenta en GitHub.
- Cuenta en Render y Aiven para el despliegue en la nube.

## 5. Instalación local

Clonar el repositorio:

    git clone https://github.com/DavidMoyaspec/misitio-docker.git
    cd misitio-docker

Crear y configurar el archivo .env:

    cp .env.example .env
    nano .env

Validar la configuración:

    docker compose config --quiet

Construir e iniciar los servicios:

    docker compose up -d --build

Crear la estructura de la base de datos:

    docker compose exec -T db sh -c 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -u root' < schema.sql

Comprobar los contenedores:

    docker compose ps

Abrir en el navegador:

    http://localhost:8080

## 6. Respaldo de la base de datos

Crear carpeta:

    mkdir -p respaldos

Generar respaldo:

    docker compose exec -T db sh -c 'MYSQL_PWD="$MYSQL_PASSWORD" mysqldump --no-tablespaces --single-transaction -u "$MYSQL_USER" --databases "$MYSQL_DATABASE"' > respaldos/misitio_backup.sql

Comprobar el archivo:

    ls -lh respaldos/misitio_backup.sql

## 7. Restauración

Con los servicios iniciados, ejecutar:

   docker compose exec -T db sh -c 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -u root' < respaldos/misitio_backup.sql

Comprobar las tablas:

    docker compose exec db sh -c 'MYSQL_PWD="$MYSQL_PASSWORD" mysql -u "$MYSQL_USER" "$MYSQL_DATABASE" -e "SHOW TABLES;"'

La restauración se probó utilizando una base de datos temporal. Se confirmó que el respaldo restauró un registro y que la base original conservó su registro.

## 8. Seguridad

- Las credenciales reales se almacenan en .env.
- El archivo .env no se publica en GitHub.
- Los respaldos se mantienen fuera de GitHub.
- .env.example contiene valores de ejemplo.
- Las variables sensibles de producción se configuran en Render.
- La conexión remota con Aiven utiliza SSL y el certificado CA.
- El certificado ca.pem se utiliza para verificar la identidad del servidor MySQL.

## 9. Control de versiones

El proyecto está publicado en GitHub:

    https://github.com/DavidMoyaspec/misitio-docker

Se utiliza la rama main y se registran los cambios mediante commits.

## 10. Despliegue en la nube

- Imagen Docker publicada en Docker Hub: moyadavid/mi-apache-web:latest.
- Servicio web desplegado en Render.
- Base de datos MySQL alojada en Aiven.
- Variables de entorno configuradas desde el panel de Render.
- URL pública: https://mi-apache-web-latest.onrender.com

## 11. Autor

Proyecto académico de Infraestructura de Servicios.
TecNM Campus Comalcalco.
Periodo 2026B.
