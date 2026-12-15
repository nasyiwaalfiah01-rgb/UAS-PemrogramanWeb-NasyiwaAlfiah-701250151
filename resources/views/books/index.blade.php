<x-app-layout>
    <x-slot name="header">
        <h2>Daftar Buku</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('books.create') }}" style="background:#2563eb;color:white;padding:8px 16px;border-radius:8px;">+ Tambah Buku</a>
            <br><br>
            <div style="background:white;padding:20px;border-radius:12px;">
                @foreach($books as $book)
                    <p>
                        <b>{{ $book->judul }}</b> - {{ $book->penulis }} (Stok: {{ $book->stok }})
                        <a href="{{ route('books.edit', $book->id) }}">Edit</a>
                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </p>
                    <hr>
                @endforeach
                @if($books->isEmpty())
                    <p>Belum ada buku. Klik Tambah Buku di atas.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>