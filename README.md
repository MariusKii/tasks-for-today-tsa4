# Tasks for Today

IT0049 TSA4 Laravel application extending the existing TSA3 project. It includes public schedule, profile and about pages, Breeze authentication, validated task CRUD, record-preserving archiving, and a completion email sent when an update changes a task from pending to done.

## Submission and hosting

Repository: https://github.com/MariusKii/tasks-for-today-tsa4

Hosted website: https://tasks-for-today-tsa4-6bqd.onrender.com

The free Render + Neon deployment is live and verified. See [DEPLOYMENT.md](DEPLOYMENT.md) for the deployment record and maintenance steps. PostgreSQL stores hosted data; SQLite remains the local default.

## Requirements

- PHP 8.4.1 or newer compatible with the committed Composer lockfile (verified with PHP 8.5.10).
- Composer 2 and PHP extensions required by Laravel, including PDO SQLite, mbstring, XML, ctype, curl, fileinfo, openssl and tokenizer.
- SQLite for the default setup. No Node.js, npm, Vite, CDN or frontend build is required. Blade pages use the local `public/css/app.css` stylesheet and native HTML controls.

The lockfile includes Laravel 13.44.1 and Breeze 2.4.2. Breeze's generated controllers, requests and authentication routes are used with views styled to match TSA3. Do not rerun `breeze:install`: it overwrites application routes and layouts.

## Install on a new machine

Open a terminal in this project folder:

```sh
composer install
cp .env.example .env
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000 and select **Register**. No shared password or demo login is seeded. Registration signs you in; log out to demonstrate login separately. On Windows PowerShell, use `Copy-Item .env.example .env` instead of `cp` if necessary. You can also run `composer setup` once Composer is available; it installs dependencies, creates a missing environment file, generates the key, creates SQLite and migrates/seeds. Do not run `composer setup` against a configured production app because it regenerates the key.

The copy delivered in this workspace is already installed, keyed and migrated. Its local review server uses http://127.0.0.1:8049. To restart it:

```sh
php artisan serve --host=127.0.0.1 --port=8049
```

Set `APP_URL=http://127.0.0.1:8049` in `.env` if keeping that port, then run `php artisan config:clear`. The supplied local database contains sample tasks plus an archived task from browser verification. The browser verification account uses a test-only `.test` email; register your own account for normal use. Local environment files, logs, sessions, vendor dependencies and database files are excluded from Git and the source ZIP.

## Pages and access

| URL | Page or action | Access |
| --- | --- | --- |
| `/` | Welcome and today's dashboard | Public |
| `/tasks` | All active tasks, sorted by date | Public |
| `/tasks/{id}` | Active task details | Public |
| `/profile` | Public workspace profile from TSA3 | Public |
| `/about` | Application and course information | Public |
| `/login`, `/register` | Breeze login and registration | Guest |
| `/tasks/create`, `/tasks/{id}/edit` | Task forms | Signed in |
| `POST /tasks` | Create a task | Signed in |
| `PUT/PATCH /tasks/{id}` | Update or mark done | Signed in |
| `DELETE /tasks/{id}` | Set `is_archived=true` | Signed in |
| `/account` | Private account information, password and account deletion | Signed in |

This is a **shared board**: every registered member can manage all active tasks. Visitors can read all active task titles, statuses and scheduled dates. The account settings page never changes the public profile. Registration is open as required by the assessment; review that choice before using the application for a private organization.

## Database and upgrade design

TSA3's task fields are retained: `id`, `title`, `status`, `task_date`, and timestamps. The upgrade adds `is_archived` (boolean, default false, indexed) and nullable `user_id`, which records the creator. The User-to-Task relationship is one-to-many. Deleting an account sets its tasks' creator to null and keeps the shared tasks.

Allowed task statuses are `pending` and `done`. The migration converts legacy `completed` values to `done`. Validation requires a nonblank title of at most 255 characters, a real `YYYY-MM-DD` date and an allowed status. Server-assigned ownership and archive fields cannot be set through task form data.

TSA3's `users` table contained public profile records without passwords. The upgrade migration renames it to `public_profiles`, preserving those records, and creates a new standard authentication `users` table plus password reset tokens. Old public profiles are not login accounts. An automated migration test verifies that existing profiles and tasks survive the upgrade.

