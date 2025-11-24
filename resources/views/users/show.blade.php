<x-app-layout>
    <!-- Royal Blue Banner -->
    <div class="bg-blue-700 dark:bg-blue-900 h-32 w-full absolute top-16 z-0"></div>

    <div class="py-12 relative z-10">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- PROFILE HEADER -->
            <div class="bg-white dark:bg-slate-800 shadow-lg rounded-2xl mb-6 border border-gray-100 dark:border-slate-700 mt-10">
                <div class="p-6">
                    <div class="flex flex-col sm:flex-row items-center sm:items-end -mt-16 sm:-mt-20 mb-4">
                        <!-- Profile Pic -->
                        <div class="h-24 w-24 sm:h-32 sm:w-32 rounded-full border-4 border-white dark:border-slate-800 bg-slate-200 dark:bg-slate-700 flex items-center justify-center text-4xl text-gray-500 dark:text-gray-300 font-bold shadow-md">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        
                        <div class="mt-4 sm:mt-0 sm:ml-4 text-center sm:text-left flex-1">
                            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $user->name }}</h1>
                            <p class="text-gray-500 dark:text-gray-400">Joined {{ $user->created_at->format('F Y') }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 border-t border-gray-100 dark:border-slate-700 pt-6">
                        <div class="text-center">
                            <span class="block text-2xl font-bold text-gray-900 dark:text-white">{{ $totalTweets }}</span>
                            <span class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wide">Tweets</span>
                        </div>
                        <div class="text-center">
                            <span class="block text-2xl font-bold text-gray-900 dark:text-white">{{ $totalLikesReceived }}</span>
                            <span class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wide">Likes Received</span>
                        </div>
                    </div>
                </div>
            </div>

            <h3 class="text-lg font-bold text-gray-700 dark:text-gray-300 mb-4 ml-1">Recent Tweets</h3>

            <!-- USER'S TWEETS LIST (Reused Design) -->
            <div class="space-y-4">
                @forelse ($tweets as $tweet)
                    <div class="bg-white dark:bg-slate-800 shadow-sm hover:shadow-md rounded-xl p-6 border border-gray-100 dark:border-slate-700 transition duration-200">
                        <div class="flex space-x-3">
                             <div class="flex-shrink-0">
                                <div class="h-10 w-10 rounded-full bg-slate-200 dark:bg-slate-700 flex items-center justify-center text-gray-600 dark:text-gray-300 font-bold">
                                    {{ substr($tweet->user->name, 0, 1) }}
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-start">
                                    <div class="flex items-center space-x-2">
                                        <span class="font-bold text-gray-900 dark:text-white">{{ $tweet->user->name }}</span>
                                        <span class="text-gray-500 dark:text-gray-400 text-sm">&middot; {{ $tweet->created_at->diffForHumans() }}</span>
                                    </div>
                                    @if ($tweet->user->is(auth()->user()))
                                        <x-dropdown>
                                            <x-slot name="trigger"><button class="text-gray-400 hover:text-blue-600">...</button></x-slot>
                                            <x-slot name="content">
                                                <x-dropdown-link :href="route('tweets.edit', $tweet)">Edit</x-dropdown-link>
                                                <form method="POST" action="{{ route('tweets.destroy', $tweet) }}">
                                                    @csrf @method('delete')
                                                    <x-dropdown-link :href="route('tweets.destroy', $tweet)" onclick="event.preventDefault(); if(confirm('Are you sure?')) this.closest('form').submit();">Delete</x-dropdown-link>
                                                </form>
                                            </x-slot>
                                        </x-dropdown>
                                    @endif
                                </div>
                                <p class="mt-2 text-gray-800 dark:text-gray-200 text-lg leading-relaxed">{{ $tweet->content }}</p>
                                <div class="mt-4 flex items-center text-gray-500 dark:text-gray-400 text-sm">
                                    <svg class="h-5 w-5 mr-1 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" /></svg>
                                    <span>{{ $tweet->likes_count }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10 bg-white dark:bg-slate-800 rounded-xl shadow-sm">
                        <p class="text-gray-500 dark:text-gray-400">This user hasn't tweeted yet.</p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>