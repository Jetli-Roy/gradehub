# GradeHub – Laravel project files (The Fisher Valley College Inc.)

This zip is an **overlay**: it contains only the files that are specific to GradeHub, laid out in the
project's architecture. Drop them into a fresh Laravel 11/12 project.

## Setup
1. `composer create-project laravel/laravel gradehub`
2. Copy everything from this zip into the `gradehub` folder (say yes to overwrite
   `bootstrap/app.php`, `bootstrap/providers.php` and `app/Models/User.php`).
3. In `.env` set your MySQL credentials:
   ```
   DB_CONNECTION=mysql
   DB_HOST=...
   DB_PORT=3306
   DB_DATABASE=...
   DB_USERNAME=...
   DB_PASSWORD=...
   GRADEHUB_UI_ONLY=true
   ```
   While you only want to look at the UI (no database yet) also set `SESSION_DRIVER=file`, `CACHE_STORE=file` and
   `QUEUE_CONNECTION=sync`, then run `php artisan config:clear`. Otherwise Laravel waits for the database and the page times out.
   If you use PHP 8.5, see the note about `PDO::MYSQL_ATTR_SSL_CA` in `config/database.php` (replace it with
   `(PHP_VERSION_ID >= 80500 ? \Pdo\Mysql::ATTR_SSL_CA : \PDO::MYSQL_ATTR_SSL_CA)`).
4. `php artisan migrate`
5. `php artisan serve` and open http://127.0.0.1:8000

`GRADEHUB_UI_ONLY=true` lets every page open without logging in. Set it to `false` when the
login flow is ready.

## Architecture
```
app/
  Models/                 Eloquent models
  Interfaces/             Repository contracts (RepositoryInterface + one per model)
  Repositories/           Database logic (BaseRepository + one per model)
  Http/Controllers/       Web controllers, one per module
  Http/Controllers/Api/   API controllers (chat, grades)
  Providers/RepositoryServiceProvider.php   binds interface -> repository
routes/web.php            page routes
routes/api.php            API routes
config/gradehub.php       sidebar menu + UI-only switch
resources/views/          Blade views (layouts/, partials/, one folder per module)
public/css, public/js     shared styling and light/dark, clock, skeleton loading
database/migrations/      MySQL schema
```
Flow: Route -> Controller -> Repository (via Interface) -> Model -> MySQL

## Module ownership
| Module | Controller | Interface | Repository | Model | View |
|---|---|---|---|---|---|
| Account Management | `AccountController` | `UserRepositoryInterface` | `UserRepository` | `User` | `resources/views/accounts/index.blade.php` |
| Role Management | `RoleController` | `RoleRepositoryInterface` | `RoleRepository` | `Role` | `resources/views/roles/index.blade.php` |
| Student Management | `StudentController` | `StudentRepositoryInterface` | `StudentRepository` | `Student` | `resources/views/students/index.blade.php` |
| Class Management | `ClassSectionController` | `ClassSectionRepositoryInterface` | `ClassSectionRepository` | `ClassSection` | `resources/views/classes/index.blade.php` |
| Subject Management | `SubjectController` | `SubjectRepositoryInterface` | `SubjectRepository` | `Subject` | `resources/views/subjects/index.blade.php` |
| Grade Formula | `GradeFormulaController` | `GradeFormulaRepositoryInterface` | `GradeFormulaRepository` | `GradeFormula` | `resources/views/formula/index.blade.php` |
| Academic Terms | `TermController` | `TermRepositoryInterface` | `TermRepository` | `Term` | `resources/views/terms/index.blade.php` |
| Programs & Departments | `ProgramController` | `ProgramRepositoryInterface` | `ProgramRepository` | `Program` | `resources/views/programs/index.blade.php` |
| Grade Encoding | `GradeEncodingController` | `GradeRepositoryInterface` | `GradeRepository` | `Grade` | `resources/views/encode/index.blade.php` |
| Distribute Students | `EnrollmentController` | `EnrollmentRepositoryInterface` | `EnrollmentRepository` | `Enrollment` | `resources/views/distribute/index.blade.php` |
| Class Workspace | `ClassWorkspaceController` | `ClassSectionRepositoryInterface` | `ClassSectionRepository` | `ClassSection` | `resources/views/classmgmt/index.blade.php` |
| Chat | `ChatController` | `MessageRepositoryInterface` | `MessageRepository` | `Message` | `resources/views/chat/index.blade.php` |
| View Grades | `StudentGradeController` | `GradeRepositoryInterface` | `GradeRepository` | `Grade` | `resources/views/grades/index.blade.php` |
| Announcements | `AnnouncementController` | `AnnouncementRepositoryInterface` | `AnnouncementRepository` | `Announcement` | `resources/views/announce/index.blade.php` |
| Reports & Export | `ReportController` | — | — | — | `resources/views/reports/index.blade.php` |
| Audit Logs | `AuditLogController` | `AuditLogRepositoryInterface` | `AuditLogRepository` | `AuditLog` | `resources/views/audit/index.blade.php` |
| Login / Register | `AuthController` | `UserRepositoryInterface` | `UserRepository` | `User` | `resources/views/auth/login.blade.php` |
| Dashboard | `DashboardController` | — | — | — | `resources/views/dashboard/index.blade.php` |

## Working as a team
- Each member only edits the files of their own module (row above).
- Shared files (`routes/web.php`, `routes/api.php`, `config/gradehub.php`,
  `RepositoryServiceProvider.php`, `public/css/app.css`) should only be edited by adding lines, to avoid merge conflicts.
- Views currently show **placeholder rows**; each controller already passes real data as `$items`.
  Replace the placeholder markup with `@@foreach ($items as $item)`.
- Add module-specific query methods to the module's interface first, then implement them in its repository.
