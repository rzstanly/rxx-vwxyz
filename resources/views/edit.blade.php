<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Edit Buku</h1>

        <form action="{{ route('books.update', $book->id) }}" method="POST">
            @csrf
            @method('PUT')

            <input type="text" name="kode_buku" value="{{ $book->kode_buku }}" class="border p-2 w-full mb-2">
            <input type="text" name="judul" value="{{ $book->judul }}" class="border p-2 w-full mb-2">
            <input type="text" name="penulis" value="{{ $book->penulis }}" class="border p-2 w-full mb-2">
            <input type="text" name="penerbit" value="{{ $book->penerbit }}" class="border p-2 w-full mb-2">
            <input type="number" name="tahun_terbit" value="{{ $book->tahun_terbit }}" class="border p-2 w-full mb-2">
            <input type="number" name="stok" value="{{ $book->stok }}" class="border p-2 w-full mb-2">

            <button class="bg-yellow-500 text-white px-4 py-2 rounded">Update</button>
        </form>
    </div>
</x-app-layout>