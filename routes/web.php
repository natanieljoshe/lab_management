<?php

use App\Models\Items;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SetController;
use App\Http\Controllers\LabsController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DesksController;
use App\Http\Controllers\ItemsController;
use App\Http\Controllers\MatkulController;
use App\Http\Controllers\MatkulConfigController;
use App\Http\Controllers\PeriodController;
use App\Http\Controllers\RepairController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\ComponentsController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RepositoryController;
use App\Http\Controllers\Schedule\ScheduleController;
use App\Http\Controllers\Schedule\ImportController;
use App\Http\Controllers\Schedule\CourseConfigController;
use App\Http\Controllers\Schedule\RoomController;
use App\Http\Controllers\Schedule\VersionController;
use App\Http\Controllers\Schedule\SettingsController;
use App\Http\Controllers\Schedule\ExportController;
use App\Http\Controllers\Schedule\PublicScheduleController;
use App\Http\Controllers\UserHelpdeskController;
use App\Http\Controllers\LabIssueController;
use App\Http\Controllers\SuggestionController;
use App\Http\Controllers\FundingController;

Route::get('/', function () {
    return view('user.landing', ['title' => 'Lab Gedung P']);
})->name('user.landing');

Route::get('/login', [UnitController::class, 'login'])->name('user.login');
Route::get('/processLogin/auth/google', [UnitController::class, 'processLogin'])->name('user.processLogin');
Route::get('/auth/google/callback', [UnitController::class, 'routeAdmin'])->name('user.processRouting');
Route::get('/logout', [UnitController::class, 'logout'])->name('user.logout');

Route::get('/dev-login', function () {
    $user = \App\Models\User::where('email', 'c14240157@john.petra.ac.id')->first();
    \Illuminate\Support\Facades\Auth::login($user);
    request()->session()->regenerate();
    return redirect()->route('admin.dashboard');
});

