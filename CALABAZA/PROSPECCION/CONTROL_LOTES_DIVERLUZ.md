# CONTROL MAESTRO DE LOTES DIVERLUZ

## 1. Propósito

Este documento es la fuente de verdad para el control documental de los identificadores de lotes de prospección de DiverLuz. Su alcance se limita a registrar la existencia física de cada lote, su sector y zona documentados, su estado documental, sus archivos asociados, las reservas o referencias detectadas, los conflictos y las decisiones pendientes.

Este control no sustituye:

- los dossiers de lote;
- los CSV de leads;
- los CSV de fuentes;
- el CRM;
- la aprobación humana.

Tampoco es una base maestra de leads, fuentes, contactos o estados comerciales.

## 2. Autoridad y reglas

- Alfons mantiene la autoridad final sobre la asignación, conservación, cancelación, desbloqueo o reutilización de cualquier ID.
- Ningún ID puede reutilizarse sin actualizar previamente este control y documentar la decisión expresa de Alfons.
- Una referencia interna no equivale a un lote creado.
- Un resultado provisional no equivale a un lote aprobado.
- Ningún lead puede considerarse aprobado o autorizado para contacto sin aprobación humana y autorización expresa documentadas.
- La aprobación técnica, la aprobación humana, la autorización de registro en CRM y la autorización de contacto son estados independientes.
- Cualquier contradicción entre versiones, sectores, archivos, reservas o estados obliga a asignar `BLOQUEADO_POR_CONFLICTO` hasta que Alfons resuelva la contradicción.
- `NO_DOCUMENTADO` no significa que el ID esté libre. Solo indica que no se ha localizado un expediente físico dentro del ámbito inspeccionado.
- Ningún ID de esta versión del control tiene el estado `LIBRE_CONFIRMADO`.

## 3. Tabla de control DL-L001 a DL-L012

