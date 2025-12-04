# Laravel Web (local)

A small Laravel-based website (products, images, navigation links) scaffolded for local development.

## Summary

This repository contains a Laravel application with basic product and image models and simple frontend assets built with Vite, Tailwind and Bootstrap. The README below describes how to set up and run the project locally (Windows / Laragon), how to run migrations and seeders, and how to build assets.

---

## Prerequisites

- PHP 8.1+ (installed with Laragon or your preferred stack)
- Composer
- Node.js (16+) and npm
- Git (already initialized for this repo)
- Optional: MySQL or MariaDB (Laragon includes one)

If you're using Laragon, the default stack already satisfies these requirements.

## Quickstart (Windows / Laragon)

1. Copy the example env and generate an app key:

```powershell
cd 'D:\laragon\www\web'
copy .env.example .env
composer install --no-interaction --prefer-dist
npm install
php artisan key:generate
```

2. Configure your database in `.env` (Laragon defaults are often usable):

```text
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=homestead
DB_USERNAME=root
DB_PASSWORD=
```

3. Run migrations and seeders:

```powershell
php artisan migrate --seed
```

4. Run the frontend dev server (in another terminal):

```powershell
npm run dev
```

5. Serve the Laravel app locally:

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

Visit `http://127.0.0.1:8000` after starting both servers.

## Build for production

```powershell
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Testing

Run the PHP test suite with:

```powershell
./vendor/bin/pest
```

Or run PHPUnit directly if preferred.

## Notes about environment files

- Do not commit `.env` — it's included in `.gitignore`.
- If you use GitHub, store sensitive secrets in GitHub Actions/Secrets or a secure vault.

## Git / GitHub

The repository has been initialized locally and an initial commit exists. To push this repository to GitHub:

1. Create a repository on GitHub (or use the `gh` CLI):

```powershell
gh repo create <owner>/<repo-name> --public --source=. --remote=origin --push
```

2. Or add remote manually and push:

```powershell
git remote add origin https://github.com/<owner>/<repo-name>.git
git branch -M main
git push -u origin main
```

## Contributing

- Fork the repository, create a feature branch, implement changes and open a pull request.
- Keep changes small and focused; run the test suite before opening PRs.

If you'd like me to add a CONTRIBUTING guide or GitHub Actions for CI, I can scaffold them.

## License

This project is licensed under the MIT License — see the `LICENSE` file for details.

---

If you want any project-specific sections added (deployment steps, API docs, CI), tell me which and I'll add them.
