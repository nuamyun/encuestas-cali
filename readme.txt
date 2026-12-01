SISTEMA DE SOLICITUDES DE ENCUESTA - SANTIAGO DE CALI
Desarrollo de Software II - Universidad del Valle
====================================================

REQUISITOS
- Docker Desktop (incluye Docker Compose)
- Git

EJECUCIÓN CON DOCKER
1. Copiar el archivo de entorno:
       cp .env.example .env
   (en Windows: copy .env.example .env)
2. Construir y levantar los contenedores:
       docker compose up -d --build
3. Abrir en el navegador:
       http://localhost:8080
   Chequeo de salud:
       http://localhost:8080/health   -> {"status":"ok","db":true}

La base de datos se crea automáticamente con database/schema.sql,
database/seed.sql, database/barrios.sql y database/demo.sql la primera vez
que se levanta el contenedor de MySQL. Si el puerto 8080 está ocupado,
cambiar APP_PORT en .env.

DATOS DE DEMOSTRACIÓN (database/demo.sql)
84 solicitudes inventadas de los últimos 18 días en los 8 puntos, 6
ventanillas más (una por punto) y 2 hojas de ruta ya entregadas. Las fechas
son relativas al día en que se crea la base. Se regeneran con:
       php database/tools/generar_demo.php > database/demo.sql
Para una base sin datos de demostración, quitar la línea de 04-demo.sql en
docker-compose.yml y recrear la base.

USUARIOS DE PRUEBA (contraseña de todos: Cali2026*)
- admin@encuestas.test              Administrador
- enrutador@encuestas.test          Enrutador
- calidad@encuestas.test            Calidad
- ventanilla@encuestas.test         Ventanilla - Oficina principal (Comuna 17)
- ventanilla.c1@encuestas.test      Ventanilla - Punto de atención Comuna 1
- ventanilla.c6@ .c7@ .c13@ .c14@ .c20@ .c21@encuestas.test
                                    Ventanillas de los demás puntos (demo)
- encuestador@encuestas.test        Encuestador (Esteban)
- encuestador2@, encuestador3@, encuestador4@encuestas.test
                                    Encuestadores (Diana, Jorge, Marta)
- encuestador.rural@encuestas.test  Encuestador de zona rural (Óscar)

Para borrar la base y recrearla desde cero:
       docker compose down -v
       docker compose up -d --build

CARGA DE BARRIOS Y VEREDAS (división territorial de Cali)
Fuente oficial: IDESC - Alcaldía de Santiago de Cali, "Listado de barrios,
veredas y sectores" de la DIVIPOLA adoptada por el Acuerdo 0636 de 2026:
  https://idesc.cali.gov.co/download/divipola/listado_barrios_veredas_sectores.xlsx
El Excel está en database/fuentes/ junto con los CSV extraídos de él:
  - barrios_urbanos.csv   342 barrios en las 22 comunas
  - veredas_rurales.csv    95 veredas y 20 sectores de expansión en los
                           15 corregimientos
database/barrios.sql (457 registros) se genera con:
  docker compose run --rm -v "${PWD}/database:/var/www/html/database" app php database/tools/importar_barrios.php --barrios=database/fuentes/barrios_urbanos.csv --veredas=database/fuentes/veredas_rurales.csv --salida=database/barrios.sql
  (en CMD usar "%cd%/database" en lugar de "${PWD}/database")
Después de regenerarlo, recrear la base:
  docker compose down -v
  docker compose up -d --build

PRUEBAS
GitHub Actions las ejecuta en cada push (pestaña Actions del repositorio).
Para correrlas en el equipo hace falta PHP 8.4 y Composer instalados:
       composer install
       vendor/bin/phpunit --testdox

TECNOLOGÍAS Y VERSIONES
  Capa                  Tecnología                 Versión         Dónde se define
  Lenguaje              PHP                        8.4.x           Dockerfile (imagen php:8.4-apache)
  Servidor web          Apache HTTP Server         2.4.x           Dockerfile (imagen php:8.4-apache)
  Base de datos         MySQL                      8.4.x (LTS)     docker-compose.yml (imagen mysql:8.4)
  Acceso a datos        PDO + pdo_mysql            la de PHP       Dockerfile (docker-php-ext-install)
  Interfaz              Bootstrap                  5.3.3           config/app.php
  Mapas                 Leaflet + OpenStreetMap    1.9.4           config/app.php
  Gráficos (dashboard)  Chart.js                   4.4.1           config/app.php
  PDF                   Generador propio           -               app/Core/Pdf.php
  Pruebas               PHPUnit                    11.5 o 12       composer.json
  Dependencias          Composer                   2.x             Dockerfile (imagen composer:2)
  Contenedores          Docker + Docker Compose    Docker Desktop
  Integración continua  GitHub Actions             .github/workflows/ci.yml
  Control de versiones  Git + GitHub
  Gestión del proyecto  Jira
