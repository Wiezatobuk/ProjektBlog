<x-layout>
    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Najnowsze Posty</h2>   
                <p class="mt-2 text-gray-600">Odkryj najnowsze artykuły ze świata programowania</p>
            </div>
            <a href="{{ route('posts.create') }}" class="px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white font-semibold rounded-xl shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">
                + Dodaj Post
            </a>
        </div>

        <!-- Filters/Search Bar -->
        <form method="GET" action="{{ route('posts.index') }}" class="mb-8 p-4 bg-white rounded-2xl shadow-sm border border-gray-100 flex flex-col sm:flex-row gap-4 items-center">
            <div class="flex-1 w-full relative">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Szukaj po tytule, treści..."
                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-teal-500 focus:bg-white transition-colors"
                >
                <div class="absolute left-3 py-3 top-0 flex items-center text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>

            <div class="w-full sm:w-64">
                <select
                name="category"
                class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-teal-500 focus:bg-white transition-colors cursor-pointer"
                >
                <option value="">Wszystkie kategorie</option>
                <option value="Laravel" {{ request('category') === 'Laravel' ? 'selected' : '' }}>Laravel</option>
                <option value="React" {{ request('category') === 'React' ? 'selected' : '' }}>React</option>
                <option value="AI & Copilot" {{ request('category') === 'AI & Copilot' ? 'selected' : '' }}>AI & Copilot</option>
                </select>
            </div>

            <button
            type="submit"
            class="px-8 py-3 bg-slate-800 text-white font-semibold text-sm rounded-xl hover:bg-slate-700 transition-colors w-full sm:w-auto"
            >
            Szukaj
            </button>
        </form>

        <!-- Posts Grid -->
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($posts as $post)
                <article class="group bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 flex flex-col hover:-translate-y-1">
                    <a href="{{ route('posts.show', $post->slug) }}" class="block focus:outline-none focus:ring-2 focus:ring-teal-500">
                        <div class="h-56 bg-gradient-to-br from-teal-500 via-emerald-500 to-cyan-500 flex items-center justify-center relative overflow-hidden">    
                            @if ($post->photo && !in_array($post->photo, ['✨', '📝', '🚀', '🔥', '🎵']))
                                <img src="{{ route('image.show', ['path' => $post->photo]) }}" alt="{{ $post->title }}" class="absolute inset-0 w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">      
                            @else
                                <div class="absolute inset-0 bg-black/10 group-hover:bg-transparent transition-colors duration-300"></div>
                                <span class="text-7xl transform group-hover:scale-110 transition-transform duration-300 relative z-10 drop-shadow-md">{{ $post->photo ?? '✨' }}</span>
                            @endif
                            
                            @if($post->category)
                                <span class="absolute top-4 left-4 px-3 py-1 bg-white/95 backdrop-blur-sm text-teal-800 text-xs font-black tracking-wide rounded-lg z-20 shadow-sm">
                                    {{ mb_strtoupper($post->category) }}
                                </span>
                            @endif
                        </div>
                    </a>
                    
                    <div class="p-6 flex flex-col flex-1">
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <div class="flex gap-2">
                                @if ($post->is_published)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 border border-emerald-100 text-emerald-700 text-xs font-bold tracking-wide rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Opublikowany
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-50 border border-amber-100 text-amber-700 text-xs font-bold tracking-wide rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Szkic
                                    </span>
                                @endif
                            </div>
                            <span class="text-xs text-gray-400 font-semibold whitespace-nowrap">{{ $post->created_at->format('d/m/Y') }}</span>
                        </div>
                        
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-teal-600 transition-colors line-clamp-2">
                            <a href="{{ route('posts.show', $post->slug) }}" class="focus:outline-none rounded">
                                {{ $post->title }}
                            </a>
                        </h3>
                        
                        <p class="text-gray-500 text-sm mb-6 line-clamp-3 leading-relaxed flex-1">
                            {{ $post->lead ?? Str::limit(strip_tags($post->content), 120) }}
                        </p>
                        
                        <div class="flex items-center justify-between pt-5 border-t border-gray-50 mt-auto">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-teal-50 border border-teal-100 rounded-full flex items-center justify-center text-xs font-bold text-teal-700">
                                    {{ mb_strtoupper(mb_substr($post->author, 0, 2)) }}
                                </div>
                                <span class="text-sm text-gray-700 font-bold">{{ $post->author }}</span>
                            </div>
                            
                            <div class="flex gap-2 relative z-20">
                                <a href="{{ route('posts.edit', $post->id) }}" class="p-2 text-gray-400 hover:text-teal-600 hover:bg-teal-50 rounded-lg transition-colors cursor-pointer" title="Edytuj">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                </a>
                                <form method="POST" action="{{ route('posts.destroy', $post->id) }}" class="inline" onsubmit="return confirm('Czy na pewno chcesz trwale usunąć ten post?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors cursor-pointer" title="Usuń">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full py-20 text-center bg-white rounded-3xl shadow-sm border border-gray-100 flex flex-col items-center">
                    <span class="text-6xl block mb-4">📭</span>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Brak wpisów</h3>
                    <p class="text-gray-500 mb-6">Pusto tu. Nikt jeszcze nic nie napisał w tej kategorii.</p>
                    <a href="{{ route('posts.create') }}" class="px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-xl transition-all">Napisz teraz</a>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-12 flex justify-center">
            @if ($posts->hasPages())
                {{ $posts->links('pagination::tailwind') }}
            @endif
        </div>
    </main>
</x-layout>
