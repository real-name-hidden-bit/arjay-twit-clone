<?php

namespace App\Http\Controllers;

use App\Models\Tweet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    /**
     * Toggle the like status for a tweet.
     * Requirements: Like/Unlike functionality.
     */
    public function store(Tweet $tweet)
    {
        // Check if the current user has already liked this tweet
        // We use the relationship we defined in Phase 2
        $existingLike = $tweet->likes()->where('user_id', Auth::id())->first();

        if ($existingLike) {
            // Unlike: Remove the record
            $existingLike->delete();
        } else {
            // Like: Create a new record
            // The database unique constraint ensures no duplicates
            $tweet->likes()->create([
                'user_id' => Auth::id(),
            ]);
        }

        // Redirect back to the same page (Feed)
        return back();
    }
}