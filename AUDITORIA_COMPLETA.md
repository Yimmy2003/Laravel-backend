╔══════════════════════════════════════════════════════════════════════════════╗
║                    🎓 AUDITORÍA COMPLETA DEL PROYECTO                        ║
║                 Sistema de Horarios Estudiantiles - Laravel 12               ║
║                                                                              ║
║                    Documentación para proceder al Frontend                   ║
╚══════════════════════════════════════════════════════════════════════════════╝


═════════════════════════════════════════════════════════════════════════════════
PARTE 1: BASE DE DATOS - ESTRUCTURA COMPLETA
═════════════════════════════════════════════════════════════════════════════════

📊 TOTAL DE TABLAS: 11 tablas

┌─────────────────────────────────────────────────────────────────────────────┐
│ TABLA 1: USUARIOS                                                           │
├─────────────────────────────────────────────────────────────────────────────┤
│ Descripción: Almacena todos los usuarios del sistema                        │
│ Campos:                                                                     │
│  • id (bigint, PK, autoincrement)                                          │
│  • nombre (string, max:150) - Nombre completo                             │
│  • email (string, max:150, unique) - Email único                          │
│  • password (string) - Contraseña hasheada                                │
│  • estado (boolean, default:true) - Si está activo                        │
│  • timestamps - created_at, updated_at                                    │
│                                                                            │
│ Relaciones:                                                               │
│  • roles (muchos a muchos) - Usuario puede tener múltiples roles         │
│  • profesor (uno a uno) - Un usuario puede ser profesor                  │
│  • alumno (uno a uno) - Un usuario puede ser alumno                      │
└─────────────────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────────────────┐
│ TABLA 2: ROLES                                                              │
├─────────────────────────────────────────────────────────────────────────────┤
│ Descripción: Define los roles del sistema                                   │
│ Campos:                                                                     │
│  • id (bigint, PK, autoincrement)                                          │
│  • nombre (string, max:50, unique) - Nombre del rol                       │
│  • descripcion (text, nullable) - Descripción del rol                     │
│  • timestamps - created_at, updated_at                                    │
│                                                                            │
│ Valores por defecto:                                                       │
│  • Administrador - Administrador del sistema                              │
│  • Profesor - Profesor de la institución                                 │
│  • Alumno - Estudiante de la institución                                 │
│                                                                            │
│ Relaciones:                                                               │
│  • usuarios (muchos a muchos) - Un rol puede tener muchos usuarios      │
└─────────────────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────────────────┐
│ TABLA 3: USUARIO_ROL (Tabla pivote)                                        │
├─────────────────────────────────────────────────────────────────────────────┤
│ Descripción: Relación muchos-a-muchos entre usuarios y roles                │
│ Campos:                                                                     │
│  • id (bigint, PK, autoincrement)                                          │
│  • usuario_id (bigint, FK) → usuarios.id                                  │
│  • rol_id (bigint, FK) → roles.id                                         │
│                                                                            │
│ Índices:                                                                   │
│  • Combinación única: (usuario_id, rol_id)                                │
└─────────────────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────────────────┐
│ TABLA 4: CARRERAS                                                           │
├─────────────────────────────────────────────────────────────────────────────┤
│ Descripción: Carreras académicas disponibles                                │
│ Campos:                                                                     │
│  • id (bigint, PK, autoincrement)                                          │
│  • nombre (string, max:100) - Nombre de la carrera                        │
│  • descripcion (text, nullable) - Descripción de la carrera               │
│                                                                            │
│ Datos de ejemplo:                                                          │
│  • Ingeniería en Sistemas Computacionales                                 │
│  • Ingeniería Industrial                                                  │
│  • Arquitectura                                                           │
│                                                                            │
│ Relaciones:                                                               │
│  • materias (uno a muchos) - Una carrera tiene muchas materias           │
│  • alumnos (uno a muchos) - Una carrera tiene muchos alumnos             │
└─────────────────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────────────────┐
│ TABLA 5: MATERIAS                                                           │
├─────────────────────────────────────────────────────────────────────────────┤
│ Descripción: Asignaturas que se imparten en las carreras                    │
│ Campos:                                                                     │
│  • id (bigint, PK, autoincrement)                                          │
│  • nombre (string, max:150) - Nombre de la materia                        │
│  • codigo (string, max:20, unique) - Código único (ej: ISC-101)           │
│  • creditos (integer) - Créditos de la materia                           │
│  • carrera_id (bigint, FK) → carreras.id                                 │
│                                                                            │
│ Datos de ejemplo:                                                          │
│  • ISC-101: Programación Web (5 créditos)                                 │
│  • ISC-102: Base de Datos (5 créditos)                                    │
│  • ISC-103: Desarrollo Móvil (4 créditos)                                 │
│  • ISC-104: Redes de Computadoras (4 créditos)                           │
│                                                                            │
│ Relaciones:                                                               │
│  • carrera (muchos a uno) - Pertenece a una carrera                       │
│  • horarios (uno a muchos) - Una materia tiene muchos horarios           │
└─────────────────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────────────────┐
│ TABLA 6: PERIODOS                                                           │
├─────────────────────────────────────────────────────────────────────────────┤
│ Descripción: Ciclos académicos (semestres, cuatrimestres, etc)              │
│ Campos:                                                                     │
│  • id (bigint, PK, autoincrement)                                          │
│  • nombre (string, max:50) - Nombre del periodo (ej: Enero-Junio 2025)   │
│  • fecha_inicio (date) - Fecha de inicio del periodo                     │
│  • fecha_fin (date) - Fecha de fin del periodo                           │
│  • activo (boolean, default:false) - Si es el periodo actual             │
│                                                                            │
│ Datos de ejemplo:                                                          │
│  • Enero-Junio 2025 (activo)                                             │
│                                                                            │
│ Relaciones:                                                               │
│  • horarios (uno a muchos) - Un periodo tiene muchos horarios            │
└─────────────────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────────────────┐
│ TABLA 7: PROFESORES                                                         │
├─────────────────────────────────────────────────────────────────────────────┤
│ Descripción: Información adicional específica de profesores                  │
│ Campos:                                                                     │
│  • id (bigint, PK, autoincrement)                                          │
│  • usuario_id (bigint, FK, unique) → usuarios.id                          │
│  • titulo (string, max:100, nullable) - Título académico (Dr., Mtro.)    │
│  • especialidad (string, max:100, nullable) - Área de especialización   │
│                                                                            │
│ Datos de ejemplo:                                                          │
│  • Dr. Juan Pérez - Especialidad: Desarrollo Web                         │
│  • Mtra. María García - Especialidad: Base de Datos                      │
│                                                                            │
│ Relaciones:                                                               │
│  • usuario (muchos a uno) - Vinculado a un usuario                       │
│  • horarios (uno a muchos) - Un profesor imparte muchos horarios        │
└─────────────────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────────────────┐
│ TABLA 8: ALUMNOS                                                            │
├─────────────────────────────────────────────────────────────────────────────┤
│ Descripción: Información adicional específica de alumnos                     │
│ Campos:                                                                     │
│  • id (bigint, PK, autoincrement)                                          │
│  • usuario_id (bigint, FK, unique) → usuarios.id                          │
│  • carrera_id (bigint, FK) → carreras.id                                 │
│  • semestre (integer) - Semestre actual que cursa                        │
│                                                                            │
│ Datos de ejemplo:                                                          │
│  • Carlos Rodríguez - Carrera: Ingeniería en Sistemas - Semestre 4       │
│  • Ana López - Carrera: Ingeniería en Sistemas - Semestre 4              │
│                                                                            │
│ Relaciones:                                                               │
│  • usuario (muchos a uno) - Vinculado a un usuario                       │
│  • carrera (muchos a uno) - Pertenece a una carrera                      │
│  • inscripciones (uno a muchos) - Un alumno tiene muchas inscripciones  │
│  • horarios (muchos a muchos) - Un alumno puede estar en muchos horarios│
└─────────────────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────────────────┐
│ TABLA 9: HORARIOS                                                           │
├─────────────────────────────────────────────────────────────────────────────┤
│ Descripción: Secciones de clase (cuándo, dónde y quién imparte)             │
│ Campos:                                                                     │
│  • id (bigint, PK, autoincrement)                                          │
│  • materia_id (bigint, FK) → materias.id                                  │
│  • profesor_id (bigint, FK) → profesores.id                              │
│  • periodo_id (bigint, FK) → periodos.id                                 │
│  • dia (string, max:15) - Día de la semana (Lunes-Domingo)               │
│  • hora_inicio (time) - Hora de inicio (HH:MM:SS)                        │
│  • hora_fin (time) - Hora de fin (HH:MM:SS)                              │
│                                                                            │
│ Datos de ejemplo:                                                          │
│  • ISC-101 - Lunes 08:00-10:00 - Dr. Juan Pérez                         │
│  • ISC-101 - Miércoles 08:00-10:00 - Dr. Juan Pérez                     │
│  • ISC-102 - Martes 10:00-12:00 - Mtra. María García                    │
│                                                                            │
│ Relaciones:                                                               │
│  • materia (muchos a uno) - Materia que se imparte                       │
│  • profesor (muchos a uno) - Profesor que la imparte                    │
│  • periodo (muchos a uno) - Periodo en que se imparte                   │
│  • inscripciones (uno a muchos) - Alumnos inscritos en este horario     │
│  • alumnos (muchos a muchos) - Alumnos a través de inscripciones        │
└─────────────────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────────────────┐
│ TABLA 10: INSCRIPCIONES                                                     │
├─────────────────────────────────────────────────────────────────────────────┤
│ Descripción: Registra inscripción de alumnos a horarios/materias            │
│ Campos:                                                                     │
│  • id (bigint, PK, autoincrement)                                          │
│  • alumno_id (bigint, FK) → alumnos.id                                    │
│  • horario_id (bigint, FK) → horarios.id                                  │
│  • fecha_inscripcion (timestamp) - Fecha y hora de inscripción            │
│                                                                            │
│ Restricciones:                                                             │
│  • unique(alumno_id, horario_id) - Un alumno no se puede inscribir dos   │
│    veces en el mismo horario                                              │
│                                                                            │
│ Relaciones:                                                               │
│  • alumno (muchos a uno) - Alumno que se inscribe                        │
│  • horario (muchos a uno) - Horario en que se inscribe                   │
└─────────────────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────────────────┐
│ TABLA 11: PERSONAL_ACCESS_TOKENS (Sanctum)                                 │
├─────────────────────────────────────────────────────────────────────────────┤
│ Descripción: Almacena tokens de autenticación para la API                   │
│ Campos:                                                                     │
│  • id (bigint, PK, autoincrement)                                          │
│  • tokenable_type (string) - Tipo de modelo (ej: App\Models\Usuario)    │
│  • tokenable_id (bigint) - ID del modelo                                │
│  • name (string) - Nombre del token                                      │
│  • token (string, unique, hashed) - Token hasheado                       │
│  • abilities (json) - Permisos del token                                │
│  • last_used_at (timestamp, nullable) - Último uso                      │
│  • expires_at (timestamp, nullable) - Expiración                        │
│  • created_at, updated_at (timestamps)                                  │
│                                                                            │
│ Relaciones:                                                               │
│  • tokenable (polimórfica) - Usuario propietario del token              │
└─────────────────────────────────────────────────────────────────────────────┘


