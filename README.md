# NeuroCiencias
# 🧠 Sistema de Evaluación Neuropsicológica - Documentación Técnica

## 📋 Información General del Proyecto

**Nombre:** Sistema de Evaluación Neuropsicológica  
**Versión:** 1.0  
**Fecha de Creación:** Mayo 2025  
**Autor:** CarloPadilla1  
**Repositorio:** NeuroCiencias  
**Propósito:** API REST para la gestión y evaluación de tests neuropsicológicos en pacientes

---

## 🏗️ Arquitectura del Sistema

### **Patrón Arquitectónico**
- **MVC (Model-View-Controller)** - Implementado a través del framework Laravel
- **API REST** - Arquitectura de servicios web RESTful
- **Autenticación JWT** - Sistema de tokens para autenticación stateless
- **Middleware de Autorización** - Control de acceso basado en roles

### **Estructura de Capas**
```
┌─────────────────────────────────────┐
│           API REST Layer            │ ← Rutas y Endpoints
├─────────────────────────────────────┤
│         Controller Layer            │ ← Lógica de Controladores
├─────────────────────────────────────┤
│         Middleware Layer            │ ← Autenticación y Autorización
├─────────────────────────────────────┤
│          Service Layer              │ ← Lógica de Negocio
├─────────────────────────────────────┤
│           Model Layer               │ ← Eloquent ORM
├─────────────────────────────────────┤
│         Database Layer              │ ← PostgreSQL Database
└─────────────────────────────────────┘
```

---

## 🚀 Tecnologías y Herramientas

### **Backend Framework**
- **Laravel 12.0** - Framework PHP moderno
- **PHP 8.2+** - Lenguaje de programación

### **Base de Datos**
- **PostgreSQL** - Base de datos relacional robusta y escalable
- **Eloquent ORM** - Object-Relational Mapping de Laravel

### **Autenticación y Seguridad**
- **JWT (JSON Web Tokens)** - `tymon/jwt-auth:^2.2`
- **Laravel Sanctum 4.1** - Autenticación de API
- **Middleware personalizado** - Control de acceso por roles

### **Librerías y Dependencias**

#### **Dependencias de Producción (composer.json)**
```json
{
    "php": "^8.2",
    "laravel/framework": "^12.0",
    "laravel/sanctum": "^4.1",
    "laravel/tinker": "^2.10.1",
    "tymon/jwt-auth": "^2.2"
}
```

#### **Dependencias de Desarrollo**
```json
{
    "fakerphp/faker": "^1.23",
    "laravel/pail": "^1.2.2",
    "laravel/pint": "^1.13",
    "laravel/sail": "^1.41",
    "mockery/mockery": "^1.6",
    "nunomaduro/collision": "^8.6",
    "phpunit/phpunit": "^11.5.3"
}
```

### **Herramientas de Desarrollo**
- **Composer** - Gestor de dependencias PHP
- **Artisan CLI** - Herramientas de línea de comandos de Laravel
- **PHPUnit** - Framework de testing
- **Laravel Pint** - Code formatter

---

## 📊 Modelos de Datos

### **1. User (Usuario)**
```php
// Ubicación: app/Models/User.php
class User extends Authenticatable
{
    // Campos: id, username, name, last_name, email, phone, user_password, role_id
    // Relaciones: belongsTo(UserRole)
}
```

### **2. UserRole (Rol de Usuario)**
```php
// Ubicación: app/Models/UserRole.php
class UserRole extends Model
{
    // Campos: id, name, description
    // Relaciones: hasMany(User)
    // Roles: admin, evaluador
}
```

### **3. Patient (Paciente)**
```php
// Ubicación: app/Models/Patient.php
class Patient extends Model
{
    // Campos: id, name, last_name, birth_date, gender, creator_id
    // Relaciones: belongsTo(User), hasMany(Test)
}
```

### **4. TestType (Tipo de Test)**
```php
// Ubicación: app/Models/TestType.php
class TestType extends Model
{
    // Campos: id, name, description, min_age, max_age
    // Relaciones: hasMany(Test)
    // Tipos: ASQ, TONI, Vineland, etc.
}
```

### **5. Test (Evaluación)**
```php
// Ubicación: app/Models/Test.php
class Test extends Model
{
    // Campos: id, patient_id, test_type_id, score, result, observations, created_by
    // Relaciones: belongsTo(Patient), belongsTo(TestType), belongsTo(User)
}
```

