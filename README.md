# 🏥 CEREE — Plataforma Digital de Control de Citas

Aplicación web desarrollada en **PHP**, **MySQL**, **JavaScript**, **CSS3** y **Bootstrap** para la gestión administrativa de citas, disponibilidad, expedientes y pacientes en el **Centro Estatal de Rehabilitación y Educación Especial (CEREE)**, alineada con la identidad visual institucional del Estado de México[cite: 5].

🔗 **Demo en vivo:** [Visitar CEREE](https://ceree.rf.gd/)

---

## 📌 Propósito del Proyecto

Centralizar y agilizar la operación diaria de agendas médicas y de rehabilitación del centro mediante un panel administrativo web, reemplazando controles manuales y facilitando la consulta, reprogramación y descarga de listados de citas[cite: 3, 5].

---

## ⚙️ Módulos y Funcionalidades Principales

* **Autenticación y Control de Sesión:** Acceso seguro al panel administrativo (`Iniciar sesión` / `Cerrar Sesión`)[cite: 3].
* **Gestión de Citas:**
  * Listado de citas con búsqueda por expediente o nombre y filtrado por servicio/especialidad[cite: 3, 5].
  * Agendar nuevas citas y reprogramar citas existentes con trazabilidad de cambios[cite: 3, 5].
  * Editar observaciones y eliminar registros de citas[cite: 3].
* **Listas de Citas:** Selección de fecha y descarga de listados operativos[cite: 3].
* **Disponibilidad:** Configuración y consulta de fechas y horarios disponibles para agendar[cite: 3].
* **Expedientes:** Control de préstamos de expedientes (registro, búsqueda, devolución y eliminación)[cite: 3].
* **Pacientes:** Alta, edición, búsqueda, bloqueo y listado general de pacientes[cite: 3].

---

## 🛠️ Tecnologías Utilizadas

* **Backend:** PHP (organizado con separación de responsabilidades en capas)[cite: 2]
* **Base de Datos:** MySQL
* **Frontend:** HTML5, CSS3, JavaScript y Bootstrap
* **Generación de Documentos:** FPDF (exportación/descarga de listados y reportes en PDF)[cite: 3, 4]
* **Control de Versiones y Despliegue:** Git, GitHub y alojamiento web vía FTP[cite: 2]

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
