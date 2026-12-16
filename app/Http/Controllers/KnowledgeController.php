<?php

namespace App\Http\Controllers;

use App\Models\KnowledgeEntry;
use Illuminate\Http\Request;

class KnowledgeController extends Controller
{
    // Knowledge categories
    private const CATEGORIES = [
        'Library Services',
        'Borrowing & Returning',
        'E-Resources',
        'Account Support',
        'Facilities',
        'Research Support',
        'Policies & Guidelines',
        'General Information',
    ];

    /**
     * Display published knowledge entries.
     */
    public function index(Request $request)
    {
        // Only display published knowledge
        $query = KnowledgeEntry::published();

        // Search knowledge
        $search = trim((string) $request->query('search', ''));

        if ($search !== '') {

            $query->where(function ($q) use ($search) {

                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('content', 'like', '%' . $search . '%')
                    ->orWhere('keywords', 'like', '%' . $search . '%')
                    ->orWhere('source_name', 'like', '%' . $search . '%');

            });

        }

        // Filter by category
        if (in_array(
            $request->query('category'),
            self::CATEGORIES,
            true
        )) {

            $query->where(
                'category',
                $request->query('category')
            );

        }

        // Pagination
        $knowledgeEntries = $query
            ->latest('updated_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        // Knowledge categories
        $categories = self::CATEGORIES;

        // Total published knowledge
        $totalKnowledge = KnowledgeEntry::published()->count();

        return view('knowledge.index', compact(
            'knowledgeEntries',
            'categories',
            'totalKnowledge'
        ));
    }

    /**
     * Display a published knowledge entry.
     */
    public function show(KnowledgeEntry $knowledge)
    {
        // Prevent access to draft knowledge
        abort_unless(
            $knowledge->status === 'published',
            404
        );

        // Get related published knowledge
        $relatedKnowledge = KnowledgeEntry::published()
            ->where('category', $knowledge->category)
            ->where('id', '!=', $knowledge->id)
            ->latest('updated_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('knowledge.show', compact(
            'knowledge',
            'relatedKnowledge'
        ));
    }
}
