# InertiaCRM

Un CRM semplice pensato per freelancer. Gestisce clienti (Company), referenti (Contact), progetti (Project) e attività (Task). Progetto nato anche per imparare Inertia.js + Vue 3 in un contesto Laravel reale.

## Stack

| Layer | Tecnologia |
|---|---|
| Backend | Laravel 13, PHP 8.3 |
| Auth | Laravel Fortify (headless) — NON Breeze |
| Frontend bridge | Inertia.js v3 |
| Frontend | Vue 3 + TypeScript (Composition API, `<script setup>`) |
| Stile | Tailwind CSS v4 (config via CSS, non tailwind.config.js) |
| Componenti UI | Reka UI (primitives headless) + pattern shadcn-vue |
| Route helpers | Laravel Wayfinder (genera `resources/js/actions/` e `resources/js/routes/`) |
| Permessi | Spatie Laravel Permission (ruoli: `admin`, `user`) |
| DB (dev) | SQLite |
| Build | Vite 8 |
| Font | Bunny Fonts — Instrument Sans |

## Modelli e relazioni

```
User
 └─ roles (Spatie HasRoles)

Company
 ├─ hasMany Contact
 ├─ hasMany Project
 └─ morphMany Note

Contact
 ├─ belongsTo Company (nullable)
 ├─ hasMany Task
 └─ morphMany Note

Project
 ├─ belongsTo Company (nullable)
 ├─ hasMany Task
 └─ morphMany Note

Task
 ├─ belongsTo Project (nullable)
 └─ belongsTo Contact (nullable)

Note
 └─ morphTo noteable (Company | Contact | Project)
 └─ belongsTo User
```

## Enum PHP

Tutti in `app/Enums/`, sono backed enum (string):

- `TaskStatus` — `todo`, `in_progress`, `done`
- `TaskPriority` — `low`, `medium`, `high`
- `ProjectStatus` — `draft`, `active`, `completed`, `cancelled`

Ogni enum ha un metodo `label(): string` che restituisce la traduzione italiana. Usare sempre gli enum nel codice, mai stringhe grezze.

## Convenzioni Inertia

- Le **pagine** stanno in `resources/js/pages/`. Il nome del file determina il componente che Inertia carica (`Inertia::render('Companies/Index')` → `pages/Companies/Index.vue`).
- Il **layout** viene assegnato in `app.ts` in base al prefisso del nome pagina:
  - `auth/*` → `AuthLayout`
  - `settings/*` → `AppLayout` + `SettingsLayout`
  - tutto il resto → `AppLayout` (sidebar)
  - `Welcome` → nessun layout
- Per breadcrumb usare `defineOptions({ layout: { breadcrumbs: [...] } })` nella pagina.
- **Non usare** `route()` helper di Ziggy. Usare **Wayfinder**: le funzioni tipizzate sono in `resources/js/routes/` (per GET) e `resources/js/actions/` (per form POST/PUT/DELETE).
- I **shared props** globali (es. `auth`, `sidebarOpen`) sono dichiarati in `resources/js/types/global.d.ts` dentro `InertiaConfig.sharedPageProps`.

## Convenzioni Vue / TypeScript

- Composition API con `<script setup lang="ts">` sempre.
- I tipi dei props Inertia vanno definiti inline con `defineProps<{...}>()`, non con `withDefaults` salvo default necessari.
- Usare `useForm()` di `@inertiajs/vue3` per tutti i form — gestisce loading state, errori e reset automaticamente.
- `cn()` da `@/lib/utils` per comporre classi Tailwind condizionali (clsx + tailwind-merge).
- I componenti UI riusabili stanno in `resources/js/components/ui/` seguendo il pattern shadcn-vue (un file per componente + `index.ts`).

## Convenzioni Laravel

- Controller snelli: logica di business nei model o in classi dedicate, non nei controller.
- Usare sempre `Inertia::render()` con un array di props tipizzato. Evitare di passare interi model Eloquent — usare `->only(...)` o resource transformer.
- I **flash message** verso il frontend passano via sessione con chiave `flash` e vengono letti da `initializeFlashToast()` in `app.ts` (via `vue-sonner`).
- Le route protette stanno nel gruppo `auth` + `verified`. Usare middleware Spatie (`role:admin`) per le sezioni riservate.
- Migrazioni: usare sempre `constrained()` sulle foreign key e definire il comportamento on delete (`cascadeOnDelete` / `nullOnDelete`).

## Ruoli

| Ruolo | Accesso |
|---|---|
| `admin` | Accesso completo, gestione utenti e ruoli |
| `user` | Accesso standard alle proprie risorse |

## Comandi utili

```bash
# Avvia tutto (server + queue + logs + vite)
composer dev

# Migra e riseed da zero
php artisan migrate:fresh --seed

# Genera i tipi Wayfinder dopo aver aggiunto route
php artisan wayfinder:generate

# Linting PHP
composer lint

# Type check TypeScript
npm run types:check
```

## Utenti di seed

| Email | Password | Ruolo |
|---|---|---|
| admin@example.com | password | admin |
| user@example.com | password | user |
