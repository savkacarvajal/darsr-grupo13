# Checklist contra la pauta (EVA 3+4)

Revisión del 29-11-2026, actualizada el 03-12-2026, sobre el sistema publicado, el repositorio, la tienda en AWS y el PDF generado.

| Punto | Requisito | Estado | Dónde se ve |
|---|---|---|---|
| 1 | 11 módulos con cálculos automáticos | ✅ | [darsr-grupo13.pages.dev](https://darsr-grupo13.pages.dev) |
| 1 | Persistencia en navegador + exportar/importar JSON | ✅ | Botones Exportar JSON / Importar |
| 1 | Repo público `darsr-grupo13` con `/data/proyecto-grupo13.json` | ✅ | [data/](../data/proyecto-grupo13.json) |
| 1 | README con modificaciones respecto de la actividad práctica | ✅ | [README](../README.md) |
| 1 | Publicado en Cloudflare Pages | ✅ | https://darsr-grupo13.pages.dev |
| 1 | Commits de todos los integrantes | ⏳ | Carlos ya tiene 3 commits (02-12); falta el de Esteban |
| 2 | Especificaciones de topología, tienda y BD cargadas | ✅ | Módulo Especificaciones |
| 2 | Alcance y criterio de aceptación (residual ≤ 9) | ✅ | Módulo Alcance |
| 2 | Actores del proyecto (14), roles, integrantes y matriz RACI E1–E6 (mejora) | ✅ | Módulo Alcance · PDF 2.1 y 2.2 |
| 2 | Inventario de activos (11) | ✅ | Módulo Inventario |
| 2 | Falencias con evidencia | ✅ | Módulo Identificación |
| 2 | Actores de amenaza (6) asignados a los 17 riesgos (mejora) | ✅ | Módulo Identificación · PDF 4.1 y 4.2 |
| 2 | 17 riesgos R-G13-XX con P e I justificados con fuente | ✅ | Módulo Matriz |
| 2 | Tratamiento con control del Anexo A para Altos y Críticos | ✅ | Módulo Tratamiento |
| 3 | AWS Budgets con alerta | ✅ | [e1-budgets.png](../evidencias/e1-budgets.png) |
| 3 | MFA root y usuario IAM | ⚠️ | No permitido en AWS Academy; control compensatorio en R-G13-11 |
| 3 | VPC 10.13.0.0/16, subredes .1 y .2, IGW, rutas | ✅ | [e2-red-vpc.png](../evidencias/e2-red-vpc.png) |
| 3 | EC2 web y BD en capa gratuita (t3.micro) | ✅ | [e3-computo-ec2-sg.png](../evidencias/e3-computo-ec2-sg.png) |
| 3 | Tienda operativa con BD `darsr_g13` | ✅ | https://44.220.15.124 |
| 3 | Security Groups de mínimo privilegio | ✅ | [v03-bd-privada.png](../evidencias/v03-bd-privada.png) |
| 3 | BD sin IP pública y usuario con privilegios mínimos | ✅ | [v08-privilegios-bd.png](../evidencias/v08-privilegios-bd.png) |
| 3 | Credenciales fuera del código, sin respaldos expuestos | ✅ | V06, V07 |
| 3 | HTTPS y EBS cifrado | ✅ | V10, V11 |
| 3 | Admin protegido y CloudTrail | ✅ | V05, V12 |
| 3 | Etapas y evidencias en el módulo Migración | ✅ | E1–E6 completadas |
| 4 | Operatividad de punta a punta | ✅ | V01 |
| 4 | Pruebas de puertos y de aplicación | ✅ | 14 aprobadas, 1 fallida justificada |
| 4 | Residual recalculado vs criterio | ✅ | 0 riesgos sobre el criterio |
| 5 | Política general (7 elementos) | ✅ | Módulo Política |
| 5 | Políticas on premise y on cloud con R-G13-XX | ✅ | Trazabilidad de los 17 riesgos |
| 5 | ISO 27001/27002, NIST CSF 2.0, Ley 21.663, Ley 21.719 | ✅ | Marco normativo |
| 6 | PDF generado por el sistema, secciones 0 a 9 | ✅ | [DARSR_G13_documento_tecnico.pdf](DARSR_G13_documento_tecnico.pdf) |
