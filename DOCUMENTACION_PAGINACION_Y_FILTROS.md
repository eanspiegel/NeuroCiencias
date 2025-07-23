# 📋 Documentación de Paginación y Filtros de Búsqueda

## Sistema de Neurociencias - API de Pacientes

### 🎯 **Resumen General**

El sistema implementa un sistema avanzado de paginación y filtros de búsqueda para la gestión de pacientes, permitiendo a los usuarios navegar eficientemente a través de grandes conjuntos de datos con múltiples criterios de filtrado.

---

## 🔍 **Endpoint Principal**

```
GET /api/auth/patients
```

**Descripción**: Obtiene una lista paginada de pacientes con capacidades avanzadas de filtrado y búsqueda.

---

## 📄 **Sistema de Paginación**

### **Parámetros de Paginación**

| Parámetro | Tipo | Descripción | Valor por Defecto | Límites |
|-----------|------|-------------|-------------------|---------|
| `page` | integer | Número de página a mostrar | 1 | Mínimo: 1 |
| `per_page` | integer | Cantidad de registros por página | 10 | Mín: 3, Máx: 50 |

### **Ejemplos de Paginación**

```bash
# Página 1 con 10 registros (por defecto)
GET /api/auth/patients

# Página 2 con 15 registros
GET /api/auth/patients?page=2&per_page=15

# Primera página con máximo de registros
GET /api/auth/patients?page=1&per_page=50
```

### **Estructura de Respuesta de Paginación**

```json
{
  "status": "success",
  "data": [...],
  "pagination": {
    "current_page": 2,
    "last_page": 5,
    "per_page": 10,
    "total": 47,
    "from": 11,
    "to": 20
  }
}
```

**Descripción de campos de paginación:**
- `current_page`: Página actual
- `last_page`: Última página disponible
- `per_page`: Registros por página
- `total`: Total de registros encontrados
- `from`: Primer registro de la página actual
- `to`: Último registro de la página actual

---

## 🔎 **Sistema de Filtros y Búsqueda**

### **1. Búsqueda General**

**Parámetro**: `search`
**Tipo**: string
**Descripción**: Busca en múltiples campos simultáneamente

**Campos incluidos en la búsqueda:**
- Nombre del paciente
- Apellido del paciente
- Código del paciente
- Institución

```bash
# Buscar por nombre
GET /api/auth/patients?search=María

# Buscar por código
GET /api/auth/patients?search=PAC001

# Buscar por institución
GET /api/auth/patients?search=Hospital

# Buscar término parcial
GET /api/auth/patients?search=Metrop
```

### **2. Filtro por Sexo**

**Parámetro**: `sex`
**Tipo**: string
**Valores**: `Masculino`, `Femenino`

```bash
# Solo pacientes masculinos
GET /api/auth/patients?sex=Masculino

# Solo pacientes femeninos
GET /api/auth/patients?sex=Femenino
```

### **3. Filtros por Edad**

#### **Edad Mínima**
**Parámetro**: `min_age`
**Tipo**: integer
**Descripción**: Pacientes con edad mayor o igual al valor especificado

#### **Edad Máxima**
**Parámetro**: `max_age`
**Tipo**: integer
**Descripción**: Pacientes con edad menor o igual al valor especificado

```bash
# Pacientes de 18 años o más
GET /api/auth/patients?min_age=18

# Pacientes de 65 años o menos
GET /api/auth/patients?max_age=65

# Pacientes entre 25 y 45 años
GET /api/auth/patients?min_age=25&max_age=45

# Pacientes pediátricos (menores de 18)
GET /api/auth/patients?max_age=17
```

### **4. Filtro por Institución**

**Parámetro**: `institution`
**Tipo**: string
**Descripción**: Busca en el campo institución (coincidencia parcial)

```bash
# Pacientes de hospitales metropolitanos
GET /api/auth/patients?institution=Metropolitano

# Pacientes de centros médicos
GET /api/auth/patients?institution=Centro Médico

# Pacientes de Hospital Eugenio Espejo
GET /api/auth/patients?institution=Eugenio Espejo
```

### **5. Filtro por Creador**

