<h2>Tambah Produk</h2>

@if ($errors->any())
    <ul style="color:red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif


<form method="POST" action="/produk">
    @csrf

    <input type="text" name="nama_produk" placeholder="Nama Produk"><br><br>

    <input type="number" name="harga" placeholder="Harga"><br><br>

    <select name="kategori_id">
        @foreach($kategori as $k)
            <option value="{{ $k->id_kategori }}">{{ $k->nama_kategori }}</option>
        @endforeach
    </select><br><br>

    <select name="status_id">
        @foreach($status as $s)
            <option value="{{ $s->id_status }}">{{ $s->nama_status }}</option>
        @endforeach
    </select><br><br>

    <button type="submit">Simpan</button>
</form>