| ID | Existencia física | Sector documentado | Zona documentada | N.º de registros | Estado documental | Versión | Archivos principales | CSV de leads | CSV de fuentes | Aprobación humana | Autorización CRM | Autorización contacto | Conflicto o advertencia | Estado del ID | Decisión pendiente |
|---|---|---|---|---:|---|---|---|---|---|---|---|---|---|---|---|
| DL-L001 | SÍ | Escaparatismo y Visual Merchandising | Cataluña | 25 | Dossier técnico cerrado; pendiente de revisión humana | `DL-L001-CRITERIOS-v1.0` | `CALABAZA/DL-L001.md`; `CALABAZA/agencias_escaparatismo_cataluna.xlsx`; `CALABAZA/Provisional_23072026.csv` | NO LOCALIZADO | NO LOCALIZADO; fuentes resumidas en el dossier | NO; 0 aprobados | NO AUTORIZADA; 0 | NO AUTORIZADA; 0 | Faltan CSV canónicos propios de leads y fuentes | `OCUPADO_DOCUMENTADO` | Revisar humanamente los 16 aprobables y decidir sobre los 7 pendientes y 2 descartados |
| DL-L002 | SÍ | Centros comerciales | Cataluña | 25 | Dossier técnico cerrado; pendiente de revisión humana | `DL-L002-CRITERIOS-v2.0` | `CALABAZA/DL-L002.md`; `CALABAZA/DL-L002_LEADS.csv`; `CALABAZA/DL-L002_FUENTES.csv`; `CALABAZA/Provisional_23072026.csv` | SÍ; 25 registros | SÍ; 50 registros | NO; 0 aprobados | NO AUTORIZADA; 0 | NO AUTORIZADA; 0 | El dossier declara una v1.0 cancelada, orientada a otro sector, que no existe físicamente | `BLOQUEADO_POR_CONFLICTO` | Decidir la validez histórica de v1.0 y confirmar v2.0 como única versión vigente |
| DL-L003 | SÍ | Parques de ocio y destinos familiares | Cataluña | 25 | Dossier técnico cerrado; pendiente de revisión humana | `DL-L003-CRITERIOS-v1.0` | `CALABAZA/DL-L003.md`; `CALABAZA/DL-L003_LEADS.csv`; `CALABAZA/DL-L003_FUENTES.csv`; `CALABAZA/Provisional_23072026.csv` | SÍ; 25 registros | SÍ; 50 registros | NO; 0 aprobados | NO AUTORIZADA; 0 | NO AUTORIZADA; 0 | Tres registros permanecen pendientes de verificación | `OCUPADO_DOCUMENTADO` | Revisar humanamente los 22 aprobables y decidir sobre los 3 pendientes |
| DL-L004 | NO | No consta | No consta | No consta | Sin dossier ni resultados físicos localizados | No consta | Ninguno localizado | NO LOCALIZADO | NO LOCALIZADO | NO DOCUMENTADA; 0 | NO DOCUMENTADA; 0 | NO DOCUMENTADA; 0 | La ausencia documental no confirma disponibilidad | `NO_DOCUMENTADO` | Alfons debe determinar si está reservado, cancelado, bloqueado o pendiente |
| DL-L005 | NO | No consta | No consta | No consta | Sin dossier ni resultados físicos localizados | No consta | Ninguno localizado | NO LOCALIZADO | NO LOCALIZADO | NO DOCUMENTADA; 0 | NO DOCUMENTADA; 0 | NO DOCUMENTADA; 0 | La ausencia documental no confirma disponibilidad | `NO_DOCUMENTADO` | Alfons debe determinar si está reservado, cancelado, bloqueado o pendiente |
| DL-L006 | NO | No consta | No consta | No consta | Sin dossier ni resultados físicos localizados | No consta | Ninguno localizado | NO LOCALIZADO | NO LOCALIZADO | NO DOCUMENTADA; 0 | NO DOCUMENTADA; 0 | NO DOCUMENTADA; 0 | La ausencia documental no confirma disponibilidad | `NO_DOCUMENTADO` | Alfons debe determinar si está reservado, cancelado, bloqueado o pendiente |
| DL-L007 | NO | No consta | No consta | No consta | Sin dossier ni resultados físicos localizados | No consta | Ninguno localizado | NO LOCALIZADO | NO LOCALIZADO | NO DOCUMENTADA; 0 | NO DOCUMENTADA; 0 | NO DOCUMENTADA; 0 | La ausencia documental no confirma disponibilidad | `NO_DOCUMENTADO` | Alfons debe determinar si está reservado, cancelado, bloqueado o pendiente |
| DL-L008 | NO; solo referencias internas | No formalizado; referencias a decoración y alquiler | No consta | No consta | Referenciado dentro de resultados provisionales de DL-L012; sin expediente propio | No consta | `CALABAZA/PROSPECCION/DL-L012/PROVISIONAL/DL-L012_FASE1_RESULTADOS_PROVISIONALES.csv`; copia `.md` | NO LOCALIZADO | NO LOCALIZADO | NO DOCUMENTADA; 0 | NO DOCUMENTADA; 0 | NO DOCUMENTADA; 0 | Una referencia interna no demuestra creación, autorización ni reserva formal | `REFERENCIADO_NO_FORMALIZADO` | Alfons debe confirmar o rechazar su reserva y definir su alcance |
| DL-L009 | NO; solo referencias internas | Cadenas retail, únicamente según referencia interna | No consta | No consta; 1 candidato remitido desde DL-L012 | Referenciado dentro de resultados provisionales de DL-L012; sin expediente propio | No consta | `CALABAZA/PROSPECCION/DL-L012/PROVISIONAL/DL-L012_FASE1_RESULTADOS_PROVISIONALES.csv`; copia `.md` | NO LOCALIZADO | NO LOCALIZADO | NO DOCUMENTADA; 0 | NO DOCUMENTADA; 0 | NO DOCUMENTADA; 0 | Party Fiesta fue descartada de DL-L012 por solapamiento con un DL-L009 no formalizado | `REFERENCIADO_NO_FORMALIZADO` | Alfons debe confirmar o rechazar su reserva y definir su alcance |
| DL-L010 | NO | No consta | No consta | No consta | Sin dossier ni resultados físicos localizados | No consta | Ninguno localizado | NO LOCALIZADO | NO LOCALIZADO | NO DOCUMENTADA; 0 | NO DOCUMENTADA; 0 | NO DOCUMENTADA; 0 | La ausencia documental no confirma disponibilidad | `NO_DOCUMENTADO` | Alfons debe determinar si está reservado, cancelado, bloqueado o pendiente |
| DL-L011 | NO | No consta | No consta | No consta | Sin dossier ni resultados físicos localizados | No consta | Ninguno localizado | NO LOCALIZADO | NO LOCALIZADO | NO DOCUMENTADA; 0 | NO DOCUMENTADA; 0 | NO DOCUMENTADA; 0 | La ausencia documental no confirma disponibilidad | `NO_DOCUMENTADO` | Alfons debe determinar si está reservado, cancelado, bloqueado o pendiente |
| DL-L012 | SÍ; resultados provisionales | Fase 1 — Reventa y distribución | 31 registros en Cataluña; 3 fuera de Cataluña; 2 sin comunidad publicada | 36 | Resultados provisionales sin expediente formal de lote | No consta | `CALABAZA/PROSPECCION/DL-L012/PROVISIONAL/DL-L012_FASE1_RESULTADOS_PROVISIONALES.csv`; copia `.md` | NO CANÓNICO; CSV provisional de 45 columnas | NO CANÓNICO; fuentes integradas como `Fuente 1` y `Fuente 2` | NO DOCUMENTADA; 0 | NO DOCUMENTADA; 0 | NO DOCUMENTADA; 0 | No se localizó dossier con definición, criterios, versión ni autorizaciones; el esquema no coincide con las plantillas canónicas | `OCUPADO_PROVISIONAL` | Decidir la validez y conservación del ID, y si los resultados pueden formalizarse |

