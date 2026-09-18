<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::orderBy('sort_order')
            ->latest()
            ->paginate(15);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function create()
    {
        return view('admin.reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            
            
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'status'     => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('reviews', 'public');
        }

        $validated['status'] = $request->has('status');
        $validated['sort_order'] = $request->sort_order ?? 0;

        Review::create($validated);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Review created successfully.');
    }

    public function show(Review $review)
    {
        return view('admin.reviews.show', compact('review'));
    }

    public function edit(Review $review)
    {
        return view('admin.reviews.edit', compact('review'));
    }

    public function update(Request $request, Review $review)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'review'     => 'required|string',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'status'     => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
        ]);

        if ($request->hasFile('image')) {

            if ($review->image) {
                Storage::disk('public')->delete($review->image);
            }

            $validated['image'] = $request->file('image')
                ->store('reviews', 'public');
        }

        $validated['status'] = $request->has('status');
        $validated['sort_order'] = $request->sort_order ?? 0;

        $review->update($validated);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Review updated successfully.');
    }

    public function destroy(Review $review)
    {
        if ($review->image) {
            Storage::disk('public')->delete($review->image);
        }

        $review->delete();

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Review deleted successfully.');
    }
}