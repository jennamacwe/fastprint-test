<h2>Edit Produk</h2>

@if ($errors->any())
    <ul style="color:red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif


<form method="POST" action="/produk/{{ $produk->id_produk }}">
    @csrf

    <input type="text" name="nama_produk" value="{{ $produk->nama_produk }}"><br><br>

    <input type="number" name="harga" value="{{ $produk->harga }}"><br><br>

    <select name="kategori_id">
        @foreach($kategori as $k)
            <option value="{{ $k->id_kategori }}"
                {{ $produk->kategori_id == $k->id_kategori ? 'selected' : '' }}>
                {{ $k->nama_kategori }}
            </option>
        @endforeach
    </select><br><br>

    <select name="status_id">
        @foreach($status as $s)
            <option value="{{ $s->id_status }}"
                {{ $produk->status_id == $s->id_status ? 'selected' : '' }}>
                {{ $s->nama_status }}
            </option>
        @endforeach
    </select><br><br>

    <button type="submit">Update</button>
</form>
