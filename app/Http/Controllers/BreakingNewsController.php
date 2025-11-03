<?php

namespace App\Http\Controllers;

use App\Models\BreakingNews;
use Illuminate\Http\Request;
use App\Http\Requests\BreakingRequest;


class BreakingNewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $breakingNews = BreakingNews::orderBy('priority', 'desc')
                                    ->orderBy('created_at', 'desc')
                                    ->paginate(20);

        return view('breaking_news.index', compact('breakingNews'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('breaking_news.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'link' => 'nullable|url',
            'priority' => 'nullable|integer|min:0',
            'expires_at' => 'nullable|date|after:now',
            'is_active' => 'boolean'
        ],[
            'title.required' => 'حقل العنوان مطلوب.',
            'title.string' => 'يجب أن يكون العنوان نصًا.',
            'title.max' => 'لا يمكن أن يتجاوز العنوان 255 حرفًا.',
            'content.string' => 'يجب أن يكون المحتوى نصًا.',
            'link.url' => 'يجب أن يكون الرابط عنوان URL صالحًا.',
            'priority.integer' => 'يجب أن تكون الأولوية رقمًا صحيحًا.',
            'priority.min' => 'يجب ألا تقل قيمة الأولوية عن 0.',
            'expires_at.date' => 'يجب أن يكون تاريخ الانتهاء تاريخًا صالحًا.',
            'is_active.boolean' => 'يجب أن تكون حالة النشر إما مفعلة أو غير مفعلة.'
    ]);

        $validated['is_active'] = $request->has('is_active');

        BreakingNews::create($validated);

        return redirect()->route('breaking-news.index')
                        ->with('status', 'تم إضافة الخبر العاجل بنجاح');
    }

    /**
     * Display the specified resource.
     */
    // public function show(BreakingNews $breakingNews)
    // {
    //     //
    // }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BreakingNews $breakingNews)
    {
        return view('breaking_news.edit', compact('breakingNews'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BreakingNews $breakingNews)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'link' => 'nullable|url',
            'priority' => 'nullable|integer|min:0',
            'expires_at' => 'nullable|date',
            'is_active' => 'boolean'
        ]
        , [
        'title.required' => 'حقل العنوان مطلوب.',
        'title.string' => 'يجب أن يكون العنوان نصًا.',
        'title.max' => 'لا يمكن أن يتجاوز العنوان 255 حرفًا.',

        'content.string' => 'يجب أن يكون المحتوى نصًا.',

        'link.url' => 'يجب أن يكون الرابط عنوان URL صالحًا.',

        'priority.integer' => 'يجب أن تكون الأولوية رقمًا صحيحًا.',
        'priority.min' => 'يجب ألا تقل قيمة الأولوية عن 0.',

        'expires_at.date' => 'يجب أن يكون تاريخ الانتهاء تاريخًا صالحًا.',

        'is_active.boolean' => 'يجب أن تكون حالة النشر إما مفعلة أو غير مفعلة.'
    ]
    );

        $validated['is_active'] = $request->has('is_active');

        $breakingNews->update($validated);

        return redirect()->route('breaking-news.index')
                        ->with('status', 'تم تحديث الخبر العاجل بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BreakingNews $breakingNews)
    {
        $breakingNews->delete();

        return redirect()->route('breaking-news.index')
                        ->with('status', 'تم حذف الخبر العاجل بنجاح');
    }

    public function toggleStatus(BreakingNews $breakingNews)
    {
        $breakingNews->update([
            'is_active' => !$breakingNews->is_active
        ]);

        return back()->with('status', 'تم تغيير حالة الخبر');
    }
}
