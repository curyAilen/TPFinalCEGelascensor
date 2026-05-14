# C.E.G. El Ascensor - Gimnasio de Trampolín
## 📱 Secciones de la Aplicación

La web se divide en las siguientes secciones principales:

1.  **Inicio (Home):** Presentación del gimnasio con un banner interactivo y accesos directos a las áreas clave.
2.  **Clases:** Catálogo público donde se muestran las diferentes disciplinas ofrecidas (Alto Rendimiento y Recreativas).
3.  **Miniascensor:** Sección informativa sobre el espacio diseñado para niños pequeños, enfocada en seguridad y diversión.
4.  **Cumpleaños:** Información detallada sobre la celebración de eventos y cumpleaños dentro de las instalaciones.
5.  **Panel de Administración:** Área privada para la gestión del gimnasio (CRUD de clases).

## ⚙️ Implementación de la Lógica

La lógica del proyecto está distribuida siguiendo el patrón de diseño **Modelo-Vista-Controlador (MVC)** para asegurar un código limpio y escalable.

### 1. Controladores (`controllers/`)
*   `AuthController.php`: Gestiona el flujo de autenticación, validando credenciales y manejando sesiones de usuario.
*   `AdminController.php`: Contiene la lógica de negocio para la gestión de clases (Crear, Actualizar y Eliminar).
*   `HomeController.php`: Se encarga de cargar la página de inicio.
*   `SeccionesController.php`: Coordina la visualización de las secciones informativas.

### 2. Modelos (`models/`)
*   `Usuario.php`: Implementa la lógica de datos para los usuarios, incluyendo el registro y la verificación de contraseñas mediante `password_verify()`.
*   `Clase.php`: Define las operaciones de base de datos para "Clase", utilizando sentencias preparadas de PDO para mayor seguridad.

### 3. Vistas (`views/`)
*   La presentación visual está separada en archivos PHP que combinan HTML5 y Bootstrap.
*   Se utiliza un sistema de `layout/` (`header.php` y `footer.php`) para mantener la consistencia visual en todo el sitio.

### 4. Núcleo y Configuración
*   `index.php`: Punto de entrada único.
*   `config/Database.php`: Centraliza la conexión a la base de datos MySQL.

## 🚀 Instalación y Configuración

1.  Copia la carpeta `tp_ailenc` en el directorio `htdocs` de tu servidor local (XAMPP/WAMP).
2.  Crea una base de datos llamada `ceg_el_ascensor`.
3.  Importa el archivo [Cury_Ailen.sql](file:///c:/xampp/htdocs/Ailu\tp_ailenc/sql/Cury_Ailen.sql) para crear las tablas e insertar los datos iniciales.
4.  Accede a la aplicación en: `http://localhost/Ailu/tp_ailenc/`

**Credenciales de Administrador:**
*   **Usuario:** admin
*   **Contraseña:** admin
