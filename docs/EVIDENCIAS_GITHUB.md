# Guía de evidencias de GitHub

Usa esta guía para obtener capturas legibles. En cada imagen deben verse el nombre `bladi23/wepicomp-store`, la URL o encabezado de GitHub y el estado correspondiente.

## Evidencia 1: estructura de ramas

Abrir **Code → Branches** y capturar `main` y `develop`. Explicar:

> `develop` integra el trabajo probado y `main` representa la versión estable presentada.

## Evidencia 2: requisito e inicio de la trazabilidad

Abrir el [issue #3](https://github.com/bladi23/wepicomp-store/issues/3). Capturar el título `REQ-TRZ-001`, la necesidad y los criterios de aceptación.

> El issue registra qué se necesita y cuándo puede considerarse terminado.

## Evidencia 3: pull request y revisión

Abrir [Pull requests](https://github.com/bladi23/wepicomp-store/pulls?q=is%3Apr) y seleccionar el PR correspondiente. Capturar:

- Rama de origen y rama de destino.
- Descripción vinculada al requisito.
- Commits y archivos modificados.
- Comprobaciones aprobadas.

> El pull request permite revisar antes de integrar y conserva quién, qué, cuándo y por qué se cambió.

## Evidencia 4: integración continua

Abrir [GitHub Actions](https://github.com/bladi23/wepicomp-store/actions). Capturar el workflow verde y luego su detalle con:

- `Tests / PHP 8.4`.
- `Tests / PHP 8.5`.
- `PHP code style`.
- Pasos de instalación, compilación y pruebas.

> La evidencia automática es reproducible y no depende de afirmar manualmente que el sistema funciona.

## Evidencia 5: matriz de trazabilidad

En GitHub, abrir `docs/MATRIZ_TRAZABILIDAD.md` y capturar una parte de los requisitos funcionales y otra del historial vinculado.

> Cada ID conecta la necesidad, el código, la prueba y la evidencia Git.

## Evidencia 6: auditoría

Abrir `docs/AUDITORIA_GITHUB.md`. Capturar los controles automáticos y la configuración recomendada de protección.

## Evidencia 7: historial

Abrir **Code → Commits**. Capturar commits con prefijos `feat:`, `fix:` y `docs:` y el merge de un pull request.

> Los commits convencionales facilitan identificar la intención y el responsable de cada cambio.

## Evidencia 8: versión final

Abrir **Releases** y capturar `v1.0.0-academico`, la fecha, el commit y las notas de la versión.

> La etiqueta permite reconstruir exactamente la versión presentada al jurado.

## Datos que no deben aparecer

- Contraseñas de aplicación.
- Contenido del archivo `.env`.
- Tokens de GitHub.
- Cookies o enlaces privados temporales.
- Datos personales reales usados durante las pruebas.
