<div align="center">

<img src="V2_view/backend/public/img/logo.png" alt="Quick Annonces" width="280">

## Quick Annonces

Browse listings across Morocco, filter by city and budget, and contact sellers directly. Members can publish photo listings after moderator approval.

![Laravel](https://img.shields.io/badge/Laravel-10-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1-777BB4?logo=php&logoColor=white)
![React](https://img.shields.io/badge/React-18-61DAFB?logo=react&logoColor=black)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-Neon-4169E1?logo=postgresql&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-local-4479A1?logo=mysql&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Render-2496ED?logo=docker&logoColor=white)
[![End-to-end tests](https://github.com/ael-mouz/quick-annonces/actions/workflows/e2e.yml/badge.svg)](https://github.com/ael-mouz/quick-annonces/actions/workflows/e2e.yml)

**[Live demo (Blade)](https://quick-annonce-blade.onrender.com)** · **[REST API](https://quick-annonce-api.onrender.com/api/health)** · **[API docs](https://quick-annonce-api.onrender.com/docs/api)**

<sub>Hosted on a free plan: the first visit can take about 30 seconds while the server wakes up.</sub>

</div>

<p align="center">
  <img src="docs/screenshots/01-home.jpg" alt="Home page" width="100%">
</p>

---

## Contents

- [Overview](#overview)
- [Features](#features)
- [Screenshots](#screenshots)
- [Architecture](#architecture)
- [Database](#database)
- [REST API](#rest-api)
  - [API documentation](#api-documentation)
  - [Using the API](#using-the-api)
- [Project structure](#project-structure)
- [Run it locally](#run-it-locally)
- [Tests](#tests)
- [Deployment](#deployment)
- [Authors](#authors)

## Overview

Quick Annonces lets anyone browse ads for real estate, electronics, home goods, vehicles, jobs and personal items across Moroccan cities. Members post ads with up to 5 photos, and an administrator approves each ad before it goes public.

This final-year project compares two Laravel architectures. The live demo uses Blade.

| | V1: React + API | V2: Laravel Blade |
| --- | --- | --- |
| Rendering | Client side (React 18, React Router) | Server side (Blade templates) |
| Backend | Laravel 10 JSON API | Laravel 10 MVC |
| Auth | Sanctum bearer tokens | Session cookies |
| Docs | OpenAPI with Scramble, at `/docs/api` | |
| Folder | `V1_react/frontend`, `V1_react/backend` | `V2_view/backend` |
| Hosting | Vercel (app) + Render (API) | Render |

Both apps use the same schema, the same seed data and the same design, so a user can sign in to either one with the same account.

## Features

**Visitors**
- Browse ads by group (Immobilier, Multimédia, Maison, Véhicules, Emploi & Services, Objets personnels)
- Search by keyword, filter by sub-category, city and price range, and sort by date, price or title
- Ad page with a photo gallery, seller details, and one-click email or phone contact
- Responsive layout that works from phone to desktop

**Members**
- Create an account and sign in with a username or email
- Post an ad with 1 to 5 photos, with a live preview before upload
- "Mes annonces" dashboard to edit or delete your own ads and see whether each one is published or pending
- Edited ads go back to moderation automatically

**Administrator**
- Moderation queue to approve pending ads
- Manage every ad, member, city and category
- Safety checks: a city or category that still has ads can't be deleted, and an admin can't delete their own account

**Quality**
- French interface, French validation messages and custom error pages (403, 404, 419, 500)
- Access rules enforced on the server: members can only change their own ads, and admin pages are protected
- Uploaded photos are stored on Cloudinary in production
- Tested end to end with Playwright: 33 checks on the Blade app and 36 on the React app, run by GitHub Actions on every push
- Cards load small thumbnails resized by Cloudinary and Unsplash, so listing pages stay fast

## Screenshots

### Browsing

| Category page | Search |
| --- | --- |
| ![Category](docs/screenshots/02-category.jpg) | ![Search](docs/screenshots/03-search.jpg) |

| Ad page | React version |
| --- | --- |
| ![Ad page](docs/screenshots/04-ad-page.jpg) | ![React app](docs/screenshots/11-react-home.jpg) |

### Member area

| Post an ad | My ads |
| --- | --- |
| ![Post an ad](docs/screenshots/05-post-ad.jpg) | ![My ads](docs/screenshots/06-my-ads.jpg) |

### Administration

| Moderation queue | Categories |
| --- | --- |
| ![Moderation](docs/screenshots/07-admin-validation.jpg) | ![Categories](docs/screenshots/08-admin-categories.jpg) |

### Mobile

<p align="center">
  <img src="docs/screenshots/09-mobile-home.jpg" alt="Mobile home" width="280">
  &nbsp;&nbsp;
  <img src="docs/screenshots/10-mobile-ad.jpg" alt="Mobile ad page" width="280">
</p>

## Architecture

```mermaid
flowchart LR
    U([Visitor / Member / Admin])

    subgraph V2 [V2: Laravel Blade]
        B[Blade views<br/>Controllers · Middleware]
    end

    subgraph V1 [V1: React + API]
        R[React 18 SPA<br/>Vercel]
        A[Laravel REST API<br/>Sanctum · Render]
    end

    DB[(PostgreSQL<br/>Neon)]
    C[(Cloudinary<br/>photos)]

    U --> B
    U --> R
    R -- JSON over HTTPS --> A
    B --> DB
    A --> DB
    B --> C
    A --> C
```

- Both Laravel apps run in Docker (PHP 8.1 + Apache) on Render, and migrate and seed the database on start.
- Production uses PostgreSQL on Neon. Locally, either MySQL or PostgreSQL works without code changes.
- Photos go to Cloudinary when `CLOUDINARY_URL` is set, and to `public/images` otherwise.

## Database

```mermaid
erDiagram
    USERS ||--o{ ANNOUNCEMENT : posts
    CATEGORY ||--o{ ANNOUNCEMENT : classifies
    CITY ||--o{ ANNOUNCEMENT : locates

    USERS {
        bigint id PK
        string username UK
        string first_name
        string last_name
        string email UK
        string phone
        string gender
        string role "admin | user"
        string password
    }
    CATEGORY {
        bigint id PK
        string cat "group"
        string sub_cat
        string description
    }
    CITY {
        bigint id PK
        string name
        int zip_code
    }
    ANNOUNCEMENT {
        bigint id PK
        bigint user_id FK
        bigint category FK
        bigint city FK
        string title
        text description
        decimal price
        string email
        string phone
        string picture_1
        string picture_2_to_5 "optional"
        boolean is_validated
    }
```

The original design diagram is in [`database.drawio`](database.drawio).

## REST API

Base URL: `https://quick-annonce-api.onrender.com/api`. Routes marked 🔒 need a `Bearer` token from `/login`, and routes marked 👑 also need the admin role.

| Method | Route | Description |
| --- | --- | --- |
| `POST` | `/register`, `/login` | Create an account / get a token |
| `GET` | `/announcements` | Published ads (`search`, `group`, `category`, `city`, `min_price`, `max_price`, `sort`, `order`) |
| `GET` | `/announcements/{id}` | One ad |
| `GET` | `/categories`, `/cities` | Reference data |
| `GET` | `/me` · `POST` `/logout` 🔒 | Current user / sign out |
| `GET` | `/my-announcements` 🔒 | The member's own ads |
| `POST` | `/announcements` 🔒 | Post an ad (multipart, `picture_1` to `picture_5`) |
| `POST` / `DELETE` | `/announcements/{id}` 🔒 | Edit / delete your ad |
| `GET` | `/admin/announcements?status=pending` 👑 | All ads, or the moderation queue |
| `PUT` | `/admin/announcements/{id}/validate` 👑 | Approve an ad |
| `GET` / `DELETE` | `/admin/users` 👑 | Manage members |
| `POST` / `PUT` / `DELETE` | `/admin/cities`, `/admin/categories` 👑 | Manage reference data |

### API documentation

Interactive docs, generated from the code with [Scramble](https://scramble.dedoc.co) (OpenAPI 3.1):

- **Browse and try it:** [quick-annonce-api.onrender.com/docs/api](https://quick-annonce-api.onrender.com/docs/api)
- **OpenAPI file:** [`/docs/api.json`](https://quick-annonce-api.onrender.com/docs/api.json), to import into Postman, Insomnia or a client generator

Request bodies come from the form requests (`app/Http/Requests`), and summaries from the controller docblocks. Query filters, bearer auth and response models are added in [`app/Docs/ApiDocumentation.php`](V1_react/backend/app/Docs/ApiDocumentation.php). The docs stay in sync with the routes, so there is nothing to update by hand. Locally they are at `http://127.0.0.1:8001/docs/api`.

| Overview and authentication | Endpoint with filters and "Try it" | Response model |
| --- | --- | --- |
| <img src="docs/screenshots/api-docs-overview.jpg" alt="API docs overview"> | <img src="docs/screenshots/api-docs-endpoint.jpg" alt="API docs endpoint"> | <img src="docs/screenshots/api-docs-schema.jpg" alt="API docs schema"> |

### Using the API

```bash
API=https://quick-annonce-api.onrender.com/api

# 1. Sign in and keep the token
TOKEN=$(curl -s -X POST $API/login -H 'Accept: application/json' \
  -d username=user -d password=user | jq -r .token)

# 2. Public route: search phones under 6000 DH, cheapest first
curl -s "$API/announcements?group=multimedia&max_price=6000&sort=price&order=asc" -H 'Accept: application/json'

# 3. Protected route: post an ad with a photo (it waits for an admin's validation)
curl -s -X POST $API/announcements -H 'Accept: application/json' -H "Authorization: Bearer $TOKEN" \
  -F title='Vélo de route' -F description='Cadre aluminium, très bon état' -F price=2500 \
  -F category=1 -F city=1 -F email=user@example.com -F phone=0600000000 -F picture_1=@velo.jpg
```

Errors are JSON: `401` without a valid token, `403` for a member on an admin route, `404` for an unknown id, and `422` with an `errors` object (French messages) when validation fails.

## Project structure

```
quick-annonces/
├── V1_react/
│   ├── backend/          Laravel 10 REST API (Sanctum)
│   └── frontend/         React 18 app (CRA, React Router, Axios)
├── V2_view/
│   └── backend/          Laravel 10 + Blade web app
├── tests/e2e/            Playwright browser tests for both apps
├── .github/workflows/    CI: runs the tests on every push
├── docs/screenshots/     Images used in this README
├── database.drawio       Database design
└── render.yaml           Render blueprint for both Laravel services
```

## Run it locally

~~~bash
git clone https://github.com/ael-mouz/quick-annonces.git
cd quick-annonces
~~~

Requirements: PHP 8.1 or 8.2, Composer, MySQL or PostgreSQL, and Node 18+ for the React app.

**Blade app** (`V2_view/backend`) or **API** (`V1_react/backend`)

```bash
cd V2_view/backend            # or V1_react/backend
composer install
cp .env.example .env          # set DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan key:generate
php artisan migrate --seed
php artisan serve             # http://127.0.0.1:8000
```

When both apps share a database, run migrations and seed data once. Start the API with `php artisan serve --port=8001` to match the React configuration below.

**React app** (`V1_react/frontend`)

```bash
cd V1_react/frontend
npm install
cp .env.example .env          # REACT_APP_API_URL=http://127.0.0.1:8001
npm start                     # http://localhost:3000
```

The seeder creates cities, categories, 6 demo sellers and about 50 demo ads with photos. The demo member account is `user` / `user`. The admin account is `admin`, with the password set by `ADMIN_PASSWORD` (`admin` by default locally).

## Tests

The `tests/e2e` folder holds browser tests that click through both apps like a real user: register, post an ad with photos, moderation, search and filters, access rules, and admin pages.

```bash
cd tests/e2e
npm install && npx playwright install chromium
BLADE_URL=http://127.0.0.1:8000 npm run test:blade
REACT_URL=http://127.0.0.1:3000 npm run test:react
```

GitHub Actions runs both suites on every push to `main` against a fresh Postgres database (see [`.github/workflows/e2e.yml`](.github/workflows/e2e.yml)).

## Deployment

| Part | Service | Settings |
| --- | --- | --- |
| Database | [Neon](https://neon.tech) Postgres | `DATABASE_URL` on both Laravel services |
| Blade app + API | [Render](https://render.com) (Docker) | Described in [`render.yaml`](render.yaml). Set `APP_KEY`, `APP_URL`, `ADMIN_PASSWORD` |
| Photos | [Cloudinary](https://cloudinary.com) | `CLOUDINARY_URL` on both Laravel services |
| React app | [Vercel](https://vercel.com) | Root directory `V1_react/frontend`, `REACT_APP_API_URL` = the API URL |

After the React app is deployed, set `CORS_ALLOWED_ORIGINS` on the API to the Vercel URL.

## Authors

Final year project (PFE) by:

- **[ael-mouz](https://github.com/ael-mouz)**
- **[mohamed-IA](https://github.com/mohamed-IA)**

Demo ad photos come from [Unsplash](https://unsplash.com) and are used under the Unsplash License. Illustrations and the logo are part of the original project.
