<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    th {
        background-color: lightskyblue;
    }
</style>
<body>
    <h1>Halaman Data Post</h1>
    <table border="1" cellspacing="0">
        <tr>
            <th>Id</th>
            <th>Title</th>
            <th>Content</th>
        </tr>
        @foreach ($post as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->title }}</td>
            <td>{{ $p->content }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>