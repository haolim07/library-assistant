<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\EResourceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminKnowledgeController;
use App\Http\Controllers\Admin\AdminDocumentController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


// Home Page
Route::get('/', function () {
    return view('welcome', [
        'featured' => \App\Models\EResource::orderBy('name')->take(4)->get(),
        'questions' => \App\Models\Faq::orderBy('id')->take(4)->get(),
        'faqCount' => \App\Models\Faq::count(),
        'resourceCount' => \App\Models\EResource::count(),
        'categoryCount' => \App\Models\EResource::distinct('category')->count('category'),
    ]);
})->name('home');



// FAQ
Route::get('/faqs', [FaqController::class, 'index'])
    ->name('faqs.index');


// Chatbot
Route::get('/chatbot', [ChatbotController::class, 'index'])
    ->name('chatbot.index');

Route::post('/chatbot', [ChatbotController::class, 'ask'])
    ->name('chatbot.ask');

Route::post('/chatbot/clear', [ChatbotController::class, 'clear'])
    ->name('chatbot.clear');


// E-Resources
Route::get('/e-resources', [EResourceController::class, 'index'])
    ->name('resources.index');

Route::get('/e-resources/{resource}', [EResourceController::class, 'show'])
    ->name('resources.show');



// Authentication Routes
Route::middleware('guest')->group(function () {

    // Login Page
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    // Process Login
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    // Register Page
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    // Process Registration
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

});



// Authenticated User Routes
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});



// ========================================
// Admin Protected Routes
// ========================================

// Admin Routes
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Admin Dashboard
        Route::get('/dashboard', [
            AdminDashboardController::class, 'index'
        ])->name('dashboard');

        // Knowledge Base Management
        Route::resource('knowledge', AdminKnowledgeController::class)
            ->parameters([
                'knowledge' => 'knowledge'
            ]);

        // Document Management
Route::resource(
    'documents',
    AdminDocumentController::class
)->only([
    'index',
    'create',
    'store',
    'show',
    'destroy'
]);

// Download Original Document
Route::get(
    'documents/{document}/download',
    [AdminDocumentController::class, 'download']
)->name('documents.download');

// Reprocess Document
Route::post(
    'documents/{document}/reprocess',
    [AdminDocumentController::class, 'reprocess']
)->name('documents.reprocess');

// Create Knowledge Entry from Document
Route::get(
    'documents/{document}/knowledge/create',
    [AdminDocumentController::class, 'createKnowledge']
)->name('documents.knowledge.create');

    });






