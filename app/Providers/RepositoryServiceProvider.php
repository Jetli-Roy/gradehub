<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(\App\Interfaces\RoleRepositoryInterface::class, \App\Repositories\RoleRepository::class);
        $this->app->bind(\App\Interfaces\ProgramRepositoryInterface::class, \App\Repositories\ProgramRepository::class);
        $this->app->bind(\App\Interfaces\StudentRepositoryInterface::class, \App\Repositories\StudentRepository::class);
        $this->app->bind(\App\Interfaces\SubjectRepositoryInterface::class, \App\Repositories\SubjectRepository::class);
        $this->app->bind(\App\Interfaces\TermRepositoryInterface::class, \App\Repositories\TermRepository::class);
        $this->app->bind(\App\Interfaces\ClassSectionRepositoryInterface::class, \App\Repositories\ClassSectionRepository::class);
        $this->app->bind(\App\Interfaces\EnrollmentRepositoryInterface::class, \App\Repositories\EnrollmentRepository::class);
        $this->app->bind(\App\Interfaces\GradeFormulaRepositoryInterface::class, \App\Repositories\GradeFormulaRepository::class);
        $this->app->bind(\App\Interfaces\GradeRepositoryInterface::class, \App\Repositories\GradeRepository::class);
        $this->app->bind(\App\Interfaces\AnnouncementRepositoryInterface::class, \App\Repositories\AnnouncementRepository::class);
        $this->app->bind(\App\Interfaces\MessageRepositoryInterface::class, \App\Repositories\MessageRepository::class);
        $this->app->bind(\App\Interfaces\AuditLogRepositoryInterface::class, \App\Repositories\AuditLogRepository::class);
        $this->app->bind(\App\Interfaces\UserRepositoryInterface::class, \App\Repositories\UserRepository::class);
    }
}
