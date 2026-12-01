# Sistema de Control de Asistencia — IESTP

## Documentación Técnica y de Proyecto

**Versión:** 1.1  
**Estado:** Versión corregida y verificada  
**Fecha de emisión:** 26 de noviembre de 2026  
**Plataforma:** Laravel 13.x · PHP 8.3 · MySQL/SQLite · Blade + Tailwind CSS 4  
**Código fuente:** `control-asistencia/`

> **Actualización 1.1 — 26/11/2026:** Se corrigieron los 15 hallazgos de auditoría (H-01 a H-15), se unificó el dominio de cursos, se incorporó login de administrador con control de roles y límite de intentos, y se añadieron 28 pruebas automatizadas. El detalle completo está en el **capítulo 52**.

> **Nota importante para quien edita este documento:** Los campos marcados con `[COMPLETAR: ...]` son datos institucionales o personales que deben ser rellenados por el autor (nombre del instituto, nombres del estudiante, número de expediente, fechas exactas, presupuesto, etc.). Todo el contenido técnico —arquitectura, rutas, modelos, migraciones, controladores, vistas, seguridad y hallazgos— fue extraído del código real del proyecto y actualizado tras la corrección.

---

## Control de versiones

| Versión | Fecha | Autor | Descripción de los cambios |
|---|---|---|---|
| 0.1 | [COMPLETAR: fecha] | [COMPLETAR: nombre] | Primer bosquejo de la idea y planteamiento del problema |
| 0.5 | [COMPLETAR: fecha] | [COMPLETAR: nombre] | Levantamiento de requisitos y diseño de base de datos |
| 0.9 | 08/11/2026 | Equipo de desarrollo | Implementación de los módulos Asistencias, Estudiantes y Cursos |
| 1.0 | 19/11/2026 | [COMPLETAR: nombre] | Documentación técnica completa y auditoría de hallazgos |
| 1.1 | 26/11/2026 | Equipo de desarrollo | Corrección integral de H-01 a H-15, login de administrador, pruebas y build local |

## Aprobaciones

| Rol | Nombre | Fecha | Firma |
|---|---|---|---|
| Asesor / Docente | [COMPLETAR] | [COMPLETAR] | _______________ |
| Responsable del proyecto | [COMPLETAR] | [COMPLETAR] | _______________ |
| Jefe de área / TI | [COMPLETAR] | [COMPLETAR] | _______________ |

---

## Tabla de contenido

**PARTE I — MARCO GENERAL**
1. Resumen ejecutivo
2. Contexto, problema y justificación
3. Objetivos de la investigación y del sistema
4. Alcance y limitaciones
5. Marco teórico
6. Marco metodológico
7. Marco normativo
8. Glosario de términos

**PARTE II — ANÁLISIS DEL SISTEMA**
9. Análisis de la situación actual y propuesta
10. Árbol de problemas y análisis FODA
11. Requisitos funcionales
12. Requisitos no funcionales
13. Reglas de negocio
14. Casos de uso
15. Historias de usuario
16. Modelo de datos y diccionario de datos

**PARTE III — DISEÑO**
17. Arquitectura general del sistema
18. Diseño de la base de datos
19. Diseño de interfaces y navegación
20. Diseño de seguridad
21. Diseño de reportes y consultas

**PARTE IV — IMPLEMENTACIÓN**
22. Entorno de desarrollo y requisitos técnicos
23. Estructura de directorios del proyecto
24. Configuración del entorno (.env)
25. Diseño e implementación de rutas
26. Implementación de controladores
27. Implementación de modelos y relaciones
28. Implementación de vistas Blade
29. Migraciones y sembrado de datos
30. Decisiones de arquitectura (ADR)
31. Convenciones y estándares de código

**PARTE V — PRUEBAS Y CALIDAD**
32. Estrategia de pruebas
33. Plan de casos de prueba
34. Pruebas automatizadas
35. Control de calidad y análisis estático

**PARTE VI — DESPLIEGUE Y OPERACIÓN**
36. Plan de despliegue
37. Instalación y puesta en producción
38. Respaldo y recuperación
39. Monitoreo, logs y mantenimiento

**PARTE VII — GESTIÓN DEL PROYECTO**
40. Plan de trabajo y cronograma
41. Estructura de desglose de trabajo (WBS)
42. Recursos y estimación de costos
43. Matriz de responsabilidades (RACI)
44. Gestión de riesgos
45. Indicadores de gestión (KPI)

**PARTE VIII — CIERRE Y ANEXOS**
46. Hallazgos de auditoría y deuda técnica
47. Resultados y logros
48. Conclusiones
49. Recomendaciones
50. Referencias bibliográficas
51. Anexos
52. Correcciones aplicadas y estado final

## Lista de figuras

| Figura | Descripción |
|---|---|
| Figura 1 | Diagrama de caso de uso general |
| Figura 2 | Diagrama entidad-relación del sistema |
| Figura 3 | Arquitectura por capas de Laravel |
| Figura 4 | Flujo de petición HTTP en la aplicación |
| Figura 5 | Diagrama de componentes del sistema |
| Figura 6 | Estructura de navegación de la interfaz |
| Figura 7 | Flujo de registro de una asistencia |
| Figura 8 | Cronograma de trabajo (Gantt) |

## Lista de tablas

| Tabla | Descripción |
|---|---|
| Tabla 1 | Requisitos funcionales |
| Tabla 2 | Requisitos no funcionales |
| Tabla 3 | Reglas de negocio |
| Tabla 4 | Diccionario de datos — `users` |
| Tabla 5 | Diccionario de datos — `cursos` |
| Tabla 6 | Diccionario de datos — `attendances` |
| Tabla 7 | Inventario de rutas |
| Tabla 8 | Matriz de casos de prueba |
| Tabla 9 | Matriz de riesgos |
| Tabla 10 | Hallazgos de auditoría |

---
---

# PARTE I — MARCO GENERAL

## 1. Resumen ejecutivo

El presente documento describe el análisis, diseño, implementación, validación y plan de operación del **Sistema de Control de Asistencia**, una aplicación web desarrollada en Laravel 13 para el seguimiento diario de la asistencia de estudiantes de un instituto de educación superior tecnológica (IESTP).

El sistema resuelve la necesidad institucional de reemplazar el registro manual de asistencias —sujeto a extravíos, duplicidad y difícil consulta— por un mecanismo digital centralizado que permita:

- Registrar la asistencia de un estudiante a un curso en una fecha determinada.
- Clasificar cada registro en uno de cuatro estados: **Presente**, **Tardanza**, **Falta** o **Justificado**.
- Consultar el historial con filtros combinables por **fecha**, **curso** y **nombre del estudiante**.
- Administrar el catálogo de **cursos** (unidades didácticas) y de **estudiantes** mediante operaciones CRUD.

La solución está construida siguiendo el patrón **Modelo–Vista–Controlador (MVC)** que impone Laravel, con una capa de persistencia basada en **Eloquent ORM**, una interfaz renderizada con **Blade** y estilos **Tailwind CSS 4**. El código implementado comprende tres controladores, tres modelos de negocio, cuatro migraciones propias y nueve plantillas de vista.

Este documento no es únicamente una memoria descriptiva: incluye un **inventario técnico completo del código existente**, un **plan de pruebas ejecutable**, un **plan de despliegue** y una **auditoría de deuda técnica** que identifica diez desviaciones entre el diseño declarado y la implementación real, con su recomendación de corrección. Esto lo hace apto tanto como entregable académico como documento de referencia para el equipo de mantenimiento.

**Palabras clave:** Laravel, asistencia académica, Eloquent, Blade, MVC, control de asistencia, IESTP, migraciones, Tailwind CSS.

---

## 2. Contexto, problema y justificación

### 2.1 Contexto

En las instituciones de educación superior tecnológica, el control de asistencia constituye una actividad administrativa de alta frecuencia. Cada docente debe registrar diariamente la condición de cada estudiante por unidad didáctica, y el área académica debe poder consultar ese historial para aplicar las normas de permanencia, sustentación y calificación.

En el escenario previo a este proyecto `[COMPLETAR: describir cómo se registraba la asistencia antes —cuadernos, planillas de Excel, formularios de papel—]`, el proceso presentaba las siguientes características:

- Los registros se asentaban en soportes físicos o archivos dispersos.
- No existía una única fuente de verdad para consultar el historial de un estudiante.
- La búsqueda por fecha o por curso requería revisión manual.
- No había trazabilidad sobre quién modificó un registro ni cuándo.

### 2.2 Árbol de problemas

```mermaid
graph TD
    A[Registro manual de asistencia] --> B[Pérdida y duplicidad de datos]
    A --> C[Consulta lenta del historial]
    A --> D[Escasa trazabilidad]
    B --> E[Reportes académicos poco confiables]
    C --> F[Retraso en la toma de decisiones]
    D --> G[Incipiente control sobre modificaciones]
    E --> H[Impacto negativo en la gestión académica]
    F --> H
    G --> H
```

### 2.3 Formulación del problema

> **¿Cómo diseñar e implementar un sistema web que permita registrar, consultar y mantener la asistencia de los estudiantes de manera centralizada, rápida y confiable, reduciendo los errores inherentes al registro manual?**

### 2.4 Justificación

La implementación del sistema se justifica en cuatro dimensiones:

1. **Tecnológica.** Laravel ofrece un conjunto de herramientas maduras (migraciones, Eloquent, validación, protección CSRF) que reducen el tiempo de desarrollo y aumentan la robustez frente a una solución artesanal.
2. **Operativa.** La centralización de los datos permite consultar el historial en segundos mediante filtros combinables.
3. **Académica.** El sistema da soporte a la regla de negocio institucional de control de asistencia, hoy implementada en la base de datos mediante un campo `enum`.
4. **Formativa.** Para el equipo de desarrollo, el proyecto constituye un caso de aplicación real de arquitectura MVC, ORM, validación de formularios y diseño responsivo.

### 2.5 Situación propuesta (TO-BE)

| Aspecto | Situación actual (AS-IS) | Situación propuesta (TO-BE) |
|---|---|---|
| Soporte del registro | Físico / hojas de cálculo | Base de datos relacional |
| Consulta por fecha | Manual | Filtro `fecha` en la vista |
| Consulta por curso | Manual | Filtro `course_id` |
| Consulta por estudiante | Manual | Filtro `search` sobre `users.name` |
| Cambio de estado | Tachado / corrección manual | Edición controlada con validación |
| Eliminación de registros | No trazable | Confirmación vía JavaScript + CSRF |
| Interfaz | No aplica | Blade + Tailwind, diseño responsivo |

---

## 3. Objetivos de la investigación y del sistema

### 3.1 Objetivo general

Diseñar e implementar un sistema web de control de asistencia académica sobre el framework Laravel, que permita el registro, la consulta filtrada y la mantención de los registros de asistencia de estudiantes y cursos, con una interfaz responsiva y una arquitectura sostenible.

### 3.2 Objetivos específicos

| # | Objetivo | Código asociado |
|---|---|---|
| OE-1 | Analizar el proceso actual de registro de asistencia y determinar sus deficiencias | — |
| OE-2 | Modelar las entidades Estudiante, Curso y Asistencia y sus relaciones | `app/Models/`, `database/migrations/` |
| OE-3 | Implementar el CRUD de cursos con paginación y validación | `CourseController`, `resources/views/cursos/` |
| OE-4 | Implementar el CRUD de estudiantes apoyándose en el modelo `User` | `StudentController`, `resources/views/estudiantes/` |
| OE-5 | Implementar el registro y edición de asistencias con validación de estados | `AttendanceController` |
| OE-6 | Implementar filtros combinables por fecha, curso y estudiante | `AttendanceController@index` |
| OE-7 | Diseñar una interfaz uniforme y responsiva para los tres módulos | Vistas Blade + Tailwind compilado con Vite (v1.1) |
| OE-8 | Elaborar un plan de pruebas funcionales y un plan de despliegue | Capítulo 32 en adelante |
| OE-9 | Identificar y documentar la deuda técnica del implementado | Capítulo 46 |

### 3.3 Objetivos de aprendizaje (si es entregable académico)

- Aplicar el patrón MVC en un proyecto real.
- Utilizar migraciones para versionar el esquema de base de datos.
- Emplear Eloquent ORM para relaciones `belongsTo` y consultas con `whereHas`.
- Aplicar validación del lado del servidor con reglas `required`, `date`, `in` y `unique`.
- Emplear directivas Blade (`@forelse`, `@csrf`, `@method`, `@error`).

---

## 4. Alcance y limitaciones

### 4.1 Alcance incluido

- Gestión de cursos (crear, listar, editar, eliminar; listado paginado en 10 registros).
- Gestión de estudiantes (crear, listar, editar, eliminar).
- Gestión de asistencias (crear, listar con filtros, editar, eliminar).
- Cuatro estados de asistencia controlados por validación y por `enum` en base de datos.
- Interfaz web responsiva con navegación común entre módulos.
- Sembrado de datos de prueba.

