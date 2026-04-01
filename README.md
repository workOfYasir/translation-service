# Translation Management Service API

A high-performance Translation Management Service API built with Laravel 10. It is architected for speed, clean architecture, and scalability capable of handling 100,000+ records.

## Features Covered
- **Clean Architecture:** Strongly decoupled logical layers (Controllers, Services, Repositories).
- **Token Based Auth:** Laravel Sanctum implemented for secure endpoints.
- **Data Validation:** Laravel Form Requests used to ensure strictly typed inputs.
- **Fast Export (< 200ms):** Utilizing a file cache for the public export endpoint, automatically invalidated upon modification.
- **Scalable Database & Seeding:** Chunked database insertion easily handles millions of records.
- **Optimized Queries:** Leveraging eager-loading (`with()`) to prevent the N+1 problem, and database-level `lazy()` row chunking to keep memory footprints low.

## Requirements Checklist Addressed
1. Multi-locale Support with tags ✅
2. Endpoints: Create, Update, View, Paginated List, Search (Key/Value/Locale/Tags) ✅
3. Fast JSON Export grouped by locale ✅
4. Token Auth on specific routes ✅

## Database Structure
- `languages`: id, code, name
- `tags`: id, name
- `translations`: id, language_id, key, value
- `tag_translation`: translation_id, tag_id

## How Performance Was Optimized

1. **Indexes on Database Columns:** The `language_id` and `key` columns are indexed, and a composite unique constraint ensures structural integrity. Queries searching for a key or locale hit an index directly instead of doing full table scans.
2. **Preventing N+1:** The API uses eager loading in the paginated repository query via `Translation::with(['language', 'tags'])`. When traversing items in the Controller/JSON response, no extra queries are fired per record.
3. **Caching & Large Scale Export:** The 100,000+ translations JSON object string takes time and memory to process. Instead of processing DB chunks on every request, the `GET /api/export` relies on Laravel `Cache` holding the grouped data. When translations are updated or created, the Service Layer explicitly invalidates the `translations_export` cache, ensuring fresh data.
4. **Memory Efficient Chunking:** If the cache expires, generating the cache runs using DB `lazy()` loading in chunks of 1000 so the server's RAM doesn't spike.
5. **Seeder Efficiency:** Uses array generation and raw DB bulk insertions inside a `DatabaseSeeder`, scaling to inserts of 5,000 records at a time, keeping migration/seed times very low compared to standard Eloquent model factories.

## Running It Successfully

1. Ensure the `mysql` or `sqlite` database is connected. 
2. `php artisan migrate:fresh --seed` (wait a few seconds as it processes chunks of 100,000 translations).
3. `php artisan serve`

## Authentication Example Let's Login
**POST `/api/login`**
```json
{
  "email": "admin@example.com",
  "password": "password"
}
```
*-> Returns `token` string used as `Bearer {token}` for other requests.*

## Scaling to 1 Million+ Records

- Switch Cache Driver from local file (`file`) to `Redis`.
- Utilize horizontal DB Read Replicas for `GET` intensive tasks.
- Shift the export generation cache-filling task into an asynchronous Queue Worker, so that updating a translation doesn't delay the user.
- If Full Text search is required on millions of rows for partial `value` matches (`like %v%`), move from simple SQL indices towards a dedicated search engine layer like Elasticsearch, Typesense, or Meilisearch.
