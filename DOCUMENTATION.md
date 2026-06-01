# KitweFixFinder — Project Documentation

## Overview
KitweFixFinder is a Laravel-based web application that connects clients in Kitwe with local technicians (electricians, plumbers, carpenters, etc.). Clients can browse technicians, send booking requests, and leave reviews. Technicians can manage their profile and respond to bookings.

---

## Tech Stack
- **Framework:** Laravel (PHP)
- **Frontend:** Blade templates, Tailwind CSS, Alpine.js
- **Database:** SQLite (development)
- **Auth:** Laravel Breeze

---

## Database Structure

### Tables

#### `users`
| Column             | Type      | Notes                        |
|--------------------|-----------|------------------------------|
| id                 | bigint    | Primary key                  |
| name               | string    |                              |
| email              | string    | Unique                       |
| role               | enum      | `client` or `technician`     |
| phone              | string    | Nullable                     |
| password           | string    | Hashed                       |
| email_verified_at  | timestamp | Nullable                     |
| remember_token     | string    |                              |
| timestamps         |           |                              |

#### `categories`
| Column     | Type   | Notes        |
|------------|--------|--------------|
| id         | bigint | Primary key  |
| name       | string |              |
| slug       | string | Unique       |
| icon       | string | Emoji icon   |
| timestamps |        |              |

#### `technician_profiles`
| Column       | Type    | Notes                          |
|--------------|---------|--------------------------------|
| id           | bigint  | Primary key                    |
| user_id      | bigint  | FK → users (cascade delete)    |
| category_id  | bigint  | FK → categories (cascade delete)|
| bio          | text    | Nullable                       |
| location     | string  |                                |
| hourly_rate  | decimal | Nullable                       |
| is_available | boolean | Default: true                  |
| timestamps   |         |                                |

#### `bookings`
| Column        | Type      | Notes                              |
|---------------|-----------|------------------------------------|
| id            | bigint    | Primary key                        |
| client_id     | bigint    | FK → users (cascade delete)        |
| technician_id | bigint    | FK → users (cascade delete)        |
| description   | text      |                                    |
| status        | enum      | `pending`, `accepted`, `declined`, `completed` |
| scheduled_at  | timestamp | Nullable                           |
| timestamps    |           |                                    |

#### `reviews`
| Column        | Type    | Notes                           |
|---------------|---------|---------------------------------|
| id            | bigint  | Primary key                     |
| booking_id    | bigint  | FK → bookings (cascade delete)  |
| client_id     | bigint  | FK → users (cascade delete)     |
| technician_id | bigint  | FK → users (cascade delete)     |
| rating        | tinyint | 1–5                             |
| comment       | text    | Nullable                        |
| timestamps    |         |                                 |

---

## Models & Relationships

### User
- `isTechnician()` — returns true if role is `technician`
- `hasOne` → TechnicianProfile
- `hasMany` → Booking (as client, via `client_id`)
- `hasMany` → Booking (as technician, via `technician_id`)
- `hasMany` → Review (received, via `technician_id`)

### Category
- `hasMany` → TechnicianProfile

### TechnicianProfile
- `belongsTo` → User
- `belongsTo` → Category
- `averageRating()` — returns avg rating from reviews received

### Booking
- `belongsTo` → User (client)
- `belongsTo` → User (technician)
- `hasOne` → Review

### Review
- `belongsTo` → Booking
- `belongsTo` → User (client)
- `belongsTo` → User (technician)

---

## Routes

### Public
| Method | URI                          | Name                  | Description                  |
|--------|------------------------------|-----------------------|------------------------------|
| GET    | `/`                          | —                     | Welcome / landing page       |
| GET    | `/technicians`               | `technicians.index`   | Browse technicians           |
| GET    | `/technicians/{id}`          | `technicians.show`    | Technician profile page      |

