<!DOCTYPE html>
<html>
<head>
    <title>Sistem CRUD Menu</title>
</head>
<body>
    <h1>Manajemen Menu Kafe</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <h3>Tambah Menu Baru</h3>
    <form action="{{ route('menu.store') }}" method="POST">
        @csrf
        <input type="text" name="nama_menu" placeholder="Nama Menu" required>
        <input type="number" name="harga" placeholder="Harga" required>
        <button type="submit">Simpan Menu</button>
    </form>

    <hr>

    <h3>Daftar Menu</h3>
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Nama Menu</th>
                <th>Harga</th>
                <th>Aksi</th> </tr>
        </thead>
        <tbody>
            @foreach ($menu as $item)
            <tr>
                <td>{{ $item->nama_menu }}</td>
                <td>{{ $item->harga }}</td>
                
                <td>
                    <a href="{{ route('menu.edit', $item->id) }}" style="padding:5px; border:1px solid #ccc; background:#f0f0f0; text-decoration:none;">Edit</a>
                    
                    <form action="{{ route('menu.destroy', $item->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>