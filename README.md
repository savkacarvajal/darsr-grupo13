# DARSR — Sistema de Gestión de Migración Segura (TecnoNorte → AWS)

Sistema web que automatiza la gestión de la migración segura de la infraestructura on premise
de **TecnoNorte** hacia **AWS**, basado en un Sistema de Gestión de Seguridad de la Información
(SGSI) y una matriz de riesgos **R = P × I** (ISO/IEC 27001:2022).

**Asignatura:** Diseño de Arquitectura de Redes Seguras — INACAP La Serena
**Docente:** Daniel Ruz Moreno
**Grupo:** 13
**Integrantes:** Savka Carvajal · Carlos Villarroel · Esteban Ardiles

- **Sistema publicado (Cloudflare Pages):** https://darsr-grupo13.pages.dev
- **Repositorio (GitHub):** https://github.com/savkacarvajal/darsr-grupo13
- **Datos del proyecto:** [`/data/proyecto-grupo13.json`](data/proyecto-grupo13.json)
- **Tienda migrada en AWS:** https://44.220.15.124 (certificado autofirmado: Avanzado → Continuar)
- **Informe y defensa:** [`informe-y-defensa/`](informe-y-defensa/) — documento técnico PDF generado por el sistema, guion de la defensa y checklist contra la pauta

> Nomenclatura del grupo 13: repo `darsr-grupo13`, subdominio `darsr-grupo13.pages.dev`,
> datos `/data/proyecto-grupo13.json`, base `darsr_g13`, VPC `10.13.0.0/16` y riesgos `R-G13-XX`.

---

## Módulos del sistema

| # | Módulo | Función |
|---|---|---|
| ① | Resumen | Indicadores automáticos: activos, riesgos por nivel, controles definidos y verificados, avance de la migración, pruebas aprobadas y riesgos sobre el criterio (inherente y residual), con avisos de datos faltantes |
| ② | Alcance | Alcance del SGSI, objetivos de la migración y criterio de aceptación del riesgo |
| ③ | Especificaciones | Zonas de red, equipos con direccionamiento, componentes de la tienda y de la base de datos, con la falencia detectada en cada uno |
| ④ | Inventario | Activos con tipo, zona, IP, servicio, clasificación y responsable |
| ⑤ | Identificación | Amenazas y vulnerabilidades por activo, con su evidencia (archivo y línea del código o especificación) |
| ⑥ | Matriz | R = P × I, nivel con su acción, justificación obligatoria de P e I con fuente de datos, priorización automática y matriz de calor 5×5 |
| ⑦ | Tratamiento | Opción de tratamiento y uno o más controles elegidos del catálogo completo del Anexo A ISO/IEC 27001:2022 (93 controles), con residual esperado |
| ⑧ | Migración | Plan por etapas con estado, arquitectura AWS, responsabilidad compartida y evidencias (IDs de recursos y capturas) |
| ⑨ | Verificación | Pruebas con método, resultado esperado y obtenido; estado de verificación por riesgo, comparación inherente vs. residual vs. criterio, nuevo tratamiento obligatorio si queda sobre el umbral y matrices de calor inherente/residual |
| ⑩ | Política | Política general por elementos (objetivo, alcance, roles, marco normativo, lineamientos, sanciones, ciclo de revisión), políticas específicas on premise / on cloud y trazabilidad riesgo → política calculada |
| ⑪ | Documento | Generación automática del documento técnico en PDF (estructura 0–9 de la pauta) |

Persistencia en el navegador (**localStorage**) + **exportación/importación JSON**.

---|---|---|
| ① | Resumen | Indicadores calculados automáticamente (activos, riesgos por nivel, controles, avance, riesgos sobre criterio) |
| ② | Alcance | Alcance del SGSI, objetivos y criterio de aceptación del riesgo |
| ③ | Inventario | Activos con tipo, zona, IP, servicio, clasificación y responsable |
| ④ | Identificación | Amenazas y vulnerabilidades por activo, con su evidencia |
| ⑤ | Matriz | Cálculo R = P × I, clasificación, matriz de calor 5×5 y priorización |
| ⑥ | Tratamiento | Opción de tratamiento + control del Anexo A ISO/IEC 27001:2022 y riesgo residual |
| ⑦ | Migración | Plan por etapas, arquitectura AWS, responsabilidad compartida y evidencias |
| ⑧ | Verificación | Resultados de pruebas y comparación residual vs. inherente |
| ⑨ | Política | Política general + políticas específicas (on premise / on cloud) |
| ⑩ | Documento | Generación automática del documento técnico en PDF |

