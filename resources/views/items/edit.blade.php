<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-violet-600 leading-tight outfit-font tracking-tight">
                Edit Item
            </h2>
            <a href="{{ route('items.index') }}" class="btn-secondary">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="glass-panel rounded-3xl p-6 sm:p-8 relative z-10 backdrop-blur-xl bg-white/70">

                @if($errors->any())
                    <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4">
                        <div class="flex">
                            <svg class="w-5 h-5 text-red-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <ul class="text-sm text-red-800 space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form action="{{ route('items.update', $item) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-5">
                        <div>
                            <label for="name" class="form-label">Nama Item</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $item->name) }}" class="form-input-styled" required>
                        </div>

                        <div>
                            <label for="category_id" class="form-label">Category</label>
                            <select id="category_id" name="category_id" class="form-select-styled" required>
                                <option value="">Pilih Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="price" class="form-label">Harga (Rp)</label>
                                <input type="number" id="price" name="price" value="{{ old('price', $item->price) }}" class="form-input-styled" required>
                            </div>
                            <div>
                                <label for="stock" class="form-label">Stock</label>
                                <input type="number" id="stock" name="stock" value="{{ old('stock', $item->stock) }}" class="form-input-styled" required>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 mt-8">
                        <a href="{{ route('items.index') }}" class="btn-secondary">Batal</a>
                        <button type="submit" class="btn-primary">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Update
                        </button>
                    </div>
                </form>

            </div>

        </div>
    </div>

</x-app-layout>