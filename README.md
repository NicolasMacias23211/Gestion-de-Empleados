# Sistema de Gestión de Empleados
Una aplicación CRUD básica para la gestión de empleados desarrollada en PHP con MySQL, siguiendo principios de programación orientada a objetos y buenas prácticas de seguridad.

## Características

- ✅ **CRUD Completo**: Crear, listar, editar y eliminar empleados
- ✅ **Validación de Datos**: Validación tanto en cliente como en servidor
- ✅ **Seguridad**: Protección contra inyecciones SQL usando PDO
- ✅ **Búsqueda**: Funcionalidad de búsqueda por nombre o correo electrónico
- ✅ **Interfaz Responsiva**: Diseño adaptable usando Bootstrap 5
- ✅ **Ordenamiento**: Lista ordenada por fecha de ingreso (descendente)
- ✅ **Manejo de Errores**: Sistema robusto de manejo de errores y excepciones

## Información de Empleados

Cada empleado contiene los siguientes campos:
- **Nombre Completo** (obligatorio, máx. 100 caracteres)
- **Cargo** (obligatorio, máx. 100 caracteres)
- **Correo Electrónico** (obligatorio, único, máx. 150 caracteres)
- **Fecha de Ingreso** (obligatorio, no puede ser futura)

## Requisitos del Sistema

### Requisitos Mínimos
- **PHP**: 7.4 o superior
- **MySQL**: 5.7 o superior 
- **Servidor Web**: Apache 
- **Extensiones PHP**:
  - PDO
  - PDO_MySQL
  - mbstring
  - json
  - dotenv

### Herramientas Recomendadas
- **XAMPP** (Windows/Mac/Linux) - Incluye Apache, MySQL y PHP

## Instalación

Utilizar el comando -> composer install (Asegurarse de tener composer en el equipo)

### Opción 1: Usando XAMPP (Recomendado para desarrollo)

1. **Descargar e instalar XAMPP**
   \`\`\`
   Descargar desde: https://www.apachefriends.org/
   \`\`\`

2. **Clonar o descargar el proyecto**
   \`\`\`bash
   git clone [URL_DEL_REPOSITORIO]
   # O descomprimir el archivo ZIP en la carpeta htdocs de XAMPP
   \`\`\`

3. **Ubicar el proyecto**
   \`\`\`
   Mover la carpeta del proyecto a:
   - Windows: C:\xampp\htdocs\crud
   - Mac: /Applications/XAMPP/htdocs/crud
   - Linux: /opt/lampp/htdocs/crud
   \`\`\`

4. **Iniciar servicios**
   - Abrir el Panel de Control de XAMPP
   - Iniciar **Apache** y **MySQL**

## Configuración de la Base de Datos

### 1. Crear la Base de Datos

**Opción A: Usando phpMyAdmin (XAMPP)**
1. Abrir http://localhost/phpmyadmin
2. Crear nueva base de datos llamada `employee_management`
3. Importar el archivo `scripts/database_setup.sql`

**Opción B: Usando línea de comandos**
\`\`\`bash
# Conectar a MySQL
mysql -u root -p

# Crear base de datos
CREATE DATABASE employee_management;

# Usar la base de datos
USE employee_management;

# Importar el script
source /ruta/al/proyecto/scripts/database_setup.sql;
\`\`\`

### 2. Configurar Conexión

Editar el archivo `.env` si es necesario:

\`\`\`
DB_HOST=localhost
DB_NAME=employee_management
DB_USER=root
DB_PASS=admin // Cambiar si tienes contraseña
DB_CHARSET=utf8mb4
APP_NAME="Sistema de Gestión de Empleados"
APP_VERSION="1.0.0"
\`\`\`

## Estructura del Proyecto

```
crud/
├── assets/
│   └── css/
│       └── style.css                # Estilos personalizados
├── src/
│   ├── Database/
│   │   └── Database.php             # Clase de conexión a la base de datos
│   ├── Models/
│   │   └── Employee.php             # Modelo de empleado 
│   ├── Repositories/
│   │   └── EmployeeRepository.php   # Acceso a datos de empleados 
│   └── Views/
│       └── employees/
│           ├── edit.php             # Formulario de edición
│           ├── delete.php           # Procesador de eliminación
│           └── ...                  # Otros archivos de vista
├── scripts/
│   └── database_setup.sql           # Script de creación de la base de datos
├── vendor/                          # Dependencias de Composer
├── .env                             # Variables de entorno (configuración)
├── bootstrap.php                    # Carga de entorno y dependencias
├── index.php                        # Página principal (listado)
└── README.md                        # Este archivo
```

## Uso de la Aplicación

### Acceso
1. Abrir navegador web
2. Navegar a: `http://localhost/crud`