### 4.2 Fuera del alcance

| Funcionalidad no incluida | Observación |
|---|---|
| Autenticación y autorización | Las rutas están abiertas; se recomienda incorporar middleware `auth` (ver hallazgo H-06) |
| Roles y permisos (docente / coordinador / estudiante) | No implementado |
| Importación/exportación de reportes a Excel o PDF | No implementado |
| Notificaciones por correo o SMS | No implementado |
| Registro de auditoría (quién modificó qué) | No implementado |
| API REST / consuming móvil | No implementado |
| Control de horarios, retardos por minutos o justificaciones adjuntas | No implementado |
| Multitenancy o soporte multi-sede | No implementado |

### 4.3 Limitaciones conocidas

1. El modelo `Course` apunta a la tabla `cursos`, mientras la migración de asistencias define la llave foránea hacia `courses` (ver hallazgo H-01).
2. El listado de asistencias usa `paginate(15)` con conservación de filtros; antes usaba `get()` sin paginación (H-09 corregido).
3. La interfaz compila Tailwind localmente con Vite; antes cargaba el CDN (H-10 corregido).

---

## 5. Marco teórico

### 5.1 Framework Laravel

Laravel es un framework de código abierto para PHP basado en el patrón MVC. Proporciona un contenedor de inyección de dependencias, un sistema de rutas expresivo, el ORM Eloquent, un motor de plantillas Blade y utilidades para migraciones, colas, caché y autenticación. En este proyecto se utiliza la versión 13.x, declarada en `composer.json` como `"laravel/framework": "^13.17"`.

### 5.2 Patrón Modelo–Vista–Controlador

| Capa | Responsabilidad | Implementación en el proyecto |
|---|---|---|
| Modelo | Representa la estructura de datos y las reglas de negocio | `App\Models\Attendance`, `Course`, `User` |
| Vista | Presenta la información al usuario | `resources/views/**/*.blade.php` |
| Controlador | Recibe la petición, coordina modelo y vista | `App\Http\Controllers\*Controller` |

### 5.3 Eloquent ORM

Eloquent mapea cada tabla a un modelo. Las relaciones implementadas son:

- `Attendance::user()` → `belongsTo(User::class)`
- `Attendance::course()` → `belongsTo(Course::class)`

Además se emplea `whereHas()` para filtrar asistencias por el nombre del usuario relacionado.

### 5.4 Blade

Blade es el motor de plantillas de Laravel. En el proyecto se usan las directivas: `@foreach`, `@forelse`/`@empty`, `@csrf`, `@method`, `@error`, `{{ }}` (escape automático) y la función `route()`.

### 5.5 Tailwind CSS

Tailwind es un framework de utilidades CSS. El proyecto declara Tailwind 4 y Vite en `package.json`; desde la v1.1 las vistas cargan el CSS generado por `@vite`, sin script CDN.

### 5.6 Migraciones

Las migraciones son clases PHP que versionan el esquema de la base de datos. El proyecto contiene tres migraciones de negocio (`courses`, `attendances`, `cursos`) además de las tres propias del framework (`users`, `cache`, `jobs`).

---

## 6. Marco metodológico

Se propone una metodología ágil ligera adaptada, con iteraciones de una semana y los siguientes eventos:

| Evento | Frecuencia | Producto |
|---|---|---|
| Planificación de sprint | Semanal | Backlog priorizado |
| Daily sync | Diario (15 min) | Obstáculos registrados |
| Revisión de avance | Semanal | Demo funcional |
| Retrospectiva | Semanal | Lista de mejoras |

**Ciclo de vida adoptado:**

1. Levantamiento de requisitos (capítulos 11–13).
2. Modelado (capítulos 14–16).
3. Diseño de arquitectura e interfaces (capítulos 17–21).
4. Implementación por módulos (capítulos 22–31).
5. Pruebas funcionales y automatizadas (capítulos 32–35).
6. Despliegue y operación (capítulos 36–39).

**Herramientas sugeridas:** Git + GitHub/GitLab, Trello o Jira, Draw.io o Mermaid Live para diagramas, PHPUnit y Laravel Pint.

---

## 7. Marco normativo

> Los siguientes dispositivos se citan como referencia para un contexto peruano (IESTP). Deben ser validados por el asesor según la jurisdicción real `[COMPLETAR]`.

| Norma | Relevancia para el proyecto |
|---|---|
| Constitución Política del Perú, art. 14 | Derecho a la educación y deber de promoverla |
| Ley General de Educación, Ley N.º 28044 | Principios de calidad y equidad en la educación |
| Ley N.º 30512 | Ley de Institutos y Escuelas de Educación Superior Tecnológica |
| Ley N.º 27444 | Procedimiento Administrativo General — trazabilidad de actos |
| Ley N.º 29733 | Protección de Datos Personales — resguardo de datos de estudiantes |
| DS N.º 016-2016-JUS | Reglamento de la Ley de Protección de Datos Personales |
| Norma ISO/IEC 27001 | Referencia para gestión de seguridad de la información (recomendado) |

**Implicancias en el sistema:**

- Los datos personales (nombre, correo) se almacenan con acceso controlado: desde la v1.1 todas las rutas exigen sesión de administrador (H-06 corregido).
- Las contraseñas de los estudiantes son temporales y aleatorias; antes existía el valor fijo `password123` (H-07 corregido).
- Se recomienda implementar política de retención y eliminación de registros.

---

## 8. Glosario de términos

| Término | Definición |
|---|---|
| **Asistencia** | Registro que documenta la participación de un estudiante en una sesión de un curso en una fecha dada. |
| **Tardanza** | Estado que indica que el estudiante asistió después de la hora de inicio. |
| **Justificado** | Estado que indica inasistencia con sustento válido. |
| **Unidad didáctica** | Denominación institucional de un curso o materia; en la BD se almacena en `cursos.nombre`. |
| **Ciclo** | Periodo académico al que pertenece un curso (I a VI semestre). |
| **CRUD** | Acrónimo de Create, Read, Update, Delete — operaciones básicas de persistencia. |
| **Eloquent** | ORM incluido en Laravel para interactuar con la base de datos mediante objetos. |
| **Blade** | Motor de plantillas de Laravel. |
| **Migración** | Archivo PHP que crea o modifica tablas de forma versionada. |
| **Seeder** | Clase que puebla la base de datos con datos de prueba. |
| **Middleware** | Capa intermedia que filtra o modifica una petición HTTP antes del controlador. |
| **CSRF** | Cross-Site Request Forgery; Laravel lo previene con el token `@csrf`. |
| **Deuda técnica** | Desviaciones del diseño ideal que requieren corrección futura. |

---
---

# PARTE II — ANÁLISIS DEL SISTEMA

## 9. Análisis de la situación actual y propuesta

### 9.1 Proceso actual (AS-IS)

```mermaid
flowchart LR
    D[Docente] -->|Anota en planilla| P[Soporte físico / Excel]
    P -->|Entrega al área académica| A[Área académica]
    A -->|Revisa manualmente| R[Reporte de asistencia]
    R -->|Decisión| C[Coordinación académica]
```

**Problemas detectados:** reproceso, pérdida de información, ausencia de consultas rápidas, sin control de cambios.

### 9.2 Proceso propuesto (TO-BE)

```mermaid
flowchart LR
    U[Usuario / Docente] -->|Formulario Blade| C[AttendanceController]
    C -->|Validación| M[(Eloquent / BD)]
    M -->|Consulta filtrada| V[Vista asistencias]
    V -->|Filtros fecha/curso/nombre| C
```

### 9.3 Brechas identificadas

| Brecha | Impacto | Prioridad |
|---|---|---|
| Sin autenticación | Alto | Alta |
| Denominación duplicada de tablas de cursos | Alto | Alta |
| Vistas con nombres de campo inconsistentes | Medio | Alta |
| Sin paginación en asistencias | Medio | Media |
| Sin pruebas automatizadas de negocio | Medio | Media |

---

## 10. Árbol de problemas y análisis FODA

### 10.1 Análisis FODA

| **Fortalezas** | **Debilidades** |
|---|---|
| Arquitectura MVC clara y separada por módulos | Rutas protegidas por login administrativo (corregido en v1.1) |
| Validación del lado del servidor en los tres CRUD | Duplicidad de tablas `courses` / `cursos` |
| Filtros combinables ya implementados | Nombres de campos inconsistentes entre vistas y modelo |
| Uso de migraciones y seeders | Contraseña por defecto fija |
| Interfaz responsiva y uniforme | Sin pruebas automatizadas de negocio |

| **Oportunidades** | **Amenazas** |
|---|---|
| Integración futura con biometricación o QR | Incumplimiento de normativa de protección de datos |
| Generación de reportes PDF/Excel | Costos de migración de datos históricos |
| Implementación de roles docente/coordinador | Resistencia al cambio del personal docente |
| Despliegue en la nube con HTTPS | Dependencia de un único servidor de base de datos |

---

## 11. Requisitos funcionales

**Tabla 1 — Requisitos funcionales**

| ID | Requisito | Prioridad | Implementado en |
|---|---|---|---|
| RF-01 | El sistema debe permitir listar todas las asistencias registradas | Alta | `AttendanceController@index` |
| RF-02 | El sistema debe permitir registrar una asistencia indicando estudiante, curso, fecha y estado | Alta | `AttendanceController@store` |
| RF-03 | El sistema debe validar que el estado sea Presente, Tardanza, Falta o Justificado | Alta | Regla `in:` en `store` y `update` |
| RF-04 | El sistema debe permitir editar una asistencia existente | Alta | `AttendanceController@edit` / `@update` |
| RF-05 | El sistema debe permitir eliminar una asistencia con confirmación | Alta | `AttendanceController@destroy` |
| RF-06 | El sistema debe filtrar asistencias por fecha exacta | Alta | `whereDate('date', ...)` |
| RF-07 | El sistema debe filtrar asistencias por curso | Alta | `where('course_id', ...)` |
| RF-08 | El sistema debe filtrar asistencias por nombre de estudiante | Alta | `whereHas('user', ...)` |
| RF-09 | El sistema debe listar cursos con paginación de 10 por página | Media | `CourseController@index` |
| RF-10 | El sistema debe permitir crear, editar y eliminar cursos | Alta | `CourseController` |
| RF-11 | El código de curso debe ser único | Alta | Migración `cursos.codigo` → `unique()` |
| RF-12 | El sistema debe listar, crear, editar y eliminar estudiantes | Alta | `StudentController` |
| RF-13 | El correo del estudiante debe ser único (excepto al editar el mismo registro) | Alta | Regla `unique:users,email,{id}` |
| RF-14 | El sistema debe mostrar mensajes de confirmación de operación | Media | Sesión `with('success', ...)` |
| RF-15 | El sistema debe poblar la base de datos con datos de prueba | Media | `DatabaseSeeder`, `AttendanceSeeder` |

---

## 12. Requisitos no funcionales

**Tabla 2 — Requisitos no funcionales**

| ID | Categoría | Requisito | Estado actual |
|---|---|---|---|
| RNF-01 | Usabilidad | La interfaz debe adaptarse a móvil, tablet y escritorio | ✔ Implementado (clases `sm:` y `overflow-x-auto`) |
| RNF-02 | Rendimiento | El listado de cursos debe paginarse | ✔ Implementado (10 por página) |
| RNF-03 | Rendimiento | El listado de asistencias debe responder en < 2 s con 10 000 registros | ✘ Sin paginación (H-09) |
| RNF-04 | Seguridad | Todos los formularios deben incluir token CSRF | ✔ Implementado (`@csrf`) |
| RNF-05 | Seguridad | El acceso a los módulos debe requerir autenticación | ✘ No implementado (H-06) |
| RNF-06 | Seguridad | Las contraseñas deben almacenarse con hash | ✔ `Hash::make()` en seeders y controlador |
| RNF-07 | Seguridad | Las contraseñas iniciales deben ser temporales | ✔ Aleatorias y mostradas una sola vez (H-07 corregido) |
| RNF-08 | Compatibilidad | PHP ≥ 8.3 y Laravel 13.x | ✔ Declarado en `composer.json` |
| RNF-09 | Mantenibilidad | El esquema debe versionarse mediante migraciones | ✔ Implementado |
| RNF-10 | Calidad | El código debe pasar Laravel Pint sin errores | ✔/◐ Herramienta instalada, ejecución pendiente |
| RNF-11 | Disponibilidad | El sistema debe estar disponible 99 % del tiempo | ◐ Requiere plan de despliegue (capítulo 36) |
| RNF-12 | Accesibilidad | Los formularios deben tener etiquetas legibles | ✔ Implementado con `<label>` |

---

## 13. Reglas de negocio

**Tabla 3 — Reglas de negocio**

