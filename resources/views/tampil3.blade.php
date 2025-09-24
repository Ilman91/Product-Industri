<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Ini halaman 3</h1>
    <!-- satu-satu -->
    {{ $makanan[0] }} <br>
    <hr>
    <!-- foreach -->
    @foreach ($makanan as $m)
        {{ $m }} <br>
    @endforeach
</body>
</html>