# 🧠 Sistema de Evaluación Neuropsicológica - Documentación Técnica

## 📋 Información General del Proyecto

**Nombre:** Sistema de Evaluación Neuropsicológica  
**Versión:** 2.0  
**Fecha de Creación:** Mayo 2025  
**Última Actualización:** Julio 2025  
**Autor:** CarloPadilla1  
**Repositorio:** NeuroCiencias  
**Propósito:** API REST para la gestión y evaluación de tests neuropsicológicos en pacientes

---

## 🏗️ Arquitectura del Sistema

### **Patrón Arquitectónico**
- **MVC (Model-View-Controller)** - Implementado a través del framework Laravel
- **API REST** - Arquitectura de servicios web RESTful con paginación y filtros
- **Service Layer Pattern** - Lógica de negocio separada en servicios
- **Autenticación JWT** - Sistema de tokens para autenticación stateless
- **Middleware de Autorización** - Control de acceso basado en roles

### **Estructura de Capas**
```
┌─────────────────────────────────────┐
│           API REST Layer            │ ← Rutas y Endpoints con Paginación
├─────────────────────────────────────┤
│         Controller Layer            │ ← Lógica de Controladores
├─────────────────────────────────────┤
│         Service Layer               │ ← Lógica de Negocio y Filtros
├─────────────────────────────────────┤
│         Middleware Layer            │ ← Autenticación y Autorización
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

### **Nuevas Características v2.0**
- **Paginación Avanzada** - Sistema de paginación con filtros múltiples
- **Búsqueda Full-Text** - Búsqueda en tiempo real con PostgreSQL ILIKE
- **Service Layer** - Separación de lógica de negocio
- **Clean Code** - Aplicación de principios SOLID
- **Error Handling** - Manejo robusto de excepciones

---

## 📊 Modelos de Datos

### **1. User (Usuario)**
```php
// Ubicación: app/Models/User.php
class User extends Authenticatable
{
    // Campos: id, username, name, last_name, email, phone, user_password, role_id
    // Relaciones: belongsTo(UserRole), hasMany(Patient)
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

### **3. Patient (Paciente) - Actualizado**
```php
// Ubicación: app/Models/Patient.php
class Patient extends Model
{
    // Campos: id, code, name, last_name, birth_date, sex, institution, created_by
    // Relaciones: belongsTo(User), hasMany(Test)
    // Nuevas características: Búsqueda full-text, filtros avanzados
}
```

### **4. TestType (Tipo de Test)**
```php
// Ubicación: app/Models/TestType.php
class TestType extends Model
{
    // Campos: id, name, description, min_age, max_age
    // Relaciones: hasMany(Test)
    // Tipos: ASQ, TONI, Vineland, OPTIMETRÍA, etc.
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
- update()            // Actualizar usuario con validación mejorada
- getEvaluadores()    // Obtener solo evaluadores
```

### **2. PatientController - Completamente Refactorizado**
```php
// Ubicación: app/Http/Controllers/PatientController.php
// Funciones principales:
- index()                    // Lista paginada con filtros múltiples
- search()                   // Búsqueda rápida por término (autocomplete)
- statistics()               // Estadísticas generales de pacientes
- store()                    // Crear paciente con validación mejorada
- show()                     // Ver paciente específico con datos enriquecidos
- update()                   // Actualizar paciente
- getPatientsByCreator()     // Pacientes por especialista (legacy)
- testspatients()            // Tests de un paciente
- getTestStatusByPatient()   // Estado de tests
- getResultado()             // Resultado específico
- enrichPatientData()        // Enriquece datos del paciente (privada)
- calculateAge()             // Calcula edad detallada (privada)
- getAvailableFilters()      // Filtros disponibles (privada)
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

## 🔧 Services Layer (Nuevo en v2.0)

### **PatientService**
```php
// Ubicación: app/Services/PatientService.php
// Responsabilidades:
- getPaginatedPatients()     // Manejo de paginación con filtros
- buildSearchQuery()         // Construcción de consultas complejas
- applySpecificFilters()     // Aplicación de filtros específicos
- applySorting()             // Ordenamiento dinámico
- getPatientStatistics()     // Cálculo de estadísticas
- searchPatients()           // Búsqueda rápida
- getPatientsByAgeGroup()    // Agrupación por edades
```

---

## 🛡️ Sistema de Seguridad

### **Middleware de Autenticación**
```php
// Middleware: auth:api (JWT)
// Protege todas las rutas excepto login
```

### **Middleware de Autorización (RoleMiddleware)**
```php
// Ubicación: app/Http/Middleware/RoleMiddleware.php
// Control de acceso basado en roles:
- Admin: Acceso completo (CRUD usuarios, ver todos los datos)
- Evaluador: Acceso completo a pacientes (cambio en v2.0)
```

### **Cambios de Permisos v2.0**
- **Antes:** Evaluadores solo veían sus propios pacientes
- **Ahora:** Todos los usuarios pueden ver todos los pacientes
- **Beneficio:** Mayor colaboración entre evaluadores

---

## 🛣️ API Endpoints - Actualizados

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

# Evaluadores y Administradores - Nuevos Endpoints v2.0
# Pacientes - Endpoints Mejorados
GET  /api/auth/patients                       # Lista paginada con filtros
GET  /api/auth/patients/search               # Búsqueda rápida
GET  /api/auth/patients/statistics           # Estadísticas
POST /api/auth/patients                      # Crear paciente
GET  /api/auth/patients/{id}                 # Ver paciente específico
PUT  /api/auth/patients/{id}                 # Actualizar paciente

# Endpoints Legacy (mantenidos para compatibilidad)
GET  /api/auth/getpatients                   # Redirige a /patients
POST /api/auth/createpatients                # Redirige a POST /patients
GET  /api/auth/patientsby/{creatorId}        # Pacientes por especialista
GET  /api/auth/testpatients/{patientId}      # Tests de paciente
GET  /api/auth/teststatus/{patientId}        # Estado de tests
GET  /api/auth/resultado/{patientId}/{testId} # Resultado específico

# Tests
GET  /api/auth/tests                         # Listar tests
POST /api/auth/posttests                     # Crear puntuación
GET  /api/auth/getalltests                   # Todos los tests
GET  /api/auth/tests/{id}                    # Test por ID
PUT  /api/auth/puttests/{id}                 # Actualizar puntuación

# Tipos de Test
GET  /api/auth/test-types                    # Listar tipos
```

---

## 🔍 Nuevas Características de Búsqueda y Filtrado

### **Parámetros de Filtrado Disponibles**
```http
GET /api/auth/patients?
    search=término                    # Búsqueda general
    &sex=Masculino|Femenino          # Filtro por sexo
    &institution=hospital            # Filtro por institución
    &min_age=18                      # Edad mínima
    &max_age=65                      # Edad máxima
    &created_by=user_id              # Filtro por creador
    &start_date=2024-01-01           # Fecha inicio
    &end_date=2024-12-31             # Fecha fin
    &sort_by=name                    # Campo de ordenamiento
    &sort_direction=asc              # Dirección (asc/desc)
    &per_page=15                     # Elementos por página
    &page=2                          # Página actual
```

### **Respuesta de Búsqueda Mejorada**
```json
{
  "status": "success",
  "data": [...],
  "pagination": {
    "current_page": 1,
    "last_page": 5,
    "per_page": 10,
    "total": 45,
    "from": 1,
    "to": 10
  },
  "filters": {
    "sex_options": ["Masculino", "Femenino"],
    "institutions": [...],
    "creators": [...],
    "sort_fields": {...}
  }
}
```

---

## 📈 Seeders Ampliados

### **UsersTableSeeder - Expandido**
```php
// 8 usuarios de prueba:
- 2 Administradores (admin, superadmin)
- 6 Evaluadores (evaluador1-6)
// Credenciales realistas para testing
```

### **PatientSeeder - Completamente Renovado**
```php
// 20 pacientes de prueba distribuidos por:
- Niños (0-12 años): 5 pacientes
- Adolescentes (13-17 años): 3 pacientes  
- Adultos jóvenes (18-35 años): 3 pacientes
- Adultos (36-65 años): 4 pacientes
- Adultos mayores (65+ años): 3 pacientes
- Casos especiales para testing: 2 pacientes
// Datos realistas con instituciones ecuatorianas
```

---

## 🎯 Principios Clean Code Aplicados

### **1. Single Responsibility Principle**
- Controladores enfocados en HTTP handling
- Services manejan lógica de negocio
- Modelos solo datos y relaciones

### **2. Dependency Injection**
- PatientService inyectado en PatientController
- Facilita testing y mantenimiento

### **3. Method Naming**
- Nombres descriptivos y específicos
- Funciones pequeñas con propósito único

### **4. Error Handling**
- Try-catch blocks consistentes
- Mensajes de error informativos
- Códigos HTTP apropiados

### **5. Documentation**
- PHPDoc en todas las funciones públicas
- Tipos de parámetros y retorno especificados

---

## 🚦 Flujos de Trabajo Actualizados

### **1. Flujo de Búsqueda de Pacientes**
```
1. Cliente → GET /api/auth/patients?search=término
2. PatientController → PatientService
3. Service → Construye query con filtros
4. PostgreSQL → Búsqueda ILIKE optimizada
5. Service → Aplica paginación
6. Controller → Respuesta JSON estructurada
```

### **2. Flujo de Creación de Paciente**
```
1. Cliente → POST /api/auth/patients (datos)
2. Controller → Validación con reglas estrictas
3. Controller → Asigna created_by automáticamente
4. Model → Crea paciente en BD
5. Controller → Enriquece datos respuesta
6. Cliente → Recibe paciente completo
```

---

## 📊 Estadísticas Disponibles

### **Endpoint de Estadísticas**
```http
GET /api/auth/patients/statistics
```

### **Datos Proporcionados**
```json
{
  "total_patients": 45,
  "by_gender": {
    "Masculino": 23,
    "Femenino": 22
  },
  "by_age_group": {
    "0-12": 12,
    "13-17": 8,
    "18-35": 15,
    "36-65": 8,
    "65+": 2
  }
}
```

---

## 🔧 Scripts y Comandos

### **Comandos de Base de Datos**
```bash
# Refrescar con seeders ampliados
php artisan migrate:fresh --seed

# Solo ejecutar seeders nuevos
php artisan db:seed --class=UsersTableSeeder
php artisan db:seed --class=PatientSeeder
```

### **Testing de Endpoints**
```bash
# Ejecutar tests
php artisan test

# Test específicos de pacientes
php artisan test --filter=PatientTest
```

---

## 📚 Mejoras v2.0 Implementadas

1. **✅ Acceso Universal**: Todos los usuarios ven todos los pacientes
2. **✅ Paginación Avanzada**: Sistema completo con filtros múltiples
3. **✅ Búsqueda Full-Text**: Búsqueda rápida en nombres, códigos, instituciones
4. **✅ Service Layer**: Separación clara de responsabilidades
5. **✅ Clean Code**: Aplicación de principios SOLID
6. **✅ Error Handling**: Manejo robusto de excepciones
7. **✅ Seeders Realistas**: Datos de prueba representativos
8. **✅ Documentación**: PHPDoc completo en todas las funciones
9. **✅ Retrocompatibilidad**: Endpoints legacy mantenidos
10. **✅ Estadísticas**: Dashboard de datos agregados

---

**Fecha de Documentación:** 22 de Julio, 2025  
**Versión del Documento:** 2.0  
**Estado:** Producción - Con mejoras Clean Code