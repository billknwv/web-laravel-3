<!DOCTYPE html>
<html>

<head>
    <title>Hai</title>
</head>

<body>
    <h1>Daftar Prodi</h1>
    <ul>
        @foreach($namaprodi as $p)
        <li>{{ $p }}</li>
        @endforeach
    </ul>

</body>

</html>