To upgrade a separate TSA3 installation, first back up its database and `.env`. Copy the new source and lockfile, install dependencies, retain its `DB_*` settings, generate an application key only if none existed, then run `php artisan migrate` (without reseeding). Do not replace a populated database with this demo SQLite file. The original November 12 project was left untouched.

On a clean installation, `php artisan migrate --seed` creates eight sample tasks across yesterday, today and tomorrow, plus the GROUP 2 - DW31 public profile and four member responsibilities. The profile seeder preserves existing profiles. The sample task seeder updates demo records identified by title, including their dates/statuses; use it only for local demonstration. The public profile uses the group-provided name `GROUP 2 - DW31`, username `Technoraws`, and `N/A` for the public email. Members and assigned responsibilities are stored in the `members` JSON column. `config/public_profile.php` supplies defaults for new installations; the additive migration updates only the inherited placeholder profile on existing deployments.

The default timezone is `Asia/Manila` through `APP_TIMEZONE`. The dashboard selects today's tasks in the application timezone. Archived records remain in the database but are excluded from both public lists and detail/edit routes. There is no archive restoration screen; an administrator can clear `is_archived` through Eloquent if needed.

### MySQL option

SQLite is configured by default. For MySQL, create an empty database, set `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`, enable PDO MySQL, clear cached configuration and run migrations. SQLite is covered by the full feature suite; production PostgreSQL is also checked by the Docker CI smoke job. See the GitHub Actions result for its latest status. No database export is needed because all migrations and seeders are included.

## Email configuration and demonstration

