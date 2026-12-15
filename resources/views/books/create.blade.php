<x-app-layout>
    <x-slot name="header">
        <h2>Tambah Buku</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div style="background:white;padding:20px;border-radius:12px;">
                <form action="{{ route('books.store') }}" method="POST">
                    @csrf
                    <p>Judul:<br><input type="text" name="judul" required style="border:1px solid #ccc;padding:8px;width:100%;"></p>
                    <p>Penulis:<br><input type="text" name="penulis" required style="border:1px solid #ccc;padding:8px;width:100%;"></p>
                    <p>Penerbit:<br><input type="text" name="penerbit" style="border:1px solid #ccc;padding:8px;width:100%;"></p>
                    <p>Tahun Terbit:<br><input type="number" name="tahun_terbit" style="border:1px solid #ccc;padding:8px;width:100%;"></p>
                    <p>Stok:<br><input type="number" name="stok" value="1" style="border:1px solid #ccc;padding:8px;width:100%;"></p>
                    <br>
                    <button type="submit" style="background:#2563eb;color:white;padding:8px 16px;border-radius:8px;">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>