Route::middleware(['auth.permission'])->group(function () {
    Route::get('/booking', [BookingController::class, 'formBooking'])->name('user.booking.form');
    Route::post('/booking', [BookingController::class, 'storeBooking'])->name('user.booking.request');
    Route::get('/booking/history', [BookingController::class, 'getMyBookings'])->name('user.booking.history');

    Route::get('/get/labs', [LabsController::class, 'labsList'])->name('user.get.labs');
    Route::get('/get/items', [ItemsController::class, 'getItems'])->name('user.get.items');
    Route::get('/get/items/by-lab/{lab}', [ItemsController::class, 'getItemsByLab'])->name('user.get.items.by.lab');
    Route::get('/labs/{lab}/available-sets', [LabsController::class, 'getAvailableSets'])->name('user.labs.availableSets');
    Route::get('/labs/{lab}/desk-map', [LabsController::class, 'getDeskMapWithAvailability'])->name('user.labs.deskMap');

    // User Helpdesk
    Route::prefix('helpdesk')->group(function () {
        Route::get('/', [UserHelpdeskController::class, 'index'])->name('user.helpdesk.index');
        Route::get('/active-issues', [UserHelpdeskController::class, 'activeIssues'])->name('user.helpdesk.activeIssues');
        Route::post('/repair', [UserHelpdeskController::class, 'storeRepair'])->name('user.helpdesk.repair.store');
        Route::patch('/repair/{repair}/items/{repairItem}/cancel', [UserHelpdeskController::class, 'cancelRepairItem'])->name('user.helpdesk.repair.cancel');
        Route::post('/issue', [UserHelpdeskController::class, 'storeIssue'])->name('user.helpdesk.issue.store');
        Route::get('/issue/{labIssue}', [UserHelpdeskController::class, 'issueDetail'])->name('user.helpdesk.issue.detail');
        Route::post('/issue/{labIssue}/reply', [UserHelpdeskController::class, 'replyIssue'])->name('user.helpdesk.issue.reply');
        Route::patch('/issue/{labIssue}/close', [UserHelpdeskController::class, 'closeIssue'])->name('user.helpdesk.issue.close');
        Route::post('/suggestion', [UserHelpdeskController::class, 'storeSuggestion'])->name('user.helpdesk.suggestion.store');
        Route::get('/history', [UserHelpdeskController::class, 'history'])->name('user.helpdesk.history');
    });

    Route::prefix('admin')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');

        Route::get('/labs', [AdminController::class, 'labs'])->name('admin.labs');
        Route::get('/labs/list', [LabsController::class, 'labsList'])->name('admin.labs.list');
        Route::get('/labs/{lab}/desks', [LabsController::class, 'getDesks'])->name('admin.labs.desks');
        Route::get('/labs/{lab}/storage', [LabsController::class, 'getLabStorage'])->name('admin.labs.storage');
        Route::post('/labs/{lab}/desks/update/location/{desk}', [DesksController::class, 'updateLocation'])->name('admin.labs.desks.update.location');
        Route::post('/labs/{lab}/desks/batch-create', [DesksController::class, 'batchCreate'])->name('admin.labs.desks.batch.create');
        Route::post('/labs/{lab}/desks/batch-delete', [DesksController::class, 'batchDelete'])->name('admin.labs.desks.batch.delete');

        Route::get('/items', [AdminController::class, 'items'])->name('admin.items');
        Route::post('/items', [ItemsController::class, 'createItems'])->name('admin.items.create');
        Route::post('/items/set', [ItemsController::class, 'createItemSet'])->name('admin.items.set.create');

        Route::get('/items/filters', [ItemsController::class, 'getItemFilters'])->name('admin.items.filters'); // return all types dan all specsAttribute beserta valuesnya
        Route::get('/items/unaffiliated', [ItemsController::class, 'getUnaffiliatedItems'])->name('admin.items.unaffiliated');
        Route::post('/desks/{desk}/items', [DesksController::class, 'storeItems'])->name('admin.desks.store.items');

        Route::get('/items/{item}/details', [ItemsController::class, 'getItemDetails'])->name('admin.items.details');
        Route::get('/components/{component}/details', [ComponentsController::class, 'getComponentDetails'])->name('admin.components.details');

        Route::patch('/items/{item}/condition', [ItemsController::class, 'updateCondition'])->name('admin.items.updateCondition');
        Route::patch('/components/{component}/condition', [ComponentsController::class, 'updateComponentCondition'])->name('admin.items.updateComponentCondition');
        Route::post('/items/{item}/attach-desk/{desk}', [ItemsController::class, 'attachToDesk'])->name('admin.items.attachToDesk');
        Route::post('/items/{item}/detach-desk', [ItemsController::class, 'detachFromDesk'])->name('admin.items.detachFromDesk');
        Route::post('/items/{item}/attach-lab/{lab}', [ItemsController::class, 'attachToLab'])->name('admin.items.attachToLab');
        Route::post('/items/{item}/detach-lab', [ItemsController::class, 'detachFromLab'])->name('admin.items.detachFromLab');
        Route::post('/items/{item}/complete-repair', [ItemsController::class, 'completeRepairFromItem'])->name('admin.items.completeRepair');
        Route::post('/components/{component}/detach-item', [ComponentsController::class, 'detachFromItem'])->name('admin.components.detachFromItem');
        Route::post('/components/{component}/attach-lab/{lab}', [ComponentsController::class, 'attachToLab'])->name('admin.components.attachToLab');
        Route::post('/components/{component}/detach-lab', [ComponentsController::class, 'detachFromLab'])->name('admin.components.detachFromLab');
        Route::post('/components/{component}/complete-repair', [ComponentsController::class, 'completeRepairFromComponent'])->name('admin.components.completeRepair');

        // Manage components
        Route::get('/items/{item}/available-components', [ItemsController::class, 'getAvailableComponents'])->name('admin.items.availableComponents');
        Route::post('/items/{item}/attach-component/{component}', [ItemsController::class, 'attachComponent'])->name('admin.items.attachComponent');
        Route::post('/items/{item}/detach-component/{component}', [ItemsController::class, 'detachComponent'])->name('admin.items.detachComponent');

        // repair
        Route::get('/repairs', [RepairController::class, 'viewRepairs'])->name('admin.repairs.index');
        Route::get('/repairs/view', [RepairController::class, 'viewRepairs'])->name('admin.repairs');
        Route::patch('/repairs/{repair}/status', [RepairController::class, 'updateRepairStatus'])->name('admin.repairs.updateStatus');
        Route::post('/item/items/repair', [RepairController::class, 'applyRepair'])->name('admin.items.repair');

        // lab issues (Kendala Lab Non-Aset)
        Route::get('/lab-issues', [LabIssueController::class, 'index'])->name('admin.lab-issues.index');
        Route::get('/lab-issues/{labIssue}/details', [LabIssueController::class, 'show'])->name('admin.lab-issues.show');
        Route::post('/lab-issues/{labIssue}/respond', [LabIssueController::class, 'respond'])->name('admin.lab-issues.respond');
        Route::patch('/lab-issues/{labIssue}/status', [LabIssueController::class, 'updateStatus'])->name('admin.lab-issues.updateStatus');

        // suggestions (Kotak Saran)
        Route::get('/suggestions', [SuggestionController::class, 'index'])->name('admin.suggestions.index');
        Route::get('/suggestions/{suggestion}/details', [SuggestionController::class, 'show'])->name('admin.suggestions.show');
        Route::patch('/suggestions/{suggestion}/review', [SuggestionController::class, 'review'])->name('admin.suggestions.review');

        // Redirect bookmark lama /admin/feedbacks ke /admin/lab-issues
        Route::get('/feedbacks', fn () => redirect()->route('admin.lab-issues.index'));

        // booking
        Route::get('/bookings', [BookingController::class, 'bookings'])->name('admin.bookings');
        Route::get('/bookings/{booking}/details', [BookingController::class, 'getBookingDetails'])->name('admin.bookings.details');
        Route::post('/bookings/{booking}/approve', [BookingController::class, 'approveBooking'])->name('admin.bookings.approve');
        Route::post('/bookings/{booking}/updateReturnDeadline', [BookingController::class, 'updateReturnDeadline'])->name('admin.bookings.updateReturnDeadline');
        Route::post('/bookings/{booking}/return', [BookingController::class, 'returnBooking'])->name('admin.bookings.return');

        // period
        Route::get('/periods', fn() => redirect()->route('settings.index'))->name('admin.periods');
        Route::post('/periods/create', [PeriodController::class, 'createPeriod'])->name('admin.periods.create');
        Route::patch('/periods/{id}/updateActive', [PeriodController::class, 'setActivePeriod'])->name('admin.periods.updateActive');

        // Sets
        Route::get('/sets', [SetController::class, 'index'])->name('admin.sets');
        Route::get('/sets/{set}/details', [SetController::class, 'getSetDetails'])->name('admin.sets.details');
        Route::post('/sets/{set}/attach-desks', [SetController::class, 'attachSetToDesk'])->name('admin.sets.attachDesks');
        Route::post('/sets/{set}/attach-lab', [SetController::class, 'attachSetToLab'])->name('admin.sets.attachLab');
        Route::post('/sets/{set}/detach-desks', [SetController::class, 'detachSetFromDesks'])->name('admin.sets.detachDesks');
        Route::post('/sets/{set}/detach-labs', [SetController::class, 'detachSetFromLabs'])->name('admin.sets.detachLabs');

        // History
        Route::get('/history/labs', [HistoryController::class, 'historylabs'])->name('admin.historylabs');
        Route::get('/history/inventaris', [HistoryController::class, 'historyinventaris'])->name('admin.historyinventaris');


        // RBAC
        // Permissions
        Route::get('/permissions', [PermissionController::class, 'permissions'])->name('admin.permissions');
        Route::post('/permissions/update', [PermissionController::class, 'updateUserPermissions'])->name('admin.permissions.update');

        // Roles
        Route::get('/roles', [PermissionController::class, 'roles'])->name('admin.roles');
        Route::post('/roles/update', [PermissionController::class, 'updateUserRoles'])->name('admin.roles.update');

        // Units
        Route::post('/units/create', [PermissionController::class, 'createUnit'])->name('admin.units.create');

        // Matkul (merged into Manage Course; keep CRUD API endpoints)
        Route::get('/matkul', fn() => redirect()->route('import.index'))->name('admin.matkul');
        Route::post('/matkul', [MatkulController::class, 'store'])->name('admin.matkul.store');
        Route::put('/matkul/{matkul}', [MatkulController::class, 'update'])->name('admin.matkul.update');
        Route::delete('/matkul/{matkul}', [MatkulController::class, 'destroy'])->name('admin.matkul.destroy');

        // Matkul Configs
        Route::get('/matkul/{matkul}/configs/{period}', [MatkulConfigController::class, 'show'])->name('admin.matkul.configs.show');
        Route::post('/matkul/{matkul}/configs', [MatkulConfigController::class, 'store'])->name('admin.matkul.configs.store');
        Route::put('/matkul/{matkul}/configs/{config}', [MatkulConfigController::class, 'update'])->name('admin.matkul.configs.update');
        Route::delete('/matkul/{matkul}/configs/{config}', [MatkulConfigController::class, 'destroy'])->name('admin.matkul.configs.destroy');
        Route::post('/matkul-configs/copy', [MatkulConfigController::class, 'copy'])->name('admin.matkul.configs.copy');

        // Repository
        Route::get('/repository', [RepositoryController::class, 'index'])->name('admin.repository');
        Route::post('/repository/folder', [RepositoryController::class, 'createFolder'])->name('admin.repository.folder.create');
        Route::post('/repository/upload', [RepositoryController::class, 'uploadFile'])->name('admin.repository.upload');
        Route::put('/repository/folder/{folder}/rename', [RepositoryController::class, 'renameFolder'])->name('admin.repository.folder.rename');
        Route::put('/repository/folder/{folder}/visibility', [RepositoryController::class, 'toggleVisibility'])->name('admin.repository.folder.visibility');
        Route::put('/repository/file/{file}/rename', [RepositoryController::class, 'renameFile'])->name('admin.repository.file.rename');
        Route::delete('/repository/folder/{folder}', [RepositoryController::class, 'deleteFolder'])->name('admin.repository.folder.delete');
        Route::delete('/repository/file/{file}', [RepositoryController::class, 'deleteFile'])->name('admin.repository.file.delete');
        Route::get('/repository/file/{file}/view', [RepositoryController::class, 'viewFile'])->name('admin.repository.file.view');
        Route::get('/repository/file/{file}/download', [RepositoryController::class, 'downloadFile'])->name('admin.repository.file.download');
        Route::put('/repository/folder/{folder}/move', [RepositoryController::class, 'moveFolder'])->name('admin.repository.folder.move');
        Route::put('/repository/file/{file}/move', [RepositoryController::class, 'moveFile'])->name('admin.repository.file.move');
        Route::get('/repository/folder/{folder}/files', [RepositoryController::class, 'getFolderFiles'])->name('admin.repository.folder.files');

        // Funding
        Route::get('/funding', [FundingController::class, 'viewFunding'])->name('admin.funding');
        Route::post('/funding/store', [FundingController::class, 'storeData'])->name('admin.funding.store');
        Route::delete('/funding/{transaction}', [FundingController::class, 'destroy'])->name('admin.funding.destroy');
        Route::put('/funding/{transaction}/edit', [FundingController::class, 'editData'])->name('admin.funding.edit');
        Route::get('/funding/{transaction}/receipt', [FundingController::class, 'showReceipt'])->name('admin.funding.receipt');
        Route::get('/funding/export', [FundingController::class, 'exportExcel'])->name('admin.funding.export');

        // Academics Schedule
        Route::prefix('academics-schedule')->group(function () {
            // Main Schedule Grid
            Route::get('/', [ScheduleController::class, 'index'])->name('schedule.index');
            Route::get('/print', [ScheduleController::class, 'printView'])->name('schedule.print');

            // Legacy redirect from /import to /manage-course
            Route::get('/import', fn() => redirect()->route('import.index'));

            // Manage Course (Pengaturan Mata Kuliah, Kelas & Impor)
            Route::prefix('manage-course')->name('import.')->group(function () {
                Route::get('/', [ImportController::class, 'index'])->name('index');
                Route::post('/preview', [ImportController::class, 'preview'])->name('preview');
                Route::post('/commit', [ImportController::class, 'commit'])->name('commit');
                Route::get('/template', [ImportController::class, 'downloadTemplate'])->name('template');
                Route::post('/meeting', [ImportController::class, 'storeMeeting'])->name('meeting.store');
                Route::put('/section/{section}', [ImportController::class, 'updateSection'])->name('section.update');
                Route::delete('/section/{section}', [ImportController::class, 'destroySection'])->name('section.destroy');
            });

            // Atur Praktikum (digabung ke Manage Course)
            Route::prefix('config')->name('config.')->group(function () {
                Route::get('/', fn() => redirect()->to(route('import.index') . '#section-practicum'))->name('index');
                Route::post('/store', [CourseConfigController::class, 'storeOrUpdate'])->name('store');
                Route::post('/enrollments', [CourseConfigController::class, 'updateEnrollments'])->name('enrollments');
                Route::post('/section/{section}/split', [CourseConfigController::class, 'splitSectionSessions'])->name('section.split');
                Route::delete('/{config}', [CourseConfigController::class, 'destroy'])->name('destroy');
            });

            // Ruangan Lab (dialihkan ke Dashboard > Laboratories)
            Route::prefix('rooms')->name('rooms.')->group(function () {
                Route::get('/', fn() => redirect()->route('admin.labs'))->name('index');
                Route::post('/store', [RoomController::class, 'store'])->name('store');
                Route::put('/{room}', [RoomController::class, 'update'])->name('update');
                Route::delete('/{room}', [RoomController::class, 'destroy'])->name('destroy');
            });

            // Draft Jadwal (Versi)
            Route::prefix('versions')->name('versions.')->group(function () {
                Route::get('/', [VersionController::class, 'index'])->name('index');
                Route::post('/store', [VersionController::class, 'store'])->name('store');
                Route::post('/{version}/toggle-publish', [VersionController::class, 'togglePublish'])->name('toggle_publish');
                Route::put('/{version}/slug', [VersionController::class, 'updateSlug'])->name('update_slug');
                Route::post('/{version}/restore', [VersionController::class, 'restore'])->name('restore');
                Route::delete('/{version}', [VersionController::class, 'destroy'])->name('destroy');
            });

            // Pengaturan Periode
            Route::prefix('settings')->name('settings.')->group(function () {
                Route::get('/', [SettingsController::class, 'index'])->name('index');
                Route::post('/period/active/{period}', [SettingsController::class, 'setActive'])->name('period.active');
                Route::post('/period/store', [SettingsController::class, 'storePeriod'])->name('period.store');
                Route::put('/period/{period}', [SettingsController::class, 'updatePeriod'])->name('period.update');
                Route::delete('/period/{period}', [SettingsController::class, 'destroyPeriod'])->name('period.destroy');
            });

            // Ekspor Excel
            Route::get('/export/excel', [ExportController::class, 'exportExcel'])->name('export.excel');
        });
    });

    // Scheduling AJAX API
    Route::prefix('api/schedule')->name('api.schedule.')->group(function () {
        Route::post('/generate', [ScheduleController::class, 'generate'])->name('generate');
        Route::post('/reset', [ScheduleController::class, 'reset'])->name('reset');
        Route::post('/placement', [ScheduleController::class, 'updatePlacement'])->name('placement');
        Route::post('/unplace', [ScheduleController::class, 'unplace'])->name('unplace');
        Route::post('/toggle-lock', [ScheduleController::class, 'toggleLock'])->name('toggle_lock');
        Route::post('/validate', [ScheduleController::class, 'validatePlacement'])->name('validate');
        Route::get('/paths', [ScheduleController::class, 'getPaths'])->name('paths');
        Route::post('/paths/evaluate', [ScheduleController::class, 'evaluateCustomPath'])->name('paths.evaluate');
        Route::post('/paths/custom', [ScheduleController::class, 'storeCustomPath'])->name('paths.custom');
    });
});

// Public View Repository (bebas akses tanpa login jika folder publik)
Route::get('/repository/{folder}/publicview', [RepositoryController::class, 'publicView'])->name('repository.public.view');
Route::get('/repository/public/file/{file}/view', [RepositoryController::class, 'publicViewFile'])->name('repository.public.file.view');
Route::get('/repository/public/file/{file}/download', [RepositoryController::class, 'publicDownloadFile'])->name('repository.public.file.download');

// Public View untuk Mahasiswa & Umum (bebas akses tanpa login)
Route::get('/public-schedule', [PublicScheduleController::class, 'index'])->name('public.schedule');
Route::get('/public-schedule/path', [PublicScheduleController::class, 'showPaths'])->name('public.paths');
Route::get('/jadwal', [PublicScheduleController::class, 'index']);

// Dynamic Public Slug & Path Routes (dievaluasi paling akhir)
Route::get('/{slug}/path', [PublicScheduleController::class, 'showPathsBySlug'])
    ->where('slug', '^[a-zA-Z0-9_\-]+$')
    ->name('public.paths.slug');

Route::get('/{slug}', [PublicScheduleController::class, 'showBySlug'])
    ->where('slug', '^[a-zA-Z0-9_\-]+$')
    ->name('public.schedule.slug');
