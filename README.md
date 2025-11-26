# 📌 Proyecto PHP – CRUD + Gestión de Sesiones + Composer (Carbon / Faker)

Este proyecto es una aplicación desarrollada en **PHP**, utilizando **Composer** para el autoloading y el uso puntual de librerías externas como **Faker** y **Carbon**.  
No se utiliza ningún framework.

Incluye varios **CRUDs**, gestión de **usuarios y sesiones**, integración con **base de datos** y utilidades a través de Composer.

---

## ⚙️ Configuración de Base de Datos

La conexión a la base de datos se gestiona mediante la clase:

```
/src/config/Database.php
```

Las credenciales se leen desde el archivo:

```
/src/config/config.db
```

### ✅ No es necesario modificar rutas absolutas

El archivo se carga automáticamente mediante:

```php
const CONFIG_PATH = __DIR__ . '/config.db';
```

### 📄 Formato del archivo `config.db`

```
DB_CONNECTION=mysql
DB_HOST=localhost
DB_USERNAME=usuario
DB_PASSWORD=contraseña
DB_DATABASE=nombre_bd
DB_PORT=3306
```

### 📌 Importante
- `config.db` está incluído en `.gitignore`
- Cada usuario debe crear y editar su propio archivo
- Se incluye `config.example.db` como plantilla

---

## 🗄️ Importar Base de Datos

El proyecto requiere importar **dos archivos SQL sobre la misma base de datos**, en el siguiente orden:

### ✅ 1) Crear una base de datos vacía en MySQL

```bash
mysql -u USUARIO -p -e "CREATE DATABASE NOMBRE_BD"
```

### ✅ 2) Importar HR (estructura + datos base)

```bash
mysql -u USUARIO -p NOMBRE_BD < database/export-MYSQL-HR.sql
```

### ✅ 3) Importar OE (datos adicionales que dependen del HR)

```bash
mysql -u USUARIO -p NOMBRE_BD < database/export-MYSQL-OE.sql
```

### 📌 Notas importantes

- Ambos scripts se importan en **la misma base de datos**
- OE **no funcionará** si se importa antes que HR
- Después de estos pasos, la base queda lista para ejecutar el proyecto

---

## 🛠️ Instalación y uso

### 1. Clonar el repositorio
```bash
git clone <URL_DEL_REPO>
cd <carpeta_del_proyecto>
```

### 2. Crear archivo de configuración
```bash
cp src/config/config.example.db src/config/config.db
```
Editar con tus credenciales

### 3. Importar base de datos
(ver sección anterior)

### 4. Instalar dependencias
```bash
composer install
```

---

## 🌐 Configuración de Apache (macOS)

El proyecto está diseñado para ejecutarse mediante **Apache**.

### VirtualHost sugerido:

```apache
<VirtualHost *:80>
    ServerName mi-proyecto-php.test
    DocumentRoot "/ruta/a/tu/proyecto"

    <Directory "/ruta/a/tu/proyecto">
        AllowOverride All
        Require all granted
        Options -Indexes +FollowSymLinks
    </Directory>
</VirtualHost>
```

Agregar en `/etc/hosts`:

```
127.0.0.1   mi-proyecto-php.test
```

---

## 🔄 Alternativa sin Apache: Servidor integrado de PHP

Si no deseas configurar un VirtualHost, también puedes ejecutar el proyecto utilizando el servidor embebido de PHP.

### ✅ Para iniciar el servidor

Desde la raíz del proyecto:

```bash
php -S localhost:8000
```

Acceder en el navegador:

```
http://localhost:8000
```

### 📌 Notas

- Útil para desarrollo y pruebas
- No recomendado para producción
- Si fuese necesario, ejecutar con archivo frontal:

```bash
php -S localhost:8000 index.php
```

---

## 🚀 Características principales

### ✔️ CRUDs implementados

El proyecto incluye operaciones **Create, Read, Update, Delete** para:

- Regions
- Countries
- Locations
- Departments
- Jobs
- Employees
- Customers

### ✔️ Formularios con listas de valores

- `marital_status`: `single`, `married`
- `gender`: `M` → male / `F` → female
- `account_mgr_id`: listado dinámico desde empleados

---

## 🔐 Sistema de usuarios y sesiones

Sistema de autenticación implementado con dos tipos de usuario:

- **Invitado** → solo lectura  
- **Manager** → permisos completos  

Ejemplo incluido:

```
manager / 12345678
```

---

## 📦 Integración de Composer

### 🧪 Faker  
Generación de datos de empleados

### 📅 Carbon  
Manipulación de fechas

> La carpeta `/vendor` no se incluye en el repositorio  
> Es obligatorio ejecutar:

```bash
composer install
```

---

## 📁 Estructura del proyecto

```
/database
/src
 ├── config
 │    ├── config.example.db
 │    ├── config.db (ignorado en git)
 │    └── Database.php
 ├── css
 ├── html
 │    ├── countries
 │    ├── customers
 │    ├── departments
 │    ├── employees
 │    ├── jobs
 │    ├── locations
 │    └── regions
 ├── models
/vendor
index.php
login.php
logout.php
composer.json
```

---

## ▶️ Ejecución

1. Apache levantado **o** servidor PHP iniciado  
2. Base de datos importada  
3. `config.db` configurado  
4. Acceso mediante VirtualHost o `localhost:8000`

---

## 🔧 Requisitos

- PHP 8.x recomendado  
- Apache (opcional si usas servidor embebido)
- Composer  
- MySQL  

---

## 📄 Notas adicionales

- Uso de sesiones (`session_start()`)
- Proyecto sin frameworks
- Estructura basada en organización académica

---