═════════════════════════════════════════════════════════════════════════════════
PARTE 2: DIAGRAMA DE RELACIONES (ER - Entity Relationship)
═════════════════════════════════════════════════════════════════════════════════

┌─────────────┐        ┌──────────────┐
│  USUARIOS   │◄───────┼──────ROLES───┤
├─────────────┤        │              │
│ id (PK)     │        └──────────────┘
│ nombre      │              ▲
│ email       │              │
│ password    │              │
│ estado      │              │
└─────────────┘              │
       │         ┌───────────┴──────────┐
       │         │   USUARIO_ROL        │
       │         ├──────────────────────┤
       │         │ id (PK)              │
       │         │ usuario_id (FK)      │
       │         │ rol_id (FK)          │
       │         └──────────────────────┘
       │
       ├────────┬────────┐
       │        │        │
       ▼        ▼        ▼
   ┌────────┐ ┌────────┐ ┌──────────────┐
   │PROFESOR│ │ ALUMNO │ │  CARRERAS    │
   ├────────┤ ├────────┤ ├──────────────┤
   │id      │ │id      │ │id (PK)       │
   │usuario │ │usuario │ │nombre        │
   │titulo  │ │carrera ◄─┤descripcion   │
   │especial│ │semestre│ └──────────────┘
   └────┬───┘ └────┬───┘         ▲
        │          │             │
        │          │      ┌──────┴────────┐
        │          │      │   MATERIAS    │
        │          │      ├───────────────┤
        │          │      │id (PK)        │
        │          │      │nombre         │
        │          │      │codigo         │
        │          │      │creditos       │
        │          │      │carrera_id(FK) │
        │          │      └────────┬───────┘
        │          │             │
        │          │    ┌────────┴────────┐
        │          │    │    HORARIOS     │
        │          │    ├─────────────────┤
        │          │    │id (PK)          │
        │          │    │materia_id(FK)   │
        │────────────►│profesor_id(FK)  │
        │        │    │periodo_id(FK)   │
        │        │    │dia              │
        │        │    │hora_inicio      │
        │        │    │hora_fin         │
        │        │    └────────┬─────────┘
        │        │             │
        │        │      ┌──────┴──────────┐
        │        │      │   PERIODOS      │
        │        │      ├─────────────────┤
        │        │      │id (PK)          │
        │        │      │nombre           │
        │        │      │fecha_inicio     │
        │        │      │fecha_fin        │
        │        │      │activo           │
        │        │      └─────────────────┘
        │        │
        │        │      ┌────────────────────┐
        │        └─────►│  INSCRIPCIONES     │
        │               ├────────────────────┤
        │               │id (PK)             │
        │               │alumno_id(FK)      │
        │               │horario_id(FK)     │
        │               │fecha_inscripcion   │
        │               │unique(alumno, hor) │
        │               └────────────────────┘
        │
        └──────────── (1:1 unique)


