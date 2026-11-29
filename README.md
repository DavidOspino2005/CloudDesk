# ☁️ CloudDesk — Sistema de gestión de soporte técnico

![AWS](https://img.shields.io/badge/AWS-EC2%20%7C%20ALB-FF9900?logo=amazonwebservices&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white)
![Ubuntu](https://img.shields.io/badge/Ubuntu-24.04%20LTS-E95420?logo=ubuntu&logoColor=white)
![Versión](https://img.shields.io/badge/versión-1.0-2563EB)

Proyecto final de **Computación en la Nube** — Universidad Autónoma del Caribe, 2026-II.

CloudDesk es una aplicación web de mesa de ayuda que permite registrar, consultar, actualizar y eliminar solicitudes de soporte técnico. Está desplegada en Amazon Web Services (AWS) mediante tres servidores PHP distribuidos en distintas zonas de disponibilidad, un Application Load Balancer y una base de datos MySQL centralizada.

## Contenido

- [Objetivos](#objetivos)
- [Funcionalidades](#funcionalidades)
- [Arquitectura AWS](#arquitectura-aws)
- [Tecnologías](#tecnologías)
- [Estructura del proyecto](#estructura-del-proyecto)
- [Base de datos](#base-de-datos)
- [Seguridad](#seguridad)
- [Instalación y despliegue](#instalación-y-despliegue)
- [Pruebas y resultados](#pruebas-y-resultados)
- [Evidencias](#evidencias)
- [Limitaciones y mejoras](#limitaciones-y-mejoras)
- [Integrantes](#integrantes)

## Acceso a la aplicación

- **Aplicación:** [CloudDesk — Dashboard](http://clouddesk-alb-2121637974.us-east-1.elb.amazonaws.com/)
- **Comprobación de estado:** [health.php](http://clouddesk-alb-2121637974.us-east-1.elb.amazonaws.com/health.php)
- **Repositorio:** [GitHub — CloudDesk](https://github.com/DavidOspino2005/CloudDesk)

> Entorno académico de demostración con datos ficticios. Los enlaces dependen de que los recursos de AWS permanezcan activos. La aplicación utiliza HTTP y no debe recibir información personal real ni credenciales. Se recomienda limitar el acceso a los participantes de la demostración.

## Objetivos

**Objetivo general:** Implementar un sistema web de soporte técnico sobre una arquitectura distribuida en AWS, con balanceo de carga y tolerancia a fallos en la capa de aplicación.

**Objetivos específicos:**

- Desarrollar una aplicación PHP para administrar tickets mediante operaciones CRUD.
- Configurar tres servidores web EC2 en diferentes zonas de disponibilidad y una base de datos MySQL centralizada.
- Distribuir solicitudes HTTP mediante Application Load Balancer y verificar el estado de los destinos.
- Comprobar el funcionamiento de la aplicación, el balanceo de carga y la recuperación ante la interrupción de un servidor web.
- Documentar la implementación y sus resultados mediante código, scripts y evidencias.

## Funcionalidades

- Dashboard con indicadores de tickets totales, pendientes, en proceso y resueltos.
- Creación, consulta, edición y eliminación de tickets (CRUD).
- Asignación de técnico y registro de soluciones.
- Búsqueda y filtros por estado y prioridad, incluidos filtros combinados.
- Identificación del servidor que atendió la solicitud.
- Endpoint `health.php` para verificar la aplicación y su conexión con MySQL.

| Estados | Prioridades | Categorías |
|---|---|---|
| Pendiente | Baja | Hardware |
| En proceso | Media | Software |
| Resuelto | Alta | Redes |
| | Crítica | Correo |
| | | Accesos |
| | | Otros |

![Dashboard de CloudDesk](evidencias/04-aplicacion/01-dashboard.png)

## Arquitectura AWS

![Diagrama de arquitectura AWS](documentacion/Arquitectura_AWS.png)

La arquitectura utiliza una VPC en la región **us-east-1 (Norte de Virginia)**. El balanceador recibe las solicitudes de los clientes y las distribuye entre los servidores web saludables. Los tres servidores consultan la misma base de datos mediante la red privada.

| Recurso | Nombre | Zona | Función |
|---|---|---|---|
| Application Load Balancer | `clouddesk-alb` | us-east-1a/b/c | Entrada HTTP y distribución de tráfico |
| Target Group | `clouddesk-tg` | us-east-1a/b/c | Registro y comprobación de servidores |
| EC2 | `clouddesk-php-01` | us-east-1a | Apache y PHP |
| EC2 | `clouddesk-php-02` | us-east-1b | Apache y PHP |
| EC2 | `clouddesk-php-03` | us-east-1c | Apache y PHP |
| EC2 | `clouddesk-mysql` | us-east-1a | Base de datos MySQL |

### Configuración del balanceador

| Parámetro | Configuración |
|---|---|
| Tipo | Application Load Balancer (ALB) |
| Esquema | Internet-facing |
| Listener | HTTP:80 |
| Destinos | Tres instancias EC2 web, puerto 80 |
| Algoritmo | Round robin (distribución) |
| Comprobación de estado | `/health.php` |
| Intervalo | 15 segundos |
| Tiempo de espera | 5 segundos |
| Umbral saludable / no saludable | 2 / 2 |
| Código de éxito | HTTP 200 |

Se configuró persistencia mediante cookie generada por el balanceador para mantener afinidad de sesión. Las pruebas de distribución emplean solicitudes independientes, sin reutilizar esa cookie. La persistencia no replica las sesiones entre servidores.

## Tecnologías

| Tecnología | Uso |
|---|---|
| Amazon EC2 | Cuatro instancias `t3.micro` |
| Elastic Load Balancing | Balanceo de tráfico HTTP |
| Amazon VPC y Security Groups | Red y control de acceso |
| Ubuntu 24.04 LTS | Sistema operativo |
| Apache 2.4 | Servidor web |
| PHP 8.3 y PDO | Lógica y acceso a datos |
| MySQL 8.0 | Persistencia centralizada |
| HTML5, CSS3 y JavaScript | Interfaz y filtros |
| PowerShell | Scripts de comprobación |
| Git y GitHub | Control de versiones y documentación |

## Estructura del proyecto

```text
CloudDesk/
├── assets/
│   ├── css/
│   │   └── styles.css
│   └── js/
│       └── app.js
├── config/
│   └── database.php
├── database/
│   └── clouddesk.sql
├── documentacion/
│   └── Arquitectura_AWS.png
├── evidencias/
│   ├── 01-infraestructura/
│   ├── 02-seguridad/
│   ├── 03-base-de-datos/
│   ├── 04-aplicacion/
│   ├── 05-balanceo-de-carga/
│   ├── 06-tolerancia-a-fallos/
│   └── 07-github/
├── pruebas/
│   ├── balanceo.ps1
│   ├── resultados.md
│   └── tolerancia_fallos.ps1
├── .gitignore
├── crear.php
├── detalle.php
├── editar.php
├── eliminar.php
├── health.php
├── index.php
└── README.md
```

| Archivo | Descripción |
|---|---|
| `index.php` | Dashboard y listado de tickets |
| `crear.php` | Registro de solicitudes |
| `detalle.php` | Consulta individual |
| `editar.php` | Actualización y seguimiento |
| `eliminar.php` | Confirmación y eliminación |
| `health.php` | Comprobación de estado |
| `config/database.php` | Conexión PDO a MySQL |
| `database/clouddesk.sql` | Esquema SQL y datos ficticios |
| `pruebas/` | Scripts y resultados de validación |

## Base de datos

- Nombre: `clouddesk`.
- Tabla principal: `tickets`.
- Motor: InnoDB; codificación: `utf8mb4`.
- Datos iniciales: cinco tickets ficticios.

| Campo | Tipo |
|---|---|
| `id` | INT UNSIGNED, clave primaria autoincremental |
| `solicitante` | VARCHAR(100) |
| `correo` | VARCHAR(150) |
| `asunto` | VARCHAR(200) |
| `descripcion` | TEXT |
| `categoria` | ENUM |
| `prioridad` | ENUM |
| `estado` | ENUM |
| `tecnico` | VARCHAR(100), admite NULL |
| `solucion` | TEXT, admite NULL |
| `fecha_creacion` | TIMESTAMP |
| `fecha_actualizacion` | TIMESTAMP, actualización automática |

Se utilizan índices en estado, prioridad y categoría. El script [clouddesk.sql](database/clouddesk.sql) permite reproducir la base de datos en una instalación nueva. No debe ejecutarse repetidamente sobre la base existente, porque los INSERT pueden duplicar los registros de ejemplo.

## Seguridad

| Grupo | Entrada prevista |
|---|---|
| `clouddesk-sg-alb` | HTTP 80 desde los clientes autorizados; durante la demostración se configuró acceso público |
| `clouddesk-sg-php` | HTTP 80 únicamente desde el grupo ALB; SSH 22 restringido para administración |
| `clouddesk-sg-mysql` | MySQL 3306 únicamente desde el grupo PHP; SSH restringido para administración |

La conexión utiliza un usuario MySQL con permisos SELECT, INSERT, UPDATE y DELETE sobre `clouddesk`. La contraseña se obtiene mediante la variable de entorno `CLOUDDESK_DB_PASSWORD`, no desde el código publicado. No se deben subir claves PEM, contraseñas, configuraciones privadas ni capturas que las revelen.

## Instalación y despliegue

### 1. Obtener el código

```bash
git clone https://github.com/DavidOspino2005/CloudDesk.git
cd CloudDesk
```

### 2. Configurar MySQL

En el servidor de base de datos:

```bash
sudo apt update
sudo apt install -y mysql-server
sudo systemctl enable --now mysql
```

En una instalación nueva, revisar una copia privada del archivo SQL, sustituir `REEMPLAZAR_CONTRASENA` por una contraseña propia y adaptar el ámbito de red del usuario si cambia la VPC. Importar esa copia privada mediante `sudo mysql`. Configurar `bind-address` con la IP privada del servidor y permitir el puerto 3306 únicamente desde los servidores de aplicación. Reiniciar MySQL después de modificar su configuración.

### 3. Preparar los servidores web

En cada una de las tres instancias PHP:

```bash
sudo apt update
sudo apt install -y apache2 php libapache2-mod-php php-mysql php-mbstring mysql-client unzip
sudo systemctl enable --now apache2
```

Transferir y descomprimir el paquete de despliegue (solo los PHP, `assets/` y `config/`) en `/var/www/html/`. No incluir documentación, archivos SQL, claves o archivos de configuración privados dentro del directorio público.

En servidores dedicados exclusivamente a CloudDesk, respaldar la página predeterminada de Apache si existe y establecer permisos:

```bash
sudo chown -R root:www-data /var/www/html
sudo find /var/www/html -type d -exec chmod 755 {} \;
sudo find /var/www/html -type f -exec chmod 644 {} \;
if [ -f /var/www/html/index.html ]; then
    sudo mv /var/www/html/index.html /var/www/index.html.backup
fi
```

### 4. Configurar la conexión

Adaptar el host privado de MySQL en `config/database.php` si se usa otra infraestructura. Crear en cada servidor el archivo `/etc/apache2/conf-available/clouddesk.conf` con la variable correspondiente y protección de la carpeta de configuración:

```apache
SetEnv CLOUDDESK_DB_PASSWORD "CONTRASENA_PROPIA"
<Directory /var/www/html/config>
    Require all denied
</Directory>
```

El valor anterior es solo un marcador. Guardar la contraseña real exclusivamente en el servidor autorizado.

```bash
sudo chmod 600 /etc/apache2/conf-available/clouddesk.conf
sudo a2enconf clouddesk
sudo apache2ctl configtest
sudo systemctl restart apache2
```

### 5. Validar PHP y la aplicación

```bash
sudo find /var/www/html -name '*.php' -exec php -l {} \;
curl -i http://localhost/health.php
```

Resultado esperado (nombre de servidor ilustrativo):

```json
{
  "status": "healthy",
  "application": "CloudDesk",
  "server": "ip-172-31-15-22",
  "database": "connected"
}
```

La respuesta debe ser HTTP 200. Guardar los PHP como UTF-8 sin BOM y sin espacios antes de `<?php`, para evitar errores con `declare(strict_types=1)`.

### 6. Configurar ALB y Target Group

Crear un Target Group de tipo instancia, HTTP:80, con la ruta `/health.php`. Registrar exclusivamente los tres servidores PHP de CloudDesk. Crear el ALB en las tres subredes públicas de las zonas indicadas y asociar el grupo de seguridad del ALB y el Target Group al listener HTTP:80. Confirmar que los tres destinos estén Healthy antes de realizar las pruebas.

## Pruebas y resultados

Pruebas efectuadas el **28 de noviembre de 2026**. Los resultados detallados están en [resultados.md](pruebas/resultados.md).

### Pruebas funcionales

| Funcionalidad | Resultado |
|---|---|
| Creación de tickets | Exitosa |
| Consulta de tickets | Exitosa |
| Actualización de tickets | Exitosa |
| Eliminación de tickets | Exitosa |
| Búsqueda por solicitante | Exitosa |
| Filtro por estado | Exitosa |
| Filtro por prioridad | Exitosa |
| Combinación de filtros | Exitosa |
| Conexión con MySQL | Exitosa |

### Balanceo de carga

| Servidor | Solicitudes |
|---|---:|
| clouddesk-php-01 | 4 |
| clouddesk-php-02 | 4 |
| clouddesk-php-03 | 4 |
| **Total** | **12** |

**12 solicitudes exitosas, 0 fallidas.** La distribución observada fue de cuatro solicitudes por servidor.

![Prueba de balanceo](evidencias/05-balanceo-de-carga/01-prueba-12-solicitudes.png)

### Tolerancia a fallos de la capa web

Se detuvo temporalmente Apache en `clouddesk-php-01`. Después de que el ALB detectó el destino como Unhealthy, se efectuaron 12 solicitudes al endpoint de salud.

| Servidor | Solicitudes | Estado |
|---|---:|---|
| clouddesk-php-01 | 0 | Unhealthy |
| clouddesk-php-02 | 7 | Healthy |
| clouddesk-php-03 | 5 | Healthy |
| **Total** | **12** | |

![Prueba durante el fallo](evidencias/06-tolerancia-a-fallos/02-prueba-12-solicitudes-durante-fallo.png)

Se restauró Apache y se verificó que los tres destinos regresaran al estado Healthy.

![Recuperación de destinos](evidencias/06-tolerancia-a-fallos/03-recuperacion-tres-healthy.png)

| Indicador | Resultado observado |
|---|---:|
| Solicitudes de balanceo | 12/12 exitosas |
| Solicitudes con un destino fuera de servicio | 12/12 exitosas |
| Solicitudes totales evaluadas | 24 |
| Errores observados en esas solicitudes | 0 |
| Tasa de éxito de la muestra | 100 % |

Estos resultados corresponden a pruebas de salud de alcance limitado; no equivalen a una garantía de disponibilidad continua ni a una prueba de rendimiento bajo carga masiva. No se midió la ventana de transición antes de que el destino fuera declarado no saludable.

### Reproducir las pruebas

Desde PowerShell, revisar primero el DNS configurado en los scripts y confirmar que corresponde al ALB propio autorizado:

```powershell
.\pruebas\balanceo.ps1
.\pruebas\tolerancia_fallos.ps1
```

Para la segunda prueba, detener temporalmente Apache en un servidor web de demostración, comprobar que el Target Group lo marque Unhealthy, ejecutar el script y restaurar Apache. Confirmar finalmente que los tres destinos estén Healthy. No realizar esta prueba en sistemas de producción.

## Evidencias

| Carpeta | Contenido |
|---|---|
| [01-infraestructura](evidencias/01-infraestructura/) | Instancias, zonas y despliegue |
| [02-seguridad](evidencias/02-seguridad/) | Grupos y reglas de seguridad |
| [03-base-de-datos](evidencias/03-base-de-datos/) | Tablas, registros y conexiones |
| [04-aplicacion](evidencias/04-aplicacion/) | Dashboard, CRUD, búsqueda y filtros |
| [05-balanceo-de-carga](evidencias/05-balanceo-de-carga/) | Distribución de solicitudes |
| [06-tolerancia-a-fallos](evidencias/06-tolerancia-a-fallos/) | Interrupción controlada y recuperación |
| [07-github](evidencias/07-github/) | Publicación y control de versiones |

## Limitaciones y mejoras

- La base de datos centralizada es un punto único de fallo. La redundancia demostrada corresponde únicamente a la capa web.
- El acceso HTTP no está cifrado; para producción se recomienda HTTPS con un certificado válido.
- Implementar autenticación, autorización por roles y gestión centralizada de sesiones antes de utilizar datos reales.
- Incorporar copias de seguridad, redundancia de MySQL, monitoreo y alertas.
- Considerar Auto Scaling como mejora futura; las tres instancias fueron aprovisionadas manualmente.
- Revisar costos de EC2, ALB, almacenamiento e IPv4 pública y retirar los recursos académicos cuando ya no sean necesarios, sin afectar otros proyectos.

## Conclusión

CloudDesk permitió aplicar conceptos de infraestructura en la nube, arquitectura distribuida, administración de bases de datos, balanceo de carga y tolerancia a fallos. Las pruebas confirmaron el funcionamiento de las operaciones CRUD, los filtros y la distribución del tráfico entre los tres servidores. Durante la interrupción controlada de un servidor web, las solicitudes evaluadas fueron atendidas por los dos restantes, y posteriormente se comprobó la recuperación de los tres destinos.

## Integrantes

**Universidad Autónoma del Caribe**  
Programa de Ingeniería de Sistemas  
Asignatura: Computación en la Nube  
Período académico: 2026-II

- David Ospino
- Gustavo Tapias
- Tania Barraza
- Miguel Cabas
- Ariana Perez
- Dionisio Ortega

---

**CloudDesk v1.0** · Proyecto académico · 2026
