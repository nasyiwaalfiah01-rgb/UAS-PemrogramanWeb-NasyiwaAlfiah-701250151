<x-app-layout>
    <x-slot name="header">
        <h2>Edit Buku</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div style="background:white;padding:20px;border-radius:12px;">
                <form action="{{ route('books.update', $book->id) }}" method="POST">
                    @csrf @method('PUT')
                    <p>Judul:<br><input type="text" name="judul" value="{{ $book->judul }}" required style="border:1px solid #ccc;padding:8px;width:100%;"></p>
                    <p>Penulis:<br><input type="text" name="penulis" value="{{ $book->penulis }}" required style="border:1px solid #ccc;padding:8px;width:100%;"></p>
                    <p>Penerbit:<br><input type="text" name="penerbit" value="{{ $book->penerbit }}" style="border:1px solid #ccc;padding:8px;width:100%;"></p>
                    <p>Tahun Terbit:<br><input type="number" name="tahun_terbit" value="{{ $book->tahun_terbit }}" style="border:1px solid #ccc;padding:8px;width:100%;"></p>
                    <p>Stok:<br><input type="number" name="stok" value="{{ $book->stok }}" style="border:1px solid #ccc;padding:8px;width:100%;"></p>
                    <br>
                    <button type="submit" style="background:#16a34a;color:white;padding:8px 16px;border-radius:8px;">Update</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>