| ID | Regla | Origen de aplicación |
|---|---|---|
| RN-01 | Todo registro de asistencia debe asociarse obligatoriamente a un estudiante, un curso y una fecha | Validación `required` en `AttendanceController` |
| RN-02 | El estado permitido es exclusivamente Presente, Tardanza, Falta o Justificado | `enum` en migración + regla `in:` en controlador |
| RN-03 | El valor por defecto del estado es "Presente" | `->default('Presente')` en migración |
| RN-04 | No se permite eliminar un usuario con asistencias asociadas sin antes eliminar éstas | `onDelete('cascade')` en `attendances.user_id` |
| RN-05 | No se permite eliminar un curso con asistencias asociadas sin antes eliminar éstas | `onDelete('cascade')` en `attendances.course_id` |
| RN-06 | El código de unidad didáctica es único | `unique()` en `cursos.codigo` |
| RN-07 | El correo electrónico del estudiante es único | `unique:users,email` |
| RN-08 | Un estudiante se identifica internamente como un registro de `users` | `StudentController` usa `App\Models\User` |
| RN-09 | Los ciclos académicos ofrecidos son I a VI semestre | Opciones del formulario `cursos/create.blade.php` |
| RN-10 | Las eliminaciones requieren confirmación del usuario | `onsubmit="return confirm(...)"` en las vistas |

---

## 14. Casos de uso

### 14.1 Diagrama general

```mermaid
graph LR
    Actor[Usuario del sistema]
    Actor --> CU01[CU-01 Registrar asistencia]
    Actor --> CU02[CU-02 Consultar asistencias con filtros]
    Actor --> CU03[CU-03 Editar asistencia]
    Actor --> CU04[CU-04 Eliminar asistencia]
    Actor --> CU05[CU-05 Gestionar cursos]
    Actor --> CU06[CU-06 Gestionar estudiantes]
```

> Nota: al no existir autenticación, el actor único es "Usuario del sistema". La incorporación de roles permitirá diferenciar **Docente**, **Coordinador** y **Estudiante**.

### 14.2 Especificación de casos de uso

**CU-01 — Registrar asistencia**

| Campo | Descripción |
|---|---|
| Actor | Usuario del sistema |
| Precondición | Existir al menos un estudiante y un curso |
| Flujo principal | 1. Accede a `/asistencias/crear`. 2. Selecciona estudiante. 3. Selecciona curso. 4. Ingresa fecha. 5. Selecciona estado. 6. Envía el formulario. |
| Flujo alterno | Si algún campo obligatorio está vacío o el estado no es válido, el sistema muestra los errores de validación. |
| Postcondición | Nuevo registro en `attendances` y mensaje "Asistencia registrada correctamente." |
| Reglas aplicadas | RN-01, RN-02 |

**CU-02 — Consultar asistencias con filtros**

| Campo | Descripción |
|---|---|
| Actor | Usuario del sistema |
| Flujo principal | 1. Accede a `/asistencias`. 2. Opcionalmente introduce fecha, curso y/o nombre. 3. Pulsa "Filtrar / Consultar". |
| Flujo alterno | Si no hay coincidencias, se muestra "No hay asistencias registradas con los filtros seleccionados." |
| Postcondición | Listado actualizado con relaciones `user` y `course` cargadas ávidamente (`with`). |
| Reglas aplicadas | RF-06, RF-07, RF-08 |

**CU-03 — Editar asistencia**

| Campo | Descripción |
|---|---|
| Flujo principal | 1. Desde el listado pulsa "Editar". 2. Modifica los campos. 3. Envía. |
| Flujo alterno | Si el registro no existe, `findOrFail` devuelve 404. |
| Postcondición | Registro actualizado y mensaje de éxito. |

**CU-04 — Eliminar asistencia**

| Campo | Descripción |
|---|---|
| Flujo principal | 1. Pulsa "Eliminar". 2. Confirma en el diálogo JavaScript. 3. Se envía `DELETE` con CSRF. |
| Postcondición | Registro eliminado y mensaje "Asistencia eliminada correctamente." |

**CU-05 — Gestionar cursos**

| Campo | Descripción |
|---|---|
| Flujo principal | Listado paginado → crear / editar / eliminar. |
| Validación | `codigo` requerido, `nombre` requerido máx. 255, `ciclo` requerido máx. 50. |
| Postcondición | Mensaje "Curso registrado correctamente." / "Curso actualizado exitosamente." / "Curso eliminado correctamente." |

**CU-06 — Gestionar estudiantes**

| Campo | Descripción |
|---|---|
| Flujo principal | Listado → crear / editar / eliminar. |
| Validación | `name` requerido máx. 255, `email` requerido, formato email y único. |
| Postcondición | Registro en `users` con contraseña por defecto. |

---

## 15. Historias de usuario

| ID | Historia | Criterios de aceptación |
|---|---|---|
| HU-01 | Como docente, quiero registrar la asistencia de mis estudiantes para dejar constancia diaria | El formulario guarda los cuatro campos y muestra confirmación |
| HU-02 | Como coordinador, quiero filtrar por fecha para revisar un día concreto | El filtro `fecha` devuelve solo los registros de esa fecha |
| HU-03 | Como coordinador, quiero filtrar por curso para revisar una unidad didáctica | El filtro `course_id` devuelve solo los registros de ese curso |
| HU-04 | Como docente, quiero buscar por nombre de estudiante para ubicar su historial | El filtro `search` encuentra coincidencias parciales en `users.name` |
| HU-05 | Como coordinador, quiero corregir un registro erróneo | La edición conserva los valores previos mediante `old()` |
| HU-06 | Como administrador, quiera mantener el catálogo de cursos | CRUD completo con paginación y uniqueness de código |
| HU-07 | Como administrador, quiera mantener el catálogo de estudiantes | CRUD completo con correo único |
| HU-08 | Como usuario, quiero una interfaz que se vea bien en mi celular | Las vistas usan clases responsivas y tablas con desplazamiento horizontal |

---

## 16. Modelo de datos y diccionario de datos

### 16.1 Diagrama entidad-relación

```mermaid
erDiagram
    USERS ||--o{ ATTENDANCES : "registra"
    COURSES ||--o{ ATTENDANCES : "recibe"
    USERS {
        bigint id PK
        string name
        string email UK
        string password
        timestamp created_at
        timestamp updated_at
    }
    COURSES {
        bigint id PK
        string name
        string code UK
        timestamp created_at
        timestamp updated_at
    }
    ATTENDANCES {
        bigint id PK
        bigint user_id FK
        bigint course_id FK
        date date
        enum status
        timestamp created_at
        timestamp updated_at
    }
```

> **Observación:** El diagrama refleja el modelo declarado en el código. La base de datos real contiene **adicionalmente** la tabla `cursos` (codigo, nombre, ciclo), que es la que utiliza el modelo `Course`. Ver capítulo 18 y hallazgo H-01.

### 16.2 Diccionario de datos

**Tabla 4 — `users`** (migración `0001_01_01_000000_create_users_table.php`)

| Campo | Tipo | Restricciones | Descripción |
|---|---|---|---|
| `id` | bigint | PK, autoincremental | Identificador del estudiante/usuario |
| `name` | varchar(255) | Obligatorio | Nombre completo del estudiante |
| `email` | varchar(255) | Obligatorio, único | Correo electrónico |
| `email_verified_at` | timestamp | Nullable | Fecha de verificación del correo |
| `password` | varchar(255) | Obligatorio | Contraseña almacenada con hash |
| `remember_token` | varchar(100) | Nullable | Token de "recordarme" |
| `created_at` / `updated_at` | timestamp | Automáticos | Auditoría de registro |

**Tabla 5 — `cursos`** (migración `2026_11_08_041123_create_cursos_table.php`)

| Campo | Tipo | Restricciones | Descripción |
|---|---|---|---|
| `id` | bigint | PK, autoincremental | Identificador del curso |
| `codigo` | varchar(255) | Obligatorio, único | Código de la unidad didáctica (ej. APW-101) |
| `nombre` | varchar(255) | Obligatorio | Nombre del curso |
| `ciclo` | varchar(255) | Obligatorio | Ciclo académico (I – VI semestre) |
| `created_at` / `updated_at` | timestamp | Automáticos | Auditoría de registro |

**Tabla 6 — `attendances`** (migración `2026_11_08_030654_create_attendances_table.php`)

| Campo | Tipo | Restricciones | Descripción |
|---|---|---|---|
| `id` | bigint | PK, autoincremental | Identificador del registro de asistencia |
| `user_id` | bigint | FK → `users.id`, ON DELETE CASCADE | Estudiante registrado |
| `course_id` | bigint | FK → `courses.id`, ON DELETE CASCADE | Curso asociado |
| `date` | date | Obligatorio | Fecha de la sesión |
| `status` | enum | Presente / Tardanza / Falta / Justificado; default Presente | Estado de asistencia |
| `created_at` / `updated_at` | timestamp | Automáticos | Auditoría de registro |

**Tabla complementaria — `courses`** (migración `2026_11_08_030643_create_courses_table.php`)

| Campo | Tipo | Restricciones | Descripción |
|---|---|---|---|
| `id` | bigint | PK, autoincremental | Identificador |
| `name` | varchar(255) | Obligatorio | Nombre del curso |
| `code` | varchar(255) | Obligatorio, único | Código del curso |
| `created_at` / `updated_at` | timestamp | Automáticos | Auditoría |

> ⚠️ Esta tabla es redundante respecto de `cursos` y es la referida por la llave foránea de `attendances`. Constituye el hallazgo H-01.

---
---

# PARTE III — DISEÑO

## 17. Arquitectura general del sistema

### 17.1 Arquitectura por capas

```mermaid
graph TD
    A[Navegador del usuario] -->|HTTP GET/POST| B[routes/web.php]
    B --> C[Middleware CSRF / Sesión]
    C --> D[Controladores]
    D -->|Validación FormRequest inline| D
    D --> E[Modelos Eloquent]
    E --> F[(Base de datos MySQL / SQLite)]
    D --> G[Vistas Blade + Tailwind]
    G --> A
```

**Figura 3 — Arquitectura por capas de Laravel aplicada al proyecto.**

### 17.2 Flujo de una petición

```mermaid
sequenceDiagram
    participant U as Usuario
    participant R as routes/web.php
    participant C as AttendanceController
    participant M as Modelo Attendance
    participant B as Base de datos
    participant V as Vista Blade

    U->>R: GET /asistencias?fecha=2026-11-19
    R->>C: index(Request)
    C->>M: with(['user','course'])->whereDate(...)->get()
    M->>B: SELECT con JOIN
    B-->>M: Filas
    M-->>C: Colección Eloquent
    C->>V: view('asistencias', compact(...))
    V-->>U: HTML responsivo
```

**Figura 4 — Flujo de petición HTTP para la consulta filtrada.**

### 17.3 Diagrama de componentes

```mermaid
graph LR
    subgraph Cliente
        UI[Vistas Blade + Tailwind local/Vite]
    end
    subgraph Servidor Laravel
        RT[Router]
        AC[AttendanceController]
        SC[StudentController]
        CC[CourseController]
        MD[Modelos: Attendance, Course, User]
    end
    subgraph Persistencia
        DB[(MySQL control_asistencia)]
    end
    UI --> RT
    RT --> AC & SC & CC
    AC & SC & CC --> MD
    MD --> DB
```

**Figura 5 — Diagrama de componentes.**

---

## 18. Diseño de la base de datos

### 18.1 Modelo físico implementado

La base de datos declarada en `.env` es MySQL con nombre `control_asistencia`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=control_asistencia
DB_USERNAME=root
DB_PASSWORD=
```

Sin embargo, `.env.example` define SQLite por defecto, y el repositorio incluye `database/database.sqlite`. Esto permite dos escenarios:

| Escenario | Archivo | Uso recomendado |
|---|---|---|
| Desarrollo local rápido | `.env.example` (SQLite) | Pruebas, demo, sin servidor de BD |
| Integración / producción real | `.env` (MySQL) | Instancia institucional |

### 18.2 Migraciones existentes

| Archivo | Tabla creada | Observaciones |
|---|---|---|
| `0001_01_01_000000_create_users_table.php` | `users` | Propia de Laravel. Usada también como "estudiantes" |
| `0001_01_01_000001_create_cache_table.php` | `cache` | Propia de Laravel |
| `0001_01_01_000002_create_jobs_table.php` | `jobs` | Propia de Laravel |
| `2026_11_08_030643_create_courses_table.php` | `courses` | `name`, `code` — en inglés |
| `2026_11_08_030654_create_attendances_table.php` | `attendances` | FK a `courses`, enum de estados |
| `2026_11_08_041123_create_cursos_table.php` | `cursos` | `codigo`, `nombre`, `ciclo` — en español |

### 18.3 Sentencia equivalente (referencia)

```sql
CREATE TABLE cursos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(255) NOT NULL UNIQUE,
    nombre VARCHAR(255) NOT NULL,
    ciclo VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE attendances (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    course_id BIGINT UNSIGNED NOT NULL,
    date DATE NOT NULL,
    status ENUM('Presente','Tardanza','Falta','Justificado') NOT NULL DEFAULT 'Presente',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_attendances_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_attendances_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);
