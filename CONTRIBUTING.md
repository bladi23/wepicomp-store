# Guía de colaboración

Este repositorio usa un flujo de ramas sencillo para que cada cambio pueda revisarse y auditarse.

## Ramas

- `main`: versión estable y lista para presentar o publicar.
- `develop`: integración de funciones ya revisadas.
- `feature/...`, `fix/...` o `docs/...`: trabajo aislado para una función, corrección o documentación.

No se recomienda desarrollar directamente en `main`. Cada rama de trabajo debe partir de `develop` y regresar mediante un pull request.

## Trazabilidad obligatoria

1. Registrar la necesidad en un issue con un ID `RF-nnn` o `RNF-nnn`.
2. Crear una rama vinculada al issue.
3. Relacionar el código y las pruebas en `docs/trazabilidad.json` cuando corresponda.
4. Incluir el ID y `Closes #número` en el pull request.
5. Fusionar únicamente con GitHub Actions aprobado.
6. Actualizar `CHANGELOG.md` cuando el cambio sea visible en una versión.

La matriz legible está en `docs/MATRIZ_TRAZABILIDAD.md`; su fuente estructurada se valida automáticamente durante las pruebas.

## Flujo recomendado

```bash
git switch develop
git pull origin develop
git switch -c feature/nombre-breve
```

Después de realizar y verificar los cambios:

```bash
composer ci:check
npm run build
git add <archivos>
git commit -m "feat: descripción breve"
git push -u origin feature/nombre-breve
```

Crear un pull request hacia `develop`, revisar que GitHub Actions esté en verde y solicitar la revisión de otro integrante. Para preparar una versión final, abrir otro pull request de `develop` hacia `main`.

## Convención de commits

- `feat:` nueva funcionalidad.
- `fix:` corrección de un error.
- `docs:` documentación.
- `test:` pruebas.
- `refactor:` reorganización sin cambiar el comportamiento.
- `chore:` mantenimiento técnico.

Cada commit debe representar un cambio coherente y evitar archivos generados, credenciales o configuraciones personales.

## Revisión mínima

Antes de aprobar un pull request se debe confirmar:

- Alcance y descripción comprensibles.
- Sin contraseñas, tokens ni archivo `.env` versionado.
- Migraciones seguras y reversibles cuando cambia la base de datos.
- Pruebas de PHP, estilo y compilación aprobadas.
- Capturas o pasos de prueba cuando se modifica la interfaz.