---

## 🎮 Controladores

### **1. AuthController**
```php
// Ubicación: app/Http/Controllers/AuthController.php
// Funciones:
- register()           // Registro de usuarios
- login()             // Autenticación JWT
- me()                // Perfil del usuario actual
- logout()            // Cerrar sesión
- refresh()           // Renovar token
- index()             // Listar todos los usuarios
- update()            // Actualizar usuario
- getEvaluadores()    // Obtener solo evaluadores
```

### **2. PatientController**
```php
// Ubicación: app/Http/Controllers/PatientController.php
// Funciones:
- index()                    // Listar pacientes
- store()                    // Crear paciente
- show()                     // Ver paciente específico
- update()                   // Actualizar paciente
- getPatientsByCreator()     // Pacientes por especialista
- testspatients()            // Tests de un paciente
- getTestStatusByPatient()   // Estado de tests
- getResultado()             // Resultado específico
```

### **3. TestController**
```php
// Ubicación: app/Http/Controllers/TestController.php
// Funciones:
- index()             // Listar tests
- puntuacion()        // Agregar puntuación
- getAllTests()       // Obtener todos los tests
- getTestById()       // Test por ID
- updatePuntuacion()  // Actualizar puntuación
- assignResult()      // Asignar resultado (privada)
```

### **4. TestTypesController**
```php
// Ubicación: app/Http/Controllers/TestTypesController.php
// Funciones:
- index()            // Listar tipos de test
```

### **5. UserRoleController**
```php
// Ubicación: app/Http/Controllers/UserRoleController.php
// Funciones:
- index()            // Listar roles disponibles
```

---

## 🛡️ Sistema de Seguridad

### **Middleware de Autenticación**
```php
// Middleware: auth:api (JWT)
// Protege todas las rutas excepto login y register
```

### **Middleware de Autorización (RoleMiddleware)**
```php
// Ubicación: app/Http/Middleware/RoleMiddleware.php
// Control de acceso basado en roles:
- Admin: Acceso completo (CRUD usuarios, ver todos los datos)
- Evaluador: Acceso limitado (solo sus pacientes y evaluaciones)
```

### **Roles del Sistema**
1. **Admin (role_id: 1)**
   - Gestión completa de usuarios
   - Acceso a todos los pacientes y evaluaciones
   - Configuración del sistema

2. **Evaluador (role_id: 2)**
   - Gestión de sus propios pacientes
   - Realización de evaluaciones
   - Consulta de resultados

---

## 🛣️ API Endpoints

### **Rutas Públicas**
```http
POST /api/auth/login           # Autenticación
```

### **Rutas Protegidas (Requieren JWT)**
```http
# Autenticación
GET  /api/auth/me              # Perfil usuario
GET  /api/auth/refresh         # Renovar token
POST /api/auth/logout          # Cerrar sesión

# Solo Administradores
GET  /api/auth/roles           # Listar roles
GET  /api/auth/users           # Listar usuarios
POST /api/auth/register        # Crear usuarios
GET  /api/auth/evaluadores     # Listar evaluadores
PUT  /api/auth/putusers/{id}   # Actualizar usuario

# Evaluadores y Administradores
# Pacientes
GET  /api/auth/getpatients                    # Listar pacientes
POST /api/auth/createpatients                 # Crear paciente
GET  /api/auth/patients/{id}                  # Ver paciente
PUT  /api/auth/patients/{id}                  # Actualizar paciente
GET  /api/auth/patientsby/{creatorId}         # Pacientes por especialista
GET  /api/auth/testpatients/{patientId}       # Tests de paciente
GET  /api/auth/teststatus/{patientId}         # Estado de tests
GET  /api/auth/resultado/{patientId}/{testId} # Resultado específico

# Tests
GET  /api/auth/tests                          # Listar tests
POST /api/auth/posttests                      # Crear puntuación
GET  /api/auth/getalltests                    # Todos los tests
GET  /api/auth/tests/{id}                     # Test por ID
PUT  /api/auth/puttests/{id}                  # Actualizar puntuación

# Tipos de Test
GET  /api/auth/test-types                     # Listar tipos
```

---

## 🗄️ Esquema de Base de Datos

