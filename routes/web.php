<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $stats = [
            'customers' => \App\Models\Customer::count(),
            'leads' => \App\Models\Lead::count(),
            'tasks' => \App\Models\Task::where('status', 'pending')->count(),
        ];

        $recentCustomers = \App\Models\Customer::latest()->take(5)->get();
        $pendingTasks = \App\Models\Task::where('status', 'pending')->latest()->take(5)->get();

        // Simple Chart Data: Customers registered in the last 6 months
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $count = \App\Models\Customer::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
            
            $chartData['labels'][] = $month->format('M');
            $chartData['data'][] = $count;
        }

        return view('dashboard', compact('stats', 'recentCustomers', 'pendingTasks', 'chartData'));
    })->name('dashboard');

    Route::get('customers/export', [CustomerController::class, 'export'])->name('customers.export');
    Route::post('customers/import', [CustomerController::class, 'import'])->name('customers.import');
    Route::get('customers/template', [CustomerController::class, 'downloadTemplate'])->name('customers.template');
    Route::resource('customers', CustomerController::class);

    Route::get('leads/export', [LeadController::class, 'export'])->name('leads.export');
    Route::post('leads/import', [LeadController::class, 'import'])->name('leads.import');
    Route::get('leads/template', [LeadController::class, 'downloadTemplate'])->name('leads.template');
    Route::resource('leads', LeadController::class);

    Route::get('tasks/export', [TaskController::class, 'export'])->name('tasks.export');
    Route::post('tasks/import', [TaskController::class, 'import'])->name('tasks.import');
    Route::get('tasks/template', [TaskController::class, 'downloadTemplate'])->name('tasks.template');
    Route::resource('tasks', TaskController::class);
    Route::patch('tasks/{task}/toggle', [\App\Http\Controllers\TaskController::class, 'toggleStatus'])->name('tasks.toggle');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
