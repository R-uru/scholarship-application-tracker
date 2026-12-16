# Scholarship Application Tracker (Laravel + MySQL)

A clean, simple, and fully functional **Laravel + MySQL** CRUD web application for tracking student scholarship applications. Built with strict MVC separation, Eloquent ORM, server-side validation, CSRF protection, HTTP method spoofing, an inline quick-status dropdown, and original offline-ready CSS.

---

## What Is This System?

### Normal Explanation
The **Scholarship Application Tracker** lets students or administrators record, view, search, filter, update, and delete scholarship applications stored permanently in a **MySQL** database.

- **Login Wall (Session Auth)**: All scholarship pages are protected behind Laravel's `auth` middleware. Sign in with the seeded demo account (`admin@scholarshiptracker.test` / `password123`) or register a new account.
- **Create**: Add a new scholarship application with applicant name, scholarship name, provider, grant amount (PHP), deadline, status, and notes.
- **Read**: View all applications in a responsive dashboard table (with summary cards, keyword search, and status filter) or click **View** to inspect one full record.
- **Update**: Either change the **Status** immediately via the color-coded inline dropdown on the table/detail page (`PATCH`), or click **Edit** to update all fields (`PUT`).
- **Delete**: Remove an application permanently from MySQL (`DELETE`) with a browser confirmation prompt to prevent accidental deletion.

### Caveman Explanation 🪨
> **Me have many scholarship paper. Me forget deadline. Me lose money.**
>
> So me build **Scholarship Tracker**:
> - **MySQL** = Big stone cave where all scholarship records live forever (even if computer sleep or turn off).
> - **Laravel** = Smart tribe helper who take your form, check if you wrote nonsense, and put it neatly in stone cave.
> - **Browser (Blade + CSS)** = Pretty cave painting so human eyes can click **Add**, **View**, **Edit**, **Delete**, or pick **Status dropdown** fast.

---

## How the MVC Flow Works

```text
Browser Click / Form Submit
        │
        ▼
  routes/web.php              (Traffic cop: decides which controller method runs)
        │
        ▼
ScholarshipApplicationController  (Brain: validates input, talks to Model, returns View/Redirect)
        │
        ▼
ScholarshipApplication Model  (Messenger: talks to MySQL table via Eloquent ORM)
        │
        ▼
MySQL (`scholarship_applications`) (Storage: saves rows permanently)
        │
        ▼
Blade Views + public/css/style.css (Face: draws HTML page for the user)
```

### Caveman MVC 🪨
- **Route** = Road sign. Tell traveler where to walk.
- **Controller** = Boss of village. Check rules, tell Messenger what to save or fetch.
- **Model** = Messenger. Only one allowed to talk to MySQL stone cave.
- **View (Blade)** = Painter. Only draw picture from what Boss give. Never dig in stone cave directly!

---

## How to Install and Run Locally

### Prerequisites
Make sure you have these installed on your computer:
1. **PHP 8.2+** (with `pdo_mysql` enabled)
2. **Composer 2.x**
3. **MySQL or MariaDB** (for example: **XAMPP**, **Laragon**, or standalone MySQL Server)

### Step-by-Step Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/R-uru/scholarship-application-tracker.git
   cd scholarship-application-tracker
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Create your `.env` file from `.env.example`**
   - On **Windows (PowerShell / CMD)**:
     ```powershell
     copy .env.example .env
     ```
   - On **macOS / Linux / Git Bash**:
     ```bash
     cp .env.example .env
     ```

4. **Generate the Laravel application key**
   ```bash
   php artisan key:generate
   ```

5. **Start MySQL and create the database**
   - Start **MySQL** in XAMPP / Laragon (or your local MySQL service).
   - Open phpMyAdmin or MySQL CLI and create an empty database named **`scholarship_tracker`**:
     ```sql
     CREATE DATABASE scholarship_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
     ```
   - Open `.env` and verify your MySQL settings match your local server:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=scholarship_tracker
     DB_USERNAME=root
     DB_PASSWORD=
     ```
     *(If your MySQL `root` user has a password, put it in `DB_PASSWORD=`.)*

6. **Run the database migrations and seed 6 sample records**
   ```bash
   php artisan migrate --seed
   ```

7. **Start the Laravel server**
   ```bash
   php artisan serve
   ```
   Open **[http://127.0.0.1:8000](http://127.0.0.1:8000)** in your browser. You will be redirected to `/login`. Sign in with the seeded demo account (or click **Register** to create your own):
   - **Email**: `admin@scholarshiptracker.test`
   - **Password**: `password123`

8. **Run automated tests (optional)**
   ```bash
   php artisan test
   ```

### Caveman Install Steps 🪨
1. `git clone` → Copy cave to your computer.
2. `composer install` → Grab Laravel tools from internet.
3. `copy .env.example .env` + `php artisan key:generate` → Make secret key file.
4. Start MySQL + make database `scholarship_tracker` → Dig empty stone cave.
5. `php artisan migrate --seed` → Build shelves in cave and put 6 example records inside.
6. `php artisan serve` → Open cave door at `http://127.0.0.1:8000`!

