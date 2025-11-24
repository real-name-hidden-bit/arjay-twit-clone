<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    /**
     * Display the specified user's profile.
     * Requirements: Name, Join Date, Tweets, Stats.
     */
    public function show(User $user)
    {
        // Fetch tweets for this specific user, ordered by newest
        // We also count the likes for each tweet to display them
        $tweets = $user->tweets()->with('user')->withCount('likes')->latest()->get();

        // Calculate "Total Likes Received"
        // This sums up the like_count of all the user's tweets
        $totalLikesReceived = $tweets->sum('likes_count');

        // Calculate "Total Tweet Count"
        $totalTweets = $tweets->count();

        return view('users.show', compact('user', 'tweets', 'totalLikesReceived', 'totalTweets'));
    }
}