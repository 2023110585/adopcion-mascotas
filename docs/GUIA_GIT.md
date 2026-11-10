# Guía Git para la entrega (Hito 1)

Requisitos: repo **privado**, ≥ 10 commits repartidos en el tiempo, cada integrante con sus commits (su usuario de GitHub), ramas `main`, `develop`, `feature/...` y ≥ 1 pull request.
Cada integrante debe hacer sus propios commits desde su cuenta; no se pueden "simular" por otro compañero.

```bash
git init -b main
git add . && git commit -m "chore: proyecto Laravel base con estructura inicial"
git remote add origin https://github.com/TU_USUARIO/adopcion-mascotas.git
git push -u origin main
git switch -c develop && git push -u origin develop
```

## Ramas y commits sugeridos (reparte entre integrantes)
```bash
git switch -c feature/autenticacion develop
git commit -m "feat: agrega rol a usuarios y seeders de prueba"
git commit -m "feat: agrega registro, login y logout"
git commit -m "feat: agrega middleware CheckRole y rutas protegidas"
git push -u origin feature/autenticacion

git switch -c feature/vistas-admin develop
git commit -m "feat: agrega vistas de mascotas del administrador"
git commit -m "feat: agrega vistas de solicitudes y entrevistas"

git switch -c feature/vistas-adoptante develop
git commit -m "feat: agrega catálogo y formulario de solicitud"

git switch -c feature/branding develop
git commit -m "style: aplica paleta de colores con variables CSS"
git commit -m "docs: agrega branding y matriz de navegación"
git commit -m "docs: actualiza bitácora y capturas"
```
(haz `git add` de los archivos correspondientes antes de cada commit, mientras avanzas.)

## Pull request (integrar feature → develop)
```bash
gh pr create --base develop --head feature/autenticacion --title "feat: autenticación" --body "Registro, login, logout y roles"
gh pr merge --merge
```
Al terminar: PR `develop` → `main`.

## Repo privado e invitación al docente
```bash
gh repo create adopcion-mascotas --private --source=. --remote=origin --push
```
GitHub → Settings → Collaborators → Add people → `omar.sulca@udh.edu.pe`.
Verifica en ventana de incógnito que pida iniciar sesión.

No subas `vendor/`, `node_modules/` ni `.env` (el `.gitignore` de Laravel ya los excluye; sí se sube `.env.example`).
