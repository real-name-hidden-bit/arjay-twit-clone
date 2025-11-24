<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- CREATE TWEET FORM -->
            <!-- Cream background in light mode, Dark Slate in dark mode -->
            <div class="bg-white dark:bg-slate-800 shadow-lg rounded-2xl mb-8 border border-gray-100 dark:border-slate-700 transition-colors duration-300">
                <div class="p-6">
                    <form method="POST" action="{{ route('tweets.store') }}">
                        @csrf
                        <div class="flex space-x-4">
                            <!-- Avatar Placeholder -->
                            <div class="flex-shrink-0">
                                <div class="h-10 w-10 rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center text-blue-700 dark:text-blue-300 font-bold">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                            </div>
                            
                            <div class="w-full">
                                <div x-data="{ count: 0 }">
                                    <textarea 
                                        name="content" 
                                        placeholder="What's happening?"
                                        class="w-full bg-transparent border-none text-lg text-gray-900 dark:text-white placeholder-gray-500 focus:ring-0 resize-none h-24"
                                        maxlength="280"
                                        x-on:keyup="count = $el.value.length"
                                    >{{ old('content') }}</textarea>
                                    
                                    <div class="border-t border-gray-100 dark:border-slate-700 pt-3 flex justify-between items-center">
                                        <div class="text-xs font-semibold" :class="count > 250 ? 'text-red-500' : 'text-gray-400'">
                                            <span x-text="count"></span> / 280
                                        </div>
                                        
                                        <!-- Royal Blue Button -->
                                        <button type="submit" class="bg-blue-700 hover:bg-blue-800 dark:bg-blue-600 dark:hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-full transition duration-200 shadow-md transform hover:scale-105">
                                            Tweet
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('content')" class="mt-2" />
                    </form>
                </div>
            </div>

            <!-- TWEET LIST -->
            <div class="space-y-4">
                @foreach ($tweets as $tweet)
                    <div class="bg-white dark:bg-slate-800 shadow-sm hover:shadow-md rounded-xl p-6 border border-gray-100 dark:border-slate-700 transition duration-200">
                        <div class="flex space-x-3">
                            <!-- Avatar -->
                            <div class="flex-shrink-0">
                                <a href="{{ route('users.show', $tweet->user) }}">
                                    <div class="h-10 w-10 rounded-full bg-slate-200 dark:bg-slate-700 flex items-center justify-center text-gray-600 dark:text-gray-300 font-bold hover:bg-blue-100 hover:text-blue-600 transition">
                                        {{ substr($tweet->user->name, 0, 1) }}
                                    </div>
                                </a>
                            </div>

                            <div class="flex-1">
                                <div class="flex justify-between items-start">
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ route('users.show', $tweet->user) }}" class="font-bold text-gray-900 dark:text-white hover:text-blue-700 dark:hover:text-blue-400 transition">
                                            {{ $tweet->user->name }}
                                        </a>
                                        <span class="text-gray-500 dark:text-gray-400 text-sm">&middot;</span>
                                        <span class="text-gray-500 dark:text-gray-400 text-sm hover:underline">
                                            {{ $tweet->created_at->diffForHumans() }}
                                        </span>
                                        @if ($tweet->created_at != $tweet->updated_at)
                                            <span class="text-gray-400 text-xs italic" title="Edited">&middot; {{ __('edited') }}</span>
                                        @endif
                                    </div>

                                    @if ($tweet->user->is(auth()->user()))
                                        <x-dropdown>
                                            <x-slot name="trigger">
                                                <button class="text-gray-400 hover:text-blue-600 transition">
                                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                                                    </svg>
                                                </button>
                                            </x-slot>
                                            <x-slot name="content">
                                                <x-dropdown-link :href="route('tweets.edit', $tweet)">{{ __('Edit') }}</x-dropdown-link>
                                                <form method="POST" action="{{ route('tweets.destroy', $tweet) }}">
                                                    @csrf @method('delete')
                                                    <x-dropdown-link :href="route('tweets.destroy', $tweet)" onclick="event.preventDefault(); if(confirm('Delete this tweet?')) this.closest('form').submit();" class="text-red-600">
                                                        {{ __('Delete') }}
                                                    </x-dropdown-link>
                                                </form>
                                            </x-slot>
                                        </x-dropdown>
                                    @endif
                                </div>

                                <p class="mt-2 text-gray-800 dark:text-gray-200 text-lg leading-relaxed whitespace-pre-wrap">{{ $tweet->content }}</p>

                                <!-- Action Buttons -->
                                <div class="mt-4 flex items-center space-x-8">
                                    <form method="POST" action="{{ route('tweets.like', $tweet) }}">
                                        @csrf
                                        <button type="submit" class="flex items-center space-x-2 group">
                                            <div class="p-2 rounded-full group-hover:bg-red-50 dark:group-hover:bg-red-900/20 transition">
                                                @if ($tweet->likes->contains('user_id', auth()->id()))
                                                    <svg class="h-5 w-5 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" /></svg>
                                                @else
                                                    <svg class="h-5 w-5 text-gray-500 dark:text-gray-400 group-hover:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                                                @endif
                                            </div>
                                            <span class="text-sm font-medium {{ $tweet->likes->contains('user_id', auth()->id()) ? 'text-red-500' : 'text-gray-500 dark:text-gray-400 group-hover:text-red-500' }}">
                                                {{ $tweet->likes->count() }}
                                            </span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>