═════════════════════════════════════════════════════════════════════════════════
PARTE 3: MODELOS ELOQUENT (ORM) - 9 MODELOS
═════════════════════════════════════════════════════════════════════════════════

✅ MODELO 1: Usuario (app/Models/Usuario.php)
   Extends: Authenticatable (para autenticación)
   Traits: HasApiTokens, HasFactory, Notifiable
   
   Propiedades:
   - $table = 'usuarios'
   - $fillable = ['nombre', 'email', 'password', 'estado']
   - $hidden = ['password']
   - $casts = ['estado' => 'boolean']
   
   Métodos/Relaciones:
   - roles() → BelongsToMany (Usuario ↔ Rol)
   - profesor() → HasOne (Usuario → Profesor)
   - alumno() → HasOne (Usuario → Alumno)
   - hasRole($roleName) → verifica si tiene un rol
   - isProfesor() → booleano
   - isAlumno() → booleano
   - isAdmin() → booleano

✅ MODELO 2: Rol (app/Models/Rol.php)
   Extends: Model
   Traits: HasFactory
   
   Propiedades:
   - $table = 'roles'
   - $fillable = ['nombre', 'descripcion']
   
   Métodos/Relaciones:
   - usuarios() → BelongsToMany (Rol ↔ Usuario)

✅ MODELO 3: Carrera (app/Models/Carrera.php)
   Extends: Model
   Traits: HasFactory
   
   Propiedades:
   - $table = 'carreras'
   - public $timestamps = false
   - $fillable = ['nombre', 'descripcion']
   
   Métodos/Relaciones:
   - materias() → HasMany (Carrera → Materia)
   - alumnos() → HasMany (Carrera → Alumno)

✅ MODELO 4: Materia (app/Models/Materia.php)
   Extends: Model
   Traits: HasFactory
   
   Propiedades:
   - $table = 'materias'
   - public $timestamps = false
   - $fillable = ['nombre', 'codigo', 'creditos', 'carrera_id']
   - $casts = ['creditos' => 'integer']
   
   Métodos/Relaciones:
   - carrera() → BelongsTo (Materia → Carrera)
   - horarios() → HasMany (Materia → Horario)

✅ MODELO 5: Periodo (app/Models/Periodo.php)
   Extends: Model
   Traits: HasFactory
   
   Propiedades:
   - $table = 'periodos'
   - public $timestamps = false
   - $fillable = ['nombre', 'fecha_inicio', 'fecha_fin', 'activo']
   - $casts = ['fecha_inicio' => 'date', 'fecha_fin' => 'date', 'activo' => 'boolean']
   
   Métodos/Relaciones:
   - horarios() → HasMany (Periodo → Horario)
   - scopeActivo($query) → Scope para filtrar periodos activos

✅ MODELO 6: Profesor (app/Models/Profesor.php)
   Extends: Model
   Traits: HasFactory
   
   Propiedades:
   - $table = 'profesores'
   - public $timestamps = false
   - $fillable = ['usuario_id', 'titulo', 'especialidad']
   
   Métodos/Relaciones:
   - usuario() → BelongsTo (Profesor → Usuario)
   - horarios() → HasMany (Profesor → Horario)

