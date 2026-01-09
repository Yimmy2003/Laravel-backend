# 📚 API de Horarios Estudiantiles - Documentación

## 🚀 Inicio rápido

### 1. **Iniciar el servidor**
```bash
cd backend-api
php artisan serve
```
El servidor estará en: `http://127.0.0.1:8000`

### 2. **Endpoints principales**

#### 🔐 Autenticación (Públicas)
```
POST   /api/register      - Registrar nuevo usuario
POST   /api/login         - Iniciar sesión
POST   /api/logout        - Cerrar sesión (protegida)
GET    /api/me            - Obtener perfil actual (protegida)
```

#### 📚 Catálogos (Lectura - Protegidas)
```
GET    /api/carreras           - Listar carreras
GET    /api/carreras/{id}      - Obtener carrera
GET    /api/materias           - Listar materias (filtro: ?carrera_id=1)
GET    /api/materias/{id}      - Obtener materia
GET    /api/periodos           - Listar periodos
GET    /api/periodos/activo    - Obtener periodo activo
```

#### 📅 Horarios (Lectura - Protegidas)
```
GET    /api/horarios                  - Listar horarios (filtros: ?periodo_id=1, ?dia=Lunes, ?carrera_id=1)
GET    /api/horarios/{id}             - Obtener horario
GET    /api/horarios/{id}/alumnos     - Listar alumnos inscritos en horario
```

#### 👨‍🎓 Rutas de Alumno (Protegidas - requiere middleware 'alumno')
```
GET    /api/alumno/mi-horario                    - Ver mis horarios del periodo activo
GET    /api/alumno/horarios-disponibles          - Ver horarios disponibles para inscribirse
POST   /api/alumno/inscribirse                   - Inscribirse a un horario
DELETE /api/alumno/desinscribirse/{inscripcionId} - Desinscribirse
GET    /api/alumno/mis-inscripciones             - Ver mis inscripciones
```

#### 👨‍🏫 Rutas de Profesor (Protegidas - requiere middleware 'profesor')
```
GET    /api/profesor/mis-horarios    - Ver mis horarios del periodo activo
GET    /api/profesor/mis-alumnos     - Ver alumnos inscritos en mis horarios
```

#### ⚙️ Rutas de Administrador (Protegidas - requiere middleware 'admin')
```
# Periodos
GET    /api/admin/periodos/lista       - Listar periodos (paginado)
POST   /api/admin/periodos             - Crear periodo
PUT    /api/admin/periodos/{id}        - Actualizar periodo
DELETE /api/admin/periodos/{id}        - Eliminar periodo
PUT    /api/admin/periodos/{id}/activar - Activar periodo

# Carreras
GET    /api/admin/carreras/lista       - Listar carreras (paginado)
POST   /api/admin/carreras             - Crear carrera
PUT    /api/admin/carreras/{id}        - Actualizar carrera
DELETE /api/admin/carreras/{id}        - Eliminar carrera

# Materias
GET    /api/admin/materias/lista       - Listar materias (paginado)
POST   /api/admin/materias             - Crear materia
PUT    /api/admin/materias/{id}        - Actualizar materia
DELETE /api/admin/materias/{id}        - Eliminar materia

# Horarios
POST   /api/admin/horarios             - Crear horario
PUT    /api/admin/horarios/{id}        - Actualizar horario
DELETE /api/admin/horarios/{id}        - Eliminar horario
```

---

## 🧪 Ejemplos de uso

### Registro
```bash
curl -X POST http://127.0.0.1:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "nombre": "Juan Perez",
    "email": "juan@ejemplo.com",
    "password": "password123",
    "rol": "Alumno"
  }'
```

**Respuesta:**
```json
{
  "success": true,
  "message": "Usuario registrado exitosamente",
  "data": {
    "usuario": {
      "id": 1,
      "nombre": "Juan Perez",
      "email": "juan@ejemplo.com",
      "estado": true,
      "roles": ["Alumno"]
    },
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
  }
}
```

### Registro de Profesor (requiere carrera_id)
```bash
curl -X POST http://127.0.0.1:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "nombre": "María García",
    "email": "maria.garcia@escuela.edu",
    "password": "password123",
    "rol": "Profesor",
    "carrera_id": 1
  }'
```

**Respuesta:**
```json
{
  "success": true,
  "message": "Registro exitoso. Tu cuenta está pendiente de aprobación por un administrador.",
  "data": {
    "usuario": {
      "id": 2,
      "nombre": "María García",
      "email": "maria.garcia@escuela.edu",
      "estado": false,
      "roles": ["Profesor"]
    }
  }
}
```

### Login
```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "carlos.rodriguez@alumno.edu",
    "password": "password123"
  }'
```

### Ver mi horario (requiere token)
```bash
TOKEN="tu_token_aqui"
curl -H "Authorization: Bearer $TOKEN" \
  http://127.0.0.1:8000/api/alumno/mi-horario
```

### Inscribirse a un horario
```bash
TOKEN="tu_token_aqui"
curl -X POST http://127.0.0.1:8000/api/alumno/inscribirse \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "horario_id": 1
  }'
```

### Crear un periodo (Admin)
```bash
TOKEN="token_admin"
curl -X POST http://127.0.0.1:8000/api/admin/periodos \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "nombre": "Julio-Diciembre 2025",
    "fecha_inicio": "2025-07-01",
    "fecha_fin": "2025-12-20",
    "activo": false
  }'
```

---

## 📊 Estructura de respuestas

### Respuesta exitosa
```json
{
  "success": true,
  "message": "Operación exitosa",
  "data": { /* objeto o array */ }
}
```

### Respuesta de error
```json
{
  "success": false,
  "message": "Descripción del error",
  "errors": { /* errores de validación */ }
}
```

---

## 👥 Datos de prueba

| Rol | Email | Contraseña |
|-----|-------|-----------|
| Administrador | admin@escuela.edu | password123 |
| Profesor | juan.perez@escuela.edu | password123 |
| Alumno | carlos.rodriguez@alumno.edu | password123 |
| Alumno | ana.lopez@alumno.edu | password123 |

---

## 🔒 Validaciones

### Inscripción a horarios
- ✅ No puede haber traslape de horarios en el mismo periodo
- ✅ No se puede inscribir dos veces al mismo horario
- ✅ Solo los alumnos pueden inscribirse

### Eliminación de datos
- ✅ No puedes eliminar un periodo que tiene horarios
- ✅ No puedes eliminar un horario que tiene inscripciones
- ✅ No puedes eliminar una carrera que tiene materias o alumnos
- ✅ No puedes eliminar una materia que tiene horarios

---

## 🛠️ Tecnologías usadas

- **Framework**: Laravel 12
- **Autenticación**: Laravel Sanctum
- **Base de datos**: PostgreSQL
- **ORM**: Eloquent
- **API**: RESTful JSON

---

## 📝 Notas importantes

1. **Tokens**: Son vigentes hasta que se haga logout
2. **Middleware de roles**: `alumno`, `profesor`, `admin`
3. **Middleware de auth**: `auth:sanctum`
4. **Formato de fechas**: `YYYY-MM-DD` para fechas, `H:i:s` para horas
5. **Días válidos**: Lunes, Martes, Miércoles, Jueves, Viernes, Sábado, Domingo

---

## 🚀 Pasos siguientes

1. Crear frontend en React Native
2. Agregar notificaciones
3. Agregar sistema de asistencia
4. Agregar calificaciones
5. Implementar tests automáticos
