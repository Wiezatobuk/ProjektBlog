<x-layout>
    <x-slot:title>Dodaj nowy post</x-slot:title>

    <div class="max-w-4xl mx-auto py-10">
        <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data" class="flex flex-col space-y-8 bg-white p-8 md:p-12 rounded-[2rem] shadow-sm border border-slate-100">
            <div class="border-b border-slate-100 pb-6 mb-2">
                <h1 class="text-4xl font-black text-slate-800 tracking-tight">Dodaj nowy post</h1>
                <p class="mt-2 text-slate-500 font-medium">Stwórz nowy, angażujący artykuł na bloga.</p>
            </div>

            @csrf

            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 p-5 rounded-2xl">
                    <ul class="list-disc list-inside space-y-1 font-medium">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="space-y-6">
                <div>
                    <label class="block text-xs font-bold text-slate-400 mb-2 uppercase tracking-wider">Tytuł *</label>
                    <input type="text" name="title" value="{{ old('title') }}"
                           class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all outline-none font-semibold text-slate-700 placeholder-slate-400 shadow-sm"
                           placeholder="Wpisz chwytliwy tytuł..." required />
                    @error('title')
                        <p class="text-rose-500 text-xs mt-2 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-400 mb-2 uppercase tracking-wider">Przyjazny adres (Slug) *</label>
                    <input type="text" name="slug" value="{{ old('slug') }}"
                           class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all outline-none font-semibold text-slate-700 placeholder-slate-400 shadow-sm"
                           placeholder="np. moj-nowy-wpis" required />
                    @error('slug')
                        <p class="text-rose-500 text-xs mt-2 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-400 mb-2 uppercase tracking-wider">Autor *</label>
                    <input type="text" name="author" value="{{ old('author') }}"
                           class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all outline-none font-semibold text-slate-700 placeholder-slate-400 shadow-sm"
                           placeholder="Twoje imię i nazwisko" required />
                    @error('author')
                        <p class="text-rose-500 text-xs mt-2 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-400 mb-2 uppercase tracking-wider">Zdjęcie okładkowe (opcjonalne)</label>
                    <input type="file" name="photo" accept="image/jpeg,image/png,image/webp"
                           class="w-full file:mr-5 file:py-2.5 file:px-5 file:rounded-xl file:border border-slate-100 file:border-0 file:text-sm file:font-black file:bg-teal-50 file:text-teal-600 hover:file:bg-teal-100 px-5 py-3.5 bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-teal-500 transition-all outline-none text-slate-500 font-medium shadow-sm cursor-pointer" />
                    @error('photo')
                        <p class="text-rose-500 text-xs mt-2 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-400 mb-2 uppercase tracking-wider">Zajawka</label>
                    <textarea name="lead" rows="2"
                              class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all outline-none font-medium text-slate-700 placeholder-slate-400 resize-none shadow-sm"
                              placeholder="Krótki wstęp zachęcający do przeczytania...">{{ old('lead') }}</textarea>
                    @error('lead')
                        <p class="text-rose-500 text-xs mt-2 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-400 mb-2 uppercase tracking-wider">Treść *</label>
                    <textarea name="content" rows="8"
                              class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all outline-none font-medium text-slate-700 placeholder-slate-400 resize-none shadow-sm"
                              placeholder="Główna treść posta..." required>{{ old('content') }}</textarea>
                    @error('content')
                        <p class="text-rose-500 text-xs mt-2 font-bold">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-6 flex justify-end">
                <button type="submit" class="bg-teal-500 hover:bg-teal-600 text-white font-bold py-4 px-10 transform hover:-translate-y-1 transition-all duration-300 rounded-xl shadow-lg shadow-teal-500/30">
                    Opublikuj post
                </button>
            </div>
        </form>
    </div>
</x-layout>