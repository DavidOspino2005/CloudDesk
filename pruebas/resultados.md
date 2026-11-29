# CloudDesk – Resultados de pruebas

## Información general

- **Proyecto:** CloudDesk – Sistema de gestión de soporte técnico.
- **Asignatura:** Computación en la Nube.
- **Universidad:** Universidad Autónoma del Caribe.
- **Fecha de ejecución:** 28 de noviembre de 2026.
- **Proveedor de nube:** Amazon Web Services (AWS).
- **Región:** us-east-1.

## 1. Pruebas funcionales

| Funcionalidad            | Resultado |
| ------------------------ | --------- |
| Creación de tickets      | Exitosa   |
| Consulta de tickets      | Exitosa   |
| Actualización de tickets | Exitosa   |
| Eliminación de tickets   | Exitosa   |
| Búsqueda por solicitante | Exitosa   |
| Filtro por estado        | Exitosa   |
| Filtro por prioridad     | Exitosa   |
| Combinación de filtros   | Exitosa   |
| Conexión con MySQL       | Exitosa   |

## 2. Prueba de balanceo de carga

Se realizaron 12 solicitudes HTTP al Application Load Balancer para verificar la distribución del tráfico entre los tres servidores web.

| Servidor         | Solicitudes | Porcentaje |
| ---------------- | ----------: | ---------: |
| clouddesk-php-01 |           4 |    33,33 % |
| clouddesk-php-02 |           4 |    33,33 % |
| clouddesk-php-03 |           4 |    33,33 % |
| Total            |          12 |      100 % |

- Solicitudes exitosas: 12.
- Solicitudes fallidas: 0.
- Tasa de éxito: 100 %.

## 3. Prueba de tolerancia a fallos

Se detuvo temporalmente el servicio Apache del servidor clouddesk-php-01. El balanceador detectó su estado no saludable y distribuyó las solicitudes entre los dos servidores restantes.

| Servidor         | Solicitudes | Estado    |
| ---------------- | ----------: | --------- |
| clouddesk-php-01 |           0 | Unhealthy |
| clouddesk-php-02 |           7 | Healthy   |
| clouddesk-php-03 |           5 | Healthy   |
| Total            |          12 |           |

- Solicitudes exitosas: 12.
- Solicitudes fallidas: 0.
- Tasa de éxito: 100 % durante la prueba.

## 4. Recuperación del servicio

Se restableció el servicio Apache del servidor clouddesk-php-01. Posteriormente, el Target Group confirmó que los tres servidores se encontraban nuevamente en estado Healthy.

## 5. Conclusión

Las pruebas realizadas permitieron comprobar el funcionamiento de CloudDesk, la distribución del tráfico, la conexión centralizada con MySQL y la tolerancia a fallos de la capa web. La arquitectura mantuvo una tasa de éxito del 100 % durante las solicitudes evaluadas.

Como limitaciones, la base de datos centralizada constituye un punto único de fallo y la implementación académica utiliza HTTP sin cifrado. Para un entorno de producción se recomienda implementar HTTPS, autenticación de usuarios y redundancia de la base de datos.
