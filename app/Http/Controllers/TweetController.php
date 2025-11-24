<?php

namespace App\Http\Controllers;

use App\Models\Tweet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TweetController extends Controller
{
    /**
     * Display a listing of the resource.
     * Requirement: Show all tweets from all users, ordered by newest first.
     */
    public function index()
    {
        // Eager load 'user' and 'likes' to avoid N+1 query performance issues
        // latest() is a shortcut for orderBy('created_at', 'desc')
        $tweets = Tweet::with(['user', 'likes'])->latest()->get();

        return view('tweets.index', compact('tweets'));
    }

    /**
     * Store a newly created resource in storage.
     * Requirement: Create tweet, max 280 chars, store with user_id.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:280',
        ]);

        // Create tweet associated with the currently logged-in user
        $request->user()->tweets()->create($validated);

        return redirect()->route('tweets.index')->with('success', 'Tweet created successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     * Requirement: Users can edit only their own tweets.
     */
    public function edit(Tweet $tweet)
    {
        // Authorization check: Ensure only the owner can edit
        if ($tweet->user_id !== Auth::id()) {
            abort(403, 'You are not authorized to edit this tweet.');
        }

        return view('tweets.edit', compact('tweet'));
    }

    /**
     * Update the specified resource in storage.
     * Requirement: Update tweet content.
     */
    public function update(Request $request, Tweet $tweet)
    {
        // Authorization check
        if ($tweet->user_id !== Auth::id()) {
            abort(403, 'You are not authorized to update this tweet.');
        }

        $validated = $request->validate([
            'content' => 'required|string|max:280',
        ]);

        $tweet->update($validated);

        return redirect()->route('tweets.index')->with('success', 'Tweet updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     * Requirement: Users can delete only their own tweets.
     */
    public function destroy(Tweet $tweet)
    {
        // Authorization check
        if ($tweet->user_id !== Auth::id()) {
            abort(403, 'You are not authorized to delete this tweet.');
        }

        $tweet->delete();

        return redirect()->route('tweets.index')->with('success', 'Tweet deleted successfully!');
    }
}