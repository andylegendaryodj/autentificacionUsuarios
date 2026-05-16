# Sistema Web de Autenticación en PHP

# Descripción

Sistema web desarrollado en PHP y MySQL que permite:
- Registro de usuarios
- Inicio de sesión
- Manejo de sesiones
- Perfil privado
- Actualización de perfil
- Cambio seguro de contraseña
- Cierre de sesión

El sistema utiliza validaciones y almacenamiento seguro de contraseñas mediante `password_hash()` y `password_verify()`.


# Tecnologías utilizadas

- PHP
- MySQL
- HTML5
- CSS3
- Bootstrap 5
- XAMPP

# Requisitos

Para ejecutar el sistema se necesita:

- PHP 8 o superior
- MySQL
- XAMPP o servidor local
- Navegador web

# Base de datos

Importar el archivo:

database.sql

La tabla principal es: 
usuarios

Campos:
cedula
nombre
correo
password
fecha_registro

# Instalación

## 1. Descargar o clonar el proyecto
Copiar la carpeta dentro de:

```txt
htdocs
```

Ejemplo:

```txt
C:\xampp\htdocs\sistemaPerfilUsuario
```
## 2. Funcion de cada archvo

conexion.php → Conexión con MySQL
registro.php → Registro de usuarios
login.php → Inicio de sesión
perfil.php → Zona privada del usuario
actualizar.php → Actualización de datos
cambiar_password.php → Cambio seguro de contraseña
logout.php → Cierre de sesión
database.sql → Base de datos del sistema
img/ → Carpeta de imágenes

## 3. Iniciar XAMPP

Activar:
- Apache
- MySQL


## 4. Crear o importar la base de datos

Ingresar a:
```txt
http://localhost/phpmyadmin
```
Crear la base de datos y la tabla usuarios.


## 5. Configurar conexión

Editar el archivo:

```txt
conexion.php
```

Configurar:

```php
$host = "localhost";
$usuario = "root";
$password = "";
$bd = "sistema_usuarios";
```

# Ejecución

Abrir en el navegador:

```txt
http://localhost/sistemaPerfilUsuario
```

# Funcionalidades

## Registro de usuario

- Validación de correo repetido
- Validación de cédula
- Captcha de seguridad
- Contraseñas seguras
- Hash de contraseña

## Login

- Validación de credenciales
- Inicio de sesión con `$_SESSION`

## Perfil privado

- Acceso solo con sesión activa
- Visualización de datos del usuario
- Actualización de nombre y correo

## Cambio de contraseña

- Verificación de contraseña actual
- Nueva contraseña con hash seguro

## Logout

- Destrucción de sesión
- Redirección al login

# Seguridad implementada

- `password_hash()`
- `password_verify()`
- Validación de formularios
- Validación de sesión
- Restricción de páginas privadas

# Autor
Andres Tintin
Proyecto desarrollado con PHP y MySQL para práctica de autenticación y manejo de sesiones.