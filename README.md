# 📝 InsecureNotes

Aplicación web desarrollada en **PHP puro (sin frameworks)** 

---

## ⚠️ Advertencia Importante

Este sistema es **intencionalmente inseguro**.
Contiene múltiples vulnerabilidades críticas como:

* Inyección SQL
* Cross-Site Scripting (XSS)
* Exposición de información sensible
* Hashing inseguro de contraseñas
* Falta de protección CSRF
* Manejo inseguro de sesiones
---

## Objetivo del Proyecto

El propósito de este proyecto es demostrar de forma práctica cómo funcionan las vulnerabilidades más comunes en aplicaciones web cuando **no se aplican buenas prácticas de seguridad**.

---

## Tecnologías Utilizadas

* PHP 8.3+ (sin frameworks)
* PostgreSQL
* Servidor embebido de PHP (`php -S`)
* HTML básico (sin motor de plantillas)

---

##  Estructura del Proyecto

```
insecure-notes/
├── config.php
├── index.php
├── registro.php
├── login.php
├── logout.php
├── perfil.php
├── notas/
│   ├── index.php
│   ├── crear.php
│   ├── guardar.php
│   ├── editar.php
│   ├── actualizar.php
│   └── eliminar.php
├── sql/
│   └── schema.sql
├── ataques/
│   └── atacante.html
└── README.md
```

---

##  Instalación y Ejecución

### 1. Clonar repositorio

```
git clone https://github.com/TU-USUARIO/insecure-notes.git
cd insecure-notes
```

---

### 2. Crear base de datos en PostgreSQL

```sql
CREATE DATABASE insecure_notes;
```

---

### 3. Importar el esquema

```
psql -U postgres -d insecure_notes -f sql/schema.sql
```

---

### 4. Configurar conexión

Editar el archivo `config.php` con tus credenciales:

```php
$db_host = 'localhost';
$db_name = 'insecure_notes';
$db_user = 'postgres';
$db_pass = 'tu_password';
```

---

### 5. Iniciar servidor PHP

```
php -S localhost:8000
```

---

### 6. Abrir en navegador

http://localhost:8000

---