## 4. Resumen de situación

- Lotes físicamente documentados: `DL-L001`, `DL-L002` y `DL-L003`.
- Lotes provisionales: `DL-L012`.
- IDs solamente referenciados, sin formalización: `DL-L008` y `DL-L009`.
- IDs no documentados: `DL-L004`, `DL-L005`, `DL-L006`, `DL-L007`, `DL-L010` y `DL-L011`.
- IDs bloqueados por conflicto: `DL-L002` hasta resolver la referencia a su v1.0 cancelada e incompatible.
- IDs pendientes de decisión humana: los doce IDs incluidos en esta tabla.
- Total de registros o candidatos técnicamente encontrados: 111, formado por 75 registros de `DL-L001` a `DL-L003` y 36 candidatos provisionales de `DL-L012`. Esta cifra no representa leads únicos aprobados ni incorporados al CRM.
- Total de leads humanamente aprobados: 0.
- Total de leads autorizados para CRM: 0.
- Total de leads autorizados para contacto: 0.
- IDs con estado `LIBRE_CONFIRMADO`: 0.

## 5. Reglas para nuevos trabajos

Hasta que Alfons adopte una nueva decisión expresa:

- no se crearán nuevos lotes definitivos `DL-Lxxx`;
- toda nueva investigación se almacenará en `STAGING`;
- se utilizarán identificadores temporales `RUN`, sin reservar ni ocupar un ID `DL-Lxxx`;
- la asignación definitiva de un ID se realizará después de revisión humana y de actualizar este control;
- los resultados nocturnos no podrán modificar automáticamente este registro;
- ningún proceso automático podrá convertir un resultado `RUN` o provisional en lote definitivo, aprobar leads, registrar en CRM o autorizar contacto.

## 6. Decisiones pendientes de Alfons

1. Determinar la situación de `DL-L004` a `DL-L011`, distinguiendo IDs reservados, cancelados, bloqueados o pendientes.
2. Resolver la validez histórica de `DL-L002 v1.0` y confirmar qué versión debe conservar autoridad documental.
3. Decidir la validez de `DL-L012`, la conservación de su ID y el tratamiento de sus resultados provisionales.
4. Definir el futuro esquema canónico aplicable a lotes, leads y fuentes, y el mapeo de estructuras provisionales.
5. Ejecutar la revisión humana de `DL-L001`, `DL-L002` y `DL-L003` sin confundir clasificación técnica con aprobación.
6. Designar en una fase futura la base maestra de leads, separada de este control documental de IDs.
