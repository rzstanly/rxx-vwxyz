<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Data Buku</h1>

        <a href="{{ route('books.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">Tambah Buku</a>

        <table class="w-full mt-4 border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2">Kode</th>
                    <th class="border p-2">Judul</th>
                    <th class="border p-2">Penulis</th>
                    <th class="border p-2">Penerbit</th>
                    <th class="border p-2">Tahun</th>
                    <th class="border p-2">Stok</th>
                    <th class="border p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($books as $book)
                <tr>
                    <td class="border p-2">{{ $book->kode_buku }}</td>
                    <td class="border p-2">{{ $book->judul }}</td>
                    <td class="border p-2">{{ $book->penulis }}</td>
                    <td class="border p-2">{{ $book->penerbit }}</td>
                    <td class="border p-2">{{ $book->tahun_terbit }}</td>
                    <td class="border p-2">{{ $book->stok }}</td>
                    <td class="border p-2">
                        <a href="{{ route('books.edit', $book->id) }}" class="text-blue-500">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>