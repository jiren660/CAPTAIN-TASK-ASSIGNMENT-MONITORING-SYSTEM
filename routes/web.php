<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ── Auth ─────────────────────────────────────────────────────────────────────
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register']);
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login']);
Route::get('/verify-email/{token}', [\App\Http\Controllers\AuthController::class, 'verify']);
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
Route::post('/resend-verification', [\App\Http\Controllers\AuthController::class, 'resendVerification'])->name('verification.resend');

// ── Password Reset ────────────────────────────────────────────────────────────
Route::get('/forgot-password',        [\App\Http\Controllers\PasswordResetController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password',       [\App\Http\Controllers\PasswordResetController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [\App\Http\Controllers\PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password',        [\App\Http\Controllers\PasswordResetController::class, 'resetPassword'])->name('password.update');

// ── Workspace Setup (no workspace guard here — this IS the gate) ──────────────
Route::middleware('auth')->group(function () {
    Route::get('/workspace/setup', [\App\Http\Controllers\WorkspaceSetupController::class, 'show'])
         ->name('workspace.setup');
    Route::post('/workspace/create', [\App\Http\Controllers\WorkspaceSetupController::class, 'create'])
         ->name('workspace.create');
    Route::post('/workspace/join-code', [\App\Http\Controllers\WorkspaceSetupController::class, 'joinByCode'])
         ->name('workspace.joinByCode');
    Route::post('/workspace/request-join', [\App\Http\Controllers\WorkspaceSetupController::class, 'requestJoin'])
         ->name('workspace.requestJoin');
    Route::post('/workspace/{workspace}/switch', [\App\Http\Controllers\WorkspaceSetupController::class, 'switch'])
         ->name('workspace.switch');
});

// ── Tenant App (requires auth + workspace) ────────────────────────────────────
Route::middleware(['auth', \App\Http\Middleware\EnsureUserHasWorkspace::class])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // Profile Management
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/picture', [\App\Http\Controllers\ProfileController::class, 'updatePicture'])->name('profile.picture.update');
    Route::get('/preferences', [\App\Http\Controllers\ProfileController::class, 'preferences'])->name('profile.preferences');
    Route::patch('/preferences', [\App\Http\Controllers\ProfileController::class, 'updatePreferences'])->name('profile.preferences.update');

    // Workspace member management (owner only)
    Route::prefix('workspace/{workspace}')->name('workspace.')->group(function () {
        Route::get('/members', [\App\Http\Controllers\WorkspaceMemberController::class, 'index'])
             ->name('members');
        Route::get('/requests', [\App\Http\Controllers\WorkspaceMemberController::class, 'requests'])
             ->name('requests');
        Route::post('/requests/{joinRequest}/accept', [\App\Http\Controllers\WorkspaceMemberController::class, 'accept'])
             ->name('requests.accept');
        Route::post('/requests/{joinRequest}/reject', [\App\Http\Controllers\WorkspaceMemberController::class, 'reject'])
             ->name('requests.reject');
        Route::post('/regenerate-code', [\App\Http\Controllers\WorkspaceMemberController::class, 'regenerateCode'])
             ->name('regenerateCode');
        Route::post('/members/role', [\App\Http\Controllers\WorkspaceMemberController::class, 'updateRole'])
             ->name('members.updateRole');
        Route::delete('/members/{user}', [\App\Http\Controllers\WorkspaceMemberController::class, 'removeMember'])
             ->name('members.remove');
        Route::post('/settings', [\App\Http\Controllers\WorkspaceMemberController::class, 'updateSettings'])
             ->name('settings.update');
        Route::post('/logo', [\App\Http\Controllers\WorkspaceMemberController::class, 'uploadLogo'])
             ->name('logo.upload');
        Route::post('/members/{user}/transfer-space', [\App\Http\Controllers\WorkspaceMemberController::class, 'transferSpace'])
             ->name('members.transferSpace');
    });

    // Space Management
    Route::prefix('spaces')->name('spaces.')->group(function () {
        Route::get('/', [\App\Http\Controllers\SpaceController::class, 'index'])->name('index');
        Route::post('/', [\App\Http\Controllers\SpaceController::class, 'store'])->name('store');
        Route::get('/{space}', [\App\Http\Controllers\SpaceController::class, 'show'])->name('show');
        Route::patch('/{space}', [\App\Http\Controllers\SpaceController::class, 'update'])->name('update');
        Route::delete('/{space}', [\App\Http\Controllers\SpaceController::class, 'destroy'])->name('destroy');
        Route::post('/{space}/members', [\App\Http\Controllers\SpaceController::class, 'addMember'])->name('members.add');
        Route::post('/{space}/members/{user}/role', [\App\Http\Controllers\SpaceController::class, 'updateRole'])->name('members.role');
        Route::delete('/{space}/members/{user}', [\App\Http\Controllers\SpaceController::class, 'removeMember'])->name('members.remove');
        Route::post('/{space}/logo', [\App\Http\Controllers\SpaceController::class, 'uploadLogo'])->name('logo');
        Route::delete('/{space}', [\App\Http\Controllers\SpaceController::class, 'destroy'])->name('destroy');
    });

    // Task Management
    Route::resource('tasks', \App\Http\Controllers\TaskController::class);
    Route::patch('/tasks/{task}/status', [\App\Http\Controllers\TaskController::class, 'updateStatus'])->name('tasks.status');
    Route::patch('/tasks/{task}/field', [\App\Http\Controllers\TaskController::class, 'updateField'])->name('tasks.updateField');
    Route::patch('/tasks/{task}/assignees', [\App\Http\Controllers\TaskController::class, 'updateAssignees'])->name('tasks.assignees');
    Route::post('/tasks/{task}/comments', [\App\Http\Controllers\TaskController::class, 'storeComment'])->name('tasks.comments.store');
    Route::patch('/comments/{comment}', [\App\Http\Controllers\TaskController::class, 'updateComment'])->name('tasks.comments.update');
    Route::delete('/comments/{comment}', [\App\Http\Controllers\TaskController::class, 'destroyComment'])->name('tasks.comments.destroy');
    Route::patch('/comments/{comment}/pin', [\App\Http\Controllers\TaskController::class, 'togglePinComment'])->name('tasks.comments.pin');

    // Project Management
    Route::resource('projects', \App\Http\Controllers\ProjectController::class)->only(['index', 'create', 'store', 'show', 'update', 'destroy']);
    Route::post('/projects/{project}/approve', [\App\Http\Controllers\ProjectController::class, 'approve'])->name('projects.approve');
    Route::post('/projects/{project}/reject', [\App\Http\Controllers\ProjectController::class, 'reject'])->name('projects.reject');
    Route::post('/projects/{project}/resubmit', [\App\Http\Controllers\ProjectController::class, 'resubmit'])->name('projects.resubmit');
    Route::post('/projects/{project}/transfer-ownership', [\App\Http\Controllers\ProjectController::class, 'transferOwnership'])->name('projects.transferOwnership');
    Route::post('/projects/{project}/thumbnail', [\App\Http\Controllers\ProjectController::class, 'uploadThumbnail'])->name('projects.thumbnail.upload');

    // Timesheet / Calendar
    Route::get('/timesheets', [\App\Http\Controllers\TimesheetController::class, 'index'])->name('timesheets.index');

    // Notifications
    Route::post('/notifications/mark-read', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.markAllRead');
    Route::get('/notifications/{id}/read', function ($id) {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        return redirect($notification->data['action_url'] ?? '/dashboard');
    })->name('notifications.read');
});

