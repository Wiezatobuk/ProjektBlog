<x-layout>
    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <!-- Post Header -->
        <article class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden mb-12">    
            <!-- Featured Image -->
            <div class="h-96 bg-gradient-to-br from-teal-400 to-cyan-500 flex items-center justify-center relative overflow-hidden">
                @if ($post->photo && !in_array($post->photo, ['✨', '📝', '🚀', '🔥', '🎵']))
                    <img src="{{ route('image.show', ['path' => $post->photo]) }}" alt="{{ $post->title }}" class="absolute inset-0 w-full h-full object-cover">
                @else
                    <span class="text-9xl transform hover:scale-110 transition-transform duration-300 relative z-10 drop-shadow-md">{{ $post->photo ?? '✨' }}</span>
                @endif
            </div>

            <!-- Post Content -->
            <div class="p-8 md:p-12">
                <!-- Meta Info -->
                <div class="flex flex-col sm:flex-row sm:items-center gap-4 mb-8 pb-8 border-b border-slate-100">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-teal-50 border border-teal-100 rounded-2xl flex items-center justify-center text-xl font-bold text-teal-700">
                            {{ mb_strtoupper(mb_substr($post->author, 0, 2)) }}       
                        </div>
                        <div>
                            <p class="font-bold text-slate-800 text-lg">{{ $post->author }}</p>
                            <p class="text-sm text-slate-500 font-medium">Opublikowano: {{ $post->created_at->format('d/m/Y') }}</p>
                        </div>
                    </div>
                    
                    <div class="sm:ml-auto flex gap-2 items-center">
                        @if ($post->is_published)
                            <span class="px-4 py-1.5 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-xl flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Opublikowany
                            </span>
                        @else
                            <span class="px-4 py-1.5 bg-amber-50 text-amber-700 text-xs font-bold rounded-xl flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span> Szkic
                            </span>
                        @endif
                        
                        <div class="flex gap-2 ml-2">
                            <a href="{{ route('posts.edit', $post->id) }}" class="px-4 py-1.5 bg-slate-50 text-slate-600 text-xs font-bold rounded-xl hover:bg-teal-50 hover:text-teal-600 transition flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                Edytuj
                            </a>
                            <form method="POST" action="{{ route('posts.destroy', $post->id) }}" style="display: items-center" class="inline" onsubmit="return confirm('Czy na pewno chcesz usunąć ten post na stałe?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-4 py-1.5 bg-slate-50 text-slate-600 text-xs font-bold rounded-xl hover:bg-rose-50 hover:text-rose-600 transition flex items-center gap-1.5">     
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    Usuń
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Title -->
                <h1 class="text-4xl md:text-5xl font-black text-slate-800 mb-6 leading-tight">
                    {{ $post->title }}
                </h1>

                @if ($post->lead)
                    <!-- Lead -->
                    <p class="text-xl md:text-2xl text-slate-600 mb-10 leading-relaxed font-medium">      
                        {{ $post->lead }}
                    </p>
                @endif

                <!-- Content -->
                <div class="prose prose-lg prose-slate max-w-none">
                    <p class="text-slate-700 mb-4 leading-relaxed whitespace-pre-line text-lg">
                        {!! $post->content !!}
                    </p>
                </div>

                <!-- Tags -->
                <div class="mt-12 pt-8 border-t border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Tagi</p>
                        <div class="flex flex-wrap gap-2">
                            @forelse ($post->tags as $tag)
                                <a href="{{ route('posts.index', ['search' => $tag->name]) }}"
                                    class="px-4 py-1.5 bg-slate-50 border border-slate-100 text-slate-600 text-sm font-semibold rounded-xl hover:bg-teal-50 hover:text-teal-600 hover:border-teal-100 transition">
                                    #{{ $tag->name }}
                                </a>
                            @empty
                                <p class="text-sm text-slate-500 italic">Brak tagów</p>    
                            @endforelse
                        </div>
                    </div>

                    <!-- Social Share -->
                    <div class="flex items-center gap-4">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Udostępnij:</span>     
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" target="_blank" class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-sky-50 hover:text-sky-600 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                            </svg>
                        </a>
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ urlencode(request()->fullUrl()) }}" target="_blank" class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-sky-50 hover:text-sky-500 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </article>

        <!-- Comments Section -->
        <section class="bg-white rounded-[2rem] shadow-sm border border-slate-100 p-8 md:p-12">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-black text-slate-800">
                    Komentarze ({{ $post->comments->count() }})
                </h2>
            </div>

            <!-- Comment Form -->
            <div class="mb-10 pb-10 border-b border-slate-100">
                <form method="POST" action="{{ route('comments.store', $post->id) }}" class="space-y-5">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Name -->
                        <div>
                            <input type="text" id="author" name="author" required   
                                class="w-full px-5 py-3 bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-teal-500 font-medium text-slate-700 placeholder-slate-400"
                                placeholder="Imię lub pseudonim">
                        </div>

                        <!-- Email -->
                        <div>
                            <input type="email" id="email" name="email" required    
                                class="w-full px-5 py-3 bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-teal-500 font-medium text-slate-700 placeholder-slate-400"
                                placeholder="Adres email (ukryty)">
                        </div>
                    </div>

                    <!-- Comment Content -->
                    <div>
                        <textarea id="content" name="content" required rows="4" 
                            class="w-full px-5 py-4 bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-teal-500 font-medium text-slate-700 placeholder-slate-400 resize-none"    
                            placeholder="Zostaw konstruktywny komentarz..."></textarea>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-teal-500 text-white px-8 py-3 rounded-xl font-bold hover:bg-teal-600 transition-colors shadow-lg shadow-teal-500/30">
                            Dodaj komentarz
                        </button>
                    </div>
                </form>
            </div>

            <!-- Comments List -->
            <div class="space-y-8">
                @forelse ($comments as $comment)
                    <div class="flex gap-5">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-slate-100 border border-slate-200 rounded-2xl flex items-center justify-center text-slate-500 font-bold text-lg">
                                {{ mb_strtoupper(mb_substr($comment->author, 0, 2)) }}
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100/50">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-3 gap-2">
                                    <h4 class="font-bold text-slate-800 text-lg">{{ $comment->author }}</h4>
                                    <span class="text-xs font-semibold text-slate-400 bg-white px-3 py-1 rounded-lg border border-slate-100">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-slate-600 leading-relaxed">       
                                    {{ $comment->content }}
                                </p>
                                <div class="mt-4 flex items-center gap-4">      
                                    <a href="#reply-{{ $comment->id }}" class="text-sm text-teal-600 hover:text-teal-700 font-bold flex items-center gap-1.5 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path></svg>
                                        Odpowiedz
                                    </a>
                                    <form method="POST" action="{{ route('comments.like', [$post->id, $comment->id]) }}" style="display: inline">
                                        @csrf
                                        <button type="submit" class="text-sm text-slate-400 hover:text-rose-500 font-bold flex items-center gap-1.5 transition-colors">       
                                            <svg class="w-4 h-4" fill="{{ $comment->likes_count > 0 ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>      
                                            </svg>
                                            <span>{{ $comment->likes_count ?? 0 }}</span>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Replies -->
                            @if ($comment->replies->count() > 0)
                                <div class="mt-4 ml-6 sm:ml-12 space-y-4">
                                    @foreach ($comment->replies as $reply)      
                                        <div class="flex gap-4 relative">
                                            <div class="absolute -left-6 top-6 w-4 h-px bg-slate-200"></div>
                                            <div class="absolute -left-6 -top-4 w-px h-10 bg-slate-200"></div>
                                            
                                            <div class="flex-shrink-0 relative z-10">
                                                <div class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center text-slate-500 text-sm font-bold shadow-sm">
                                                    {{ mb_strtoupper(mb_substr($reply->author, 0, 2)) }}
                                                </div>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.05)]">
                                                    <div class="flex flex-col flex-wrap sm:flex-row sm:items-center justify-between mb-2 gap-2">
                                                        <h5 class="font-bold text-slate-800">{{ $reply->author }}</h5>
                                                        <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">{{ $reply->created_at->diffForHumans() }}</span>
                                                    </div>
                                                    <p class="text-slate-600 text-sm leading-relaxed mb-3">
                                                        {{ $reply->content }}   
                                                    </p>
                                                    <div class="flex items-center gap-2">
                                                        <form method="POST" action="{{ route('comments.like', [$post->id, $reply->id]) }}" style="display: inline">
                                                            @csrf
                                                            <button type="submit" class="text-xs text-slate-400 hover:text-rose-500 font-bold flex items-center gap-1.5 transition-colors">
                                                                <svg class="w-3.5 h-3.5" fill="{{ $reply->likes_count > 0 ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                                                </svg>
                                                                <span>{{ $reply->likes_count ?? 0 }}</span>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Reply Form -->
                            <details class="mt-4 ml-2 sm:ml-12 group" id="reply-{{ $comment->id }}">
                                <summary class="text-sm text-teal-600 hover:text-teal-700 font-bold cursor-pointer flex items-center gap-2 list-none transition">
                                    <span class="w-6 h-6 rounded-full bg-teal-50 flex items-center justify-center group-open:rotate-45 transition-transform">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                                    </span>
                                    Napisz odpowiedź
                                </summary>
                                <form method="POST" action="{{ route('comments.reply', [$post->id, $comment->id]) }}" class="mt-4 space-y-3 bg-white border border-slate-100 p-5 rounded-2xl shadow-sm">
                                    @csrf
                                    <div class="grid grid-cols-2 gap-3">
                                        <input type="text" name="author" placeholder="Imię" required
                                            class="w-full px-4 py-2.5 text-sm bg-slate-50 border-none rounded-lg focus:ring-2 focus:ring-teal-500 font-medium">
                                        <input type="email" name="email" placeholder="Email" required
                                            class="w-full px-4 py-2.5 text-sm bg-slate-50 border-none rounded-lg focus:ring-2 focus:ring-teal-500 font-medium">
                                    </div>
                                    <textarea name="content" placeholder="Treść odpowiedzi..." required rows="2"
                                        class="w-full px-4 py-3 text-sm bg-slate-50 border-none rounded-lg focus:ring-2 focus:ring-teal-500 resize-none font-medium"></textarea>
                                    <div class="flex justify-end pt-1">
                                        <button type="submit" class="bg-teal-50 text-teal-600 hover:bg-teal-500 hover:text-white text-sm px-6 py-2 rounded-lg font-bold transition-all">
                                            Wyślij
                                        </button>
                                    </div>
                                </form>
                            </details>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 bg-slate-50 rounded-2xl border border-slate-100/50">
                        <span class="text-4xl block mb-3">💬</span>
                        <p class="text-slate-500 font-medium">Brak komentarzy. Bądź pierwszy!</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-10" id="comments">
                {{ $comments->fragment('comments')->links('pagination::tailwind') }}
            </div>
        </section>

        <!-- Related Posts bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden relative group -->
        <section class="mt-16">
            <h2 class="text-2xl font-black text-slate-800 mb-8 px-2">Czytaj dalej...</h2>
            <div class="grid gap-6 md:grid-cols-3">
                @forelse ($relatedPosts as $relatedPost)
                    <a href="{{ route('posts.show', $relatedPost->slug) }}" class="group block">
                        <article class="bg-white rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-slate-100 flex flex-col h-full transform hover:-translate-y-1">
                            <div
                                class="h-44 bg-gradient-to-br from-teal-400 to-cyan-500 flex items-center justify-center relative overflow-hidden rounded-t-3xl">
                                @if ($relatedPost->photo && !in_array($relatedPost->photo, ['✨', '📝', '🚀', '🔥', '🎵']))
                                    <img src="{{ route('image.show', ['path' => $relatedPost->photo]) }}" alt="{{ $relatedPost->title }}" class="absolute inset-0 w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                                @else
                                    <span class="text-6xl drop-shadow-md group-hover:rotate-12 transition-transform duration-500 relative z-10">{{ $relatedPost->photo ?? '✨' }}</span>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            </div>
                            <div class="p-6 relative bg-white z-20 flex flex-col flex-1">
                                <h3 class="font-bold text-slate-800 text-lg group-hover:text-teal-600 line-clamp-2 mb-3 leading-tight transition-colors">
                                    {{ $relatedPost->title }}
                                </h3>
                                <p class="text-xs font-semibold text-slate-400 mt-auto flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ ceil(str_word_count(strip_tags($relatedPost->content)) / 200) }} min czytania
                                </p>
                            </div>
                        </article>
                    </a>
                @empty
                    <div class="col-span-full py-12 text-center text-slate-400 bg-white rounded-3xl border border-slate-100 shadow-sm">  
                        <p class="font-medium">Brak powiązanych artykułów</p>
                    </div>
                @endforelse
            </div>
        </section>

    </main>
