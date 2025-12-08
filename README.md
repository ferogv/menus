# 🍽️ Menus
### Activity 11 — Blade templates: primary layout, menu and shared footer

**Autor:** Fernando Gorostieta Vargas  

---

## 📖 Project summary

Este pequeño proyecto en **Laravel 7** demuestra la herencia de plantillas Blade y la composición de layouts.  
Contiene un layout maestro (vista primaria) con un menú de navegación superior y un footer compartido.  
Tres páginas independientes heredan ese layout: **Home**, **Photos** y **Contact**.  
Cada página contiene contenido distinto y concreto para que el instructor pueda verificar la herencia, el enrutamiento y el comportamiento de la UI.

El repositorio es intencionalmente minimalista y enfocado en el objetivo de aprendizaje:  
- Comprender cómo funcionan los layouts, secciones y parciales en Blade.  
- Detectar la ruta activa en una vista.  
- Incluir un footer en todas las páginas.  

---

## ✨ Features implemented

- Layout maestro con navegación y footer fijo (`resources/views/layouts/app.blade.php`).  
- Tres páginas que extienden el layout:
  - **Home (`/`)** — resumen del proyecto y enlaces.  
  - **Photos (`/photos`)** — galería de imágenes de ejemplo.  
  - **Contact (`/contact`)** — tarjeta de contacto y formulario de muestra (deshabilitado).  
- Resaltado de menú activo usando `request()->routeIs(...)`.  
- Footer parcial (`resources/views/partials/footer.blade.php`) incluido en el layout y mostrado en todas las páginas.  
- Todas las páginas accesibles vía rutas nombradas y resueltas por `MenuController`.  

---

## 📂 Files of interest

- `routes/web.php` — definiciones de rutas.  
- `app/Http/Controllers/MenuController.php` — controlador que retorna las vistas.  
- `resources/views/layouts/app.blade.php` — layout maestro (navegación + footer + contenido `@yield`).  
- `resources/views/partials/footer.blade.php` — footer parcial incluido en el layout.  
- `resources/views/home.blade.php` — vista Home.  
- `resources/views/photos.blade.php` — vista Photos.  
- `resources/views/contact.blade.php` — vista Contact.  
- `README.md` — este archivo.  
- `docs/` — recomendado para capturas y reporte de entrega.  

---

## ⚙️ Installation (local, fresh clone)

1. Clonar el repositorio y entrar en la carpeta:
```bash
git clone https://github.com/<your-username>/menus.git
cd menus
```

2. Instalar dependencias PHP:
```bash
composer install
```

3. (Opcional) Instalar dependencias frontend y compilar assets:
```bash
npm install
npm run dev
```

4. Copiar archivo de entorno y generar app key:
```bash
cp .env.example .env
php artisan key:generate
```
Editar `.env` para configurar credenciales de base de datos si se usarán características con DB.

5. Servir la aplicación:
```bash
php artisan serve
```
Abrir la URL que imprime el comando y navegar a `/`, `/photos` y `/contact`.

---

## 🛣️ Routes and usage

- **GET `/`** → Home page (route name: `home`)  
- **GET `/photos`** → Photos gallery (route name: `photos`)  
- **GET `/contact`** → Contact page (route name: `contact`)  

Las rutas están definidas en `routes/web.php` y resueltas por `MenuController`.

---

## 🧩 How Blade inheritance and active highlighting are implemented

- Layout maestro (`layouts/app.blade.php`) contiene la estructura y el menú. Define un placeholder de contenido:
```blade
@yield('content')
```

- Cada vista usa:
```blade
@extends('layouts.app')
@section('title', 'Page Title')
@section('content')
  <!-- contenido específico de la página -->
@endsection
```

- Resaltado de menú activo con helper de Laravel:
```blade
<a class="nav-link {{ request()->routeIs('photos') ? 'active' : '' }}" href="{{ route('photos') }}">Photos</a>
```

- Footer implementado como parcial (`resources/views/partials/footer.blade.php`) e incluido en el layout:
```blade
@include('partials.footer')
```

---

## 🎨 Visual and UX details

- El layout usa una regla CSS flexbox para que el footer se mantenga al fondo de la ventana cuando el contenido es corto y se empuje hacia abajo cuando crece.  
- La navegación es responsiva (Bootstrap 4) y soporta el toggler móvil.  

---
