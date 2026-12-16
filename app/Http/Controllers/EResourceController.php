<?php

namespace App\Http\Controllers;

use App\Models\EResource;
use Illuminate\Http\Request;

class EResourceController extends Controller
{
    // Display E-Resources list
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));
        $category = $request->input('category', '');

        $categories = [
            'Databases',
            'E-Textbooks',
            'E-Journals',
            'E-Newspapers',
            'Reference Resources',
            'E-Resources Trials',
            'Past Year Papers',
            'Turnitin System',
        ];

        $query = EResource::query();

        // Search by resource name or description
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if (in_array($category, $categories, true)) {
            $query->where('category', $category);
        }

        $resources = $query->orderBy('name')->get();

        return view('resources.index', compact(
            'resources',
            'categories',
            'search',
            'category'
        ));
    }

    // Display a single resource's details
    public function show(EResource $resource)
    {
        return view('resources.show', compact('resource'));
    }
}