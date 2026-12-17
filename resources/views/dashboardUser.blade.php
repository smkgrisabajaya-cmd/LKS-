<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <title>Document</title>
</head>

<body>

    <a href="">Pinjaman</a>

    <H2>Buku Tersedia</H2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Title</th>
                <th>Author</th>
                <th>Stock</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($dataBook as $book)
                <tr>
                    <td>{{ $book->id }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->stock }}</td>

                    <form action="loanBook" method="post">
                        @csrf
                        <input type="hidden" name="book_id" value={{ $book->id }}>
                        <td><button class="btn btn-primary">Pinjam</button></td>
                    </form>
                </tr>
            @endforeach
        </tbody>
    </table>

        <a href="/historyUser"><button class="btn btn-primary">History Loan</button></a>

</body>

</html>