```

### 18.4 Propuesta de esquema unificado (recomendación)

Para eliminar la duplicidad (H-01), se propone conservar **una sola** tabla de cursos:

```php
Schema::create('courses', function (Blueprint $table) {
    $table->id();
    $table->string('code')->unique();
    $table->string('name');
    $table->string('cycle', 50);
    $table->timestamps();
});
```

Y actualizar el modelo `Course` para usar `courses` y los nombres `code`, `name`, `cycle`. Alternativamente, mantener `cursos` y cambiar la FK de `attendances` a `cursos`. La decisión debe documentarse como ADR (capítulo 30).

### 18.5 Índices recomendados

| Tabla | Índice | Justificación |
|---|---|---|
| `attendances` | `(date)` | Acelera el filtro `whereDate` |
| `attendances` | `(course_id)` | Acelera el filtro por curso |
| `attendances` | `(user_id, course_id, date)` unique | Evita duplicados del mismo día (RN propuesta) |
| `users` | `email` unique | Ya existe |
| `cursos` | `codigo` unique | Ya existe |

---

## 19. Diseño de interfaces y navegación

### 19.1 Estructura de navegación

```mermaid
graph TD
    W["welcome.blade.php"] --> A["/asistencias"]
    A --> AC["/asistencias/crear"]
    A --> AE["/asistencias/{id}/edit"]
    A --> S["/estudiantes"]
    S --> SC["/estudiantes/crear"]
    S --> SE["/estudiantes/{id}/edit"]
    A --> C["/cursos"]
    C --> CC["/cursos/create"]
    C --> CE["/cursos/{id}/edit"]
```

**Figura 6 — Estructura de navegación.**

Todas las vistas de módulo (excepto los formularios simples de estudiantes y cursos) repiten una barra superior con tres enlaces: **📋 Asistencias**, **👥 Estudiantes**, **📚 Cursos**. El módulo activo se resalta con color índigo (asistencias/cursos) o verde (estudiantes).

### 19.2 Inventario de vistas

| Archivo | Propósito | Directivas destacadas |
|---|---|---|
| `welcome.blade.php` | Página de inicio de Laravel | Plantilla por defecto |
| `asistencias.blade.php` | Listado + filtros + tabla | `@forelse`, `request()`, `@csrf`, `@method('DELETE')` |
| `crear_asistencia.blade.php` | Formulario de nueva asistencia | `@csrf`, `@foreach` |
| `editar_asistencia.blade.php` | Formulario de edición | `@method('PUT')`, `old()`, `@error` |
| `estudiantes/index.blade.php` | Listado de estudiantes | `@forelse`, `route()` |
| `estudiantes/create.blade.php` | Nuevo estudiante | `@csrf` |
| `estudiantes/edit.blade.php` | Editar estudiante | `@method('PUT')` |
| `cursos/index.blade.php` | Listado paginado | `$courses->links()` |
| `cursos/create.blade.php` | Nuevo curso | `@error`, `old()`, selector de ciclo |
| `cursos/edit.blade.php` | Editar curso | `@method('PUT')` |

### 19.3 Lineamientos de diseño visual

| Elemento | Valor usado |
|---|---|
| Color primario | `indigo-600` |
| Color secundario (estudiantes) | `green-600` |
| Fondo | `gray-100` |
| Contenedores | `bg-white rounded-xl shadow-lg border border-gray-200` |
| Fórmularios | `focus:border-indigo-500`, `text-sm` |
| Tablas | `min-w-full`, `overflow-x-auto`, filas `hover:bg-gray-50` |
| Mensajes de estado | `bg-green-100 text-green-800 rounded-full` |
| Confirmación de borrado | `confirm('¿Estás seguro de eliminar...?')` |

### 19.4 Observaciones de interfaz

- La tabla de asistencias aplica el mismo estilo verde a los cuatro estados, por lo que visualmente no se distingue "Falta" de "Presente" (H-08).
- `crear_asistencia.blade.php` muestra `$course->name`, pero el modelo `Course` expone `nombre` (H-03).
- Los mensajes `with('success', ...)` se envían desde los controladores, pero ninguna vista los renderiza actualmente (H-11).

---

## 20. Diseño de seguridad

### 20.1 Mecanismos implementados

| Mecanismo | Implementación | Archivo |
|---|---|---|
| Protección CSRF | Directiva `@csrf` en todos los formularios | Todas las vistas de formulario |
| Suplantación de método | `@method('PUT')` y `@method('DELETE')` | Vistas de edición y botones de borrado |
| Hash de contraseñas | `Str::password(16)` + cast `hashed` | `StudentController@store` (corregido en v1.1) |
| Validación de entrada | `$request->validate([...])` | Los tres controladores |
| Escapado de salida | `{{ }}` en Blade | Todas las vistas |
| Integridad referencial | `foreignId()->constrained()->onDelete('cascade')` | Migración `attendances` |
| Asignación masiva segura | `$fillable` declarado en los modelos | `Attendance`, `Course` |

### 20.2 Controles pendientes

1. **Autenticación obligatoria.** Añadir `Route::middleware('auth')->group(function () { ... })` en `routes/web.php`. Laravel 13 incluye Breeze o puedes usar la sesión propia.
2. **Autorización por rol.** Crear un campo `role` en `users` o usar Spatie Permission, diferenciando docente, coordinador y administrador.
3. **Contraseña temporal.** Implementado con `Str::password(16)` y entrega única al registrar (H-07 corregido).
4. **Rate limiting.** Aplicar throttle a las rutas de login una vez implementada la autenticación.
5. **HTTPS.** Configurar `APP_URL` con `https://` y redirigir tráfico HTTP en producción.
6. **Política de datos.** Cumplir la Ley 29733 (ver capítulo 7).

### 20.3 Matriz de amenazas

| Amenaza | Probabilidad | Impacto | Mitigación |
|---|---|---|---|
| Acceso no autorizado a listado de estudiantes | Alta | Alto | Middleware `auth` + roles |
| CSRF sobre formularios | Baja | Alto | Token `@csrf` (ya implementado) |
| Inyección SQL | Baja | Alto | Eloquent con parámetros ligados (ya implementado) |
| XSS en nombres de estudiantes | Media | Medio | Escapado `{{ }}` de Blade (ya implementado) |
| Duplicidad de registros del mismo día | Media | Medio | Índice único compuesto (recomendado) |
| Exposición de `.env` | Baja | Crítico | Verificar `.gitignore` y permisos del servidor |

---

## 21. Diseño de reportes y consultas

El sistema no genera archivos de reporte, pero la vista `asistencias.blade.php` cumple la función de **consulta/reporte en pantalla** con tres filtros combinables:

| Filtro | Parámetro GET | Implementación | Combinable |
|---|---|---|---|
| Fecha | `fecha` | `whereDate('date', $request->fecha)` | Sí |
| Curso | `course_id` | `where('course_id', $request->course_id)` | Sí |
| Estudiante | `search` | `whereHas('user', fn($q) => $q->where('name','like',"%$search%"))` | Sí |

**Código real (`AttendanceController@index`):**

```php
$query = Attendance::with(['user', 'course']);

if ($request->filled('course_id')) {
    $query->where('course_id', $request->course_id);
}
if ($request->filled('fecha')) {
    $query->whereDate('date', $request->fecha);
}
if ($request->filled('search')) {
    $search = $request->search;
    $query->whereHas('user', function($q) use ($search) {
        $q->where('name', 'like', "%{$search}%");
    });
}

$attendances = $query->latest()->get();
```

**Reportes sugeridos a futuro:** porcentaje de asistencia por estudiante, ranking de cursos con más faltas, concentración de tardanzas por día, exportación CSV/PDF.

---
---

# PARTE IV — IMPLEMENTACIÓN

## 22. Entorno de desarrollo y requisitos técnicos

### 22.1 Requisitos verificados en el entorno de trabajo

| Componente | Versión instalada | Fuente |
|---|---|---|
| PHP | 8.3.35 (CLI, NTS, Visual C++ 2019 x64) | `php -v` |
| Composer | 2.8.12 | `composer -V` |
| Laravel Framework | ^13.17 | `composer.json` |
| PHPUnit | ^12.5.12 | `composer.json` |
| Tailwind CSS | ^4.0.0 | `package.json` |
| Vite | ^8.0.0 | `package.json` |
| Laravel Vite Plugin | ^3.1 | `package.json` |
| Node/NPM | Requerido para `npm install && npm run build` | `package.json` |
| Base de datos | MySQL (`.env`) o SQLite (`.env.example`) | Configuración |

### 22.2 Instalación paso a paso

```bash
# 1. Clonar / copiar el proyecto
cd control-asistencia

# 2. Instalar dependencias PHP
composer install

# 3. Crear el archivo de entorno
cp .env.example .env        # Windows: copy .env.example .env

# 4. Generar la clave de la aplicación
php artisan key:generate

# 5. Configurar la base de datos en .env
#    Opción SQLite: DB_CONNECTION=sqlite
#    Opción MySQL:  DB_DATABASE=control_asistencia, usuario y password

# 6. Ejecutar migraciones y seeders
php artisan migrate --seed

# 7. Instalar dependencias JS y compilar assets
npm install
npm run build

# 8. Levantar el servidor de desarrollo
php artisan serve
```

El proyecto incluye un script de Composer que automatiza gran parte de esto:

```bash
composer setup
```

Definido en `composer.json`:

```json
"setup": [
    "composer install",
    "@php -r \"file_exists('.env') || copy('.env.example', '.env');\"",
    "@php artisan key:generate",
    "@php artisan migrate --force",
    "npm install --ignore-scripts",
    "npm run build"
]
```

### 22.3 Comandos útiles

| Comando | Uso |
|---|---|
| `php artisan serve` | Servidor de desarrollo en `http://localhost:8000` |
| `php artisan migrate:fresh --seed` | Recrear BD desde cero con datos de prueba |
| `php artisan route:list` | Inventariar rutas |
| `php artisan test` | Ejecutar pruebas |
| `php artisan pint` / `vendor/bin/pint` | Formatear código |
| `npm run dev` | Servidor Vite con hot reload |

---

## 23. Estructura de directorios del proyecto

```
control-asistencia/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Controller.php
│   │       ├── AttendanceController.php
│   │       ├── CourseController.php
│   │       └── StudentController.php
│   ├── Models/
│   │   ├── Attendance.php
│   │   ├── Course.php
│   │   └── User.php
│   └── Providers/
├── bootstrap/
├── config/
├── database/
│   ├── factories/UserFactory.php
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2026_11_08_030643_create_courses_table.php
│   │   ├── 2026_11_08_030654_create_attendances_table.php
│   │   └── 2026_11_08_041123_create_cursos_table.php
│   ├── seeders/
│   │   ├── DatabaseSeeder.php
│   │   └── AttendanceSeeder.php
│   └── database.sqlite
├── docs/
│   └── DOCUMENTACION_PROYECTO.md   ← Este documento
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── asistencias.blade.php
│       ├── crear_asistencia.blade.php
│       ├── editar_asistencia.blade.php
│       ├── welcome.blade.php
│       ├── cursos/{index,create,edit}.blade.php
│       └── estudiantes/{index,create,edit}.blade.php
├── routes/
│   ├── console.php
│   └── web.php
├── storage/
├── tests/
│   ├── Feature/ExampleTest.php
│   ├── Unit/ExampleTest.php
│   └── TestCase.php
├── vendor/
├── .env
├── .env.example
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── phpunit.xml
└── vite.config.js
```

---

## 24. Configuración del entorno (.env)

### 24.1 Variables relevantes del `.env` actual

| Variable | Valor | Observación |
|---|---|---|
| `APP_NAME` | `Laravel` | Debería ser "Control de Asistencia IESTP" (H-12) |
| `APP_ENV` | `local` | Cambiar a `production` en servidor real |
| `APP_DEBUG` | `true` | Debe ser `false` en producción |
| `APP_URL` | `http://localhost:8000` | Ajustar al dominio real |
| `APP_LOCALE` | `en` | Debería ser `es` (H-12) |
| `DB_CONNECTION` | `mysql` | Base de datos institucional |
| `DB_DATABASE` | `control_asistencia` | Nombre correcto |
| `SESSION_DRIVER` | `database` | Requiere tabla `sessions` [COMPLETAR: verificar migración] |
| `QUEUE_CONNECTION` | `database` | Usa tabla `jobs` |
| `CACHE_STORE` | `database` | Usa tabla `cache` |
| `MAIL_MAILER` | `log` | Los correos se escriben al log, no se envían |

### 24.2 Recomendación de configuración para producción

```env
APP_NAME="Control de Asistencia IESTP"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://asistencia.[COMPLETAR: dominio].edu.pe
APP_LOCALE=es
APP_FALLBACK_LOCALE=es
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=control_asistencia
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
MAIL_MAILER=smtp
```

---

## 25. Diseño e implementación de rutas

### 25.1 Inventario de rutas

