<?php

use App\Http\Controllers\AnalyticController;
use App\Http\Controllers\AnalyticsChatController;
use App\Models\MainTask;
use App\Models\Designation;
use App\Http\Controllers\SubTask;
use Illuminate\Support\Facades\Http;
use App\Http\Middleware\VerifyUserIp;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\MainTaskController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\TaskApprovalController;
use App\Http\Controllers\OverdueRequestController;

Route::get('/', function () {
    return view('auth.company-login');
});




Route::get('/register-company',[CompanyController::class,'create'])->name('register.company');
Route::post('register-company',[CompanyController::class,'store'])->name('store.company');
Route::get('/verify-company/{company_id}',[CompanyController::class,'verifyView'])->name('verify.company');
Route::post('/verify-company',[CompanyController::class,'verifyOtp'])->name('verify.company.otp');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/forget-password',[AuthController::class,'forgetPassword'])->name('forget.password');
Route::post('/forget-password',[AuthController::class,'checkEmailToVerify'])->name('check.email.exist');
Route::get('/verify-usersemail/{user_id}',[AuthController::class,'verifyUserEmail'])->name('verify.useremail');
Route::post('/verify-usersemail',[AuthController::class,'verifyUsermailWithOtp'])->name('verify.useremail.otp');

// till here is completed
Route::get('/verify-setnewpassword/{user_id}',[AuthController::class,'setNewPassword'])->name('set.new.password');
Route::post('/setnewpassword',[AuthController::class,'updateNewPassword'])->name('update.new.password');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');




// Route::middleware(['auth'])->group(function(){

//     Route::get('employees',[EmployeeController::class,'index'])->name('employee.list');
//     Route::get('get-designations/{departmentId}', [EmployeeController::class, 'getDesignations']);
//     Route::post('employee/invite',[EmployeeController::class,'inviteEmployee'])->name('invite.employee');
//     Route::get('register-employee/{token}', [EmployeeController::class, 'showRegistrationForm'])->name('employee.register');
//     Route::post('register-employee/{token}', [EmployeeController::class, 'registerEmployee']);


// });