✅ MODELO 7: Alumno (app/Models/Alumno.php)
   Extends: Model
   Traits: HasFactory
   
   Propiedades:
   - $table = 'alumnos'
   - public $timestamps = false
   - $fillable = ['usuario_id', 'carrera_id', 'semestre']
   - $casts = ['semestre' => 'integer']
   
   Métodos/Relaciones:
   - usuario() → BelongsTo (Alumno → Usuario)
   - carrera() → BelongsTo (Alumno → Carrera)
   - inscripciones() → HasMany (Alumno → Inscripcion)
   - horarios() → BelongsToMany (Alumno ↔ Horario a través de Inscripcion)

✅ MODELO 8: Horario (app/Models/Horario.php)
   Extends: Model
   Traits: HasFactory
   
   Propiedades:
   - $table = 'horarios'
   - public $timestamps = false
   - $fillable = ['materia_id', 'profesor_id', 'periodo_id', 'dia', 'hora_inicio', 'hora_fin']
   
   Métodos/Relaciones:
   - materia() → BelongsTo (Horario → Materia)
   - profesor() → BelongsTo (Horario → Profesor)
   - periodo() → BelongsTo (Horario → Periodo)
   - inscripciones() → HasMany (Horario → Inscripcion)
   - alumnos() → BelongsToMany (Horario ↔ Alumno a través de Inscripcion)
   - scopePorPeriodo($query, $periodoId) → Scope para filtrar por periodo
   - scopePorDia($query, $dia) → Scope para filtrar por día

✅ MODELO 9: Inscripcion (app/Models/Inscripcion.php)
   Extends: Model
   Traits: HasFactory
   
   Propiedades:
   - $table = 'inscripciones'
   - public $timestamps = false
   - $fillable = ['alumno_id', 'horario_id', 'fecha_inscripcion']
   - $casts = ['fecha_inscripcion' => 'datetime']
   
   Métodos/Relaciones:
   - alumno() → BelongsTo (Inscripcion → Alumno)
   - horario() → BelongsTo (Inscripcion → Horario)


═════════════════════════════════════════════════════════════════════════════════
PARTE 4: JSON RESOURCES (Formateadores de Respuestas) - 8 RESOURCES
═════════════════════════════════════════════════════════════════════════════════

✅ UsuarioResource (app/Http/Resources/UsuarioResource.php)
   Propiedades devueltas:
   {
     "id": 1,
     "nombre": "Juan Perez",
     "email": "juan@ejemplo.com",
     "estado": true,
     "roles": ["Alumno"]
   }

✅ PeriodoResource (app/Http/Resources/PeriodoResource.php)
   Propiedades devueltas:
   {
     "id": 1,
     "nombre": "Enero-Junio 2025",
     "fecha_inicio": "2025-01-13",
     "fecha_fin": "2025-06-20",
     "activo": true
   }

✅ CarreraResource (app/Http/Resources/CarreraResource.php)
   Propiedades devueltas:
   {
     "id": 1,
     "nombre": "Ingeniería en Sistemas",
     "descripcion": "...",
     "materias": [...]
   }

✅ MateriaResource (app/Http/Resources/MateriaResource.php)
   Propiedades devueltas:
   {
     "id": 1,
     "nombre": "Programación Web",
     "codigo": "ISC-101",
     "creditos": 5,
     "carrera": {...}
   }

✅ HorarioResource (app/Http/Resources/HorarioResource.php)
   Propiedades devueltas:
   {
     "id": 1,
     "materia": {...},
     "profesor": {...},
     "periodo": {...},
     "dia": "Lunes",
     "hora_inicio": "08:00:00",
     "hora_fin": "10:00:00",
     "inscripciones_count": 25
   }

✅ ProfesorResource (app/Http/Resources/ProfesorResource.php)
   Propiedades devueltas:
   {
     "id": 1,
     "nombre": "Dr. Juan Pérez",
     "email": "juan.perez@escuela.edu",
     "titulo": "Doctor",
     "especialidad": "Desarrollo Web"
   }

✅ AlumnoResource (app/Http/Resources/AlumnoResource.php)
   Propiedades devueltas:
   {
     "id": 1,
     "nombre": "Carlos Rodríguez",
     "email": "carlos.rodriguez@alumno.edu",
     "carrera": {...},
     "semestre": 4
   }

✅ InscripcionResource (app/Http/Resources/InscripcionResource.php)
   Propiedades devueltas:
   {
     "id": 1,
     "horario": {...},
     "fecha_inscripcion": "2025-12-16 04:11:18"
   }


═════════════════════════════════════════════════════════════════════════════════
PARTE 5: CONTROLADORES (12 TOTAL) - LÓGICA DE NEGOCIO
═════════════════════════════════════════════════════════════════════════════════

🔐 CONTROLADOR 1: AuthController (app/Http/Controllers/Api/AuthController.php)
   Métodos:
   
   POST /api/register
   └─ Registra nuevo usuario
      Parámetros: nombre, email, password, rol
      Validaciones: email único, password min 6 chars
      Devuelve: Usuario, roles, token
      
   POST /api/login
   └─ Login de usuario
      Parámetros: email, password
      Validaciones: credenciales correctas, usuario activo
      Devuelve: Usuario, roles, token
      Comportamiento: Limpia tokens anteriores
      
   POST /api/logout (protegida)
   └─ Cierra sesión
      Elimina token actual
      
   GET /api/me (protegida)
   └─ Obtiene perfil actual
      Carga relaciones: roles, profesor, alumno