Optional real inbox delivery is supported through the Brevo HTTPS API. See [the Brevo setup in DEPLOYMENT.md](DEPLOYMENT.md#optional-real-completion-emails-with-brevo-free) for sender verification, private runtime variables and multiple-recipient configuration. It remains off until those settings are supplied.

Local defaults in `.env.example`:

```dotenv
MAIL_MAILER=log
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
TASK_COMPLETION_RECIPIENT=tasks@example.test
```

The log transport writes the message to `storage/logs/laravel.log`; it does not deliver to an external inbox. Set `TASK_COMPLETION_RECIPIENT` to the address approved for your demonstration. Never commit credentials.

1. Register/log in and create a **Pending** task with a distinctive title.
2. Open the task and select **Mark as done**, or change its status in Edit.
3. Open `storage/logs/laravel.log` and search for `Subject: Task completed:` followed by that title. The message includes the task title, date, status, and link.
4. Edit the same task while leaving it Done. Save it and confirm the subject occurs only once.
5. Move it back to Pending, then Done, to demonstrate that a new completion transition sends a new notification.

Creating a task directly as Done does not send mail: the requirement is triggered by a status **change in the update action**. Archiving and reseeding also do not send mail.

The update action reads the latest task under a database row lock, saves it in a transaction, then invokes TaskCompletionNotifier after commit. That service validates the configured recipient list and sends a separate `Mail::to(...)->send(new TaskCompleted(...))` message to each address. Already-done updates do not send again. Mail transport failures preserve the saved task and display a warning while logging the exception. Sending is synchronous and best effort; this assessment app has no durable outbox, automatic retry or exactly-once delivery guarantee across process crashes. For a failed send, investigate the log/configuration; changing the task to Pending and back to Done intentionally generates a fresh completion notice.

For a safe SMTP sandbox, configure the host/port and test inbox values supplied by the provider:

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=your-sandbox-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-sandbox-username
MAIL_PASSWORD=your-sandbox-password
MAIL_FROM_ADDRESS=an-approved-sender@example.com
TASK_COMPLETION_RECIPIENT=your-approved-test-recipient@example.com
```

Use `MAIL_SCHEME=smtps` if the provider requires implicit TLS, commonly on port 465. Run `php artisan config:clear` after local configuration changes. Production SMTP needs your provider's host, port, credentials, permitted sender/domain and recipient; none is hardcoded or assumed. Real SMTP delivery was not tested.

Password reset uses Breeze and the same configured mail transport. With log mail, the reset link is written to the local log. Logs may contain reset tokens and task details; keep them private.

## Development and verification

```sh
composer dev
composer test
vendor/bin/pint --test
php artisan route:list --except-vendor
php artisan view:cache
php artisan view:clear
composer validate --strict
composer audit
```

Tests use a separate in-memory SQLite database and `Mail::fake()`. They do not reset the local demonstration database. The suite covers public pages and timezone selection, Breeze registration/login/logout/password reset, private account settings, all guest management restrictions, task create/read/update, validation, archiving, retained database records, migration preservation, configured email recipients, completion transitions, duplicate suppression, mail failures and escaped HTML. GitHub Actions runs the tests and style checks with PHP 8.5.

If tests unexpectedly use a configured database, run `php artisan config:clear` first and inspect `phpunit.xml`. Never use `migrate:fresh` on data you need to retain.

## Project structure

```text
app/
  Http/Controllers/        Public pages, TaskController, AccountController
  Http/Controllers/Auth/  Generated Breeze authentication controllers
  Http/Requests/          LoginRequest, ProfileUpdateRequest, TaskRequest
  Mail/TaskCompleted.php  Completion Mailable
  Services/               Validated private completion notifications
  Models/                 Task, User, PublicProfile
config/tasks.php          Configured completion recipient
database/
  migrations/             TSA3 tables and additive TSA4 upgrade
  factories/              Separate auth user and public profile factories
  seeders/                Sample tasks and public profile
public/css/app.css        Responsive local stylesheet
resources/views/
  auth/                   Login, register, password and verification forms
  account/                Private account settings
  tasks/                  List, create, edit, details and shared form
  emails/                 Completion email Blade view
  layouts/, components/   Shared workspace layout, icons and task table
routes/web.php            Public and protected application routes
routes/auth.php           Breeze authentication routes
tests/Feature/            Authentication, CRUD, migration and TSA3 regression tests
.github/workflows/        CI checks
```

## Group collaboration and GitHub submission

Create a GitHub repository under your group's account. For another repository, review the source and group details, then run these commands yourself when ready to publish:

```sh
git init
git add .
git status
# Verify .env, vendor, logs, database files and sessions are absent.
git commit -m "Implement TSA4 task CRUD, Breeze authentication and completion mail"
git branch -M main
git remote add origin YOUR_GITHUB_REPOSITORY_URL
git push -u origin main
```

Commit `composer.lock` and `.env.example`; never commit `.env`, credentials or local SQLite files. Work on feature branches, review changes through pull requests, and run tests before merging. The source ZIP is an alternative handoff: extract it, then follow the clean installation steps. The project is published at https://github.com/MariusKii/tasks-for-today-tsa4. Future changes can be committed and pushed to `main` or submitted through pull requests.

## Production deployment

Choose a PHP host supporting this lockfile's PHP version and required extensions, persistent database storage, HTTPS, and a document root set to `public/`. Static-only hosts cannot run Laravel. Provision your host and database first; for SQLite ensure `database/database.sqlite` is on persistent writable storage. Use a managed database if your deployment has multiple instances. Provide credentials through your hosting platform's secret environment settings.

1. Deploy the reviewed source from your repository. Run `composer install --no-dev --prefer-dist --optimize-autoloader`.
2. Configure `APP_ENV=production`, `APP_DEBUG=false`, the HTTPS `APP_URL`, a unique persistent `APP_KEY`, timezone, database, mail and recipient variables. Generate the key only for a new deployment and preserve it on future releases.
3. Use the configured file session/cache drivers on persistent writable directories for a single server. Give the web process access to `storage/`, `bootstrap/cache/`, and SQLite's database directory when applicable. Do not use globally writable permissions.
4. Back up existing data, then run `php artisan migrate --force`. Only seed demo tasks if you intentionally want them on that host.
5. Run `php artisan config:cache`, `php artisan route:cache`, and `php artisan view:cache`. Configure trusted proxies according to your hosting provider and enable secure session cookies (`SESSION_SECURE_COOKIE=true`) on HTTPS.
6. Smoke-test public pages, registration/login, create/edit/archive, the status transition and mail logs. Confirm the hosted code matches the submitted repository.

No queue worker or scheduler is needed for this synchronous mail implementation. Monitor mail failures, rotate private logs, back up the database and keep dependencies updated.

To publish, the group must supply or configure: a GitHub repository with write access, an approved PHP hosting account/deployment target, database access or persistent SQLite storage, a domain/HTTPS setup if required, SMTP sandbox/production details, and final student/group information. Both submission links are ready and listed at the top of this README. The deployment uses Render Free and Neon Free. See DEPLOYMENT.md for the verification record and account maintenance steps.

## Official references

- [Laravel 13 mail and local log transport](https://laravel.com/docs/13.x/mail)
- [Breeze package and generated authentication scaffold](https://github.com/laravel/breeze)
- [Laravel deployment](https://laravel.com/docs/13.x/deployment)