### Auth Required
| Method | URI                              | Name                        | Description                        |
|--------|----------------------------------|-----------------------------|------------------------------------|
| GET    | `/dashboard`                     | `dashboard`                 | Role-based dashboard               |
| GET    | `/bookings`                      | `bookings.index`            | My bookings list                   |
| POST   | `/technicians/{id}/book`         | `bookings.store`            | Send booking request               |
| PATCH  | `/bookings/{id}`                 | `bookings.update`           | Accept / decline / complete        |
| POST   | `/bookings/{id}/review`          | `reviews.store`             | Submit review (client only)        |
| GET    | `/profile`                       | `profile.edit`              | Edit profile                       |
| PATCH  | `/profile`                       | `profile.update`            | Update name/email                  |
| PATCH  | `/profile/technician`            | `technician-profile.update` | Update technician profile          |
| DELETE | `/profile`                       | `profile.destroy`           | Delete account                     |

---

## Controllers

| Controller                    | Methods                        | Notes                                      |
|-------------------------------|--------------------------------|--------------------------------------------|
| `TechnicianController`        | `index`, `show`                | Browse & view technician profiles          |
| `BookingController`           | `index`, `store`, `update`     | Manage bookings                            |
| `ReviewController`            | `store`                        | Submit review on completed booking         |
| `TechnicianProfileController` | `update`                       | Technician updates their own profile       |
| `ProfileController`           | `edit`, `update`, `destroy`    | General user profile management            |
| `Auth\RegisteredUserController` | `create`, `store`            | Registration with role + technician setup  |

---

## Views

```
resources/views/
├── welcome.blade.php               # Landing page
├── dashboard.blade.php             # Role-based dashboard
├── technicians/
│   ├── index.blade.php             # Browse technicians (filter by category/location)
│   └── show.blade.php              # Technician profile + booking form + reviews
├── bookings/
│   └── index.blade.php             # My bookings (accept/decline/complete/review)
├── profile/
│   ├── edit.blade.php              # Profile edit page
│   └── partials/
│       ├── update-profile-information-form.blade.php
│       ├── update-password-form.blade.php
│       ├── update-technician-profile-form.blade.php  # Technician only
│       └── delete-user-form.blade.php
├── auth/
│   ├── login.blade.php
│   ├── register.blade.php          # Role selection + conditional technician fields
│   ├── forgot-password.blade.php
│   ├── reset-password.blade.php
│   ├── verify-email.blade.php
│   └── confirm-password.blade.php
└── layouts/
    ├── app.blade.php
    ├── guest.blade.php
    └── navigation.blade.php
```

---

## Seeders

Run with: `php artisan migrate:fresh --seed`

| Seeder             | What it creates                                      |
|--------------------|------------------------------------------------------|
| `CategorySeeder`   | 8 categories: Electrician, Plumber, Carpenter, Painter, Mason, Welder, AC Technician, Cleaner |
| `TechnicianSeeder` | 3 technicians per category (24 total) with Kitwe locations |
| `DatabaseSeeder`   | 1 test client: `client@example.com` / `password`    |

---

## Features Implemented

- [x] User registration with role selection (client / technician)
- [x] Technician profile creation on registration
- [x] Browse technicians with category and location filters
- [x] Technician profile page with booking form and reviews
- [x] Booking request flow (client sends → technician accepts/declines → marks complete)
- [x] Review system (client reviews after completed booking, rating 1–5)
- [x] Role-based dashboard with stats and recent bookings
- [x] Technician profile management (bio, rate, location, availability)
- [x] Responsive navigation with mobile hamburger menu
- [x] Landing page with hero, category grid, how it works, CTA

---

## Features To Build Next

- [ ] Search improvements (rating filter, price range, availability toggle)
- [ ] Notifications (email or in-app when booking is accepted/declined)
- [ ] Technician availability calendar
- [ ] Admin panel (manage users, categories, bookings)
- [ ] Profile photo upload
- [ ] Messaging between client and technician

---

## Setup Instructions

```bash
# 1. Install dependencies
composer install
npm install

# 2. Copy env and generate key
cp .env.example .env
php artisan key:generate

# 3. Run migrations and seed
php artisan migrate:fresh --seed

# 4. Start dev server
php artisan serve
npm run dev
```

---

## Test Credentials

| Role       | Email                  | Password  |
|------------|------------------------|-----------|
| Client     | client@example.com     | password  |
| Technician | *(any seeded user)*    | password  |
