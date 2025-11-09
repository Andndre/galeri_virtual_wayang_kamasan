# Galeri Virtual Wayang Kamasan - AI Coding Instructions

## Project Overview

This is a **Laravel 10 + Vite + React** hybrid application for a virtual gallery of Wayang Kamasan paintings. The project features a traditional Indonesian art gallery with AR (Augmented Reality) capabilities.

## Architecture Pattern

-   **Frontend**: Hybrid approach - Blade templates with jQuery for existing pages, React components for new interactive features
-   **Backend**: Standard Laravel MVC with custom user roles (admin/pelukis)
-   **Database**: MySQL with `users`, `lukisans`, and `lukisan_ars` tables
-   **Assets**: Vite for bundling, Tailwind CSS for styling

## Key Domain Concepts

-   **Pelukis**: Artists/painters (users with `is_admin = 0`)
-   **Lukisan**: Traditional paintings with title, price, image
-   **LukisanAr**: AR-enabled paintings (no title field, only image + description)
-   **User roles**: Admin (`is_admin = 1`) vs Pelukis (`is_admin = 0`)

## Route Structure

```
/ (guest routes)
├── /daftar-pelukis - Artist listing
├── /pelukis-detail/{id} - Artist profile
└── /pelukis-ar/{id} - AR paintings view

/admin (admin panel)
└── /pelukis - Manage artists

/pelukis (artist dashboard)
├── /lukisan - Manage traditional paintings
├── /lukisan-ar - Manage AR paintings
└── /profile - Artist profile management
```

## Database Relationships

-   `User` hasMany `Lukisan` via `id_creator`
-   `User` hasMany `LukisanAr` via `id_creator`
-   **Important**: `lukisan_ars` table had `title` column removed in migration `2024_11_17_222140`

## Styling System

-   **Primary colors**: `marun` (#8F2918), `orange` (#F5804E), `cokelat` (#B9825A), `light` (#FEE2C8)
-   **Font**: `font-joti` (Joti One) for headers, default sans for body
-   **Layout**: Uses `100dvh` for full viewport height
-   **Components**: Blade components in `resources/views/components/`

## Development Workflow

```bash
# Frontend development
npm run dev          # Vite dev server with HMR

# Backend development
php artisan serve    # Laravel dev server
php artisan migrate  # Run migrations
```

## File Upload Patterns

-   Profile pictures: `public/profile_picture/`
-   Paintings: `public/lukisan/`
-   Use `asset()` helper for public URLs

## Blade Layout Structure

-   `layouts/guest.blade.php` - Public pages with Wayang background
-   `layouts/admin.blade.php` - Admin dashboard
-   `layouts/pelukis.blade.php` - Artist dashboard
-   All layouts include jQuery, Vite assets, and custom CSS sections

## React Integration

-   React setup exists (`@vitejs/plugin-react`, React 19.2.0)
-   Mount React components using `data-react-component` pattern
-   Use for interactive features like paint tools, while keeping existing Blade+jQuery pages

## Code Conventions

-   Controller methods follow `{entity}{Action}` pattern: `pelukisIndex()`, `lukisanStore()`
-   Route names use dot notation: `guest.pelukis.detail`, `pelukis.lukisan.create`
-   Blade views mirror route structure in `resources/views/`
-   Models use simple fillable arrays, relationships defined explicitly