**Parámetro**: `created_by`
**Tipo**: integer
**Descripción**: ID del usuario que creó el registro del paciente

```bash
# Pacientes creados por el usuario con ID 3
GET /api/auth/patients?created_by=3

# Pacientes creados por el evaluador específico
GET /api/auth/patients?created_by=5
```

---

## 📊 **Sistema de Ordenamiento**

### **Parámetros de Ordenamiento**

| Parámetro | Tipo | Descripción | Valores Permitidos |
|-----------|------|-------------|-------------------|
| `sort_by` | string | Campo por el cual ordenar | `name`, `last_name`, `code`, `birth_date`, `institution`, `created_at` |
| `sort_direction` | string | Dirección del ordenamiento | `asc`, `desc` |

### **Ejemplos de Ordenamiento**

```bash
# Ordenar por nombre ascendente
GET /api/auth/patients?sort_by=name&sort_direction=asc

# Ordenar por fecha de nacimiento descendente (más jóvenes primero)
GET /api/auth/patients?sort_by=birth_date&sort_direction=desc

# Ordenar por institución alfabéticamente
GET /api/auth/patients?sort_by=institution&sort_direction=asc

# Ordenar por fecha de creación (más recientes primero)
GET /api/auth/patients?sort_by=created_at&sort_direction=desc

# Ordenar por código
GET /api/auth/patients?sort_by=code&sort_direction=asc
```

---

## 🔧 **Combinación de Filtros**

### **Ejemplos de Filtros Combinados**

```bash
# Mujeres entre 30-50 años de hospitales metropolitanos, ordenadas por nombre
GET /api/auth/patients?sex=Femenino&min_age=30&max_age=50&institution=Metropolitano&sort_by=name&sort_direction=asc&per_page=20

# Buscar "María" en pacientes masculinos, página 2
GET /api/auth/patients?search=María&sex=Masculino&page=2&per_page=15

# Pacientes pediátricos de un evaluador específico
GET /api/auth/patients?max_age=17&created_by=3&sort_by=birth_date&sort_direction=desc

# Pacientes adultos de centros médicos con búsqueda por apellido
GET /api/auth/patients?search=García&min_age=18&institution=Centro&per_page=25

# Búsqueda compleja: mujeres adultas mayores de hospitales específicos
GET /api/auth/patients?sex=Femenino&min_age=65&institution=Hospital&sort_by=birth_date&sort_direction=asc&page=1&per_page=10
```

---

## 📋 **Filtros Disponibles en la Respuesta**

La respuesta incluye un objeto `filters` con opciones disponibles:

```json
{
  "filters": {
    "sex_options": ["Masculino", "Femenino"],
    "institutions": [
      "Hospital Metropolitano",
      "Centro Médico Pichincha",
      "Hospital Carlos Andrade Marín",
      "Hospital Eugenio Espejo"
    ],
    "creators": [
      {
        "id": 3,
        "name": "María Elena Rodríguez",
        "username": "evaluador1"
      }
    ],
    "sort_fields": {
      "name": "Nombre",
      "last_name": "Apellido",
      "code": "Código",
      "birth_date": "Fecha de nacimiento",
      "institution": "Institución",
      "created_at": "Fecha de creación"
    }
  }
}
```

---

## 🎨 **Casos de Uso Comunes**

### **1. Dashboard Inicial**
```bash
# Primeros 10 pacientes más recientes
GET /api/auth/patients?sort_by=created_at&sort_direction=desc&per_page=10
```

### **2. Búsqueda de Paciente Específico**
```bash
# Buscar por código específico
GET /api/auth/patients?search=PAC001

# Buscar por nombre parcial
GET /api/auth/patients?search=Mar
```

### **3. Reporte por Grupos Demográficos**
```bash
# Pacientes pediátricos
GET /api/auth/patients?max_age=17&sort_by=birth_date&sort_direction=desc

# Pacientes geriátricos
GET /api/auth/patients?min_age=65&sort_by=birth_date&sort_direction=asc

# Pacientes adultos
GET /api/auth/patients?min_age=18&max_age=64
```