**Tabla 7 — Inventario de rutas (`routes/web.php`)**

| Método | URI | Nombre | Controlador@acción | Propósito |
|---|---|---|---|---|
| GET | `/` | — | Closure | Vista `welcome` |
| GET | `/asistencias` | `attendances.index` | `AttendanceController@index` | Listado con filtros |
| GET | `/asistencias/crear` | `attendances.create` | `AttendanceController@create` | Formulario nuevo |
| POST | `/asistencias` | `attendances.store` | `AttendanceController@store` | Guardar asistencia |
| GET | `/asistencias/{id}/edit` | `attendances.edit` | `AttendanceController@edit` | Formulario edición |
| PUT/PATCH | `/asistencias/{id}` | `attendances.update` | `AttendanceController@update` | Actualizar |
| DELETE | `/asistencias/{id}` | `attendances.destroy` | `AttendanceController@destroy` | Eliminar |
| GET | `/estudiantes` | `students.index` | `StudentController@index` | Listado de estudiantes |
| GET | `/estudiantes/crear` | `students.create` | `StudentController@create` | Formulario nuevo |
| POST | `/estudiantes` | `students.store` | `StudentController@store` | Guardar estudiante |
| GET | `/estudiantes/{id}/edit` | `students.edit` | `StudentController@edit` | Formulario edición |
| PUT/PATCH | `/estudiantes/{id}` | `students.update` | `StudentController@update` | Actualizar |
| DELETE | `/estudiantes/{id}` | `students.destroy` | `StudentController@destroy` | Eliminar |
| GET | `/cursos` | `cursos.index` | `CourseController@index` | Listado paginado |
| GET | `/cursos/create` | `cursos.create` | `CourseController@create` | Formulario nuevo |
| POST | `/cursos` | `cursos.store` | `CourseController@store` | Guardar curso |
| GET | `/cursos/{course}/edit` | `cursos.edit` | `CourseController@edit` | Formulario edición |
| PUT/PATCH | `/cursos/{course}` | `cursos.update` | `CourseController@update` | Actualizar |
| DELETE | `/cursos/{course}` | `cursos.destroy` | `CourseController@destroy` | Eliminar |

### 25.2 Código de rutas

```php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;

Route::get('/', function () {
    return view('welcome');
});

// MÓDULO DE ASISTENCIAS
Route::get('/asistencias', [AttendanceController::class, 'index'])->name('attendances.index');
Route::get('/asistencias/crear', [AttendanceController::class, 'create'])->name('attendances.create');
Route::post('/asistencias', [AttendanceController::class, 'store'])->name('attendances.store');
Route::get('/asistencias/{id}/edit', [AttendanceController::class, 'edit'])->name('attendances.edit');
Route::put('/asistencias/{id}', [AttendanceController::class, 'update'])->name('attendances.update');
Route::delete('/asistencias/{id}', [AttendanceController::class, 'destroy'])->name('attendances.destroy');

// MÓDULO DE ESTUDIANTES
Route::get('/estudiantes', [StudentController::class, 'index'])->name('students.index');
Route::get('/estudiantes/crear', [StudentController::class, 'create'])->name('students.create');
Route::post('/estudiantes', [StudentController::class, 'store'])->name('students.store');
Route::get('/estudiantes/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');
Route::put('/estudiantes/{id}', [StudentController::class, 'update'])->name('students.update');
Route::delete('/estudiantes/{id}', [StudentController::class, 'destroy'])->name('students.destroy');

// MÓDULO DE CURSOS (CRUD automático)
Route::resource('cursos', CourseController::class);
```

> **Observación:** Los módulos de asistencias y estudiantes declaran sus seis rutas de forma explícita en lugar de usar `Route::resource`. Esto es funcionalmente equivalente, aunque `resource` reduciría el código. Se recomienda uniformizar (H-13).

---

## 26. Implementación de controladores

### 26.1 `AttendanceController`

Responsable del módulo principal. Métodos:

| Método | Parámetros | Vista/redirección | Lógica clave |
|---|---|---|---|
| `index` | `Request $request` | `view('asistencias')` | Carga `with(['user','course'])`, aplica 3 filtros, `latest()->get()` |
| `create` | — | `view('crear_asistencia')` | Obtiene `User::all()` y `Course::all()` |
| `store` | `Request $request` | `redirect('/asistencias')` | Valida 4 campos y `Attendance::create($request->all())` |
| `edit` | `$id` | `view('editar_asistencia')` | `findOrFail`, carga usuarios y cursos |
| `update` | `Request $request, $id` | `redirect('/asistencias')` | Valida y `update($request->all())` |
| `destroy` | `$id` | `redirect('/asistencias')` | `findOrFail` y `delete()` |

**Validación utilizada (común en `store` y `update`):**

```php
$request->validate([
    'user_id'   => 'required',
    'course_id' => 'required',
    'date'      => 'required|date',
    'status'    => 'required|in:Presente,Tardanza,Falta,Justificado',
]);
```

**Figura 7 — Flujo de registro de una asistencia.**

```mermaid
flowchart TD
    A[GET /asistencias/crear] --> B[create: User::all, Course::all]
    B --> C[Vista crear_asistencia]
    C --> D[POST /asistencias]
    D --> E{Validación}
    E -->|Falla| C
    E -->|OK| F[Attendance::create]
    F --> G[Redirect /asistencias con success]
```

### 26.2 `StudentController`

Utiliza el modelo `User` para representar estudiantes.

| Método | Validación | Observación |
|---|---|---|
| `index` | — | `User::all()` |
| `create` | — | Vista `estudiantes.create` |
| `store` | `name` requerido máx 255; `email` requerido, email, `unique:users,email` | Asigna contraseña temporal aleatoria (corregido en v1.1) |
| `edit` | — | `findOrFail($id)` |
| `update` | `unique:users,email,{id}` | Excluye el registro actual de la unicidad |
| `destroy` | — | `findOrFail($id)->delete()` |

### 26.3 `CourseController`

CRUD estándar con route-model binding (`Course $course`).

| Método | Validación | Observación |
|---|---|---|
| `index` | — | `Course::latest()->paginate(10)` |
| `create` | — | Vista `cursos.create` |
| `store` | `codigo` requerido; `nombre` requerido máx 255; `ciclo` requerido máx 50 | `Course::create($request->all())` |
| `edit` | — | Route-model binding |
| `update` | Igual que `store` | `$course->update($request->all())` |
| `destroy` | — | `$course->delete()` |

---

## 27. Implementación de modelos y relaciones

### 27.1 `App\Models\Attendance`

```php
class Attendance extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'course_id', 'date', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
```

### 27.2 `App\Models\Course`

```php
class Course extends Model
{
    use HasFactory;

    protected $table = 'cursos';

    protected $fillable = ['codigo', 'nombre', 'ciclo'];
}
```

> El modelo declara explícitamente la tabla `cursos` porque Eloquent por convención buscaría `courses`. Esta decisión entra en conflicto con la FK de `attendances` (H-01).

### 27.3 `App\Models\User`

Modelo estándar de Laravel (`Illuminate\Foundation\Auth\User`), reutilizado como estudiante. Incluye `HasFactory`, `Notifiable` y los casts de `email_verified_at` y `password`.

### 27.4 Relaciones resumen

| Modelo | Relación | Tipo | Tabla destino |
|---|---|---|---|
| `Attendance` | `user()` | belongsTo | `users` |
| `Attendance` | `course()` | belongsTo | `cursos` (según modelo) / `courses` (según FK) ⚠ |
| `Course` | `attendances()` | **No implementada** (recomendada) | `attendances` |
| `User` | `attendances()` | **No implementada** (recomendada) | `attendances` |

---

## 28. Implementación de vistas Blade

### 28.1 `asistencias.blade.php`

Es la vista más completa. Contiene:

1. **Barra de navegación** con los tres módulos.
2. **Encabezado** con título "Control de Asistencia" y subtítulo "Registro, consultas y seguimiento académico - Arquitectura Web."
3. **Botón** "+ Registrar Asistencia".
4. **Formulario GET de filtros** con tres campos y botones "Filtrar / Consultar" y "Limpiar".
5. **Tabla** con columnas ID, Estudiante, Curso, Fecha, Estado y Acciones.
6. **Estado vacío** mediante `@forelse ... @empty`.

 fragmento representativo:

```blade
@forelse($attendances as $attendance)
    <tr class="hover:bg-gray-50">
        <td>{{ $attendance->id }}</td>
        <td>{{ $attendance->user->name ?? 'N/D' }}</td>
        <td>{{ $attendance->course->nombre ?? 'N/D' }}</td>
        <td>{{ $attendance->date }}</td>
        <td><span class="bg-green-100 ...">{{ $attendance->status }}</span></td>
        <td>
            <a href="/asistencias/{{ $attendance->id }}/edit">Editar</a>
            <form action="/asistencias/{{ $attendance->id }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('¿Estás seguro de eliminar este registro?')">Eliminar</button>
            </form>
        </td>
    </tr>
@empty
    <tr><td colspan="6">No hay asistencias registradas con los filtros seleccionados.</td></tr>
@endforelse
```

### 28.2 `crear_asistencia.blade.php`

Formulario con cuatro campos: `user_id` (select), `course_id` (select), `date` (date) y `status` (select con los cuatro estados). Envía a `route('attendances.store')`.

> ⚠️ Utiliza `$course->name` en las opciones (H-03).

### 28.3 `editar_asistencia.blade.php`

Formulario con `@method('PUT')`, valores preseleccionados con `old('campo', $attendance->campo)` y bloques `@error` por campo. Muestra el curso como `{{ $course->codigo }} - {{ $course->nombre }}`, coherente con el modelo.

### 28.4 Vistas de cursos y estudiantes

Siguen el mismo patrón: `index` con tabla y `@forelse`, `create` con `@error`, `edit` con `old()` y `@method('PUT')`. El listado de cursos incluye `{{ $courses->links() }}` para paginación.

---

## 29. Migraciones y sembrado de datos

### 29.1 Migración `attendances`

```php
Schema::create('attendances', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('course_id')->constrained()->onDelete('cascade');
    $table->date('date');
    $table->enum('status', ['Presente','Tardanza','Falta','Justificado'])->default('Presente');
    $table->timestamps();
});
```

### 29.2 `DatabaseSeeder`

```php
public function run(): void
{
    User::factory()->create([
        'name'  => 'Test User',
        'email' => 'test@example.com',
    ]);
}
```

### 29.3 `AttendanceSeeder`

Crea o recupera:

- Estudiante: **Juan Pérez Quispe**, correo `estudiante@tec.edu.pe`, contraseña de demostración `Estudiante123!` (antes `password123`).
- Curso: código `APW-101`, nombre "Arquitectura y Programación Web".
- Una asistencia en la fecha actual con estado **Presente**.

> ✅ **Corregido (v1.1):** `AttendanceSeeder` usa `codigo`, `nombre` y `ciclo`, y es invocado desde `DatabaseSeeder`, que además crea el usuario administrador inicial (H-04 y H-05).

---

## 30. Decisiones de arquitectura (ADR)

### ADR-001 — Reutilizar `User` como estudiante

- **Estado:** Aceptado (implementado)
- **Contexto:** Se necesitaba un catálogo de estudiantes con nombre y correo.
- **Decisión:** Usar el modelo `User` existente en lugar de crear `Student`.
- **Consecuencias:** Ahorro de migración y código; a futuro dificulta separar roles y datos propios del estudiante (código de matrícula, carrera).

### ADR-002 — Esquema canónico de cursos

- **Estado:** Aceptado e implementado (26/11/2026)
- **Contexto:** Convivencia de `courses/{name,code}` y `cursos/{codigo,nombre,ciclo}`.
- **Decisión:** Unificar en una sola tabla `cursos` con columnas `codigo`, `nombre` y `ciclo`. Se eliminó la migración de `courses` y la FK `attendances.course_id` ahora referencia `cursos.id`.
- **Consecuencias:** Un único modelo de dominio, relaciones Eloquent correctas y fin de la ambigüedad. H-01 y H-02 quedan resueltos.

### ADR-003 — Filtros en controlador en lugar de Scope

- **Estado:** Aceptado
- **Contexto:** Tres filtros opcionales combinables.
- **Decisión:** Aplicar condicionales `filled()` directamente en `index()`.
- **Consecuencias:** Simple y legible; a futuro puede extraerse a un `AttendanceQuery` o scopes de Eloquent.

### ADR-004 — Tailwind compilado localmente con Vite

- **Estado:** Aceptado e implementado (26/11/2026)
- **Contexto:** El prototipo cargaba Tailwind desde CDN pese a tener Tailwind 4 y Vite instalados.
- **Decisión:** Todas las vistas usan `@vite(['resources/css/app.css', 'resources/js/app.js'])` y el CSS se genera con `npm run build`.
- **Consecuencias:** Sin dependencia externa en tiempo de ejecución, CSS purgado y apto para producción. H-10 queda resuelto.

