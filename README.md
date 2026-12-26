# Supabase Auth API

A small REST API built with Laravel that uses Supabase Auth. Users can sign up, log in and log out, and protected routes are guarded by a single reusable middleware.

## Features

- Email and password sign up and login
- Access token verification through Supabase
- Reusable auth middleware for protected routes
- Logout
- Interactive Swagger UI at `/docs`

## Requirements

- PHP 8.3 or newer
- Composer
- A free [Supabase](https://supabase.com) project

## Setup

```bash
git clone <your-repo-url> auth-api
cd auth-api
composer install
cp .env.example .env
php artisan key:generate
```

### Environment variables

Add your Supabase values to `.env`:

| Variable | Description | Where to find it |
|---|---|---|
| `SUPABASE_URL` | Project URL | Supabase dashboard → **Connect** |
| `SUPABASE_KEY` | Publishable key (`sb_publishable_...`) | **Settings → API Keys** |

Do not use the secret or `service_role` key, and never commit `.env`.

For local testing, turn off **Confirm email** under **Authentication → Sign In / Providers**.

## Run

```bash
php artisan serve
```

The API is now at `http://localhost:8000/api`.

## API reference

| Method | Endpoint | Auth | Description | Success | Errors |
|---|---|---|---|---|---|
| POST | `/auth/signup` | No | Register a user | 201 | 400 |
| POST | `/auth/login` | No | Get access and refresh tokens | 200 | 400, 401 |
| POST | `/auth/logout` | Yes | End the session | 204 | 401, 502 |
| GET | `/public/info` | No | Public message | 200 | |
| GET | `/protected/profile` | Yes | User's id, email and creation date | 200 | 401 |
| GET | `/protected/dashboard` | Yes | Second protected route | 200 | 401 |

Protected routes need this header:

```
Authorization: Bearer <access_token>
```

## Quick test

Use a real email address. Supabase rejects placeholder ones.

```bash
curl -i -X POST http://localhost:8000/api/auth/signup \
  -H "Content-Type: application/json" \
  -d '{"email":"you@yourdomain.com","password":"password123"}'

curl -i -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"you@yourdomain.com","password":"password123"}'

curl -i http://localhost:8000/api/protected/profile \
  -H "Authorization: Bearer <access_token>"
```

## Swagger UI

<img width="1593" height="731" alt="Screenshot 2026-12-26 at 1 15 56 PM" src="https://github.com/user-attachments/assets/9e1acd0a-2e4e-4199-abce-f0ed4c5cb39c" />
