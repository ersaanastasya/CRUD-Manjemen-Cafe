<!DOCTYPE html>
<html>
<head>
    <title>Edit Menu</title>
</head>
<body>
    <h1>Edit Menu</h1>

    <form action="{{ route('menu.update', $menu->id) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="text" name="nama_menu" value="{{ $menu->nama_menu }}" required>
        <input type="number" name="harga" value="{{ $menu->harga }}" required>
        <button type="submit">Update Menu</button>
    </form>
</body>
</html>