### **4. Análisis por Institución**
```bash
# Todos los pacientes de hospitales
GET /api/auth/patients?institution=Hospital&per_page=50

# Pacientes de centros médicos específicos
GET /api/auth/patients?institution=Centro Médico
```

### **5. Seguimiento por Evaluador**
```bash
# Pacientes de un evaluador específico
GET /api/auth/patients?created_by=3&sort_by=created_at&sort_direction=desc
```

---

## 🚨 **Validaciones y Límites**

### **Límites del Sistema**
- **Páginas**: Mínimo 1
- **Por página**: Mínimo 3, Máximo 50
- **Búsqueda**: Mínimo 1 carácter
- **Edad**: Valores enteros positivos

### **Validaciones Automáticas**
- Los parámetros de edad se validan contra la fecha de nacimiento
- Las búsquedas utilizan coincidencia parcial insensible a mayúsculas (ILIKE)
- Los valores de ordenamiento se validan contra campos permitidos
- La paginación se ajusta automáticamente si se exceden los límites

---

## 🛠 **Implementación Técnica**

### **Base de Datos**
- **Motor**: PostgreSQL
- **Búsqueda**: Operador ILIKE para coincidencias parciales
- **Indexación**: Campos de búsqueda frecuente están indexados

### **Optimizaciones**
- Eager loading de relaciones (creator)
- Consultas eficientes con Builder pattern
- Validación temprana de parámetros
- Manejo de errores robusto

### **Arquitectura**
- **Service Layer**: PatientService maneja la lógica de negocio
- **Controller**: PatientController gestiona HTTP requests/responses
- **Repository Pattern**: Implementado a través de Eloquent ORM

---

## 📚 **Ejemplos de Respuesta**

### **Respuesta Exitosa**
```json
{
  "status": "success",
  "data": [
    {
      "id": 1,
      "code": "PAC001",
      "name": "Sofía",
      "last_name": "García Hernández",
      "full_name": "Sofía García Hernández",
      "sex": "Femenino",
      "birth_date": "2020-03-15",
      "institution": "Hospital Metropolitano",
      "age": {
        "years": 4,
        "months": 52,
        "days": 1856,
        "formatted": "4 años, 4 meses"
      },
      "created_by": 3,
      "creator": {
        "id": 3,
        "name": "María Elena",
        "last_name": "Rodríguez",
        "username": "evaluador1"
      },
      "created_at": "2025-07-23T01:00:10.000000Z",
      "updated_at": "2025-07-23T01:00:10.000000Z"
    }
  ],
  "pagination": {
    "current_page": 1,
    "last_page": 2,
    "per_page": 10,
    "total": 20,
    "from": 1,
    "to": 10
  },
  "filters": { ... }
}
```

### **Respuesta de Error**
```json
{
  "status": "error",
  "message": "Error al obtener la lista de pacientes",
  "error": "Detalle específico del error"
}
```

---

## 🔗 **Endpoints Relacionados**

### **Búsqueda Rápida (Autocomplete)**
```bash
GET /api/auth/patients/search?query=Mar&limit=5
```

### **Estadísticas**
```bash
GET /api/auth/patients/statistics
```

### **Paciente Específico**
```bash
GET /api/auth/patients/{id}
```

---

## 📝 **Notas de Desarrollo**

1. **Performance**: Las consultas están optimizadas para conjuntos de datos grandes
2. **Escalabilidad**: El sistema maneja eficientemente miles de registros
3. **Flexibilidad**: Los filtros pueden combinarse de cualquier manera
4. **Usabilidad**: La paginación incluye toda la información necesaria para navegación
5. **Mantenibilidad**: Código estructurado siguiendo principios SOLID

---

## 🚀 **Próximas Mejoras**

- [ ] Filtros por rango de fechas de creación
- [ ] Búsqueda por tipo de tests realizados
- [ ] Ordenamiento por múltiples campos
- [ ] Filtros avanzados por estado de tests
- [ ] Exportación de resultados filtrados
- [ ] Guardado de filtros favoritos
- [ ] Búsqueda de texto completo (Full-Text Search)

---

*Documentación actualizada: Julio 2025*
*Versión del sistema: 2.0*
*Autor: Sistema de Neurociencias*