### Funcionalidades

#### Listar Empleados
- La página principal muestra todos los empleados
- Ordenados por fecha de ingreso (más recientes primero)
- Incluye contador de empleados totales

#### Crear Empleado
1. Hacer clic en "Nuevo Empleado"
2. Completar todos los campos obligatorios
3. Hacer clic en "Guardar Empleado"

#### Editar Empleado
1. Hacer clic en el botón de editar (icono de lápiz)
2. Modificar los campos necesarios
3. Hacer clic en "Actualizar Empleado"

#### Eliminar Empleado
1. Hacer clic en el botón de eliminar (icono de basura)
2. Confirmar la eliminación en el diálogo

#### Buscar Empleados
1. Usar el campo de búsqueda en la parte superior
2. Buscar por nombre completo o correo electrónico
3. Los resultados se filtran automáticamente

## Características de Seguridad

### Implementadas
- **Consultas Preparadas**: Todas las consultas SQL usan PDO con parámetros
- **Validación de Entrada**: Validación tanto en cliente como servidor
- **Escape de HTML**: Todos los datos se escapan antes de mostrar
- **Validación de Email**: Verificación de formato de correo electrónico
- **Prevención de Duplicados**: No permite correos electrónicos duplicados

## Solución de Problemas

### Error: "No se puede conectar a la base de datos"
**Solución:**
1. Verificar que MySQL esté ejecutándose
2. Comprobar credenciales en el archivo `.env`
3. Verificar que la base de datos `employee_management` exista

### Error: "Call to undefined function"
**Solución:**
1. Verificar que las extensiones PHP requeridas estén instaladas para esto se ejecuta composer install
2. Reiniciar el servidor web después de cambios en PHP

### Error: "Permission denied"
**Solución:**
1. Verificar permisos de archivos y carpetas
2. En Linux/Mac: `chmod 755` para carpetas, `chmod 644` para archivos

### La página no carga correctamente
**Solución:**
1. Verificar que Apache esté ejecutándose
2. Comprobar que el proyecto esté en la carpeta correcta
3. Verificar la URL: `http://localhost/crud`

### Errores de CSS/JavaScript
**Solución:**
1. Verificar conexión a internet (Bootstrap y FontAwesome se cargan desde CDN)
2. Comprobar que el archivo `src/Styles/style.css` exista

## Desarrollo y Personalización

### Agregar Nuevos Campos
1. Modificar la tabla en `scripts/database_setup.sql`
2. Actualizar la clase `Employee.php`
3. Modificar los formularios en `create.php` y `edit.php`
4. Actualizar la vista en `index.php`

### Cambiar Estilos
- Modificar `src/Styles/style.css` para personalizar la apariencia
- Los colores principales se definen en las variables CSS al inicio del archivo

### Agregar Validaciones
- Modificar el método `validate()` en `classes/Employee.php`
- Agregar validaciones JavaScript en los formularios

## Información Técnica

### Arquitectura
- **Patrón MVC**: Separación de lógica, datos y presentación
- **Singleton**: Patrón implementado para la conexión a base de datos
- **POO**: Programación orientada a objetos en PHP

### Base de Datos
- **Motor**: MySQL
- **Codificación**: UTF-8 (utf8mb4)
- **Índices**: Optimizado para consultas por fecha de ingreso

### Dependencias Externas
- **Bootstrap 5.1.3**: Framework CSS
- **Font Awesome 6.0.0**: Iconos
- **CDN**: Las librerías se cargan desde CDN (requiere internet)

---

**Versión**: 1.0.0  
**Autor**: Nicolas Macias Duque
