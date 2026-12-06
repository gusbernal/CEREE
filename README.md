# 🏥 CEREE — Plataforma Digital de Control de Citas

Aplicación web desarrollada en **PHP**, **MySQL**, **JavaScript**, **CSS3** y **Bootstrap** para la gestión administrativa de citas, disponibilidad, expedientes y pacientes en el **Centro Estatal de Rehabilitación y Educación Especial (CEREE)**, alineada con la identidad visual institucional del Estado de México.

🔗 **Demo en vivo:** [Visitar CEREE](https://ceree.rf.gd/)

---

## 📌 Propósito del Proyecto

Centralizar y agilizar la operación diaria de agendas médicas y de rehabilitación del centro mediante un panel administrativo web, reemplazando controles manuales y facilitando la consulta, reprogramación y descarga de listados de citas.

---

## ⚙️ Módulos y Funcionalidades Principales

* **Autenticación y Control de Sesión:** Acceso seguro al panel administrativo (`Iniciar sesión` / `Cerrar Sesión`).
* **Gestión de Citas:**
  * Listado de citas con búsqueda por expediente o nombre y filtrado por servicio/especialidad.
  * Agendar nuevas citas y reprogramar citas existentes con trazabilidad de cambios.
  * Editar observaciones y eliminar registros de citas.
* **Listas de Citas:** Selección de fecha y descarga de listados operativos.
* **Disponibilidad:** Configuración y consulta de fechas y horarios disponibles para agendar.
* **Expedientes:** Control de préstamos de expedientes (registro, búsqueda, devolución y eliminación).
* **Pacientes:** Alta, edición, búsqueda, bloqueo y listado general de pacientes.

---

## 🛠️ Tecnologías Utilizadas

* **Backend:** PHP (organizado con separación de responsabilidades en capas)
* **Base de Datos:** MySQL
* **Frontend:** HTML5, CSS3, JavaScript y Bootstrap
* **Generación de Documentos:** FPDF (exportación/descarga de listados y reportes en PDF)
* **Control de Versiones y Despliegue:** Git, GitHub y alojamiento web vía FTP

---

## 📂 Estructura del Repositorio

```text
CEREE/
├── Assets/          # Recursos estáticos (estilos CSS, scripts JS, imágenes e íconos)
├── Config/          # Configuración general y conexión a la base de datos
├── Controllers/     # Lógica de control y flujo de peticiones
├── Helpers/         # Funciones auxiliares del sistema
├── Models/          # Acceso a datos y consultas a MySQL
├── Views/           # Interfaces y vistas del panel administrativo
└── index.php        # Punto de entrada de la aplicación
