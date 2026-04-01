# Translation Management API (Laravel)

This is a simple and scalable Laravel API for managing translations with support for multiple languages and tags.

---

## Features

- Create, update, delete translations
- Support multiple languages (en, fr, es, etc.)
- Add new languages anytime without changing database structure
- Tag translations (web, mobile, desktop)
- Clean API structure using Controller, Service, Repository

---

## Tech Stack

- Laravel 10+
- MySQL
- Laravel Sanctum (for authentication)

---

## Database Structure

### translations
Stores translation keys.

- id
- key

### translation_values
Stores values for each language.

- id
- translation_id
- locale (en, fr, etc.)
- value

### tags
Stores context tags.

- id
- name

### tag_translation
Connects translations with tags.

- id
- translation_id
- tag_id

---

## Setup

```bash
git clone your-repo-url
cd your-project
composer install
cp .env.example .env
php artisan key:generate