Persistencia en el navegador (**localStorage**) + **exportación/importación JSON**.

---

## Escala de cálculo (Guía Didáctica)

**Riesgo = Probabilidad × Impacto** (1 a 5 cada uno).

| Nivel | Probabilidad (P) | Impacto (I) |
|---|---|---|
| 1 | Menos de 1 ataque al año en el sector | Menos de 50 usuarios, datos no clasificados |
| 2 | 1–2 ataques al año, vulnerabilidades menores | 50–500 usuarios, datos internos |
| 3 | 3–5 ataques al año, vulnerabilidades conocidas | 500–5.000 usuarios, datos personales |
| 4 | 6–10 ataques al año, intentos documentados | 5.000–50.000 usuarios, datos financieros o sistemas críticos |
| 5 | Más de 10 ataques al año o intentos activos | Más de 50.000 usuarios, operación paralizada o violación legal |

| Nivel de riesgo | Rango R | Acción |
|---|---|---|
| Bajo | 1 – 5 | Monitorear |
| Medio | 6 – 9 | Mejorar controles |
| Alto | 10 – 16 | Intervenir pronto |
| Crítico | 17 – 25 | Intervenir ya |

**Criterio de aceptación:** riesgo residual ≤ 9 aceptable; Alto/Crítico (> 9) obligan a tratar.

---

## Registro de validación (casos de prueba)

| Probabilidad | Impacto | Resultado esperado | Resultado obtenido |
|---|---|---|---|
| 4 | 5 | 20 · Crítico | ✔ 20 · Crítico |
| 2 | 3 | 6 · Medio | ✔ 6 · Medio |
| 3 | 5 | 15 · Alto | ✔ 15 · Alto |
| 4 | 4 | 16 · Alto | ✔ 16 · Alto |
| 1 | 5 | 5 · Bajo | ✔ 5 · Bajo |

---

## Modificaciones respecto de la actividad práctica

La actividad práctica (matriz de riesgos de CoopAndes Digital) pedía un `index.html` con formulario
de riesgos, cálculo R = P × I con color y acción, tabla ordenada, matriz de calor 5×5, control
propuesto y riesgo residual. El grupo no conservó un repositorio de esa actividad, por lo que este
sistema se construyó cumpliendo esos requisitos base y ampliándolos así:

- De una vista de matriz a **11 módulos** navegables de un SGSI aplicados al caso **TecnoNorte**.
- **Especificaciones del caso** cargadas en el sistema (topología, tienda y base de datos) con la falencia de cada componente.
- **Justificación obligatoria de P e I** con fuente de datos (OWASP, CWE, CIS, AWS, Ley 21.719), con aviso si falta.
- **Priorización automática** (R, luego impacto, luego probabilidad) y acción por nivel.
- **Catálogo completo del Anexo A ISO/IEC 27001:2022** (93 controles) con selección múltiple por riesgo.
- **Módulo de migración** con etapas, arquitectura AWS, responsabilidad compartida y evidencias con capturas.
- **Verificación** con resultado esperado vs. obtenido; un riesgo solo cuenta como verificado cuando todas sus pruebas están aprobadas, y si queda sobre el umbral exige un nuevo tratamiento.
- **Matrices de calor inherente y residual** lado a lado.
- **Política** estructurada por elementos con **trazabilidad riesgo → política** calculada.
- **Panel de resumen** con indicadores y avisos de datos faltantes.
- **Documento técnico en PDF** generado desde los datos con la estructura mínima de la pauta.
- **Exportación/importación JSON** y persistencia en `localStorage`.

---

## Despliegue en Cloudflare Pages

