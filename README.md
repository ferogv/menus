# menus

Activity 11 — Blade templates: primary layout, menu and shared footer

Author: Fernando Gorostieta Vargas

---

## Project summary

This small Laravel 7 project demonstrates Blade template inheritance and layout composition. It contains a master layout (primary view) with a top navigation menu and a shared footer. Three independent pages inherit that layout: Home, Photos and Contact. Each page contains distinct, concrete content so the instructor can verify correct inheritance, routing and UI behavior.

This repository is intentionally minimal and focused on the learning objective: understand how Blade layouts, sections and partials work, how to detect the active route in a view, and how to include a footer across all pages.

---

## Features implemented

- Master layout with navigation and a sticky footer (layout located at `resources/views/layouts/app.blade.php`).
- Three pages that extend the master layout:
  - Home (`/`) — project overview and links
  - Photos (`/photos`) — a gallery of placeholder images
  - Contact (`/contact`) — contact card and sample (disabled) form
- Active menu highlighting: the menu visually marks the current section using `request()->routeIs(...)`.
- Footer partial (author info) is included in the layout and shown on every page.
- All pages are reachable via named routes and resolved by a simple controller (`MenuController`).

---

## Files of interest

- `routes/web.php` — route definitions for the three pages.
- `app/Http/Controllers/MenuController.php` — controller that returns the views.
- `resources/views/layouts/app.blade.php` — master Blade layout (navigation + footer + content @yield).
- `resources/views/partials/footer.blade.php` — footer partial included by the layout.
- `resources/views/home.blade.php` — Home page view (extends the layout).
- `resources/views/photos.blade.php` — Photos page view (extends the layout).
- `resources/views/contact.blade.php` — Contact page view (extends the layout).
- `README.md` — this file.
- `docs/` — (recommended) place screenshots and the submission report here.

---

## Installation (local, fresh clone)

1. Clone the repo and enter the folder:
```bash
git clone https://github.com/<your-username>/menus.git
cd menus
```

2. Install PHP dependencies:
```bash
composer install
```

3. (Optional) Install frontend dependencies and build assets:
```bash
npm install
npm run dev
```

4. Copy environment file and generate app key:
```bash
cp .env.example .env
php artisan key:generate
```
Edit `.env` to configure database credentials if you will use DB-backed features.

5. Serve the application:
```bash
php artisan serve
```
Open the URL provided by the command and browse to `/`, `/photos` and `/contact`.

---

## Routes and usage

- GET `/` → Home page (route name: `home`)
- GET `/photos` → Photos gallery (route name: `photos`)
- GET `/contact` → Contact page (route name: `contact`)

The routes are defined in `routes/web.php` and resolved by `MenuController`.

---

## How Blade inheritance and active highlighting are implemented

- Master layout (`layouts/app.blade.php`) contains the site scaffolding and the navigation menu. It defines a content placeholder with:
```blade
@yield('content')
```
- Each page view uses:
```blade
@extends('layouts.app')
@section('title', 'Page Title')
@section('content')
  <!-- page-specific content -->
@endsection
```
- Active menu highlighting uses Laravel's request helper with named routes:
```blade
<a class="nav-link {{ request()->routeIs('photos') ? 'active' : '' }}" href="{{ route('photos') }}">Photos</a>
```
This evaluates to `active` on the Photos route and the CSS in the layout applies the highlight style.

- Footer is implemented as a partial (`resources/views/partials/footer.blade.php`) and included once in the layout:
```blade
@include('partials.footer')
```
Because the footer is in the layout, it appears on every page that extends the layout.

---

## Visual and UX details

- The layout uses a small flexbox CSS rule so the footer sits at the bottom of the viewport when page content is short and is pushed down when content grows.
- The navigation is responsive (Bootstrap 4) and supports the mobile toggler.

---
