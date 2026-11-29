# CloudDesk

Sistema de gestión de tickets de soporte técnico
implementado sobre una infraestructura distribuida
en Amazon Web Services (AWS).

## Integrantes del proyecto

- David Ospino
- Gustavo Tapias
- Tania Barraza
- Miguel Cabas
- Ariana Perez
- Dionisio Ortega

## Información académica

- Universidad Autónoma del Caribe
- Programa: Ingeniería de Sistemas
- Asignatura: Computación en la Nube
- Proyecto final - Grupo 3
- Año: 2026

## Descripción del proyecto

CloudDesk es una aplicación web diseñada para registrar,
consultar, actualizar y eliminar solicitudes de soporte
técnico.

La aplicación utiliza PHP y MySQL, implementados en
instancias Amazon EC2, con una arquitectura distribuida
mediante un Application Load Balancer.

## Objetivo

Implementar una aplicación web en la nube que permita
gestionar solicitudes de soporte técnico, aplicando
conceptos de infraestructura distribuida, seguridad,
balanceo de carga y disponibilidad de servicios.

## Tecnologías utilizadas

- Amazon Web Services (AWS)
- Amazon EC2
- Application Load Balancer
- Amazon VPC
- Security Groups
- Amazon EBS
- Ubuntu Server 24.04 LTS
- Apache HTTP Server
- PHP 8.3
- MySQL 8.0
- HTML5
- CSS3
- JavaScript
- Git y GitHub
- Visual Studio Code

## Arquitectura propuesta

Usuario
|
Application Load Balancer
|
+-- clouddesk-php-01
+-- clouddesk-php-02
+-- clouddesk-php-03
|
clouddesk-mysql

Los tres servidores web accederán a una base de datos
MySQL centralizada mediante la red privada de AWS.

## Infraestructura EC2

| Instancia        | Función       | Zona       | Tipo     |
| ---------------- | ------------- | ---------- | -------- |
| clouddesk-php-01 | Servidor web  | us-east-1a | t3.micro |
| clouddesk-php-02 | Servidor web  | us-east-1b | t3.micro |
| clouddesk-php-03 | Servidor web  | us-east-1c | t3.micro |
| clouddesk-mysql  | Base de datos | us-east-1a | t3.micro |

Región: us-east-1 (Norte de Virginia).

## Grupos de seguridad

### clouddesk-sg-alb

- HTTP: puerto 80 desde Internet.
- Recibe las solicitudes de los usuarios.

### clouddesk-sg-php

- HTTP: puerto 80 desde el grupo de seguridad del ALB.
- SSH: puerto 22 desde orígenes administrativos autorizados.
- Ejecuta la aplicación web.

### clouddesk-sg-mysql

- MySQL: puerto 3306 desde clouddesk-sg-php.
- SSH: puerto 22 desde orígenes administrativos autorizados.
- Almacena los registros de la aplicación.

## Funcionalidades

- Dashboard de solicitudes.
- Registro de nuevos tickets.
- Consulta detallada de tickets.
- Actualización de solicitudes.
- Eliminación con confirmación.
- Clasificación por categoría.
- Gestión de prioridades.
- Seguimiento de estados.
- Asignación de técnicos.
- Registro de soluciones.
- Búsqueda y filtrado de tickets.
- Verificación de disponibilidad mediante health.php.

## Estados de los tickets

- Pendiente
- En proceso
- Resuelto

## Prioridades

- Baja
- Media
- Alta
- Crítica

## Estructura del proyecto

CloudDesk/
├── assets/
│ ├── css/
│ │ └── styles.css
│ └── js/
│ └── app.js
├── config/
│ └── database.php
├── database/
│ └── clouddesk.sql
├── .gitignore
├── crear.php
├── detalle.php
├── editar.php
├── eliminar.php
├── health.php
├── index.php
└── README.md

## Base de datos

Nombre: clouddesk

Tabla principal: tickets

La tabla contiene información del solicitante, correo,
asunto, descripción, categoría, prioridad, estado,
técnico asignado, solución y fechas de seguimiento.

El archivo database/clouddesk.sql contiene el esquema
y los datos ficticios necesarios para reproducir el
proyecto en una base de datos nueva.

## Instalación

1. Crear las instancias EC2.
2. Configurar los grupos de seguridad.
3. Instalar MySQL en el servidor de base de datos.
4. Crear la base de datos y la tabla tickets.
5. Instalar Apache y PHP en los tres servidores web.
6. Configurar las credenciales de conexión de forma privada.
7. Desplegar los archivos de la aplicación.
8. Configurar el Target Group.
9. Configurar el Application Load Balancer.
10. Configurar la persistencia de sesiones.
11. Realizar pruebas de funcionamiento.

## Health Check

Ruta:

/health.php

El archivo verifica la conexión con MySQL y devuelve:

- HTTP 200: aplicación y base de datos operativas.
- HTTP 503: conexión no disponible.

## Seguridad

- Conexión a MySQL mediante dirección IP privada.
- Acceso restringido mediante Security Groups.
- Consultas preparadas mediante PDO.
- Validación de formularios.
- Protección CSRF.
- Cifrado de volúmenes EBS.
- Credenciales excluidas del repositorio público.

## Pruebas previstas

- Conectividad entre los servidores PHP y MySQL.
- Creación de tickets.
- Consulta de registros.
- Actualización de solicitudes.
- Eliminación de tickets.
- Balanceo de carga.
- Disponibilidad ante la detención de un servidor web.
- Verificación del estado de los servidores.

## Alcance y limitaciones

Proyecto académico con datos ficticios.

La aplicación no incorpora autenticación de usuarios
ni control de acceso por roles en esta versión.

La demostración debe realizarse en un entorno controlado.

La redundancia se aplica a los servidores web.
La base de datos es centralizada y constituye un
punto único de fallo.

## Estado del proyecto

Infraestructura EC2 creada y base de datos operativa.
Aplicación en preparación para su despliegue.

## Autores

Estudiantes de Ingeniería de Sistemas.

Universidad Autónoma del Caribe.

2026.
