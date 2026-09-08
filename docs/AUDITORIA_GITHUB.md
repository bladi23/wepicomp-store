# Auditoría de GitHub

Fecha de revisión: 7 de septiembre de 2026.

## Estructura adoptada

| Elemento | Propósito |
|---|---|
| `main` | Versión estable para presentación o publicación |
| `develop` | Integración de funcionalidades revisadas |
| Ramas de trabajo | Aíslan cada función, corrección o cambio documental |
| Pull requests | Conservan discusión, evidencia y aprobación del cambio |
| GitHub Actions | Ejecuta pruebas, estilo y compilación automáticamente |
| Commits convencionales | Permiten identificar el tipo y propósito de cada cambio |

## Controles automáticos

El workflow **tests** comprueba PHP 8.4 y 8.5, instala dependencias desde archivos de bloqueo, valida `composer.json`, audita dependencias PHP y Node, compila los recursos y ejecuta la suite completa. El workflow **linter** verifica el formato sin alterar ni confirmar archivos automáticamente. Ambos usan permisos de solo lectura y cancelan ejecuciones antiguas de la misma rama.

Las pruebas definen direcciones de correo ficticias dentro de `phpunit.xml`; así no dependen del archivo `.env` personal ni de credenciales SMTP para funcionar en GitHub.

La ejecución del 7 de septiembre de 2026 quedó aprobada en PHP 8.4, PHP 8.5 y estilo PHP. La revisión se integró mediante el [pull request #2](https://github.com/bladi23/wepicomp-store/pull/2), conservando la relación entre discusión, commit, comprobaciones y fusión.

La auditoría de dependencias también se ejecutó antes del cierre: Composer y npm reportaron cero vulnerabilidades conocidas. Este resultado corresponde a la fecha indicada y debe repetirse antes de futuras publicaciones.

## Evidencia de trazabilidad

- Requisito de cierre: [issue #3](https://github.com/bladi23/wepicomp-store/issues/3).
- Matriz humana: [`MATRIZ_TRAZABILIDAD.md`](MATRIZ_TRAZABILIDAD.md).
- Fuente comprobable: [`trazabilidad.json`](trazabilidad.json).
- Validación automática: `TraceabilityDocumentationTest`.
- Registro de versión: [`CHANGELOG.md`](../CHANGELOG.md).
- Procedimiento de capturas: [`EVIDENCIAS_GITHUB.md`](EVIDENCIAS_GITHUB.md).

## Configuración recomendada en GitHub

Estas reglas se configuran en **Settings → Rules → Rulesets** y no forman parte del código:

1. Proteger `main` y `develop` contra eliminaciones y actualizaciones forzadas.
2. Exigir pull request antes de fusionar.
3. Solicitar al menos una aprobación de otro integrante para `main`.
4. Exigir que finalicen correctamente las comprobaciones de pruebas y estilo.
5. Exigir que la rama esté actualizada antes de fusionar hacia `main`.
6. Mantener bloqueada la incorporación directa de secretos y revisar las alertas de seguridad.

Para el trabajo académico puede permitirse que el responsable del repositorio omita temporalmente alguna regla ante una emergencia, pero cada excepción debe quedar explicada en el pull request.

## Flujo de entrega

```text
rama de trabajo → pull request → develop → pruebas del equipo
                                     ↓
                         pull request de versión
                                     ↓
                                   main
```

Antes de la entrega final se recomienda crear una etiqueta anotada, por ejemplo `v1.0.0-academico`, sobre el commit aprobado de `main`. La etiqueta identifica de manera inequívoca el código presentado al jurado.
