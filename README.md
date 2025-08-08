# 📝 Sistema de Registro de Usuarios en PHP

Este proyecto es una aplicación web sencilla que permite registrar usuarios a través de un formulario. Los datos se almacenan en una base de datos MySQL utilizando PHP y MySQLi. Incluye validación básica, estructura organizada en archivos, y está pensado para ser mejorado con futuras características como login, roles y seguridad avanzada.

## 🚀 Funcionalidades

- Registro de usuarios con nombre, correo y contraseña.
- Conexión segura a la base de datos con MySQLi.
- Validación básica de los campos del formulario.
- Inserción de datos en una tabla de usuarios.
- Separación de la lógica PHP y conexión en archivos organizados (`includes/`).

## 🗂️ Estructura del Proyecto

```
/
├── index.php           # Formulario de registro
├── procesar.php        # Procesa el formulario y guarda los datos
└── includes/
    └── database.php    # Configuración de conexión a la base de datos
```

## ⚙️ Requisitos

- Servidor web local como XAMPP, WAMP o MAMP.
- PHP 7.x o superior.
- MySQL/MariaDB.
- Navegador web moderno.

## 🧑‍💻 Instalación y uso

1. Clona este repositorio:
   ```bash
   git clone https://github.com/tuusuario/Repositorio-Contactos.git
   ```

2. Copia la carpeta en tu servidor local (`htdocs` si usas XAMPP).

3. Crea una base de datos en MySQL (por ejemplo: `registro_usuarios`) y una tabla con la siguiente estructura:

   ```sql
   CREATE TABLE usuarios (
       id INT AUTO_INCREMENT PRIMARY KEY,
       nombre VARCHAR(100),
       correo VARCHAR(100),
       contraseña VARCHAR(255),
       fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP
   );
   ```

4. Configura tu archivo `includes/database.php` con tus datos reales de conexión:

   ```php
   $host = 'localhost';
   $usuario = 'root';
   $contraseña = '';
   $base_de_datos = 'registro_usuarios';
   ```

5. Abre el archivo `index.php` desde tu navegador para probar el sistema.

## 🔐 Seguridad (por implementar)

- Hasheo de contraseñas.
- Validación más robusta del formulario.
- Protección contra inyecciones SQL.
- Manejo de sesiones y roles de usuario.

## 📌 Estado del Proyecto

Este proyecto está en desarrollo. Aún falta implementar autenticación, validaciones avanzadas y mejoras en la seguridad.

## ✨ Autor

Jorge Alberto Ballestas Morales  
Estudiante de Análisis y Desarrollo de Software - SENA