Route::middleware(['auth'])->group(function(){

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::resource('departments',DepartmentController::class);
    Route::resource('designations',DesignationController::class);

    // Main Task routes

    Route::get('/main-tasks',[MainTaskController::class,'index'])->name('maintask.index');
    Route::post('/main-tasks/store',[MainTaskController::class,'store'])->name('maintask.store');
    Route::put('/main-tasks/{id}',[MainTaskController::class,'update']);
    Route::delete('/main-tasks/destroy/{id}',[MainTaskController::class,'destroy'])->name('mainTask.destroy');

    Route::get('/get-main-tasks/{departmentId}', [MainTaskController::class, 'getMainTasksByDepartment']);


    #employee routes


    Route::get('employees',[EmployeeController::class,'index'])->name('employee.list');
    // Route::post('/get-designations', [EmployeeController::class, 'getDesignations'])->name('get.designations');
    Route::get('/get-designations', [DesignationController::class, 'getDesignations'])->name('get.designations');
    Route::post('employee/invite',[EmployeeController::class,'inviteEmployee'])->name('invite.employee');
    Route::get('register-employee/{token}', [EmployeeController::class, 'showRegistrationForm'])->name('employee.register');
    Route::post('/register-employee/{token}', [EmployeeController::class, 'registerEmployee']);
    Route::post('/add-employee',[EmployeeController::class,'addEmployee'])->name('add.employee');

    Route::get('/employees/{id}/edit', [EmployeeController::class, 'edit']);

    Route::post('/employees/{id}', [EmployeeController::class, 'update']);
    Route::post('/employees/{id}/toggle-status', [EmployeeController::class, 'toggleStatus'])->name('employee.toggle-status');

    Route::get('employees-details/{id}', [EmployeeController::class, 'employeeDetails'])->name('employee.details');
    Route::get('/employee/{id}/pending-tasks', [EmployeeController::class, 'pendingTasks'])->name('employee.pending-tasks');

    Route::get('edit-employee/{id}',[EmployeeController::class,'editEmployeeDetails'])->name('edit.employee.details');

    Route::post('/update-employee-details', [EmployeeController::class, 'updateEmployeeDetails'])->name('update.employee.details');

    Route::post('/update-password', [EmployeeController::class, 'updateEmployeePassword'])->name('update.password');

    Route::get('/all/members',[EmployeeController::class,'allMembers'])->name('all.members');

    Route::get('/employee/task/report',[EmployeeController::class,'employeeTaskReport'])->name('employee.task.report');

    Route::get('/get-tasks-by-employee/{employee}', [MainTaskController::class, 'getTasksByEmployee']);

    // Route::post('/get-subtasks', [SubTask::class, 'getSubtasks'])->name('get-subtasks');

    Route::match(['GET', 'POST'], '/get-subtasks', [SubTask::class, 'getSubtasks'])->name('get-subtasks');



    // chats route

    Route::get('/chat-application', [ChatController::class, 'index'])->name('dashboard.chats');
    Route::get('/chats', [ChatController::class, 'fetchChats'])->name('chat.fetch');
    Route::get('/chat/{chatId}', [ChatController::class, 'getChatMessages'])->name('chat.messages');
    Route::post('/chat/create', [ChatController::class, 'create'])->name('chat.store');
    Route::post('/chat/{chatId}/send', [ChatController::class, 'sendMessage']);
    Route::post('/chat/add-favorite', [ChatController::class, 'addFavorite']);
    Route::get('/chat-get-favorites', [ChatController::class, 'getFavoriteChats'])->name('chat.get-favorites');
    Route::post('/chat/get-chat-details', [ChatController::class, 'getChatDetails']);


    Route::get('/favorites/list', [ChatController::class, 'favoriteList']);
    Route::post('/delete-favorites', [ChatController::class, 'deleteFavorites']);


    Route::post('/chat/clear', [ChatController::class, 'clearChat'])->name('chat.clear');

    Route::post('/chat/delete-message/{message}', [MessageController::class, 'deleteMessage'])->name('chat.message.delete');

    Route::delete('/chat/delete/{id}', [ChatController::class, 'destroyChat'])->name('chat.delete');




    Route::post('/chats/mark-read/{chatId}', [ChatController::class, 'markAsRead']);
     // chats route end

    //  feed routes

    Route::get('/feed',[FeedController::class,'index'])->name('dashboard.feed');
    Route::post('/feed/store',[FeedController::class,'store'])->name('store.feed');

    Route::delete('/feed/delete/{id}', [FeedController::class, 'destroy'])->name('feed.ajax.delete');


    Route::post('/comments/store', [FeedController::class, 'commentStore'])->name('comments.store');

    Route::get('/all-feeds',[FeedController::class,'allFeeds'])->name('all.feeds');

    // Route::post('/feed/{feed}/comment', [FeedController::class, 'addComment'])->name('feed.comment.store');
    Route::post('/feed/comment/store', [FeedController::class, 'storeComment'])->name('feed.comment.store');

    Route::get('/employee-feeds/{id}', [FeedController::class, 'getFeedsByEmployee']);


    //  feed routes end

    // Notification routes
    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [App\Http\Controllers\NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    // Notification routes end



    // Client routes


    Route::get('/clients',[ClientController::class,'index'])->name('clients');
    Route::post('/clients/store',[ClientController::class,'store'])->name('add.new.client');
    Route::get('/client-details/{id}',[ClientController::class,'clientDetails'])->name('client.details');

    Route::get('/edit-client/{id}',[ClientController::class,'editClient'])->name('edit.client');
    Route::post('/update-client',[ClientController::class,'updateClient'])->name('update.client.details');

    Route::delete('/clients/{id}', [ClientController::class, 'destroy']);

    Route::post('/client/credentials/delete', [ClientController::class, 'destroyCredential'])
    ->name('client.credentials.delete');


    Route::post('/credentials/store', [ClientController::class, 'credentailsStore'])->name('credentials.store');

    // Route::get('/clients/search', [ClientController::class, 'activeClientSearch'])->name('clients.search');

    Route::get('/active-clients', [ClientController::class, 'activeClients'])->name('activeClients.index');
    Route::get('/old-clients', [ClientController::class, 'oldClients'])->name('oldClients.index');
    Route::get('/all-clients', [ClientController::class, 'allClients'])->name('allClients.index');

    // Morning Discussion
    Route::get('/morning-discussion', [ClientController::class, 'morningDiscussion'])->name('morning.discussion');

    // Social Media Tracker
    Route::get('/social-media-tracker', [ClientController::class, 'socialMediaTracker'])->name('social-media-tracker');
    Route::post('/social-media-tracker/store', [ClientController::class, 'storeTrackerEntry'])->name('tracker.store');
    Route::put('/social-media-tracker/{id}', [ClientController::class, 'updateTrackerEntry'])->name('tracker.update');
    Route::delete('/social-media-tracker/{id}', [ClientController::class, 'deleteTrackerEntry'])->name('tracker.delete');

    // Projects Route

    Route::get('/projects',[ProjectController::class,'index'])->name('projects');
    Route::post('/projects/store',[ProjectController::class,'store'])->name('add.new.projects');
    Route::get('projects/details/{id}',[ProjectController::class,'projectDetails'])->name('project.details');

    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');

    Route::delete('/projects/delete/{id}', [ProjectController::class, 'destroyProject']);

    Route::get('/active-projects', [ProjectController::class, 'activeProjects'])->name('activeprojects.index');
    Route::get('/all-projects', [ProjectController::class, 'allProjects'])->name('allprojects.index');
    Route::get('/completed-projects', [ProjectController::class, 'completedProjects'])->name('completedprojects.index');
    Route::get('/recursive-projects', [ProjectController::class, 'recursiveProjects'])->name('recursiveProjects.index');



    Route::get('/projects-tasks', [ProjectController::class, 'projectsTasks'])->name('projectsTasks.index');

    Route::post('/stop-recursion/{id}', [ProjectController::class, 'stopRecursion'])->name('project.stopRecursion');

    // Task Fetching
    Route::get('/get-team-leads', [DepartmentController::class, 'getTeamLeads']);

    Route::post('/tasks/store', [TaskController::class, 'store'])->name('store.new.tasks');

    Route::get('/get-task-details/{task}', [TaskController::class, 'getTaskDetails']);

    Route::post('/add-subtask-comment', [SubTask::class, 'store'])->name('subtask.comment.store');

    Route::delete('/subtasks/{id}', [SubTask::class, 'destroySubtask']);


    // tasks
    Route::get('/tasks',[TaskController::class,'index'])->name('tasks');
    Route::get('/tasks/export', [TaskController::class, 'exportTasks'])->name('tasks.export');




    Route::get('/tasks/{task}/team-members', [TaskController::class, 'teamMembers']);
    Route::post('/tasks/{task}/assign', [TaskController::class, 'assignToUser']);



    Route::post('/tasks/{task}/approve', [TaskApprovalController::class, 'approve'])->name('tasks.approve');
    Route::post('/tasks/{task}/reject', [TaskApprovalController::class, 'reject'])->name('tasks.reject');

    Route::post('/tasks/reopen', [TaskController::class, 'reopen'])->name('tasks.reopen');



    Route::post('/tasks/{task}/overdue-request', [OverdueRequestController::class, 'store']);


    Route::post('/overdue/first-approve/{approval}', [OverdueRequestController::class, 'firstApprove'])->name('overdue.first.approve');
    Route::post('/overdue/final-approve/{approval}', [OverdueRequestController::class, 'finalApprove'])->name('overdue.final.approve');


    Route::post('/overduetasks/{task}/reopen', [TaskController::class, 'overdueReopen'])->name('overduetasks.reopen');


    Route::get('/tasks/{id}/edit', [TaskController::class, 'edit']);
    Route::post('/tasks/{task}/update', [TaskController::class, 'updateTaskDetails'])->name('tasks.update');



    Route::get('/all-tasks', [TaskController::class, 'allTasks'])->name('alltasks.index');

    Route::get('/assign-by-me-tasks', [TaskController::class, 'assignByMeTasks'])->name('assignByMeTasks.index');

    Route::get('/ongoing-tasks', [TaskController::class, 'onGoingTasks'])->name('onGoingTasks.index');
    Route::get('/completed-tasks', [TaskController::class, 'completedTasks'])->name('completedTasks.index');

    Route::get('/overdue-tasks', [TaskController::class, 'overdueTasks'])->name('overdueTasks.index');
    Route::get('/pending-approval-tasks', [TaskController::class, 'pendingApprovalTasks'])->name('pendingApprovalTasks.index');

    Route::get('/underview-tasks', [TaskController::class, 'underviewTasks'])->name('underviewTasks.index');

    Route::get('/in-process-tasks', [TaskController::class, 'inProcessTasks'])->name('inProcessTasks.index');

    Route::get('/recursive-tasks', [TaskController::class, 'recursiveTasks'])->name('recursiveTasks.index');


    Route::get('/tasks/{task}/check-subtasks', [TaskController::class, 'checkSubtasks']);
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy']);
    Route::post('/stop-task-recursion/{id}', [TaskController::class, 'stopRecursion'])->name('task.stopRecursion');


    Route::get('/login-ip',[AuthController::class,'loginIP'])->name('login.ip.list');
    Route::post('/store-ip',[AuthController::class,'storeIp'])->name('ip.store');
    Route::delete('/delete-ip/{id}',[AuthController::class,'destroyIp'])->name('ip.destroy');


    // analytics
    Route::get('/analytics', function () {
        $first = \App\Models\Department::where('company_id', Auth::user()->company_id)->first();
        return $first
            ? redirect()->route('department.analytics', $first->id)
            : redirect('/dashboard');
    })->name('analytics.index');

    Route::get('/department-analytics/{id}', [AnalyticController::class, 'showDepartmentAnalytics'])->name('department.analytics');
    Route::get('/analytics/summary',            [AnalyticController::class, 'getAnalyticsSummary'])->name('analytics.summary');
    Route::get('/analytics/employee-stacked',   [AnalyticController::class, 'getEmployeeStackedData'])->name('analytics.employee.stacked');
    Route::get('/analytics/main-task-dist',     [AnalyticController::class, 'getMainTaskDistribution'])->name('analytics.main.task.dist');
    Route::get('/analytics/daily-trend',        [AnalyticController::class, 'getDailyTrend'])->name('analytics.daily.trend');
    Route::get('/analytics/efficiency-table',   [AnalyticController::class, 'getEfficiencyTable'])->name('analytics.efficiency.table');
    Route::get('/fetch-tasks',                  [AnalyticController::class, 'fetchFilteredTasks']);
    Route::post('/analytics/chat',              [AnalyticsChatController::class, 'ask'])->name('analytics.chat');


});


Route::get('/my-ip', function () {
    $ip = Http::get('https://api.ipify.org')->body();
    return response()->json(['ip' => $ip]);
});


Route::get('/check-middleware', function () {
    return app(Kernel::class)->getRouteMiddleware();
});



// Route::middleware(['auth','role:1,2,3,4,5'])->group(function () {
//     Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
// });




