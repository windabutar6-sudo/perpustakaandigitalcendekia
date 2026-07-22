<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan Digital Cendekia</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="max-w-6xl mx-auto py-10 px-4">
        <h1 class="text-3xl font-bold mb-8 text-gray-800">Perpustakaan Digital Cendekia</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse ($books as $book)
                <div class="bg-white rounded-lg shadow overflow-hidden flex flex-col">
                    @if ($book->cover)
                        <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}"
                             class="w-full h-56 object-cover">
                    @else
                        <div class="w-full h-56 bg-gray-200 flex items-center justify-center text-gray-400">
                            Tidak ada gambar
                        </div>
                    @endif

                    <div class="p-4 flex flex-col flex-grow">
                        <h2 class="font-semibold text-lg text-gray-800">{{ $book->title }}</h2>
                        <p class="text-sm text-gray-500 mb-1">{{ $book->author }}</p>
                        <span class="inline-block bg-orange-100 text-orange-700 text-xs px-2 py-1 rounded w-fit mb-2">
                            {{ $book->category }}
                        </span>
                        <p class="text-sm text-gray-600 mb-3">Tahun: {{ $book->publication_year }}</p>

                        <div class="mt-auto flex items-center justify-between">
                            <span class="text-sm text-gray-700">Stok: {{ $book->stock }}</span>
                            @if ($book->stock > 0)
                                <span class="text-xs font-semibold bg-green-100 text-green-700 px-2 py-1 rounded">
                                    Tersedia
                                </span>
                            @else
                                <span class="text-xs font-semibold bg-red-100 text-red-700 px-2 py-1 rounded">
                                    Habis
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 col-span-full">Belum ada data buku.</p>
            @endforelse
        </div>
    </div>

</body>
</html>