### **Migraciones Disponibles**
```php
// Ubicación: database/migrations/

# Sistema Core
- create_cache_table.php
- create_jobs_table.php
- create_sessions_table.php
- create_personal_access_tokens_table.php

# Sistema de Usuarios
- create_user_roles_table.php
- create_users_table.php

# Sistema de Evaluación
- create_patients_table.php
- create_test_types_table.php
- create_tests_table.php
```

### **Relaciones de Entidades**
```
UserRole (1) ──────── (N) User
   │
   └─── (1) ──────── (N) Patient
                          │
                          └─── (1) ──────── (N) Test ──────── (N) TestType
```

---

## ⚙️ Configuración Especializada

### **Configuración de Tests (config/tablas.php)**
```php
// Baremos y escalas de evaluación
- baremos_toni: Escalas por edad para test TONI
- baremos_asq: Escalas para cuestionario ASQ
- Configuración centralizada de puntuaciones
```

### **Localización**
```php
// Ubicación: lang/es/
- validation.php: Mensajes de validación en español
- auth.php: Mensajes de autenticación
- passwords.php: Mensajes de contraseñas
```

### **Configuraciones Clave**
```php
// config/app.php
'locale' => 'es',           # Idioma por defecto
'timezone' => 'UTC',        # Zona horaria

// config/database.php
'default' => 'pgsql',       # Base de datos por defecto (PostgreSQL)

// config/jwt.php
'ttl' => 60,               # Tiempo de vida del token (minutos)
```

---

## 🚦 Flujos de Trabajo

### **1. Flujo de Autenticación**
```
1. Cliente → POST /api/auth/login (username, password)
2. Servidor → Valida credenciales
3. Servidor → Genera JWT token
4. Cliente → Recibe token + datos de usuario
5. Cliente → Incluye token en headers para próximas requests
```

### **2. Flujo de Evaluación**
```
1. Evaluador → Crea paciente (POST /api/auth/createpatients)
2. Evaluador → Selecciona tipo de test
3. Evaluador → Ingresa puntuaciones (POST /api/auth/posttests)
4. Sistema → Calcula resultados automáticamente
5. Sistema → Almacena evaluación completa
6. Evaluador → Consulta resultados
```

### **3. Flujo de Administración**
```
1. Admin → Login como administrador
2. Admin → Accede a panel de usuarios
3. Admin → Crea/actualiza evaluadores
4. Admin → Supervisa evaluaciones
5. Admin → Genera reportes globales
```

---

## 🔧 Scripts y Comandos

### **Comandos Artisan Personalizados**
```bash
# Migraciones
php artisan migrate              # Ejecutar migraciones
php artisan migrate:refresh      # Refrescar base de datos

# Seeders
php artisan db:seed             # Poblar datos iniciales

# Testing
php artisan test                # Ejecutar tests
php artisan test:coverage       # Tests con cobertura

# Mantenimiento
php artisan cache:clear         # Limpiar cache
php artisan config:clear        # Limpiar configuración
```

---

## 📈 Características Destacadas

### **1. Sistema de Roles Granular**
- Control de acceso por funcionalidad
- Middleware personalizado para autorización
- Separación clara entre admin y evaluadores

### **2. Evaluaciones Automatizadas**
- Cálculo automático de resultados
- Baremos configurables por edad
- Validación de rangos etarios

### **3. API RESTful Completa**
- Endpoints bien estructurados
- Respuestas JSON consistentes
- Códigos de estado HTTP apropiados

### **4. Seguridad Robusta**
- Autenticación JWT stateless
- Encriptación de contraseñas
- Validación de datos de entrada

### **5. Internacionalización**
- Mensajes en español
- Configuración multiidioma preparada
- Validaciones localizadas

---

## 🎯 Casos de Uso Principales

1. **Gestión de Pacientes**: Registro y seguimiento de pacientes
2. **Evaluación Neuropsicológica**: Aplicación de tests estandarizados
3. **Análisis de Resultados**: Interpretación automática de puntuaciones
4. **Administración de Usuarios**: Control de acceso por roles
5. **Seguimiento Longitudinal**: Historial de evaluaciones por paciente

---

## 📚 Documentación Adicional

- **README.md**: Instrucciones de instalación y configuración
- **API Documentation**: Endpoints y ejemplos de uso
- **Database Schema**: Diagrama de entidades y relaciones
- **Testing Guide**: Guía de pruebas automatizadas

---

**Fecha de Documentación:** 21 de Julio, 2025  
**Versión del Documento:** 1.0  
**Estado:** Producción
