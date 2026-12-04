<div align="center">

# 🛡️ DARSR · Migración Segura TecnoNorte → AWS

**Sistema de Gestión de Riesgos (SGSI) que automatiza la migración segura de una infraestructura on premise a AWS**

Diseño de Arquitectura de Redes Seguras · INACAP La Serena · Docente: Daniel Ruz Moreno

**Grupo 13** — Savka Carvajal · Carlos Villarroel · Esteban Ardiles

[![Sistema](https://img.shields.io/badge/Sistema-darsr--grupo13.pages.dev-F38020?style=for-the-badge&logo=cloudflare&logoColor=white)](https://darsr-grupo13.pages.dev)
[![Tienda en AWS](https://img.shields.io/badge/Tienda-AWS%20us--east--1-232F3E?style=for-the-badge&logo=amazonwebservices&logoColor=white)](https://44.220.15.124)
[![Informe](https://img.shields.io/badge/Informe-PDF%20generado-C8102E?style=for-the-badge&logo=adobeacrobatreader&logoColor=white)](informe-y-defensa/DARSR_G13_documento_tecnico.pdf)

![ISO 27001:2022](https://img.shields.io/badge/ISO%2FIEC-27001%3A2022-1f2a44)
![NIST CSF 2.0](https://img.shields.io/badge/NIST%20CSF-2.0-1f2a44)
![Ley 21.663](https://img.shields.io/badge/Ley-21.663-1f2a44)
![Ley 21.719](https://img.shields.io/badge/Ley-21.719-1f2a44)
![CloudFormation](https://img.shields.io/badge/IaC-CloudFormation-FF9900)

</div>

---

## 📌 Enlaces rápidos

| | |
|---|---|
| 🌐 **Sistema publicado** | https://darsr-grupo13.pages.dev |
| 🛒 **Tienda migrada en AWS** | https://44.220.15.124 — certificado autofirmado: *Avanzado → Continuar* |
| 📄 **Documento técnico (PDF)** | [`informe-y-defensa/DARSR_G13_documento_tecnico.pdf`](informe-y-defensa/DARSR_G13_documento_tecnico.pdf) |
| 🎤 **Guion de la defensa** | [PDF](informe-y-defensa/guion-defensa.pdf) · [texto](informe-y-defensa/guion-defensa.md) |
| ✅ **Checklist contra la pauta** | [`informe-y-defensa/checklist-pauta.md`](informe-y-defensa/checklist-pauta.md) |
| 🗂️ **Datos del proyecto** | [`data/proyecto-grupo13.json`](data/proyecto-grupo13.json) |

> **Nomenclatura del grupo 13:** repo `darsr-grupo13` · subdominio `darsr-grupo13.pages.dev` · base `darsr_g13` · VPC `10.13.0.0/16` · riesgos `R-G13-XX`.

---

## 📊 Estado del proyecto

<div align="center">

| 17 riesgos | 12 sobre el criterio (inherente) | **0** sobre el criterio (residual) | 6/6 etapas | 14/15 pruebas |
|:---:|:---:|:---:|:---:|:---:|
| 7 críticos · 5 altos · 5 medios | R > 9 antes de tratar | tras el tratamiento | migración completada | 1 fallida justificada* |

</div>

<sub>\* AWS Academy no permite MFA en la cuenta root ni crear usuarios IAM. Se documenta en R-G13-11 con control compensatorio (credenciales temporales, CloudTrail y AWS Budgets); su residual queda en 8, bajo el umbral de 9.</sub>

![Panel de resumen del sistema](evidencias/sistema-resumen.png)

---

## 🏗️ Arquitectura en AWS

```mermaid
flowchart LR
    U([👤 Cliente<br/>Internet]) -- "HTTPS 443<br/>(80 → 301)" --> IGW
    A([🧑‍💻 Administración<br/>IP autorizada]) -. "SSH 22<br/>solo llave" .-> IGW

    subgraph AWS["☁️ AWS us-east-1 · VPC 10.13.0.0/16"]
        IGW[Internet Gateway]
        subgraph PUB["Subred pública 10.13.1.0/24"]
            WEB["🖥️ EC2 web · t3.micro<br/>Apache + PHP 8.3<br/>IP elástica 44.220.15.124"]
        end
        subgraph PRIV["Subred privada 10.13.2.0/24 · sin ruta a Internet"]
            BD[("🗄️ EC2 BD · t3.micro<br/>MariaDB · darsr_g13<br/>sin IP pública")]
        end
        S3E[Endpoint S3<br/>paquetes]
        CT[📜 CloudTrail]
        BG[💰 Budgets USD 5]
    end

    IGW --> WEB
    WEB -- "3306 solo desde SG web<br/>usuario app: SELECT/INSERT/UPDATE" --> BD
    BD -.-> S3E
```

| Control | Implementación |
|---|---|
| 🔒 Security Groups | Web: 80/443 desde Internet, 22 solo IP admin · BD: 3306 y 22 solo desde el SG web |
| 🗄️ Base de datos | Subred privada, sin IP pública, MariaDB escucha solo en la IP privada |
| 👤 Mínimo privilegio | `app@10.13.1.%` con `SELECT, INSERT, UPDATE` solo sobre `darsr_g13`; eliminado `tienda@'%'` |
| 🔐 Cifrado | HTTPS solo TLS 1.2/1.3 · volúmenes EBS gp3 cifrados |
| 🔑 Credenciales | Generadas al azar en cada despliegue, fuera del repositorio · SSH solo con llave |
| 📜 Registro | CloudTrail `darsr-g13-trail` + eventos de seguridad de la tienda en el log |

---

## 🧩 Módulos del sistema

| # | Módulo | Qué hace |
|:-:|---|---|
| ① | **Resumen** | Indicadores automáticos: activos, riesgos por nivel, controles, avance, pruebas y riesgos sobre el criterio |
| ② | **Alcance** | Alcance del SGSI, objetivos, criterio de aceptación, actores del proyecto y matriz RACI |
| ③ | **Especificaciones** | Zonas, equipos, tienda y base de datos del caso, con la falencia de cada componente |
| ④ | **Inventario** | Activos con tipo, zona, IP, servicio, clasificación y responsable |
| ⑤ | **Identificación** | Actores de amenaza y amenazas y vulnerabilidades por activo, con evidencia (archivo y línea) |
| ⑥ | **Matriz** | R = P × I, justificación de P e I con fuente, priorización y matriz de calor 5×5 |
| ⑦ | **Tratamiento** | Controles del catálogo completo del Anexo A ISO/IEC 27001:2022 (93) y residual esperado |
| ⑧ | **Migración** | Etapas con estado, arquitectura AWS, responsabilidad compartida y evidencias |
| ⑨ | **Verificación** | Pruebas con esperado vs. obtenido, residual vs. inherente vs. criterio y nuevo tratamiento |
| ⑩ | **Política** | Política general por elementos, políticas on premise / on cloud y trazabilidad riesgo → política |
| ⑪ | **Documento** | Genera el documento técnico en PDF con la estructura 0–9 de la pauta |

Los datos se guardan en el navegador (`localStorage`) y se exportan o importan en **JSON**.

---

## 🧮 Escala de cálculo

**Riesgo = Probabilidad × Impacto** (1 a 5 cada uno)

| Nivel | Probabilidad (P) | Impacto (I) |
|:-:|---|---|
| 1 | Menos de 1 ataque al año en el sector | Menos de 50 usuarios, datos no clasificados |
| 2 | 1–2 ataques al año, vulnerabilidades menores | 50–500 usuarios, datos internos |
| 3 | 3–5 ataques al año, vulnerabilidades conocidas | 500–5.000 usuarios, datos personales |
| 4 | 6–10 ataques al año, intentos documentados | 5.000–50.000 usuarios, datos financieros o sistemas críticos |
| 5 | Más de 10 ataques al año o intentos activos | Más de 50.000 usuarios, operación paralizada o violación legal |

| Nivel | Rango R | Acción |
|---|:-:|---|
| 🟢 Bajo | 1 – 5 | Monitorear |
| 🟡 Medio | 6 – 9 | Mejorar controles |
| 🟠 Alto | 10 – 16 | Intervenir pronto |
| 🔴 Crítico | 17 – 25 | Intervenir ya |

**Criterio de aceptación:** residual ≤ 9 aceptable · Alto y Crítico obligan a tratar.

<details>
<summary><b>Registro de validación del cálculo</b></summary>

| P | I | Esperado | Obtenido |
|:-:|:-:|---|---|
| 4 | 5 | 20 · Crítico | ✔ 20 · Crítico |
| 2 | 3 | 6 · Medio | ✔ 6 · Medio |
| 3 | 5 | 15 · Alto | ✔ 15 · Alto |
| 4 | 4 | 16 · Alto | ✔ 16 · Alto |
| 1 | 5 | 5 · Bajo | ✔ 5 · Bajo |

</details>

---

## 🛠️ Correcciones de la tienda

La versión original del docente está en el commit `1a8c991`; la corregida en [`tienda/web/`](tienda/web/).

| Riesgo | Falencia | Corrección |
|---|---|---|
| R-G13-01 | Inyección SQL en el buscador | Consulta parametrizada (`prepare` + `bind_param`) |
| R-G13-02 | Panel admin sin autenticación | Login con hash, regeneración de sesión, bloqueo tras 5 intentos, enlace quitado del menú |
| R-G13-03 | Respaldo `config.php.bak` publicado | `backup/` eliminado; Apache niega `*.bak`, `*.sql`, ocultos y listado de directorios |
| R-G13-04 | Credenciales en el código | En `/etc/tienda/secreto.php`, fuera del webroot (640 root:apache) |
| R-G13-05 | `GRANT ALL ON *.*` desde `'%'` | Usuario de mínimo privilegio sobre `darsr_g13` desde la subred web |
| R-G13-07 | Solo HTTP | HTTPS TLS 1.2/1.3 y redirección 80 → 443 |
| R-G13-08 | Errores SQL visibles | Mensajes genéricos; detalle solo en el log |
| R-G13-10 | Sin registro | Eventos de seguridad en el log + CloudTrail |
| R-G13-15 | Sin validación de entrada | Nombre, RUT con dígito verificador, correo, teléfono y dirección |
| R-G13-16 | Cookie sin flags, sin CSRF | `Secure; HttpOnly; SameSite=Strict` + token CSRF |
| R-G13-17 | Stock negativo | Transacción con `SELECT … FOR UPDATE`; descuenta solo si alcanza |

---

## ✅ Verificación (resumen)

| # | Prueba | Resultado |
|:-:|---|:-:|
| V01 | Tienda de punta a punta (catálogo → carrito → pedido en la BD) | ✅ |
| V02 | Escaneo de puertos: solo 80/443 (22 solo IP admin, 3306 filtrado) | ✅ |
| V03 | BD sin IP pública y 3306 inalcanzable desde Internet | ✅ |
| V04 | Inyección SQL en el buscador | ✅ |
| V05 | Panel admin sin sesión | ✅ |
| V06 | Respaldo expuesto → 404 | ✅ |
| V07 | Credenciales fuera del código | ✅ |
| V08 | Privilegios del usuario de aplicación | ✅ |
| V09 | Mensajes de error genéricos | ✅ |
| V10 | HTTPS (solo TLS 1.2/1.3) | ✅ |
| V11 | EBS cifrado | ✅ |
| V12 | CloudTrail registrando | ✅ |
| V13 | Aseguramiento de la cuenta (Budgets ✅ · MFA/IAM no permitidos por Academy) | ⚠️ |
| V14 | Cookie de sesión y CSRF | ✅ |
| V15 | Validación de entrada y stock | ✅ |

Salidas completas y capturas en [`evidencias/`](evidencias/).

---

## 🚀 Despliegue

### Infraestructura AWS (AWS Academy Learner Lab, `us-east-1`)
Requiere `aws` CLI configurado y `bash` ≥ 4 (CloudShell ya los trae).

Se ejecuta con la AWS CLI desde el equipo de administración o desde CloudShell:

```bash
git clone https://github.com/savkacarvajal/darsr-grupo13.git && cd darsr-grupo13
./infra/aws/verificar-academy.sh                  # qué permite el lab (IAM, MFA, Budgets, CloudTrail, EBS)
ADMIN_IP=<IP pública de administración> ./infra/aws/desplegar.sh   # crea todo (~3 min)
./infra/aws/verificar.sh                          # pruebas del punto 4
./infra/aws/destruir.sh                           # borra todo para redesplegar desde cero
```

| Archivo | Contenido |
|---|---|
| [`infra/aws/plantilla.yaml`](infra/aws/plantilla.yaml) | VPC, subredes, IGW, rutas, endpoint S3, Security Groups, EC2 web y BD con EBS cifrado |
| [`infra/aws/trail.yaml`](infra/aws/trail.yaml) | CloudTrail con bucket S3 cifrado (stack aparte) |
| [`tienda/bd/endurecimiento.sql`](tienda/bd/endurecimiento.sql) | Usuario `app` de mínimo privilegio |

Las contraseñas de la BD y del panel admin se generan en cada despliegue y quedan solo en `infra/aws/salida.env` (ignorado por git).

### Sistema (Cloudflare Pages)

```bash
mkdir -p /tmp/pages && cp -r index.html data evidencias /tmp/pages/
npx wrangler pages deploy /tmp/pages --project-name darsr-grupo13 --branch main
```

Para usarlo en local basta con abrir `index.html` en el navegador; no requiere servidor ni dependencias.

---

## 📝 Modificaciones respecto de la actividad práctica

La actividad práctica (matriz de riesgos de CoopAndes Digital) pedía un `index.html` con formulario de riesgos, cálculo R = P × I con color y acción, tabla ordenada, matriz de calor 5×5, control propuesto y riesgo residual. El grupo no conservó un repositorio de esa actividad, así que este sistema cumple esos requisitos base y los amplía:

- De una matriz a **11 módulos** de un SGSI aplicados al caso **TecnoNorte**.
- **Especificaciones del caso** cargadas en el sistema, con la falencia de cada componente.
- **Actores del proyecto** (14 roles, integrante asignado, activos a cargo calculados desde el inventario) y **matriz RACI** por etapa de migración con validación automática (un A y al menos un R por etapa).
- **Actores de amenaza** (6) asignados a cada riesgo, con número de riesgos y R inherente máximo calculados.
- **Justificación obligatoria de P e I** con fuente (OWASP, CWE, CIS, AWS, Ley 21.719).
- **Priorización automática** (R, luego impacto, luego probabilidad) y acción por nivel.
- **Catálogo completo del Anexo A** ISO/IEC 27001:2022 (93 controles) con selección múltiple.
- **Migración** con etapas, arquitectura AWS, responsabilidad compartida y evidencias con capturas.
- **Verificación** con esperado vs. obtenido; un riesgo solo queda verificado si todas sus pruebas pasan, y si queda sobre el umbral exige un nuevo tratamiento.
- **Matrices de calor inherente y residual** lado a lado.
- **Política** por elementos con **trazabilidad riesgo → política** calculada.
- **Documento técnico en PDF** generado desde los datos con la estructura de la pauta.
- **Exportación/importación JSON** y persistencia en `localStorage`.

---

## 📁 Estructura

```
darsr-grupo13/
├── index.html                  # Sistema completo (HTML + CSS + JS, sin backend)
├── data/
│   └── proyecto-grupo13.json   # Datos del proyecto (export del sistema)
├── evidencias/                 # Capturas y salidas de la implementación y de las pruebas
├── infra/aws/                  # CloudFormation y scripts de despliegue y verificación
├── informe-y-defensa/          # PDF generado por el sistema, guion de la defensa y checklist
├── tienda/                     # Tienda TecnoNorte corregida (web/ y bd/)
├── .gitignore                  # Excluye salidas locales de AWS y archivos de editor
└── README.md
```

<div align="center">

---

<sub>Grupo 13 · Diseño de Arquitectura de Redes Seguras · INACAP La Serena · 2026</sub>

<sub>Para el despliegue y la verificación, ver los scripts en [`infra/aws/`](infra/aws/).</sub>

</div>