// ── System Admin ──────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/workspaces', [\App\Http\Controllers\Admin\WorkspaceController::class, 'index'])
         ->name('workspaces.index');
    Route::post('/workspaces', [\App\Http\Controllers\Admin\WorkspaceController::class, 'store'])
         ->name('workspaces.store');
    Route::patch('/workspaces/{workspace}',  [\App\Http\Controllers\Admin\WorkspaceController::class, 'update'])->name('workspaces.update');
    Route::delete('/workspaces/{workspace}', [\App\Http\Controllers\Admin\WorkspaceController::class, 'destroy'])->name('workspaces.destroy');

    Route::get('/users',                   [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::post('/users',                  [\App\Http\Controllers\Admin\UserController::class, 'store'])->name('users.store');
    Route::patch('/users/{user}',          [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.update');
    Route::patch('/users/{user}/status',   [\App\Http\Controllers\Admin\UserController::class, 'updateStatus'])->name('users.status');
    Route::delete('/users/{user}',         [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/users/search',            [\App\Http\Controllers\Admin\UserController::class, 'search'])->name('users.search');

    Route::get('/projects',                 [\App\Http\Controllers\Admin\ProjectController::class, 'index'])->name('projects.index');
    Route::patch('/projects/{project}',     [\App\Http\Controllers\Admin\ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}',    [\App\Http\Controllers\Admin\ProjectController::class, 'destroy'])->name('projects.destroy');

    Route::get('/tasks',                    [\App\Http\Controllers\Admin\TaskOverviewController::class, 'index'])->name('tasks.index');
    Route::patch('/tasks/{task}',           [\App\Http\Controllers\Admin\TaskOverviewController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}',          [\App\Http\Controllers\Admin\TaskOverviewController::class, 'destroy'])->name('tasks.destroy');

    // System Admin Preview Routes
    Route::get('/workspaces/{workspace}/view', [\App\Http\Controllers\Admin\PreviewController::class, 'workspace'])->name('workspaces.view');
    Route::get('/projects/{project}/view',     [\App\Http\Controllers\Admin\PreviewController::class, 'project'])->name('projects.view');
    Route::get('/tasks/{task}/view',           [\App\Http\Controllers\Admin\PreviewController::class, 'task'])->name('tasks.view');
});
