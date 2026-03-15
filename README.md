FormBuilder (PHP)

A lightweight form builder application with:

- Admin UI to create/edit forms and fields
- Public form rendering + submission capture
- File upload support for fields
- JWT-authenticated REST API (forms / fields / submissions)
- Database migrations included

---

Requirements

- PHP 8.x
- MySQL / MariaDB (or any PDO-compatible DB with minor config)
- Web server (PHP built-in server is fine)

---

Setup (Local)

#1) Clone repository

```bash
git clone <repo-url> form-builder
cd form-builder
```

#2) Configure database

Edit `config/config.php` to match your local MySQL settings.

```php
return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'dbname' => 'form_builder',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    // ...
];
```

Then create the database manually (if needed):

```sql
CREATE DATABASE form_builder;
```

#3) Initialize schema (migrations)

This project includes a migration runner and a SQL schema file.

##Option A: Run migrations (recommended)

```bash
php migrate.php
```

##Option B: Import raw SQL

The full schema + seed data is available at:

- `form_builder.sql` (root of repo)

You can import it with MySQL:

```bash
mysql -u root -p form_builder < form_builder.sql
```

---

Run the app

From project root:

```bash
php -S localhost:8000 -t public
```

Then visit:

- Admin panel: http://localhost:8000/admin/login
- Public form (example): http://localhost:8000/form/<slug>

---

Admin Login

Default seeded admin user:

- Email: `admin@gmail.com`
- Password: `admin123`

You can re-run the seeder at any time:

```bash
php seed_admin.php admin@gmail.com admin123
```

---

API Testing (Postman / HTTP Client)

#1) Get JWT token

**POST** `http://localhost:8000/api/auth/login`

**Body (JSON):**

```json
{
  "email": "admin@gmail.com",
  "password": "admin123"
}
```

**Response:**

```json
{ "token": "<JWT_TOKEN>" }
```

#2) Use JWT for API calls

Add this header to authenticated requests:

```
Authorization: Bearer <JWT_TOKEN>
```

#3) Key endpoints

##Forms
- `GET /api/forms` — list forms
- `GET /api/forms/{id}` — get a form
- `POST /api/forms` — create a form
- `PUT /api/forms/{id}` — update a form
- `DELETE /api/forms/{id}` — delete a form

##Fields
- `GET /api/forms/{formId}/fields` — list fields for a form
- `POST /api/forms/{formId}/fields` — create a field
- `PUT /api/forms/{formId}/fields/{fieldId}` — update a field
- `DELETE /api/forms/{formId}/fields/{fieldId}` — delete a field

##Submissions
- `GET /api/forms/{formId}/submissions` — list submissions
- `GET /api/forms/{formId}/submissions/{submissionId}` — get submission details

---

Notes

- The database schema file is located in the project root: `form_builder.sql`.
- File uploads are stored in `uploads/`.
- Public form submissions are stored in the database and visible via the admin submission view.

