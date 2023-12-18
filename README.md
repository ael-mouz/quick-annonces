# Quick Annonces

Classified ads website (PFE project), available in two versions with the same features:

| Version | Stack | Folder | Hosting |
| --- | --- | --- | --- |
| V1 | React 18 frontend + Laravel 10 JSON API | `V1_react/frontend`, `V1_react/backend` | Vercel (frontend) + Render (API) |
| V2 | Laravel 10 + Blade views | `V2_view/backend` | Render |

Both versions use the same database schema, so they can share one database.

## Features

- Browse ads by category, search, filter by city, sub-category and price range, sort by date, price or title
- Ad page with photo gallery (1 to 5 photos), seller email and phone, similar ads
- Members: register, sign in with username or email, post ads, edit or delete their own ads
- Member ads wait for an admin to validate them (edited ads go back to validation)
- Admin: validate ads, manage all ads, members, cities and categories

Demo accounts created by the seeder: `admin` / `admin` and `user` / `user`
(set `ADMIN_PASSWORD` and `DEMO_USER_PASSWORD` to change them).

## Run locally

Requirements: PHP 8.1 or 8.2, Composer, MySQL (or Postgres), Node 18+ for the React app.

### Laravel apps (`V2_view/backend` and `V1_react/backend`)

```bash
cd V2_view/backend          # or V1_react/backend
composer install
cp .env.example .env        # then set DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan key:generate
php artisan migrate --seed
php artisan serve           # V2: http://127.0.0.1:8000
```

Run the API on another port if both run at once, for example `php artisan serve --port=8001`.

### React app (`V1_react/frontend`)

```bash
cd V1_react/frontend
npm install
cp .env.example .env        # REACT_APP_API_URL=http://127.0.0.1:8001
npm start
```

## Deployment

- **Database:** one Postgres database on [Neon](https://neon.tech). Copy its connection string into `DATABASE_URL`.
- **Laravel services:** `render.yaml` describes both Render services (Docker, PHP 8.1 + Apache).
  Migrations and seeding run on start and are safe to run more than once.
- **Pictures:** set `CLOUDINARY_URL` so uploaded pictures survive redeploys (Render's disk is temporary).
- **React app:** import `V1_react/frontend` in Vercel and set `REACT_APP_API_URL` to the API URL.
  Then set `CORS_ALLOWED_ORIGINS` on the API to the Vercel URL.
