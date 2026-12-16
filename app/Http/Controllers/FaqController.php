<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faq;

class FaqController extends Controller
{
    public function index(Request $request)
{
    $search = $request->input('search');

    $faqs = Faq::when($search, function ($query, $search) {
        return $query->where('question', 'LIKE', "%{$search}%")
                     ->orWhere('answer', 'LIKE', "%{$search}%")
                     ->orWhere('keywords', 'LIKE', "%{$search}%");
    })->get();

    return view('faqs.index', compact('faqs', 'search'));
}
}