</x-layout><x-layout>
    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Post Header -->
        <article class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
            <!-- Featured Image -->
            <div class="h-96 bg-gradient-to-br from-teal-500 via-emerald-500 to-cyan-500 flex items-center justify-center relative overflow-hidden">
                @if ($post->photo && !in_array($post->photo, ['âś¨', 'đź“ť', 'đźš€', 'đź”Ą', 'đźŽµ']))
                    <img src="{{ route('image.show', ['path' => $post->photo]) }}" alt="{{ $post->title }}" class="absolute inset-0 w-full h-full object-cover">
                @else
                    <span class="text-9xl transform hover:scale-110 transition-transform duration-300 relative z-10">{{ $post->photo ?? 'âś¨' }}</span>
                @endif
            </div>

            <!-- Post Content -->
            <div class="p-8">
                <!-- Meta Info -->
                <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-200">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center text-lg font-semibold">
                            {{ strtoupper(substr($post->author, 0, 2)) }}
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">{{ $post->author }}</p>
                            <p class="text-sm text-gray-500">Opublikowano: {{ $post->created_at->format('d F Y') }}</p>
                        </div>
                    </div>
                    <div class="ml-auto flex gap-2 items-center">
                        @if ($post->is_published)
                            <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">
                                Opublikowany
                            </span>
                        @else
                            <span class="px-3 py-1 bg-gray-100 text-gray-800 text-xs font-semibold rounded-full">
                                Szkic
                            </span>
                        @endif
                        <div class="flex gap-2">
                            <a href="{{ route('posts.edit', $post->id) }}" class="px-3 py-1 bg-sky-100 text-sky-800 text-xs font-bold rounded-full hover:bg-sky-200 transition">
                                âśŤđźŹ» Edytuj
                            </a>
                            <form method="POST" action="{{ route('posts.destroy', $post->id) }}" style="display: inline" onsubmit="return confirm('Czy na pewno chcesz usunÄ…Ä‡ ten post?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 bg-red-100 text-red-800 text-xs font-bold rounded-full hover:bg-red-200 transition">
                                    đź§¨ UsuĹ„
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Title -->
                <h1 class="text-4xl font-bold text-gray-900 mb-4">
                    {{ $post->title }}
                </h1>

                @if ($post->lead)
                    <!-- Lead -->
                    <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                        {{ $post->lead }}
                    </p>
                @endif

                <!-- Content -->
                <div class="prose prose-lg max-w-none">
                    <p class="text-gray-700 mb-4 leading-relaxed whitespace-pre-line">
                        {!! $post->content !!}
                    </p>
                </div>

                <!-- Tags -->
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <p class="text-sm text-gray-600 mb-3">Tagi:</p>
                    <div class="flex flex-wrap gap-2">
                        @forelse ($post->tags as $tag)
                            <a href="{{ route('posts.index', ['search' => $tag->name]) }}"
                                class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-gray-200 cursor-pointer transition">
                                #{{ $tag->name }}
                            </a>
                        @empty
                            <p class="text-sm text-gray-500">Brak tagĂłw</p>
                        @endforelse
                    </div>
                </div>

                <!-- Social Share -->
                <div class="mt-6 flex items-center gap-4">
                    <span class="text-sm text-gray-600">UdostÄ™pnij:</span>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" target="_blank" class="text-sky-600 hover:text-sky-700">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                        </svg>
                    </a>
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ urlencode(request()->fullUrl()) }}" target="_blank" class="text-sky-500 hover:text-sky-600">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                        </svg>
                    </a>
                </div>
            </div>
        </article>

        <!-- Comments Section -->
        <section class="bg-white rounded-lg shadow-md p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">
                Komentarze ({{ $post->comments->count() }})
            </h2>

            <!-- Comment Form -->
            <div class="mb-8 pb-8 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Dodaj komentarz</h3>
                <form method="POST" action="{{ route('comments.store', $post->id) }}" class="space-y-4">
                    @csrf
                    <!-- Name -->
                    <div>
                        <label for="author" class="block text-sm font-medium text-gray-700 mb-2">
                            Twoje imiÄ™ *
                        </label>
                        <input type="text" id="author" name="author" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                            placeholder="Jan Kowalski">
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email *
                        </label>
                        <input type="email" id="email" name="email" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent"
                            placeholder="jan@example.com">
                        <p class="mt-1 text-sm text-gray-500">Email nie bÄ™dzie publikowany</p>
                    </div>

                    <!-- Comment Content -->
                    <div>
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                            Komentarz *
                        </label>
                        <textarea id="content" name="content" required rows="5"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent resize-none"
                            placeholder="Podziel siÄ™ swoimi przemyĹ›leniami..."></textarea>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex items-center gap-4">
                        <button type="submit"
                            class="bg-teal-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-teal-700 transition-colors">
                            Opublikuj komentarz
                        </button>
                        <p class="text-sm text-gray-500">* Pola wymagane</p>
                    </div>
                </form>
            </div>

            <!-- Comments List -->
            <div class="space-y-6">
                @forelse ($comments as $comment)
                    <div class="flex gap-4">
                        <div class="flex-shrink-0">
                            <div
                                class="w-12 h-12 bg-gradient-to-br from-sky-400 to-sky-600 rounded-full flex items-center justify-center text-white font-semibold">
                                {{ strtoupper(substr($comment->author, 0, 2)) }}
                            </div>
                        </div>
                        <div class="flex-1">
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="font-semibold text-gray-900">{{ $comment->author }}</h4>
                                    <span class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-gray-700 leading-relaxed">
                                    {{ $comment->content }}
                                </p>
                                <div class="mt-3 flex items-center gap-4">
                                    <a href="#reply-{{ $comment->id }}" class="text-sm text-teal-600 hover:text-teal-700 font-medium">
                                        Odpowiedz
                                    </a>
                                    <form method="POST" action="{{ route('comments.like', [$post->id, $comment->id]) }}" style="display: inline">
                                        @csrf
                                        <button type="submit" class="text-sm text-gray-500 hover:text-red-500 flex items-center gap-1 transition-colors">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                            </svg>
                                            <span>{{ $comment->likes_count ?? 0 }}</span>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Replies -->
                            @if ($comment->replies->count() > 0)
                                <div class="mt-4 ml-4 pl-4 border-l-2 border-gray-300 space-y-4">
                                    @foreach ($comment->replies as $reply)
                                        <div class="flex gap-4">
                                            <div class="flex-shrink-0">
                                                <div class="w-10 h-10 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center text-white text-sm font-semibold">
                                                    {{ strtoupper(substr($reply->author, 0, 2)) }}
                                                </div>
                                            </div>
                                            <div class="flex-1">
                                                <div class="bg-white rounded-lg p-3 border border-gray-200">
                                                    <div class="flex items-center justify-between mb-2">
                                                        <h5 class="font-semibold text-gray-900 text-sm">{{ $reply->author }}</h5>
                                                        <span class="text-xs text-gray-500">{{ $reply->created_at->diffForHumans() }}</span>
                                                    </div>
                                                    <p class="text-gray-700 leading-relaxed text-sm">
                                                        {{ $reply->content }}
                                                    </p>
                                                    <div class="mt-2 flex items-center gap-2">
                                                        <form method="POST" action="{{ route('comments.like', [$post->id, $reply->id]) }}" style="display: inline">
                                                            @csrf
                                                            <button type="submit" class="text-xs text-gray-500 hover:text-red-500 flex items-center gap-1 transition-colors">
                                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                                                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                                                </svg>
                                                                <span>{{ $reply->likes_count ?? 0 }}</span>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Reply Form -->
                            <details class="mt-4">
                                <summary class="text-sm text-teal-600 hover:text-teal-700 font-medium cursor-pointer flex items-center gap-1">
                                    đź’¬ Dodaj odpowiedĹş
                                </summary>
                                <form method="POST" action="{{ route('comments.reply', [$post->id, $comment->id]) }}" class="mt-4 space-y-3 bg-gray-50 p-4 rounded-lg" id="reply-{{ $comment->id }}">
                                    @csrf
                                    <input type="text" name="author" placeholder="Twoje imiÄ™" required
                                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                                    <input type="email" name="email" placeholder="Email" required
                                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                                    <textarea name="content" placeholder="Twoja odpowiedĹş..." required rows="3"
                                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-teal-500 focus:border-transparent resize-none"></textarea>
                                    <button type="submit" class="bg-teal-600 text-white text-sm px-4 py-2 rounded font-medium hover:bg-teal-700 transition-colors">
                                        Opublikuj odpowiedĹş
                                    </button>
                                </form>
                            </details>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <p class="text-gray-500">Brak komentarzy. BÄ…dĹş pierwszy, ktĂłry skomentuje ten artykuĹ‚!</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-8" id="comments">
                {{ $comments->fragment('comments')->links('pagination::tailwind') }}
            </div>
        </section>

        <!-- Related Posts -->
        <section class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">PowiÄ…zane artykuĹ‚y</h2>
            <div class="grid gap-6 md:grid-cols-3">
                @forelse ($relatedPosts as $relatedPost)
                    <a href="{{ route('posts.show', $relatedPost->slug) }}" class="group">
                        <article
                            class="bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden relative group">
                            <div
                                class="h-40 bg-gradient-to-br from-teal-500 via-emerald-500 to-cyan-500 flex items-center justify-center relative overflow-hidden">
                                @if ($relatedPost->photo && !in_array($relatedPost->photo, ['âś¨', 'đź“ť', 'đźš€', 'đź”Ą', 'đźŽµ']))
                                    <img src="{{ route('image.show', ['path' => $relatedPost->photo]) }}" alt="{{ $relatedPost->title }}" class="absolute inset-0 w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <span class="text-6xl opacity-90 group-hover:scale-110 transition-transform duration-300 relative z-10">{{ $relatedPost->photo ?? 'âś¨' }}</span>
                                @endif
                            </div>
                            <div class="p-4 relative bg-white z-20">
                                <h3 class="font-semibold text-gray-900 group-hover:text-teal-600 line-clamp-2 mb-2">
                                    {{ $relatedPost->title }}
                                </h3>
                                <p class="text-sm text-gray-500">
                                    {{ ceil(str_word_count(strip_tags($relatedPost->content)) / 200) }} min czytania
                                </p>
                            </div>
                        </article>
                    </a>
                @empty
                    <div class="col-span-full text-center py-8 text-gray-500">
                        <p>Brak powiÄ…zanych artykuĹ‚Ăłw</p>
                    </div>
                @endforelse
            </div>
        </section>

    </main>

</x-layout>

