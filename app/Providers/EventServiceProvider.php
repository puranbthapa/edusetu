<?php

namespace App\Providers;

use App\Events\ApplicationStatusChanged;
use App\Events\ConsultancyVerified;
use App\Events\StudentRequestedConsultancy;
use App\Listeners\SendApplicationStatusNotification;
use App\Listeners\SendConsultancyVerificationEmail;
use App\Listeners\SendStudentRequestNotification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        ApplicationStatusChanged::class => [
            SendApplicationStatusNotification::class,
        ],
        ConsultancyVerified::class => [
            SendConsultancyVerificationEmail::class,
        ],
        StudentRequestedConsultancy::class => [
            SendStudentRequestNotification::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
