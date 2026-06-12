<?php

return [
    App\Providers\AppServiceProvider::class,
    Modules\Admin\Providers\AdminPanelProvider::class,
    Modules\Adminpanel\Providers\AdminpanelPanelProvider::class,
    Modules\Auth\Providers\AuthServiceProvider::class,
    Modules\Booking\Providers\BookingPanelProvider::class,
    Modules\Communication\Providers\CommunicationPanelProvider::class,
    Modules\Community\Providers\CommunityPanelProvider::class,
    Modules\Competition\Providers\CompetitionPanelProvider::class,
    Modules\Notification\Providers\NotificationPanelProvider::class,
    Modules\Payment\Providers\PaymentPanelProvider::class,
    Modules\Site\Providers\SiteServiceProvider::class,
    Modules\Student\Providers\StudentPanelProvider::class,
    Modules\Student\Providers\StudentServiceProvider::class,
    Modules\Parent\Providers\ParentPanelProvider::class,
    Modules\Parent\Providers\ParentServiceProvider::class,
    Modules\Teacher\Providers\TeacherPanelProvider::class,
    Modules\Teacher\Providers\TeacherServiceProvider::class,
    Modules\Userauth\Providers\UserauthPanelProvider::class,
    Modules\Userprofile\Providers\UserprofilePanelProvider::class,
    OwenIt\Auditing\AuditingServiceProvider::class,


];
