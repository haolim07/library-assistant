<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Faq;
use App\Models\EResource;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Count all registered users
        $totalUsers = User::count();

        // Count registered students
        $totalStudents = User::where('role', 'student')->count();

        // Count administrators
        $totalAdmins = User::where('role', 'admin')->count();

        // Count all FAQs
        $totalFaqs = Faq::count();

        // Count all E-Resources
        $totalResources = EResource::count();

        // Count E-Resource categories
        $totalCategories = EResource::distinct()->count('category');

        // Return Admin Dashboard View
        return view('admin.dashboard', compact(
            'totalUsers',
            'totalStudents',
            'totalAdmins',
            'totalFaqs',
            'totalResources',
            'totalCategories'
        ));
    }
}