👨‍🎓 CONTROLADOR 2: AlumnoController (app/Http/Controllers/Api/AlumnoController.php)
   Middlewares: auth:sanctum, alumno
   Métodos:
   
   GET /api/alumno/mi-horario
   └─ Ver mi horario del periodo activo
      Busca: Periodo activo, horarios del alumno en ese periodo
      Carga: materia, profesor, periodo
      
   GET /api/alumno/horarios-disponibles
   └─ Ver horarios disponibles para inscribirse
      Busca: Horarios de su carrera, periodo activo
      Excluye: Horarios donde ya está inscrito
      Filtra: Evita duplicados


👨‍🏫 CONTROLADOR 3: ProfesorController (app/Http/Controllers/Api/ProfesorController.php)
   Middlewares: auth:sanctum, profesor
   Métodos:
   
   GET /api/profesor/mis-horarios
   └─ Ver mis horarios del periodo activo
      Carga: materia, periodo
      Incluye: Contar inscripciones (inscripciones_count)
      
   GET /api/profesor/mis-alumnos
   └─ Ver alumnos inscritos en mis horarios
      Carga: horarios, alumnos, usuario de alumno, carrera de alumno


📅 CONTROLADOR 4: HorarioController (app/Http/Controllers/Api/HorarioController.php)
   Middlewares: auth:sanctum
   Métodos:
   
   GET /api/horarios
   └─ Listar horarios con filtros
      Parámetros: periodo_id, dia, materia_id, carrera_id
      Carga: materia, profesor, periodo
      
   GET /api/horarios/{id}
   └─ Obtener horario específico
      Incluye: Contar inscripciones
      
   GET /api/horarios/{id}/alumnos
   └─ Ver alumnos inscritos en horario
      Carga: alumnos con usuario y carrera


📝 CONTROLADOR 5: InscripcionController (app/Http/Controllers/Api/InscripcionController.php)
   Middlewares: auth:sanctum
   Métodos:
   
   POST /api/alumno/inscribirse
   └─ Inscribirse a un horario
      Validaciones:
      • No puede estar ya inscrito
      • No puede haber traslape de horarios
      • Mismo periodo, mismo día, hoarios que se crucen
      Crea: Registro en inscripciones
      
   DELETE /api/alumno/desinscribirse/{inscripcionId}
   └─ Desinscribirse de un horario
      Validación: Pertenece al alumno actual
      Elimina: Registro de inscripcion
      
   GET /api/alumno/mis-inscripciones
   └─ Ver mis inscripciones
      Carga: horario con materia, profesor, periodo
      Orden: Por fecha descendente


🏫 CONTROLADOR 6: CarreraController (app/Http/Controllers/Api/CarreraController.php)
   Middlewares: auth:sanctum
   Métodos:
   
   GET /api/carreras
   └─ Listar todas las carreras
      
   GET /api/carreras/{id}
   └─ Obtener carrera con sus materias
      Carga: materias


📚 CONTROLADOR 7: MateriaController (app/Http/Controllers/Api/MateriaController.php)
   Middlewares: auth:sanctum
   Métodos:
   
   GET /api/materias
   └─ Listar materias
      Parámetro: carrera_id (filtro opcional)
      Carga: carrera
      
   GET /api/materias/{id}
   └─ Obtener materia


🕐 CONTROLADOR 8: PeriodoController (app/Http/Controllers/Api/PeriodoController.php)
   Middlewares: auth:sanctum
   Métodos:
   
   GET /api/periodos
   └─ Listar periodos
      Orden: Por fecha descendente
      
   GET /api/periodos/activo
   └─ Obtener periodo activo
      Valida: Existe periodo activo


⚙️ CONTROLADOR 9: PeriodoAdminController (app/Http/Controllers/Api/Admin/PeriodoAdminController.php)
   Middlewares: auth:sanctum, admin
   Métodos:
   
   GET /api/admin/periodos/lista
   └─ Listar periodos (paginado, 15 por página)
      
   POST /api/admin/periodos
   └─ Crear periodo
      Validaciones: nombre único, fecha_fin > fecha_inicio
      
   PUT /api/admin/periodos/{id}
   └─ Actualizar periodo
      
   DELETE /api/admin/periodos/{id}
   └─ Eliminar periodo
      Validación: No debe tener horarios
      
   PUT /api/admin/periodos/{id}/activar
   └─ Activar periodo
      Desactiva otros periodos automáticamente


🏢 CONTROLADOR 10: CarreraAdminController (app/Http/Controllers/Api/Admin/CarreraAdminController.php)
   Middlewares: auth:sanctum, admin
   Métodos: (CRUD completo)
   
   GET /api/admin/carreras/lista
   POST /api/admin/carreras
   PUT /api/admin/carreras/{id}
   DELETE /api/admin/carreras/{id}
      Validación: No puede haber materias o alumnos


📖 CONTROLADOR 11: MateriaAdminController (app/Http/Controllers/Api/Admin/MateriaAdminController.php)
   Middlewares: auth:sanctum, admin
   Métodos: (CRUD completo)
   
   GET /api/admin/materias/lista
   POST /api/admin/materias
   PUT /api/admin/materias/{id}
   DELETE /api/admin/materias/{id}
      Validación: No puede haber horarios


📅 CONTROLADOR 12: HorarioAdminController (app/Http/Controllers/Api/Admin/HorarioAdminController.php)
   Middlewares: auth:sanctum, admin
   Métodos:
   
   POST /api/admin/horarios
   └─ Crear horario
      Validaciones:
      • Materia, profesor, periodo existen
      • Día válido (Lunes-Domingo)
      • Horas válidas (HH:MM:SS)
      
   PUT /api/admin/horarios/{id}
   └─ Actualizar horario
      
   DELETE /api/admin/horarios/{id}
   └─ Eliminar horario
      Validación: No puede tener inscripciones