1. Subir este repositorio a GitHub como `darsr-grupo13` (público).
2. En Cloudflare → **Workers & Pages** → crear aplicación de tipo **Pages** e importar el repositorio.
3. Configurar **sin framework**, **sin comando de build**, directorio raíz como salida.
4. Nombre del proyecto: `darsr-grupo13` → URL pública `https://darsr-grupo13.pages.dev`.
5. Cada `push` actualiza el sitio automáticamente.

## Migración a AWS (punto 3)

Todo se crea con un comando desde **AWS CloudShell** (AWS Academy Learner Lab, `us-east-1`):

```bash
git clone https://github.com/savkacarvajal/darsr-grupo13.git && cd darsr-grupo13
./infra/aws/verificar-academy.sh            # qué permite el lab (MFA, IAM, Budgets, CloudTrail, EBS)
ADMIN_IP=<IP pública del administrador> ./infra/aws/desplegar.sh
./infra/aws/verificar.sh                    # pruebas del punto 4 → infra/aws/resultados-verificacion.txt
./infra/aws/destruir.sh                     # borra todo (para redesplegar desde cero)
```

| Archivo | Contenido |
|---|---|
| `infra/aws/plantilla.yaml` | VPC 10.13.0.0/16, subredes 10.13.1.0/24 (web) y 10.13.2.0/24 (BD), IGW, tablas de rutas, endpoint S3, Security Groups, EC2 web y BD con EBS cifrado |
| `infra/aws/trail.yaml` | CloudTrail con bucket S3 cifrado (stack aparte por si el lab lo bloquea) |
| `tienda/web/` | Tienda corregida (el commit anterior contiene la versión original del docente) |
| `tienda/bd/endurecimiento.sql` | Usuario `app` con `SELECT, INSERT, UPDATE` solo sobre `darsr_g13` y desde la subred web |

Las contraseñas (BD y panel admin) se generan al azar en cada despliegue y quedan solo en
`infra/aws/salida.env` dentro de CloudShell (ignorado por git).

### Correcciones de la tienda

| Riesgo | Corrección |
|---|---|
| R-G13-01 | Buscador con consulta parametrizada (`prepare` + `bind_param`) |
| R-G13-02 | `admin.php` con login, contraseña con hash, regeneración de sesión y bloqueo tras 5 intentos; enlace quitado del menú público |
| R-G13-03 | Directorio `backup/` eliminado; Apache niega `*.bak`, `*.sql`, archivos ocultos y el listado de directorios |
| R-G13-04 | Credenciales en `/etc/tienda/secreto.php` (fuera del webroot, 640 root:apache), no en el código |
| R-G13-05 | Base restaurada sin `GRANT ALL ON *.*`; usuario de mínimo privilegio |
| R-G13-07 | HTTPS (TLS 1.2/1.3) y redirección 80 → 443 |
| R-G13-08 | Errores genéricos al usuario y detalle solo en el log; `display_errors` y `expose_php` desactivados |
| R-G13-10 | Eventos de seguridad (logins, CSRF inválido) en el log de Apache + CloudTrail |
| R-G13-15 | Validación de nombre, RUT (dígito verificador), correo, teléfono y dirección |
| R-G13-16 | Cookie `Secure; HttpOnly; SameSite=Strict` y token CSRF en todos los formularios |
| R-G13-17 | Pedido en transacción con `SELECT … FOR UPDATE` y descuento de stock solo si alcanza |

## Uso local

Abrir `index.html` en cualquier navegador (Firefox o Chrome). No requiere servidor ni dependencias.

## Estructura

```
darsr-grupo13/
├── index.html                  # Sistema completo (HTML + CSS + JS, sin backend)
├── data/
│   └── proyecto-grupo13.json   # Datos del proyecto (export del sistema)
├── evidencias/                 # Capturas de la implementación y de las pruebas
├── infra/aws/                  # CloudFormation y scripts de despliegue/verificación
├── informe-y-defensa/          # PDF generado por el sistema, guion de la defensa y checklist
├── tienda/                     # Tienda TecnoNorte corregida (web/ y bd/)
└── README.md
```
