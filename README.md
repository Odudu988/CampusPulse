# CampusPulse
A student campus management portal designed to organise academic activities, announcements, timetables, assignments, and student information.


# CampusPulse Database

CampusPulse uses MySQL 8.0.16+ with the InnoDB storage engine.

The database supports multiple institutions, student and staff accounts, academic management, learning activities, campus events, notifications and student support.

## 1. Requirements

- MySQL 8.0.16 or newer
- PHP 8.1 or newer
- PHP PDO extension
- PDO MySQL driver
- InnoDB storage engine
- UTF-8 support using utf8mb4

XAMPP can provide the local Apache, PHP and MySQL environment.

## 2. Database creation

Create the database before running migrations:

```sql
CREATE DATABASE campuspulse
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

## 3. Directory structure

```text
database/
├── migrations/
│   ├── 001_core.sql
│   ├── 002_academic.sql
│   ├── 003_learning.sql
│   └── 004_platform.sql
├── seeds/
│   └── initial_data.sql
├── migrate.php
└── README.md
```

## 4. Database configuration

The migration runner reads connection details from environment variables.

Configure:

- DB_HOST
- DB_PORT
- DB_NAME
- DB_USER
- DB_PASSWORD

Example local configuration:

```text
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=campuspulse
DB_USER=root
DB_PASSWORD=
```

Do not commit real database passwords or production credentials to GitHub.

## 5. Migration order

Run migrations in this order:

1. 001_core.sql
2. 002_academic.sql
3. 003_learning.sql
4. 004_platform.sql

The migration runner discovers SQL files using their filenames and executes them in alphabetical order.

Never change the contents of a migration that has already been applied to a shared or production database.

For schema changes after deployment, create a new migration.

## 6. Running migrations

From the project root:

```bash
php database/migrate.php
```

The runner creates a migration tracking table and records successful migrations.

If a migration fails, the runner stops and displays the error.

Because MySQL DDL operations can commit automatically, inspect the database before attempting to rerun a partially failed migration.

## 7. Loading initial data

After all migrations have completed successfully, load the initial roles and permissions.

The seed file is:

```text
database/seeds/initial_data.sql
```

It should only be loaded after the required tables exist.

The initial seed data contains standard roles and permission definitions. It does not create a real institution or administrator account.

## 8. Important security rules

- Store passwords using PHP password_hash().
- Verify passwords using password_verify().
- Use PDO prepared statements.
- Enforce institution ownership in every protected query.
- Check role permissions on the server.
- Store verification and reset tokens as hashes.
- Validate uploaded files and store them outside the public web directory.
- Never expose database credentials in frontend JavaScript.
- Do not grant unrestricted database access to the application account.

## 9. Backups

Back up the database before applying schema changes.

Example:

```bash
mysqldump -u root -p campuspulse > campuspulse_backup.sql
```

Restore example:

```bash
mysql -u root -p campuspulse < campuspulse_backup.sql
```

Keep backups in a secure location outside the public web directory.

## 10. Current development status

The migration files are development drafts until they have been executed and validated against a clean MySQL installation.

Before production deployment, test:

- Foreign-key relationships
- Institution data isolation
- Registration and approval workflows
- Role and permission enforcement
- Academic progression
- Assignment submissions and grading
- File upload and download permissions
- Notification and support workflows

CampusPulse database development should follow version-controlled, incremental migrations.