═════════════════════════════════════════════════════════════════════════════════
PARTE 6: MIDDLEWARES (3 TOTAL) - PROTECCIÓN Y VALIDACIÓN
═════════════════════════════════════════════════════════════════════════════════

✅ MIDDLEWARE 1: EsAlumno (app/Http/Middleware/EsAlumno.php)
   Función: Verifica que el usuario sea alumno
   Uso: Route middleware alumno
   Error: 403 "No tienes permiso... Se requiere ser alumno"
   Implementación: Verifica $usuario->isAlumno()

✅ MIDDLEWARE 2: EsProfesor (app/Http/Middleware/EsProfesor.php)
   Función: Verifica que el usuario sea profesor
   Uso: Route middleware profesor
   Error: 403 "No tienes permiso... Se requiere ser profesor"
   Implementación: Verifica $usuario->isProfesor()

✅ MIDDLEWARE 3: EsAdmin (app/Http/Middleware/EsAdmin.php)
   Función: Verifica que el usuario sea administrador
   Uso: Route middleware admin
   Error: 403 "No tienes permiso... Se requiere ser administrador"
   Implementación: Verifica $usuario->isAdmin()

Además, se usa:
   - auth:sanctum → Autenticación con tokens Sanctum


═════════════════════════════════════════════════════════════════════════════════
PARTE 7: RUTAS API COMPLETAS (35+ ENDPOINTS)
═════════════════════════════════════════════════════════════════════════════════

📍 BASE URL: http://127.0.0.1:8000/api

🔓 RUTAS PÚBLICAS (No requieren autenticación)
─────────────────────────────────────────────────────────────────────────────

POST   /register                    AuthController@register
       Parámetros: nombre, email, password, rol
       Respuesta: usuario, roles, token

POST   /login                       AuthController@login
       Parámetros: email, password
       Respuesta: usuario, roles, token


🔐 RUTAS PROTEGIDAS (Requieren auth:sanctum)
─────────────────────────────────────────────────────────────────────────────

1️⃣ AUTENTICACIÓN
   POST   /logout                  AuthController@logout
   GET    /me                      AuthController@me

2️⃣ CATÁLOGOS (Acceso general)
   GET    /carreras                CarreraController@index
   GET    /carreras/{id}           CarreraController@show
   GET    /materias                MateriaController@index
          Parámetro: ?carrera_id=1
   GET    /materias/{id}           MateriaController@show
   GET    /periodos                PeriodoController@index
   GET    /periodos/activo         PeriodoController@activo

3️⃣ HORARIOS (Acceso general)
   GET    /horarios                HorarioController@index
          Parámetros: ?periodo_id=1, ?dia=Lunes, ?carrera_id=1
   GET    /horarios/{id}           HorarioController@show
   GET    /horarios/{id}/alumnos   HorarioController@alumnos

4️⃣ ALUMNO (Protegido: middleware alumno)
   GET    /alumno/mi-horario                    AlumnoController@miHorario
   GET    /alumno/horarios-disponibles          AlumnoController@horariosDisponibles
   POST   /alumno/inscribirse                   InscripcionController@inscribirse
          Body: { "horario_id": 1 }
   DELETE /alumno/desinscribirse/{inscripcionId} InscripcionController@desinscribirse
   GET    /alumno/mis-inscripciones             InscripcionController@misInscripciones

5️⃣ PROFESOR (Protegido: middleware profesor)
   GET    /profesor/mis-horarios   ProfesorController@misHorarios
   GET    /profesor/mis-alumnos    ProfesorController@misAlumnos

6️⃣ ADMIN (Protegido: middleware admin)

   📅 PERIODOS
   GET    /admin/periodos/lista                 PeriodoAdminController@index
   POST   /admin/periodos                       PeriodoAdminController@store
          Body: { "nombre": "...", "fecha_inicio": "...", "fecha_fin": "...", "activo": false }
   PUT    /admin/periodos/{id}                  PeriodoAdminController@update
   DELETE /admin/periodos/{id}                  PeriodoAdminController@destroy
   PUT    /admin/periodos/{id}/activar          PeriodoAdminController@activar

   🏢 CARRERAS
   GET    /admin/carreras/lista                 CarreraAdminController@index
   POST   /admin/carreras                       CarreraAdminController@store
          Body: { "nombre": "...", "descripcion": "..." }
   PUT    /admin/carreras/{id}                  CarreraAdminController@update
   DELETE /admin/carreras/{id}                  CarreraAdminController@destroy

   📚 MATERIAS
   GET    /admin/materias/lista                 MateriaAdminController@index
   POST   /admin/materias                       MateriaAdminController@store
          Body: { "nombre": "...", "codigo": "...", "creditos": 5, "carrera_id": 1 }
   PUT    /admin/materias/{id}                  MateriaAdminController@update
   DELETE /admin/materias/{id}                  MateriaAdminController@destroy

   📅 HORARIOS
   POST   /admin/horarios                       HorarioAdminController@store
          Body: { "materia_id": 1, "profesor_id": 1, "periodo_id": 1, "dia": "Lunes", 
                  "hora_inicio": "08:00:00", "hora_fin": "10:00:00" }
   PUT    /admin/horarios/{id}                  HorarioAdminController@update
   DELETE /admin/horarios/{id}                  HorarioAdminController@destroy


═════════════════════════════════════════════════════════════════════════════════
PARTE 8: ESTRUCTURA DE RESPUESTAS JSON
═════════════════════════════════════════════════════════════════════════════════

🟢 RESPUESTA EXITOSA
─────────────────────────────────────────────────────────────────────────────
{
  "success": true,
  "message": "Operación exitosa",
  "data": {
    // Objeto o array de datos
  }
}