---

## 31. Convenciones y estándares de código

| Aspecto | Convención adoptada | Recomendación |
|---|---|---|
| Nombres de clases | PascalCase (`AttendanceController`) | ✔ Mantener |
| Nombres de métodos | camelCase (`index`, `store`) | ✔ Mantener |
| Nombres de rutas | snake_case con punto (`attendances.index`) | ✔ Mantener |
| Nombres de columnas | Mixto (`code`/`codigo`, `name`/`nombre`) | ✘ Unificar (H-01) |
| Controladores | Un controlador por entidad | ✔ Mantener |
| Validación | Inline en el controlador | ◐ Extraer a `FormRequest` si crece |
| Vistas | Blade con Tailwind | ✔ Mantener, migrar a build local |
| Formato | Laravel Pint | ✔ Ejecutar en cada commit |
| Control de versiones | Git | ✔ Confirmar que `.env` esté ignorado |

---
---

# PARTE V — PRUEBAS Y CALIDAD

## 32. Estrategia de pruebas

Se propone una pirámide de pruebas con tres niveles:

```mermaid
graph TD
    A[Pruebas Unitarias] --> B[Pruebas de Característica / Feature]
    B --> C[Pruebas de Aceptación / Manuales]
```

| Nivel | Objeto | Herramienta | Cantidad propuesta |
|---|---|---|---|
| Unitario | Modelos, relaciones, reglas de negocio | PHPUnit | 8 |
| Feature | Rutas, controladores, validación, vistas | PHPUnit + Laravel Test | 14 |
| Manual / aceptación | Flujos completos del usuario | Checklist | 12 |

### 32.1 Configuración

`phpunit.xml` incluye la configuración estándar de Laravel con bases de datos separadas para pruebas. Se recomienda usar SQLite en memoria:

```xml
<env name="DB_CONNECTION" value="sqlite"/>
<env name="DB_DATABASE" value=":memory:"/>
```

---

## 33. Plan de casos de prueba

**Tabla 8 — Matriz de casos de prueba**

| ID | Caso | Pasos | Resultado esperado |
|---|---|---|---|
| CP-01 | Acceder al listado de asistencias | GET `/asistencias` | Código 200, tabla visible |
| CP-02 | Registrar asistencia válida | Completar formulario con estado "Presente" | Registro creado, redirect 302 |
| CP-03 | Registrar con estado inválido | Enviar `status=Enfermo` | Error de validación `in:` |
| CP-04 | Registrar sin fecha | Enviar `date` vacío | Error `required` |
| CP-05 | Registrar con fecha inválida | Enviar `date=2026-99-99` | Error `date` |
| CP-06 | Filtrar por fecha | GET `?fecha=2026-11-19` | Solo registros de esa fecha |
| CP-07 | Filtrar por curso | GET `?course_id=1` | Solo registros del curso |
| CP-08 | Filtrar por estudiante | GET `?search=Juan` | Coincidencias parciales en `name` |
| CP-09 | Combinar tres filtros | GET con los tres parámetros | Intersección de resultados |
| CP-10 | Limpiar filtros | Pulsar "Limpiar" | Vuelve a `/asistencias` |
| CP-11 | Editar asistencia | GET `/asistencias/1/edit` | Campos preseleccionados |
| CP-12 | Actualizar estado a "Falta" | PUT con `status=Falta` | Estado actualizado |
| CP-13 | Eliminar asistencia | DELETE con confirmación | Registro eliminado |
| CP-14 | Listar cursos paginados | GET `/cursos` | 10 registros por página + links |
| CP-15 | Registrar curso con código duplicado | POST con código existente | Error de uniqueness |
| CP-16 | Registrar curso con ciclo inválido | POST con ciclo > 50 chars | Error `max:50` |
| CP-17 | Registrar estudiante con correo duplicado | POST con correo existente | Error `unique` |
| CP-18 | Editar estudiante conservando correo | PUT con el mismo correo | Sin error de uniqueness |
| CP-19 | Eliminar estudiante con asistencias | DELETE del estudiante | Asistencias eliminadas en cascada |
| CP-20 | Verificar protección CSRF | POST sin token | Excepción 419 |
| CP-21 | Verificar diseño responsivo | Abrir en 375 px de ancho | Tabla con scroll horizontal |
| CP-22 | Ejecutar seeders | `php artisan migrate:fresh --seed` | Datos de prueba presentes |

### 33.1 Reporte de resultados (plantilla)

| ID | Fecha | Ejecutado por | Resultado | Observaciones |
|---|---|---|---|---|
| CP-01 | [COMPLETAR] | [COMPLETAR] | [Pasa / Falla] | [COMPLETAR] |
| CP-02 | [COMPLETAR] | [COMPLETAR] | [Pasa / Falla] | [COMPLETAR] |

---

## 34. Pruebas automatizadas

A continuación se proponen pruebas listas para incorporar en `tests/Feature/`:

```php
<?php

use App\Models\Attendance;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('el listado de asistencias responde correctamente', function () {
    $this->get('/asistencias')->assertOk();
});

test('se puede registrar una asistencia con estado válido', function () {
    $user = User::factory()->create();
    $course = Course::create([
        'codigo' => 'APW-101',
        'nombre' => 'Arquitectura y Programación Web',
        'ciclo'  => 'IV Semestre',
    ]);

    $response = $this->post('/asistencias', [
        'user_id'   => $user->id,
        'course_id' => $course->id,
        'date'      => '2026-11-19',
        'status'    => 'Presente',
    ]);

    $response->assertRedirect('/asistencias');
    $this->assertDatabaseHas('attendances', ['status' => 'Presente']);
});

test('rechaza un estado de asistencia inválido', function () {
    $response = $this->post('/asistencias', [
        'user_id'   => 1,
        'course_id' => 1,
        'date'      => '2026-11-19',
        'status'    => 'Enfermo',
    ]);

    $response->assertSessionHasErrors('status');
});

test('filtra asistencias por fecha', function () {
    $user = User::factory()->create();
    $course = Course::create([
        'codigo' => 'APW-102',
        'nombre' => 'Base de Datos',
        'ciclo'  => 'V Semestre',
    ]);

    Attendance::create([
        'user_id' => $user->id, 'course_id' => $course->id,
        'date' => '2026-11-19', 'status' => 'Presente',
    ]);
    Attendance::create([
        'user_id' => $user->id, 'course_id' => $course->id,
        'date' => '2026-11-20', 'status' => 'Falta',
    ]);

    $response = $this->get('/asistencias?fecha=2026-11-19');
    $response->assertSee('2026-11-19')
             ->assertDontSee('2026-11-20');
});
```

> Nota: El proyecto incluye PHPUnit 12.5 y los archivos `tests/Feature/ExampleTest.php` y `tests/Unit/ExampleTest.php` provistos por Laravel. No hay aún pruebas de negocio (H-14).

---

## 35. Control de calidad y análisis estático

| Herramienta | Comando | Frecuencia |
|---|---|---|
| Laravel Pint | `vendor/bin/pint --test` | Antes de cada commit / en CI |
| PHPUnit | `php artisan test` | Cada push |
| Composer audit | `composer audit` | Semanal |
| npm audit | `npm audit` | Semanal |
| Revisión de código | Pull Request | Cada cambio |

**Estándares de calidad sugeridos:**

- Cobertura mínima de pruebas: 60 % del código de negocio.
- Cero errores de Pint.
- Sin credenciales en el repositorio (verificar `.gitignore`).
- Documentación actualizada junto con cada cambio de esquema.

---
---

# PARTE VI — DESPLIEGUE Y OPERACIÓN

## 36. Plan de despliegue

### 36.1 Topología propuesta

```mermaid
graph LR
    U[Usuarios] -->|HTTPS| N[Nginx / Apache]
    N --> F[PHP-FPM 8.3]
    F --> L[Laravel 13]
    L --> DB[(MySQL 8)]
    L --> FS[(Storage local)]
```

### 36.2 Checklist previo al despliegue

| # | Tarea | Verificado |
|---|---|---|
| 1 | `APP_ENV=production` y `APP_DEBUG=false` | ☐ |
| 2 | `php artisan key:generate` ejecutado | ☐ |
| 3 | `APP_URL` con HTTPS real | ☐ |
| 4 | Permisos de `storage/` y `bootstrap/cache/` | ☐ |
| 5 | Migraciones ejecutadas | ☐ |
| 6 | `npm run build` generado `public/build/` | ☐ |
| 7 | Vistas migradas de Tailwind CDN a build local | ✔ (H-10 corregido) |
| 8 | Middleware `auth` activo | ☐ (H-06) |
| 9 | Certificado SSL instalado | ☐ |
| 10 | Respaldo automático configurado | ☐ |
| 11 | `composer audit` sin vulnerabilidades | ☐ |
| 12 | Pruebas `php artisan test` en verde | ☐ |

### 36.3 Estrategia de liberación

1. **Entorno de pruebas.** Ejecutar migraciones y seeders sobre una base descartable.
2. **Staging.** Copia de producción con datos anonimizados; ejecutar la matriz CP-01 a CP-22.
3. **Producción.** Ventana de mantenimiento con `php artisan down`, despliegue, `php artisan up`.
4. **Verificación post-despliegue.** Smoke test de las tres rutas principales.

```bash
php artisan down --message="Actualizando el sistema de asistencia"
git pull origin main
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan up
```

---

## 37. Instalación y puesta en producción

### 37.1 Requisitos del servidor

| Componente | Versión mínima |
|---|---|
| PHP | 8.3 con extensiones `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath` |
| MySQL / MariaDB | 8.0 / 10.6 |
| Nginx o Apache | Última estable |
| Composer | 2.x |
| Node.js | 20 LTS (solo para compilar assets) |
| SSL | Certificado válido |

### 37.2 Configuración de Nginx (referencia)

```nginx
server {
    listen 443 ssl http2;
    server_name asistencia.[COMPLETAR: dominio].edu.pe;
    root /var/www/control-asistencia/public;
    index index.php;

    ssl_certificate     /etc/ssl/certs/[COMPLETAR].crt;
    ssl_certificate_key /etc/ssl/private/[COMPLETAR].key;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 37.3 Variables de entorno en producción

Ver capítulo 24.2. Recordar que `.env` **no debe** versionarse.

---

## 38. Respaldo y recuperación

### 38.1 Política de respaldo

| Objeto | Frecuencia | Retención | Método |
|---|---|---|---|
| Base de datos | Diario 02:00 | 30 días | `mysqldump` + compresión |
| Base de datos | Semanal | 12 semanas | Copia externa |
| Código | Cada release | Indefinido | Repositorio Git |
| `storage/` | Diario | 30 días | `rsync` |
| `.env` | Tras cada cambio | Indefinido | Gestor de secretos |

### 38.2 Comandos

```bash
# Respaldo
mysqldump -u root -p control_asistencia | gzip > backup_$(date +%F).sql.gz

# Restauración
gunzip < backup_2026-11-19.sql.gz | mysql -u root -p control_asistencia
```

### 38.3 Plan de recuperación ante desastre (DRP)

| Paso | Acción | Tiempo objetivo |
|---|---|---|
| 1 | Detectar la caída (monitor / reporte) | 5 min |
| 2 | Declarar incidente y activar al responsable | 10 min |
| 3 | Provisionar servidor limpio | 30 min |
| 4 | Restaurar código y dependencias | 15 min |
| 5 | Restaurar base de datos | 20 min |
| 6 | Smoke test | 10 min |
| 7 | Comunicar la reanudación | 5 min |

**RTO estimado:** 90 minutos. **RPO estimado:** 24 horas (ajustable con respaldos incrementales).

---

## 39. Monitoreo, logs y mantenimiento

### 39.1 Logs

`.env` configura `LOG_CHANNEL=stack`, `LOG_STACK=single` y `LOG_LEVEL=debug` (en local). En producción se recomienda `LOG_LEVEL=warning` o `info` y rotación diaria:

```env
LOG_CHANNEL=stack
LOG_STACK=daily
LOG_LEVEL=info
```

Ubicación: `storage/logs/laravel.log`.

### 39.2 Métricas a monitorear

| Métrica | Umbral de alerta |
|---|---|
| Disponibilidad HTTP | < 99 % en 24 h |
| Tiempo de respuesta `/asistencias` | > 2 s |
| Uso de CPU / RAM del servidor | > 80 % sostenido |
| Espacio en disco | < 20 % libre |
| Errores 500 en logs | > 10 por hora |
| Conexiones activas a MySQL | > 80 % del máximo |

### 39.3 Tareas de mantenimiento

| Frecuencia | Tarea |
|---|---|
| Diaria | Revisar logs, verificar respaldo |
| Semanal | `composer audit`, `npm audit`, limpiar caché |
| Mensual | Aplicar parches de seguridad de PHP/Laravel |
| Trimestral | Revisar índices y optimizar consultas lentas |
| Semestral | Revisar política de retención de datos (Ley 29733) |

---
---

# PARTE VII — GESTIÓN DEL PROYECTO

## 40. Plan de trabajo y cronograma

### 40.1 Duración estimada

**Total:** 10 semanas (50 días hábiles) · Dedicación: [COMPLETAR: horas/semana por integrante]

### 40.2 Fases

| Fase | Semanas | Entregable |
|---|---|---|
| F1 — Planificación | 1 | Acta de inicio, cronograma |
| F2 — Análisis | 2 | Requisitos, casos de uso, ER |
| F3 — Diseño | 2 | Arquitectura, mockups, esquema BD |
| F4 — Implementación | 3 | Código funcional de los tres módulos |
| F5 — Pruebas | 1 | Matriz de casos de prueba, reporte |
| F6 — Despliegue y documentación | 1 | Producción + este documento |

### 40.3 Cronograma (Gantt)

```mermaid
gantt
    title Cronograma del proyecto — Control de Asistencia
    dateFormat  YYYY-MM-DD
    section Planificación
    Acta de inicio           :a1, 2026-09-01, 5d
    Cronograma               :a2, after a1, 5d
    section Análisis
    Levantamiento de requisitos :b1, 2026-09-15, 10d
    Modelado                 :b2, after b1, 5d
    section Diseño
    Arquitectura             :c1, 2026-10-01, 5d
    Interfaces               :c2, after c1, 10d
    section Implementación
    Módulo Cursos            :d1, 2026-10-16, 7d
    Módulo Estudiantes       :d2, after d1, 7d
    Módulo Asistencias       :d3, after d2, 7d
    section Pruebas
    Pruebas funcionales      :e1, 2026-11-06, 7d
    section Cierre
    Despliegue y documentación :f1, 2026-11-13, 7d
