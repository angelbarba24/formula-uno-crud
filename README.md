# 🏎️ F1 Team Management System (PHP MVC)

![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-00000F?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap 5](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![Architecture](https://img.shields.io/badge/Architecture-MVC-orange?style=for-the-badge)

Una aplicación web robusta para gestionar escuderías de Fórmula 1 (Temporada 2026). Construida desde cero utilizando **PHP nativo** bajo el patrón de arquitectura **Modelo-Vista-Controlador (MVC)** y estilizada con **Bootstrap 5 (Dark Mode)**.

---

## 🚀 Características

- **Arquitectura MVC:** Separación clara entre lógica de negocio (Modelos), interfaz (Vistas) y flujo de control (Controladores).
- **CRUD Completo:** Crear, Leer, Actualizar y Eliminar escuderías.
- **Seguridad:**
  - Uso de **PDO** para conexiones seguras a base de datos.
  - Sentencias preparadas para prevenir **Inyección SQL**.
  - Sanitización de salidas con `htmlspecialchars` contra XSS.
- **Interfaz Moderna:**
  - Diseño **Dark Mode** nativo con temática F1 (Rojo/Negro).
  - Alertas dinámicas de retroalimentación (Success/Warning/Danger).
  - Diseño totalmente **Responsive**.
- **Gestión de Datos:** Manejo de fechas, números y cadenas de texto.

---

## 📂 Estructura del Proyecto

```text
gestion_f1/
│
├── config/
│   └── Database.php          # Conexión a la BD mediante PDO
│
├── controllers/
│   └── EscuderiaController.php # Lógica intermedia y redirecciones
│
├── models/
│   └── Escuderia.php         # Consultas SQL (CRUD)
│
├── views/
│   ├── creating.php          # Formulario de alta
│   ├── editar.php            # Formulario de edición
│   └── listar.php            # Dashboard principal (Tabla)
│
├── index.php                 # Router / Punto de entrada único
└── README.md                 # Documentación