Ejemplo - Login:
{
  "success": true,
  "message": "Login exitoso",
  "data": {
    "usuario": {
      "id": 1,
      "nombre": "Carlos Rodriguez",
      "email": "carlos.rodriguez@alumno.edu",
      "estado": true,
      "roles": ["Alumno"]
    },
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
  }
}


🔴 RESPUESTA CON ERROR
─────────────────────────────────────────────────────────────────────────────
{
  "success": false,
  "message": "Descripción del error",
  "errors": {
    "campo": ["Error específico del campo"]
  }
}

Ejemplo - Validación fallida:
{
  "success": false,
  "message": "Error de validación",
  "errors": {
    "email": ["El campo email debe ser un correo válido"],
    "password": ["El campo password debe tener al menos 6 caracteres"]
  }
}


🟡 RESPUESTA PAGINADA (Admin endpoints)
─────────────────────────────────────────────────────────────────────────────
{
  "success": true,
  "data": [
    { /* item 1 */ },
    { /* item 2 */ }
  ],
  "pagination": {
    "total": 50,
    "per_page": 15,
    "current_page": 1,
    "last_page": 4
  }
}


═════════════════════════════════════════════════════════════════════════════════
PARTE 9: VALIDACIONES Y REGLAS DE NEGOCIO IMPLEMENTADAS
═════════════════════════════════════════════════════════════════════════════════

✅ VALIDACIÓN 1: Traslape de Horarios
   Ubicación: InscripcionController@inscribirse
   Regla: Un alumno NO puede estar inscrito en dos horarios que se crucen
   Condiciones:
   • Mismo periodo académico
   • Mismo día de la semana
   • Horarios que se sobreponen (hora_inicio ≤ hora_inicio_nuevo < hora_fin)
   Acción: Retorna 400 con mensaje descriptivo

✅ VALIDACIÓN 2: Inscripción Duplicada
   Ubicación: InscripcionController@inscribirse
   Regla: Un alumno NO puede inscribirse dos veces al mismo horario
   Acción: Retorna 400 con mensaje descriptivo

✅ VALIDACIÓN 3: Validación de Roles
   Ubicación: Middlewares (EsAlumno, EsProfesor, EsAdmin)
   Regla: Solo usuarios con el rol específico pueden acceder
   Acción: Retorna 403 Forbidden

✅ VALIDACIÓN 4: Eliminación de Periodo
   Ubicación: PeriodoAdminController@destroy
   Regla: NO puede eliminar un periodo que tiene horarios
   Acción: Retorna 400 con mensaje descriptivo

✅ VALIDACIÓN 5: Eliminación de Carrera
   Ubicación: CarreraAdminController@destroy
   Regla: NO puede eliminar si tiene materias o alumnos
   Acción: Retorna 400 con mensaje descriptivo

✅ VALIDACIÓN 6: Eliminación de Materia
   Ubicación: MateriaAdminController@destroy
   Regla: NO puede eliminar si tiene horarios
   Acción: Retorna 400 con mensaje descriptivo

✅ VALIDACIÓN 7: Eliminación de Horario
   Ubicación: HorarioAdminController@destroy
   Regla: NO puede eliminar si tiene inscripciones
   Acción: Retorna 400 con mensaje descriptivo

✅ VALIDACIÓN 8: Usuario Inactivo
   Ubicación: AuthController@login
   Regla: No permite login si el usuario está inactivo (estado = false)
   Acción: Retorna 403 con mensaje descriptivo

✅ VALIDACIÓN 9: Email Único
   Ubicación: Migraciones, Validadores
   Regla: No pueden existir dos usuarios con el mismo email
   Acción: Violación de constraint única en BD

✅ VALIDACIÓN 10: Código de Materia Único
   Ubicación: Migraciones, Validadores
   Regla: Cada materia tiene un código único (ISC-101, etc.)
   Acción: Violación de constraint única en BD


═════════════════════════════════════════════════════════════════════════════════
PARTE 10: ARCHIVOS DE CONFIGURACIÓN
═════════════════════════════════════════════════════════════════════════════════

📄 .env
   BASE DE DATOS:
   - DB_CONNECTION=pgsql
   - DB_HOST=127.0.0.1
   - DB_PORT=5432
   - DB_DATABASE=laravel-api
   - DB_USERNAME=postgres
   - DB_PASSWORD=2005
   
   OTROS:
   - APP_DEBUG=true
   - APP_ENV=local
   - CACHE_STORE=database
   - SESSION_DRIVER=database

📄 config/sanctum.php
   - Configuración de tokens API
   - Manejo de expiración

📄 config/database.php
   - Conexión a PostgreSQL
   - Configuración de conexiones

📄 bootstrap/app.php
   - Registro de middlewares de roles
   - Configuración de rutas


═════════════════════════════════════════════════════════════════════════════════
PARTE 11: SEEDERS - DATOS INICIALES
═════════════════════════════════════════════════════════════════════════════════

📄 database/seeders/InicialSeeder.php

   🔑 DATOS CARGADOS:
   
   ROLES (3):
   ├─ Administrador - Administrador del sistema
   ├─ Profesor - Profesor de la institución
   └─ Alumno - Estudiante de la institución
   
   CARRERAS (3):
   ├─ Ingeniería en Sistemas Computacionales
   ├─ Ingeniería Industrial
   └─ Arquitectura
   
   MATERIAS (4) para Ingeniería en Sistemas:
   ├─ ISC-101: Programación Web (5 créditos)
   ├─ ISC-102: Base de Datos (5 créditos)
   ├─ ISC-103: Desarrollo Móvil (4 créditos)
   └─ ISC-104: Redes de Computadoras (4 créditos)
   
   PERIODO (1):
   └─ Enero-Junio 2025 (activo)
   
   PROFESORES (2):
   ├─ Dr. Juan Pérez (juan.perez@escuela.edu)
   │  └─ Especialidad: Desarrollo Web
   └─ Mtra. María García (maria.garcia@escuela.edu)
      └─ Especialidad: Base de Datos
   
   ALUMNOS (2):
   ├─ Carlos Rodríguez (carlos.rodriguez@alumno.edu)
   │  └─ Carrera: Ingeniería en Sistemas - Semestre 4
   └─ Ana López (ana.lopez@alumno.edu)
      └─ Carrera: Ingeniería en Sistemas - Semestre 4
   
   HORARIOS (5):
   ├─ Lunes 08:00-10:00 - Programación Web - Dr. Juan Pérez
   ├─ Miércoles 08:00-10:00 - Programación Web - Dr. Juan Pérez
   ├─ Martes 10:00-12:00 - Base de Datos - Mtra. María García
   ├─ Jueves 10:00-12:00 - Base de Datos - Mtra. María García
   └─ Viernes 14:00-16:00 - Desarrollo Móvil - Dr. Juan Pérez


