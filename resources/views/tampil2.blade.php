<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Ini Halaman Data</h1>
    <!-- satu-satu -->
    {{ $hobi[0] }} <br>
    <hr>
    <!-- foreach -->
    @foreach ($hobi as $h)
        {{ $h }} <br>
    @endforeach
</body>
</html>