```

**Figura 8 — Cronograma de trabajo.**

---

## 41. Estructura de desglose de trabajo (WBS)

```
1. Gestión del proyecto
   1.1 Acta de inicio
   1.2 Cronograma
   1.3 Control de avance
2. Análisis
   2.1 Diagnóstico del proceso actual
   2.2 Requisitos funcionales y no funcionales
   2.3 Casos de uso e historias de usuario
   2.4 Modelo entidad-relación
3. Diseño
   3.1 Arquitectura por capas
   3.2 Diseño de base de datos
   3.3 Diseño de interfaces
   3.4 Diseño de seguridad
4. Implementación
   4.1 Configuración del entorno
   4.2 Migraciones y modelos
   4.3 Módulo de cursos
   4.4 Módulo de estudiantes
   4.5 Módulo de asistencias
   4.6 Vistas y navegación
5. Pruebas
   5.1 Casos de prueba funcionales
   5.2 Pruebas automatizadas
   5.3 Control de calidad (Pint)
6. Despliegue
   6.1 Preparación del servidor
   6.2 Migración de datos
   6.3 Puesta en producción
7. Documentación
   7.1 Memoria descriptiva
   7.2 Manual de usuario
   7.3 Documentación técnica
```

---

## 42. Recursos y estimación de costos

### 42.1 Recursos humanos

| Rol | Cantidad | Dedicación |
|---|---|---|
| Líder / Analista | 1 | [COMPLETAR] |
| Desarrollador backend | 1 | [COMPLETAR] |
| Desarrollador frontend | 1 | [COMPLETAR] |
| QA / Testers | 1 | [COMPLETAR] |
| Asesor / Docente | 1 | [COMPLETAR] |

### 42.2 Recursos tecnológicos

| Recurso | Costo estimado | Observación |
|---|---|---|
| Servidor / hosting | [COMPLETAR] | VPS o servidor institucional |
| Dominio | [COMPLETAR] | Subdominio institucional |
| Certificado SSL | [COMPLETAR] | Let's Encrypt (gratuito) |
| Licencias | S/ 0.00 | Laravel y PHP son de código abierto |
| Base de datos MySQL | [COMPLETAR] | Incluida en el servidor |

### 42.3 Presupuesto total estimado

**[COMPLETAR: monto en moneda local]** — Desglosar según la tabla anterior.

---

## 43. Matriz de responsabilidades (RACI)

| Actividad | Líder | Backend | Frontend | QA | Asesor |
|---|---|---|---|---|---|
| Levantamiento de requisitos | A/R | C | C | I | A |
| Diseño de base de datos | A/R | R | I | I | C |
| Implementación de modelos | A | R | I | I | I |
| Implementación de vistas | A | C | R | I | I |
| Pruebas funcionales | A | C | C | R | I |
| Despliegue | R | C | I | C | A |
| Documentación | R | C | C | C | A |

**Leyenda:** R = Responsable · A = Aprobador · C = Consultado · I = Informado.

---

## 44. Gestión de riesgos

| ID | Riesgo | Prob. | Impacto | Estrategia | Responsable |
|---|---|---|---|---|---|
| R-01 | Cambios de requisitos durante el desarrollo | Media | Alto | Control de cambios y priorización | Líder |
| R-02 | Fallas de integración por duplicidad de tablas de cursos | Alta | Alto | Unificar esquema antes de producción | Backend |
| R-03 | Pérdida de datos por falta de respaldo | Baja | Crítico | Respaldo diario automatizado | Infraestructura |
| R-04 | Resistencia de docentes al cambio | Media | Medio | Capacitación y manual de usuario | Líder |
| R-05 | Incumplimiento de protección de datos | Media | Alto | Auth, HTTPS, política de retención | Seguridad |
| R-06 | Degradación del rendimiento por crecimiento de datos | Media | Medio | Paginación e índices | Backend |
| R-07 | Indisponibilidad del servidor | Baja | Alto | Monitorización y DRP | Infraestructura |
| R-08 | Dependencia de un CDN externo para CSS | Media | Bajo | Compilar Tailwind localmente (hecho en v1.1) | Frontend |

---

## 45. Indicadores de gestión (KPI)

| Indicador | Meta | Fórmula |
|---|---|---|
| Cobertura de requisitos | 100 % | RF implementados / RF totales |
| Tasa de defectos por fase | < 5 % | Defectos encontrados / casos ejecutados |
| Disponibilidad del sistema | ≥ 99 % | (Horas disponibles / horas totales) × 100 |
| Tiempo medio de respuesta | < 2 s | Promedio de latencia de `/asistencias` |
| Cumplimiento del cronograma | ≥ 90 % | Actividades completadas a tiempo / total |
| Cobertura de pruebas | ≥ 60 % | Líneas cubiertas / líneas totales |

---
---

# PARTE VIII — CIERRE Y ANEXOS

## 46. Hallazgos de auditoría y deuda técnica

Esta sección conserva el diagnóstico original: documenta las desviaciones detectadas entre el diseño declarado y el código real, con impacto y recomendación concreta. **Estado actual (v1.1):** los 15 hallazgos ya fueron corregidos y verificados; la tabla de resolución y las evidencias están en el capítulo 52.

**Tabla 10 — Hallazgos de auditoría**

| ID | Hallazgo | Ubicación | Impacto | Recomendación | Prioridad |
|---|---|---|---|---|---|
| **H-01** | El modelo `Course` usa la tabla `cursos`, pero la FK `attendances.course_id` referencia `courses` | `Course.php`, migración `attendances` | Relación `$attendance->course` puede devolver valores incorrectos o vacíos | Unificar en una sola tabla; actualizar modelo y FK | **Crítica** |
| **H-02** | Existen dos migraciones que crean tablas de cursos (`courses` y `cursos`) | `database/migrations/` | Esquema redundante, confusión y datos duplicados | Eliminar una migración y migrar los datos | **Crítica** |
| **H-03** | `crear_asistencia.blade.php` usa `$course->name`, pero el modelo expone `nombre` | Vista de creación | Los option del selector de cursos salen en blanco | Cambiar a `$course->nombre` | **Alta** |
| **H-04** | `AttendanceSeeder` usa `code`/`name` en lugar de `codigo`/`nombre` | `AttendanceSeeder.php` | Error SQL "column not found" al sembrar | Ajustar las claves a las columnas reales | **Alta** |
| **H-05** | `AttendanceSeeder` no es invocado desde `DatabaseSeeder` | `DatabaseSeeder.php` | Los datos de asistencia de prueba no se crean | Añadir `$this->call(AttendanceSeeder::class);` | **Media** |
| **H-06** | Ninguna ruta exige autenticación | `routes/web.php` | Cualquier visitante puede ver y modificar datos | Agrupar rutas con `middleware('auth')` | **Crítica** |
| **H-07** | Contraseña por defecto fija `password123` | `StudentController@store`, seeder | Violación de buenas prácticas y normativa de datos | Generar contraseña aleatoria y forzar cambio | **Alta** |
| **H-08** | El estado se muestra siempre en verde en la tabla | `asistencias.blade.php` | "Falta" y "Presente" son visualmente idénticos | Mapear colores: verde/ámbar/rojo/azul | **Media** |
| **H-09** | `latest()->get()` sin paginación en asistencias | `AttendanceController@index` | Degradación del rendimiento con muchos registros | Usar `paginate(15)` | **Media** |
| **H-10** | Tailwind cargado desde CDN pese a tener Vite instalado | Todas las vistas | Dependencia externa, CSS no optimizado | Migrar a `@vite(['resources/css/app.css','resources/js/app.js'])` | **Media** |
| **H-11** | Mensajes `with('success')` no se renderizan | Controladores y vistas | El usuario no ve la confirmación | Añadir bloque `@if(session('success'))` en un layout | **Media** |
| **H-12** | `APP_NAME=Laravel`, `APP_LOCALE=en` | `.env`, `.env.example` | Interfaz y correos en inglés | Configurar nombre e idioma español | **Baja** |
| **H-13** | Rutas declaradas manualmente en dos módulos y con `resource` en el tercero | `routes/web.php` | Inconsistencia de estilo | Uniformizar con `Route::resource` | **Baja** |
| **H-14** | Solo existen los tests de ejemplo de Laravel | `tests/` | Sin protección ante regresiones | Incorporar las pruebas del capítulo 34 | **Alta** |
| **H-15** | No se valida existencia de `user_id`/`course_id` en store/update | `AttendanceController` | FK inválidas → error 500 en vez de error de validación | Añadir reglas `exists:users,id` y `exists:courses,id` | **Media** |

### 46.1 Plan de remediación sugerido

| Orden | Hallazgos | Momento |
|---|---|---|
| 1 | H-01, H-02, H-04, H-15 | Antes de cualquier carga real de datos |
| 2 | H-03, H-05, H-06, H-07, H-14 | Antes del despliegue a producción |
| 3 | H-08, H-09, H-10, H-11 | Primera iteración de mejoras |
| 4 | H-12, H-13 | Mantenimiento rutinario |

### 46.2 Corrección aplicada a H-01 y H-02

La decisión final fue conservar la nomenclatura española ya usada por el modelo y las vistas, no migrar a inglés:

```php
// 1) Se eliminó la migración duplicada create_courses_table.php.
// 2) Se renombró la migración de cursos para que se ejecute antes que attendances.

class Course extends Model
{
    protected $table = 'cursos';

    protected $fillable = ['codigo', 'nombre', 'ciclo'];
}

// 3) attendance migration:
$table->foreignId('course_id')
      ->constrained('cursos')
      ->onDelete('cascade');