---

## Database Schema (`scholarship_applications`)

| Column | Type & Constraints | Purpose |
| :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` (PK, Auto-Increment) | Unique ID for each application |
| `applicant_name` | `VARCHAR(120)` NOT NULL | Student's full name |
| `scholarship_name` | `VARCHAR(150)` NOT NULL | Name of the scholarship program |
| `provider` | `VARCHAR(150)` NOT NULL | Sponsoring agency (CHED, DOST, LGU, etc.) |
| `amount` | `DECIMAL(10, 2)` NOT NULL | Grant amount in Philippine Pesos (PHP) |
| `deadline` | `DATE` NOT NULL | Submission deadline date |
| `status` | `VARCHAR(30)` DEFAULT `'Draft'` | `Draft`, `Submitted`, `Under Review`, `Approved`, or `Rejected` |
| `notes` | `TEXT` NULLABLE | Requirements checklist, remarks, or interview notes |
| `created_at` / `updated_at` | `TIMESTAMP` | Automatically tracked by Laravel |

---

## Every Important File Explained (Normal + Caveman)

### 1. `routes/web.php`
- **What it does**: Maps browser URLs and HTTP methods (`GET`, `POST`, `PUT`, `PATCH`, `DELETE`) to `ScholarshipApplicationController`.
  - `GET /` redirects to `/scholarships`.
  - `Route::resource('scholarships', ...)` registers all 7 standard CRUD routes (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`).
  - `PATCH /scholarships/{scholarship}/status` handles the quick inline status dropdown.
- **Caveman 🪨**: *"When human type `/scholarships`, send human to list page. When human click Save, send to store. When human pick dropdown, send to status updater. No road sign = human get lost (404)."*

---

### 2. `app/Http/Controllers/ScholarshipApplicationController.php`
- **What it does**: Contains all 8 controller actions:
  - `index()` — Fetches applications from MySQL (with optional search & status filter) and computes dashboard summary counts.
  - `create()` — Displays the empty Add Application form.
  - `store()` — Validates input with `$request->validate(...)`, saves a new row via `ScholarshipApplication::create()`, and redirects with a success flash message.
  - `show()` — Displays one application's complete details.
  - `edit()` — Displays the pre-filled Edit Application form.
  - `update()` — Validates input, updates the existing row in MySQL, and redirects to the detail page.
  - `updateStatus()` — Validates only `status`, updates that row immediately from the inline dropdown, and redirects `back()` with a flash message.
  - `destroy()` — Deletes the row from MySQL and redirects back to the list.
- **Caveman 🪨**: *"This is big brain. Every button click go here. Brain check: 'Did human type negative money? No! Reject!' If all good, Brain tell Model to save in MySQL, then tell browser 'Good job!' in green box."*

---

### 3. `app/Models/ScholarshipApplication.php`
- **What it does**: The Eloquent ORM model representing the `scholarship_applications` table.
  - `STATUSES` constant keeps all 5 valid statuses in one single place (used by validation and dropdowns).
  - `$fillable` lists the 7 columns allowed for mass assignment (`create()` / `update()`).
  - `$casts` automatically converts `deadline` to a Carbon date object and `amount` to a 2-decimal number.
- **Caveman 🪨**: *"This is cave translator. Instead of writing ugly raw SQL like `INSERT INTO...`, controller just say `ScholarshipApplication::create(...)` and Model speak SQL to MySQL for you."*

---

### 4. `database/migrations/2026_12_15_013605_create_scholarship_applications_table.php`
- **What it does**: Blueprint that creates (in `up()`) and drops (in `down()`) the `scholarship_applications` table in MySQL with exact column types, lengths, nullable rules, primary key, and timestamps.
- **Caveman 🪨**: *"This is blueprint for building stone shelf in MySQL. Run `php artisan migrate`, boom—table appear automatically. No manual phpMyAdmin clicking needed!"*

---

### 5. `database/seeders/ScholarshipApplicationSeeder.php` & `database/seeders/DatabaseSeeder.php`
- **What they do**: `ScholarshipApplicationSeeder` inserts 6 realistic sample scholarship records (CHED, DOST-SEI, LGU, SM Foundation, Metrobank Foundation, Aboitiz Foundation) covering all 5 statuses. `DatabaseSeeder` calls it when you run `php artisan migrate --seed`.
- **Caveman 🪨**: *"Empty table look sad during demo. Seeder throw 6 fake-but-realistic scholarship records into MySQL in 1 second so app look alive right away."*