Para ver las versiones desde la terminal:
       docker compose exec app php -v
       docker compose exec app apache2 -v
       docker compose exec db mysql --version

CONEXIÓN A LA BASE DE DATOS
  .env                     contraseñas y puertos (no se sube a GitHub)
  docker-compose.yml       pasa DB_HOST, DB_PORT, DB_NAME, DB_USER y
                           DB_PASSWORD al contenedor de la aplicación
  config/database.php      ÚNICO lugar con los datos de conexión
  app/Core/Database.php    abre la conexión con PDO (utf8mb4, hora de Colombia)
  app/Models/*.php         hacen las consultas usando esa conexión
Dentro de Docker, MySQL se llama "db" y escucha en el puerto 3306.
Desde el equipo (por ejemplo, MySQL Workbench): localhost, puerto 3307,
usuario app, contraseña la de DB_PASSWORD en .env (por defecto app_secret).

ESTRUCTURA (patrón Modelo-Vista-Controlador)
  public/                  Punto de entrada (index.php), CSS y JavaScript
  app/
    Controllers/           C: reciben la petición, usan modelos y vistas
    Models/                M: consultas SQL (UsuarioModel, SolicitudModel,
                              CatalogoModel, HojaRutaModel, ReporteModel)
      Reglas/              M: reglas de negocio y validaciones (sin SQL)
    Views/                 V: plantillas HTML por módulo y layouts
      Pdf/                 V: hoja de ruta e informe en PDF
    Core/                  Núcleo: enrutador, sesión, CSRF, autenticación,
                           menú por perfil, vistas, conexión a la base y
                           generador de PDF
    helpers.php            Funciones de ayuda para las vistas
  config/
    routes.php             Rutas y perfiles autorizados en cada una
    database.php           Datos de conexión a MySQL
    app.php                Nombre, versión y librerías del navegador
  database/                Esquema, usuarios de prueba, barrios, datos de
                           demostración y los scripts que los generan
  tests/Unit/              Pruebas unitarias (PHPUnit)
  .github/workflows/       Pipeline de GitHub Actions
  Dockerfile, docker-compose.yml   Contenedores de la aplicación y de MySQL

REGLAS DE LAS SOLICITUDES
- Cada solicitud guarda el número de documento del solicitante. Una misma
  persona puede tener máximo 2 solicitudes activas (pendientes o listas);
  las rechazadas no cuentan. El límite está en
  app/Models/Reglas/SolicitudValidator.php (MAX_SOLICITUDES_POR_DOCUMENTO).
- Estados: toda solicitud nace "pendiente". En la bitácora, el enrutador la
  marca "lista" (puede ir a una hoja de ruta) o "rechazada" (con motivo
  obligatorio), y puede devolverla a "pendiente".

ENTREGA 2 (R5 a R9)
- R5 Puntos de atención fijos: la tabla puntos_atencion guarda la ubicación
  de la oficina principal (Comuna 17) y de los puntos de las comunas 1, 6, 7,
  13, 14, 20 y 21. Todos los mapas los muestran (★ oficina principal, P punto)
  y el inicio tiene un mapa con los 8 puntos. Las coordenadas son
  aproximadas y se ajustan en database/schema.sql.
- R6 Hojas de ruta (enrutador, menú "Hojas de ruta"): se elige encuestador,
  zona (urbana o rural), comuna opcional, punto de entrega y fecha. El
  sistema toma hasta 20 solicitudes LISTAS sin hoja, las más urgentes por
  fecha límite, las ordena por comuna y barrio y calcula los datos de
  control: orden, día de trabajo (10 visitas/día urbano, 5 rural), fecha
  estimada de visita y si queda "en riesgo" (después de la fecha límite).
  Reglas en app/Models/Reglas/HojaRutaPlanificador.php. Una solicitud en una
  hoja ya no cambia de estado en la bitácora.
- R7 Entrega: la hoja se genera para el día siguiente; la ventanilla del
  punto la imprime y la marca "entregada" en la mañana (menú "Entrega de
  hojas"). El encuestador la consulta en "Mis hojas de ruta".
- R8 Informes en PDF: hoja de ruta (cualquier perfil que la pueda ver) e
  informe de solicitudes del administrador (menú "Informes"), por rango de
  fechas y punto. Los PDF los arma app/Core/Pdf.php, sin librerías externas.
- R9 Dashboard (administrador y enrutador): indicadores y gráficos por día,
  estado, punto, zona y encuestador. Cálculos en
  app/Models/Reglas/Indicadores.php (los mismos del informe en PDF).