// 4) Controladores, seeders, vistas y validación exists usan 'cursos'
//    con las columnas codigo / nombre / ciclo.
```

---

## 47. Resultados y logros

Al cierre de la fase de implementación se han alcanzado los siguientes resultados concretos, verificables en el repositorio:

| Objetivo | Resultado | Evidencia |
|---|---|---|
| OE-1 Acceso administrativo | ✔ | `/login`, middleware `auth` + `admin`, cambio de clave y límite de intentos |
| OE-2 Modelado de entidades | ✔ | 3 modelos Eloquent + 4 migraciones de negocio |
| OE-3 CRUD de cursos | ✔ | `CourseController` con 6 métodos y 3 vistas |
| OE-4 CRUD de estudiantes | ✔ | `StudentController` con 6 métodos y 3 vistas |
| OE-5 Registro de asistencias | ✔ | `AttendanceController` con 6 métodos y 3 vistas |
| OE-6 Filtros combinables | ✔ | 3 filtros en `index()` + paginación |
| OE-7 Interfaz responsiva | ✔ | 13 vistas Blade con Tailwind compilado por Vite |
| OE-8 Plan de pruebas | ✔ | Capítulos 32–34 y 28 pruebas automatizadas |
| OE-9 Auditoría | ✔ | 15 hallazgos documentados y 15 corregidos |

**Métricas del código:**

| Métrica | Valor |
|---|---|
| Controladores | 5 (incluye el base y `AuthController`) |
| Modelos | 3 |
| Migraciones de negocio | 4 (+3 del framework) |
| Seeders | 2 |
| Vistas Blade | 13 |
| Rutas HTTP | 24 |
| Reglas de validación declaradas | 25+ |
| Pruebas automatizadas | 28 (82 aserciones) |

---

## 48. Conclusiones

1. La adopción de Laravel permitió construir los tres módulos con un código ordenado, coherente y fácil de extender, apoyándose en convenciones como Eloquent, Blade y las migraciones.
2. El núcleo funcional del sistema —registro, filtros combinables, edición y eliminación de asistencias— está implementado y cubre los requisitos RF-01 a RF-08.
3. La separación por módulos (asistencias, estudiantes, cursos) facilita la mantención y la incorporación futura de nuevos actores.
4. El riesgo estructural de la duplicidad de tablas de cursos quedó eliminado: existe un único esquema `cursos` y la llave foránea de asistencias apunta a él (H-01, H-02).
5. La seguridad fue reforzada con login obligatorio, middleware `auth` + `admin`, límite de intentos, contraseñas temporales aleatorias y cambio de clave (H-06, H-07).
6. La interfaz es consistente, responsiva y usa Tailwind compilado localmente, con colores diferenciados por estado y mensajes de sesión visibles (H-08, H-10, H-11).
7. La documentación aquí presentada cubre el ciclo completo de vida del software y sirve como base para la operación, el mantenimiento y futuras ampliaciones.

---

## 49. Recomendaciones

### 49.1 Prioritarias (pendientes antes de producción)

1. Configurar `APP_DEBUG=false`, HTTPS y respaldos automáticos.
2. Rotar la credencial inicial del administrador inmediatamente después del primer ingreso.
3. Ejecutar `composer audit` en el pipeline de despliegue (actualmente sin avisos).
4. Medir cobertura real con Xdebug/PCOV y elevarla al ≥ 60 %.

### 49.2 Mejoras funcionales pendientes

5. Implementar exportación a Excel/PDF de los filtros aplicados.
6. Registrar auditoría de cambios (quién, cuándo, valor anterior y nuevo).
7. Notificar por correo a los estudiantes cuando se registre una falta.

### 49.3 Mejoras técnicas pendientes

8. Extraer las validaciones a `FormRequest` y los filtros a scopes de Eloquent.
9. Configurar CI con GitHub Actions para Pint + PHPUnit.
10. Sustituir el enlace de credencial de demostración por un correo de bienvenida en producción.

---

## 50. Referencias bibliográficas

1. Laravel. (2026). *Laravel 13 Documentation*. https://laravel.com/docs/13.x
2. Laravel. (2026). *Laravel Boost — AI Development*. https://laravel.com/docs/ai
3. PHP Group. (2026). *PHP Manual 8.3*. https://www.php.net/manual/es/
4. Tailwind Labs. (2026). *Tailwind CSS 4 Documentation*. https://tailwindcss.com/docs
5. Vite. (2026). *Guía de inicio*. https://vite.dev/guide/
6. PHPUnit. (2026). *Documentation*. https://docs.phpunit.de/
7. Sommerville, I. (2016). *Ingeniería de software* (10.ª ed.). Pearson.
8. Pressman, R. S. (2019). *Ingeniería de software: un enfoque práctico* (8.ª ed.). McGraw-Hill.
9. Jacobson, I., Booch, G., & Rumbaugh, J. (1999). *El proceso unificado de desarrollo de software*. Addison-Wesley.
10. Ministerio de Justicia y Derechos Humanos. (2017). *Ley N.º 29733 — Ley de Protección de Datos Personales*. Perú.
11. Ministerio de Educación. (2016). *Ley N.º 30512 — Ley de Institutos y Escuelas de Educación Superior Tecnológica*. Perú.
12. Ministerio de Educación. (2016). *Ley N.º 28044 — Ley General de Educación*. Perú.
13. Fielding, R. T. (2000). *Architectural Styles and the Design of Network-based Software Architectures* (Tesis doctoral). UC Irvine.
14. Fowler, M. (2002). *Patterns of Enterprise Application Architecture*. Addison-Wesley.
15. Gamma, E., Helm, R., Johnson, R., & Vlissides, J. (1994). *Design Patterns: Elements of Reusable Object-Oriented Software*. Addison-Wesley.

---

## 51. Anexos

### Anexo A — Comandos de verificación rápida

```bash
php -v                          # Verificar PHP
composer -V                     # Verificar Composer
php artisan route:list          # Listar las 24 rutas
php artisan migrate:fresh --seed # Recrear BD con administrador y datos de prueba
php artisan test                # Ejecutar las 28 pruebas
vendor/bin/pint --format agent  # Aplicar estilo Pint
npm run build                   # Compilar Tailwind/Vite
composer audit                  # Auditoría de dependencias (sin avisos)
```

### Anexo B — Datos de prueba

| Entidad | Valor |
|---|---|
| Administrador | Administrador IESTP |
| Correo del administrador | admin@iestp.edu.pe |
| Contraseña inicial | Admin12345! (definida por `ADMIN_PASSWORD`; cambiar tras el ingreso) |
| Estudiante | Juan Pérez Quispe |
| Correo del estudiante | estudiante@tec.edu.pe |
| Contraseña del estudiante | Estudiante123! (sólo demostración) |
| Curso | APW-101 — Arquitectura y Programación Web / IV Semestre |
| Estado inicial | Presente |

> Las credenciales de demostración se muestran en `/login` únicamente cuando `APP_ENV=local`.

### Anexo C — Formato de acta de instalación (plantilla)

```
INSTITUTO: [COMPLETAR]
FECHA: [COMPLETAR]
SERVIDOR: [COMPLETAR]
VERSION DESPLEGADA: 1.0
RESPONSABLE DE INSTALACIÓN: [COMPLETAR]
CHECKLIST: Ver capítulo 36.2
OBSERVACIONES: [COMPLETAR]
FIRMA: _______________________________
```

### Anexo D — Glosario de comandos Artisan usados

| Comando | Descripción |
|---|---|
| `php artisan serve` | Inicia servidor de desarrollo |
| `php artisan migrate` | Ejecuta migraciones pendientes |
| `php artisan migrate:fresh --seed` | Recrea la BD y siembra datos |
| `php artisan db:seed --class=AttendanceSeeder` | Ejecuta un seeder específico |
| `php artisan make:controller` | Genera un controlador |
| `php artisan make:migration` | Genera una migración |
| `php artisan tinker` | REPL para probar modelos |
| `php artisan down` / `up` | Modo mantenimiento |

### Anexo E — Mapa de trazabilidad objetivo → código

| Objetivo | Requisito | Caso de uso | Controlador | Vista |
|---|---|---|---|---|
| OE-3 | RF-09 a RF-11 | CU-05 | `CourseController` | `cursos/*` |
| OE-4 | RF-12, RF-13 | CU-06 | `StudentController` | `estudiantes/*` |
| OE-5 | RF-01 a RF-05 | CU-01, CU-03, CU-04 | `AttendanceController` | `asistencias`, `crear_*`, `editar_*` |
| OE-6 | RF-06 a RF-08 | CU-02 | `AttendanceController@index` | `asistencias` |

---

## 52. Correcciones aplicadas y estado final

Este capítulo registra la versión 1.1 del sistema, resultante de la solicitud de arreglar dominio, rutas, login de administrador y hallazgos de auditoría. Todo lo descrito aquí fue verificado con migración limpia, suite de pruebas, build de assets y auditoría de dependencias.

### 52.1 Decisión de dominio

Se conservó como esquema canónico la tabla **`cursos`** con columnas **`codigo`, `nombre`, `ciclo`**, porque era la nomenclatura ya usada por el modelo `Course`, los controladores y las vistas. Se eliminó la migración duplicada de `courses`, se reordenó la migración de cursos antes que la de asistencias y la llave foránea quedó declarada como:

```php
$table->foreignId('course_id')->constrained('cursos')->onDelete('cascade');
```

El modelo `Attendance::course()` y la regla `exists:cursos,id` quedaron alineados con esa decisión.

### 52.2 Acceso administrativo

- `/login` es la única ruta pública; al ingresar se redirige a `/asistencias`.
- Todas las rutas de asistencias, estudiantes, cursos y cambio de clave usan `middleware(['auth', 'admin'])`.
- `EnsureUserIsAdmin` verifica el campo `is_admin`, cierra sesiones inválidas y redirige al login con un mensaje de error.
- `RateLimiter::for('login', ...)` limita a **5 intentos por minuto**, con clave correo + IP.
- El administrador inicial se crea desde `DatabaseSeeder` usando `config('admin.email')` y `config('admin.password')`.
- El cambio de contraseña valida la clave actual, mínimo 8 caracteres y confirmación.
- Las credenciales de demostración se muestran en el login sólo bajo `APP_ENV=local`.

### 52.3 Resolución de hallazgos

**Tabla 10-bis — Estado final de los hallazgos**

| ID | Corrección aplicada | Evidencia |
|---|---|---|
| **H-01** | `Attendance::course()` apunta al modelo `Course` y la FK referencia `cursos` | Migración `create_attendances_table.php`, modelo `Attendance.php` |
| **H-02** | Se eliminó la migración `courses`; queda una sola tabla de cursos | `database/migrations/` |
| **H-03** | El selector usa `$course->codigo` y `$course->nombre` | `crear_asistencia.blade.php`, `editar_asistencia.blade.php` |
| **H-04** | Seeder usa `codigo`, `nombre` y `ciclo` | `AttendanceSeeder.php` |
| **H-05** | `DatabaseSeeder` invoca `AttendanceSeeder` y crea el administrador | `DatabaseSeeder.php` |
| **H-06** | Login + middleware `auth` + middleware `admin` en todas las rutas sensibles | `routes/web.php`, `bootstrap/app.php`, `EnsureUserIsAdmin.php` |
| **H-07** | Contraseña aleatoria de 16 caracteres para estudiantes, mostrada una sola vez | `StudentController.php` |
| **H-08** | Colores por estado: verde, ámbar, rojo y azul | `asistencias.blade.php` |
| **H-09** | Listado paginado a 15 registros, conservando filtros con `withQueryString()` | `AttendanceController@index` |
| **H-10** | Tailwind compilado con Vite; CDN eliminado | Layouts Blade, `vite.config.js`, `npm run build` |
| **H-11** | Layout maestro renderiza `success`, `error` y errores de validación | `layouts/app.blade.php`, `layouts/auth.blade.php` |
| **H-12** | `APP_NAME="Control de Asistencia IESTP"`, `APP_LOCALE=es`, `APP_FAKER_LOCALE=es_PE` | `.env`, `.env.example`, `config/app.php` |
| **H-13** | Los tres módulos usan `Route::resource` coherente y parámetros nominales | `routes/web.php` |
| **H-14** | 28 pruebas funcionales de autenticación, roles, validación, CRUD y filtros | `tests/Feature/*.php` |
| **H-15** | Reglas `exists`, `Rule::in`, unicidad compuesta e índice único en BD | `AttendanceController.php`, migración de índice |

### 52.4 Cambios adicionales de calidad

- Se añadió el índice único `(user_id, course_id, date)` para impedir asistencias duplicadas por día.
- El listado de estudiantes excluye a los administradores y sus rutas de edición/eliminación no permiten modificar una cuenta `is_admin = true`.
- Las asistencias sólo aceptan `user_id` de usuarios con `is_admin = false`.
- Se centralizaron los estados de negocio en `AttendanceController::STATUSES`.
- Se activaron las extensiones PHP `pdo_sqlite`, `sqlite3` y `fileinfo` necesarias para migraciones, pruebas y Composer.
- Se actualizaron paquetes Symfony afectados por cinco avisos CVE; `composer audit` terminó sin avisos.
- Se instaló Laravel Boost y se generaron las guías y habilidades de proyecto en `CLAUDE.md` y `.claude/`.

### 52.5 Evidencias de verificación

| Comando | Resultado |
|---|---|
| `php artisan migrate:fresh --seed --force` | 7 migraciones ejecutadas y sembrado correcto |
| `php artisan test --compact` | **28 pruebas, 82 aserciones, 100 % aprobadas** |
| `php artisan route:list --except-vendor -v` | 24 rutas; área protegida con `web`, `auth`, `admin` |
| `npm run build` | Build de Vite/Tailwind correcto, sin advertencias |
| `composer audit` | Sin vulnerabilidades conocidas |
| `vendor/bin/pint --format agent` | Estilo aplicado a los archivos PHP modificados |

### 52.6 Puesta en marcha

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite   # si se usa SQLite local
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

Ingrese en `http://localhost:8000/login` con `admin@iestp.edu.pe` / `Admin12345!` (sólo entorno local). En producción, sobrescriba `ADMIN_EMAIL` y `ADMIN_PASSWORD`, cambie la clave tras el primer ingreso, configure `APP_DEBUG=false` y active HTTPS.

---

**Fin del documento.**

> Los archivos entregables son `docs/DOCUMENTACION_PROYECTO.md` (fuente) y `docs/DOCUMENTACION_PROYECTO.docx` (versión Word). Si el índice automático de Word no muestra el capítulo 52, seleccione todo con `Ctrl + A` y actualice con `F9`.