---

### 6. `resources/views/layouts/app.blade.php`
- **What it does**: Master Blade template shared by every page. Loads `public/css/style.css`, renders the top navigation bar (**Scholarship Application Tracker**, **All Applications**, **+ Add Application**), displays flash messages (`session('success')` / `session('error')`), injects each page via `@yield('content')`, and renders the footer.
- **Caveman 🪨**: *"Header and footer written ONE time here. Every other page just wear this layout like jacket using `@extends('layouts.app')`."*

---

### 7. `resources/views/scholarships/index.blade.php`
- **What it does**: Main dashboard page. Displays the 4 summary stat cards, search/status filter bar, responsive table of records from MySQL, inline color-coded **Status dropdown** (`@csrf` + `@method('PATCH')`), and **View**, **Edit**, and **Delete** buttons (`@csrf` + `@method('DELETE')` + confirmation dialog). Shows a clean empty state if no records match.
- **Caveman 🪨**: *"Home screen. Show all scholarship rows from MySQL. Want quick status change? Click dropdown. Want details? Click View. Want fix typo? Click Edit. Want destroy? Click Delete (ask 'Are you sure?' first so no oopsie)."*

---

### 8. `resources/views/scholarships/create.blade.php`, `edit.blade.php`, and `_form.blade.php`
- **What they do**:
  - `create.blade.php` wraps `_form.blade.php` in a `POST` form with `@csrf` pointing to `scholarships.store`.
  - `edit.blade.php` wraps `_form.blade.php` in a `POST` form with `@csrf` and `@method('PUT')` pointing to `scholarships.update`.
  - `_form.blade.php` holds all 7 form inputs once (no duplicated HTML), displays top `@if ($errors->any())` + inline `@error('field')` validation messages, and preserves user input via `old()`.
- **Caveman 🪨**: *"Add page and Edit page share same form (`_form.blade.php`) so we don't write same HTML twice. `@csrf` = secret handshake so hacker cannot fake form. `@method('PUT')` = tell Laravel 'this is update, not new record'. `old()` = if you make mistake, form remember what you typed so you don't cry retyping."*

---

### 9. `resources/views/scholarships/show.blade.php`
- **What it does**: Dedicated detail page for a single scholarship application showing every column cleanly (formatted PHP amount, full deadline date, inline status dropdown, notes, and created/updated timestamps) plus **Back to List**, **Edit**, and **Delete** controls.
- **Caveman 🪨**: *"Zoom-in page for ONE scholarship. Shows everything including long notes and timestamps."*

---

### 10. `public/css/style.css`
- **What it does**: 100% original, hand-crafted responsive CSS loaded via `{{ asset('css/style.css') }}`. Uses CSS variables for the navy/slate academic theme, color-coded status pills/dropdowns, distinct action buttons, error input borders, and mobile responsiveness. Works 100% offline with zero CDN or `npm run dev` needed.
- **Caveman 🪨**: *"Make ugly black-and-white HTML look clean and professional. Zero internet needed, zero `npm` headache."*

---

### 11. `.env.example` & `.gitignore`
- **What they do**: `.env.example` documents the required environment keys (including MySQL settings) with safe placeholder values. `.gitignore` ensures your real `.env`, `/vendor`, and `/node_modules` are never uploaded to GitHub.
- **Caveman 🪨**: *"`.env` has your real password — keep secret! `.env.example` is safe template for GitHub. `.gitignore` is bouncer at club door blocking `.env` and giant `vendor/` folder from entering GitHub."*

---

### 12. `app/Http/Controllers/AuthController.php` & `resources/views/auth/{login,register}.blade.php`
- **What they do**: Implement the session-based login wall using Laravel's built-in `Auth` facade and `users` table (`GET/POST /login`, `GET/POST /register`, `POST /logout`), with `guest` and `auth` route middleware in `routes/web.php`.
- **Caveman 🪨**: *"Cave now have guard at door! Stranger cannot peek at scholarship papers. Show right email + password (or make new account), guard open gate. Click Logout, guard lock gate behind you."*

---

### 13. `tests/Feature/ScholarshipApplicationCrudTest.php` & `tests/Feature/AuthenticationTest.php`
- **What it does**: Automated PHPUnit feature tests verifying all CRUD operations (`GET /`, `index`, `create`, `store`, `show`, `edit`, `update`, `updateStatus`, `destroy`), validation errors, redirects, flash messages, and database assertions.
- **Caveman 🪨**: *"Robot tester. Run `php artisan test` and robot click every button in 1 second to prove nothing is broken."*
