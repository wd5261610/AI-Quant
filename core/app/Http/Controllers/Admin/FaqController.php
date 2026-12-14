<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\FaqCategory;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index(Request $request)
    {
        $pageTitle = 'FAQs';

        $categories = FaqCategory::orderBy('name')->get();

        $faqs = Faq::with('category')
            ->when($request->category, function ($query) use ($request) {
                return $query->where('faq_category_id', $request->category);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('backend.frontend.faqs.index', compact('pageTitle', 'faqs', 'categories'));
    }

    public function create()
    {
        $pageTitle = 'Create Faq';

        $categories = FaqCategory::orderBy('name')->get();

        return view('backend.frontend.faqs.create', compact('pageTitle', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required',
            'answer' => 'required',
            'faq_category_id' => 'nullable|exists:faq_categories,id',
        ]);

        Faq::create([
            'faq_category_id' => $request->faq_category_id,
            'question' => $request->question,
            'answer' => $request->answer,
            'status' => $request->status,
        ]);

        $notify[] = ['success', __('Faq Created Successfully')];

        return redirect()->route('admin.faq.index')->withNotify($notify);
    }

    public function edit(Faq $faq)
    {
        $pageTitle = 'Edit Faq';

        $categories = FaqCategory::orderBy('name')->get();

        return view('backend.frontend.faqs.edit', compact('pageTitle', 'faq', 'categories'));
    }

    public function update(Request $request, Faq $faq)
    {
        $request->validate([
            'question' => 'required',
            'answer' => 'required',
            'faq_category_id' => 'nullable|exists:faq_categories,id',
        ]);

        $faq->update([
            'faq_category_id' => $request->faq_category_id,
            'question' => $request->question,
            'answer' => $request->answer,
            'status' => $request->status,
        ]);

        $notify[] = ['success', __('Faq Updated Successfully')];

        return redirect()->route('admin.faq.index')->withNotify($notify);
    }

    public function delete(Faq $faq)
    {
        $faq->delete();

        $notify[] = ['success', __('Faq Deleted Successfully')];

        return redirect()->route('admin.faq.index')->withNotify($notify);
    }
}