═════════════════════════════════════════════════════════════════════════════════
PARTE 12: DOCUMENTACIÓN GENERADA
═════════════════════════════════════════════════════════════════════════════════

📖 API_DOCS.md
   - Documentación completa de todos los endpoints
   - Ejemplos de uso con curl
   - Estructura de respuestas
   - Datos de prueba

📖 README_BACKEND.md
   - Resumen general del proyecto
   - Estadísticas
   - Características principales
   - Cómo iniciar
   - Próximos pasos


═════════════════════════════════════════════════════════════════════════════════
PARTE 13: HERRAMIENTAS Y DEPENDENCIAS PRINCIPALES
═════════════════════════════════════════════════════════════════════════════════

Framework:    Laravel 12.42.0
Autenticación: Laravel Sanctum ^4.2
Base de Datos: PostgreSQL 12+
ORM:           Eloquent
Servidor:      PHP 8.2+

Comandos útiles:
- php artisan serve                          → Iniciar servidor
- php artisan migrate                        → Ejecutar migraciones
- php artisan db:seed --class=InicialSeeder → Cargar datos iniciales
- php artisan route:list --path=api          → Listar rutas
- php artisan tinker                         → Consola interactiva


═════════════════════════════════════════════════════════════════════════════════
PARTE 14: FLUJO DE DATOS - EJEMPLO PRÁCTICO
═════════════════════════════════════════════════════════════════════════════════

CASO: Un alumno desea inscribirse a una materia

1. 📱 Frontend (React Native)
   ├─ POST /api/login
   │  └─ Obtiene token de autorización
   ├─ GET /api/alumno/horarios-disponibles
   │  └─ Obtiene lista de horarios disponibles
   └─ POST /api/alumno/inscribirse
      └─ Envía { "horario_id": 1 }

2. 🔐 Backend (Laravel)
   ├─ Valida token (auth:sanctum)
   ├─ Valida que sea alumno (middleware alumno)
   ├─ Busca al alumno en BD
   ├─ Busca el horario en BD
   ├─ Valida:
   │  ├─ No esté ya inscrito
   │  └─ No haya traslape de horarios
   ├─ Crea registro en inscripciones
   ├─ Carga relaciones (horario, materia, profesor)
   └─ Retorna InscripcionResource

3. 📊 Base de Datos
   ├─ Verifica constraint UNIQUE (alumno_id, horario_id)
   ├─ Inserta registro en tabla inscripciones
   └─ Retorna registro creado

4. 📱 Frontend
   ├─ Recibe respuesta exitosa
   ├─ Actualiza UI (muestra materia inscrita)
   └─ Muestra mensaje de confirmación


═════════════════════════════════════════════════════════════════════════════════
PARTE 15: ESTATUS Y LISTA DE VERIFICACIÓN
═════════════════════════════════════════════════════════════════════════════════

✅ BASE DE DATOS
   ✓ 11 tablas diseñadas
   ✓ Relaciones correctas
   ✓ Constraints e índices
   ✓ Migraciones ejecutadas
   ✓ Datos de prueba cargados

✅ MODELOS & ORM
   ✓ 9 modelos Eloquent
   ✓ Relaciones definidas
   ✓ Métodos helper
   ✓ Casts configurados
   ✓ Scopes implementados

✅ CONTROLADORES
   ✓ 12 controladores
   ✓ Lógica de negocio completa
   ✓ Validaciones implementadas
   ✓ Manejo de errores

✅ RUTAS
   ✓ 35+ endpoints
   ✓ Middleware auth:sanctum
   ✓ Middleware de roles
   ✓ Respuestas JSON consistentes

✅ SEGURIDAD
   ✓ Autenticación Sanctum
   ✓ Validación de roles
   ✓ Hash de contraseñas
   ✓ Validación de entrada

✅ DOCUMENTACIÓN
   ✓ API_DOCS.md
   ✓ README_BACKEND.md
   ✓ Comentarios en código

✅ TESTING
   ✓ Seeders idempotentes
   ✓ Datos de prueba listos
   ✓ Endpoints comprobados


═════════════════════════════════════════════════════════════════════════════════
CONCLUSIÓN
═════════════════════════════════════════════════════════════════════════════════

✅ EL BACKEND ESTÁ 100% COMPLETO Y FUNCIONAL

Tienes:
• Una base de datos bien diseñada con 11 tablas
• 9 modelos Eloquent con todas las relaciones
• 12 controladores con lógica de negocio completa
• 35+ endpoints API funcionales
• Autenticación segura con Sanctum
• Validaciones completas
• JSON Resources optimizados
• Middlewares de roles
• Documentación completa
• Datos de prueba listos

PRÓXIMO PASO: Construir el frontend en React Native

Base URL para conectar: http://127.0.0.1:8000/api
Token Header: Authorization: Bearer {token}
Content-Type: application/json

════════════════════════════════════════════════════════════════════════════════
