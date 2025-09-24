<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Ini halaman 1</h1>
    <!-- satu-satu -->
    {{ $siswa[0] }} <br>
    <hr>
    <!-- foreach -->
    @foreach ($siswa as $s)
        {{ $s }} <br>
    @endforeach
</body>
</html>