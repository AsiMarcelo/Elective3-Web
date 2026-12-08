# 4Hire-Web — Local Development Setup

This guide walks you through running the 4Hire-Web PHP application locally on your own machine. The project is a PHP 8.x web app originally configured for Vercel serverless deployment; this README explains how to run it on `localhost` using PHP's built-in web server.

---

## Table of Contents

1. [Project Overview](#project-overview)
2. [Prerequisites](#prerequisites)
3. [Step 1: Clone the Repository](#step-1-clone-the-repository)
4. [Step 2: Install PHP Dependencies](#step-2-install-php-dependencies)
5. [Step 3: Set Up Supabase (Database & Storage)](#step-3-set-up-supabase-database--storage)
6. [Step 4: Configure Environment Variables](#step-4-configure-environment-variables)
7. [Step 5: Run the Application Locally](#step-5-run-the-application-locally)
8. [Step 6: Create an Admin Account](#step-6-create-an-admin-account)
9. [Available Routes](#available-routes)
10. [Security Notes](#security-notes)

---

## Project Overview

- **Language:** PHP 8.5+
- **Package Manager:** Composer
- **Database:** Supabase PostgreSQL (hosted in the cloud — you do not install PostgreSQL locally)
- **AI:** Google Gemini (resume keyword extraction & classification)
- **Local server:** PHP built-in server (`php -S`) with `local-router.php` to mirror Vercel routing
- **Static assets:** CSS in `/css/`, images in `/Images/`
- **Serverless functions:** PHP files in `/api/` (login, signup, dashboards, etc.)

---

## Prerequisites

### 1. PHP

Install PHP 8.5 or newer.

**Windows:**
- Download from https://windows.php.net/ or use [phpbrew](https://github.com/phpbrew/phpbrew)
- Add PHP to your system PATH

Verify installation:

```bash
php -v
```

Required PHP extensions (usually enabled by default):

| Extension | Purpose |
|-----------|---------|
| `pdo_pgsql` | PostgreSQL database driver |
| `curl` | HTTP requests to Gemini API |
| `openssl` | Secure connections to Supabase |
| `mbstring` | Multibyte string handling |
| `fileinfo` | File type validation |

Check loaded extensions:

```bash
php -m
```

### 2. Composer

Install Composer from https://getcomposer.org/

Verify installation:

```bash
composer --version
```

---

## Step 1: Clone the Repository Branch

```bash
git clone https://github.com/AsiMarcelo/Elective3-Web/blob/Local-running/README-setup.md
cd Elective3-Web
```

Or, if you already have the folder:

- Navigate to the project folder in your file explorer
- Copy the file path
- type cd <file-path> in the VS terminal 


---

## Step 2: Install PHP Dependencies

From the project root, run:

```bash
composer install
```

This reads `composer.lock` and installs all required packages into `/vendor/`, including:

- `gemini-api-php/client` — Google Gemini API client
- `symfony/http-client` — HTTP client
- `nyholm/psr7` — PSR-7 HTTP message implementations
- `vlucas/phpdotenv` — Environment variable loader
- `smalot/pdfparser` — PDF text extraction

The `/vendor/` directory is gitignored and should never be committed.

---

## Step 3: Set Up Supabase (Database & Storage)

The application connects to an existing Supabase PostgreSQL database. You need a Supabase project and the correct schema.

### 3.1 Create a Supabase Project

1. Go to https://supabase.com and create a new project.
2. Note your project's **Database URL**, **Project URL**, and **API keys** from the project settings.

### 3.2 Run the Database Migrations

In the Supabase SQL Editor, run the migration files in this order:

1. `database/001_employers.sql` — Creates the employers table
2. `database/002_applicant_resumes.sql` — Adds resume columns and creates the private storage bucket
3. `database/003_employer_verification.sql` — Adds employer verification fields

Make sure your Supabase project also has a `public.users` table (referenced by the auth code). If it does not exist, create it with columns such as `id`, `full_name`, `email`, `password_hash`, `role`, and `profile_picture_path`.

### 3.3 Create a Storage Bucket

The migration `002_applicant_resumes.sql` attempts to create a private bucket named `applicant-resumes`. If it does not exist, create it manually in the Supabase Dashboard under Storage, with:

- **Bucket ID:** `applicant-resumes`
- **Public:** No (private)
- **File size limit:** 5 MiB
- **Allowed MIME types:** `application/pdf`, `application/msword`, `application/vnd.openxmlformats-officedocument.wordprocessingml.document`

---

## Step 4: Configure Environment Variables

The project uses `envi.env` for environment variables (gitignored — never committed). There is no `.env` in the repository.

### 4.1 Create Your Local Env File

Create `envi.env` in the project root:

```bash
# Windows (Command Prompt)
type nul > envi.env

# Windows (PowerShell)
New-Item envi.env

# macOS / Linux
touch envi.env
```

### 4.2 .env.example

Below is the `.env.example` template. Copy the variable names into your local `envi.env` and fill in your own values from your Supabase project and Gemini API console.

```ini
# ============================================
# .env.example — DO NOT COMMIT REAL VALUES
# ============================================

# Database (Supabase PostgreSQL)
DB_CONNECTION=pgsql
DB_HOST=your-project-ref.supabase.co
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=your-supabase-username
DB_PASSWORD=your-supabase-password

# Supabase (client-safe values only)
SUPABASE_URL=https://your-project-ref.supabase.co

# --- IMPORTANT ---
# SUPABASE_SERVICE_ROLE_KEY is a SERVER-SECRET key.
# - Never put it in client-side code (browser JavaScript).
# - Never commit it to the repository.
# - It belongs only in your local envi.env (gitignored) or your server's environment.
# - In this repo, .env.example lists it by name only; no value is stored here.
# ---
# SUPABASE_SERVICE_ROLE_KEY=your-service-role-key

# Google Gemini API
GEMINI_API_KEY=your-gemini-api-key
```

### 4.3 What Each Variable Means

| Variable | Description | Example |
|----------|-------------|---------|
| `DB_CONNECTION` | Database driver | `pgsql` |
| `DB_HOST` | Supabase hostname (from Supabase project settings → Database) | `aws-0-ap-northeast-1.pooler.supabase.com` |
| `DB_PORT` | PostgreSQL port | `5432` |
| `DB_DATABASE` | Database name | `postgres` |
| `DB_USERNAME` | Supabase database user | `postgres.xxxxxxxxxxxx` |
| `DB_PASSWORD` | Supabase database password | *(your database password)* |
| `SUPABASE_URL` | Your Supabase project URL | `https://xxxxx.supabase.co` |
| `SUPABASE_SERVICE_ROLE_KEY` | **Server-only** Supabase service role key | *(never in repo, never in client)* |
| `GEMINI_API_KEY` | Google Gemini API key from https://makersuite.google.com/ | `AIza...` |

### 4.4 Security Reminder

> **Do not put a Supabase service_role key in the client or in the repository.** An anon key may be listed by name only. The `envi.env` file is already in `.gitignore` and will not be committed.


---

## Step 5: Run the Application Locally

Start PHP's built-in web server using the included `local-router.php`, which mirrors the routing rules from `vercel.json`:

```bash
php -S localhost:8000 local-router.php
```

You should see output similar to:

```
[PHP 8.5.10] Development server is running at http://localhost:8000
```

Open your browser and go to:

```
http://localhost:8000
```

The router will:
- Serve static files (CSS, images) directly from `/css/` and `/Images/`
- Route all other requests to `/api/` (matching the Vercel deployment behavior)

### Stop the Server

Press `Ctrl+C` in the terminal where the server is running.

---

## Step 6: Create an Admin Account

You need at least one admin user to access the admin dashboard.

### Option A: Interactive (requires a TTY)

```bash
php scripts/create_admin.php
```

Follow the prompts to enter an admin name and email. A one-time password will be generated and displayed — save it.

### Option B: Non-interactive (if you get "stdout is not a tty")

If your terminal does not allocate a TTY, create `scripts/create_admin_cli.php` with hardcoded values (based on `create_admin.php`), then run:

```bash
php scripts/create_admin_cli.php
```

---

## Available Routes

| Page | Local URL |
|------|-----------|
| Home / Login redirect | `http://localhost:8000/` |
| Login | `http://localhost:8000/Auth/login.php` |
| Sign Up | `http://localhost:8000/Auth/SignUp.php` |
| Admin Dashboard | `http://localhost:8000/api/Dashboards/Admin.php` |
| Employer Dashboard | `http://localhost:8000/api/Dashboards/Employer.php` |
| Applicant Dashboard | `http://localhost:8000/api/Dashboards/Applicant.php` |
| Database Connection Test | `http://localhost:8000/api/db-test.php` |

---

## Project Structure

```
.
├── api/                  # PHP serverless functions (Vercel routes)
│   ├── Auth/             # Login, signup, logout, resume upload
│   ├── Dashboards/       # Admin, employer, applicant dashboards
│   ├── index.php         # Auth redirect router
│   └── db-test.php       # Database connection test
├── css/                  # Stylesheets
├── database/             # SQL migration files
├── GeminiFuncs/          # Gemini AI + PDF processing
├── includes/config/      # PHP config (database, auth, storage, etc.)
├── Images/               # Static images
├── scripts/              # CLI scripts (admin creation)
├── vendor/               # Composer dependencies (gitignored)
├── envi.env              # Local environment variables (gitignored)
├── local-router.php      # Local dev router
├── vercel.json           # Vercel deployment config
├── composer.json         # PHP dependencies
└── .gitignore            # Git ignore rules
```

---

## Troubleshooting

| Problem | Likely Cause | Fix |
|---------|-------------|-----|
| `The mysqli extension is missing` / `could not find driver` | Missing `pdo_pgsql` | Enable `extension=pdo_pgsql` in `php.ini` |
| `Database connection failed` | Wrong DB credentials or network | Verify `envi.env` matches your Supabase project |
| `GEMINI_API_KEY is missing` | Env var not loaded | Ensure `envi.env` exists in project root |
| `Class 'Smalot\PdfParser\Parser' not found` | Composer deps missing | Run `composer install` |
| 404 on every page | Router not active | Start server with `local-router.php`: `php -S localhost:8000 local-router.php` |
| `stdout is not a tty` | `create_admin.php` needs interactive terminal | Use the non-interactive admin script instead |

---

## License

This project is part of the Elective3-Web course repository.
