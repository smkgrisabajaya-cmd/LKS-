<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <title>Document</title>
</head>
<body>
    <h1>History Loan</h1>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>User</th>
                <th>Book</th>
                <th>Status</th>
                <th>Borrow_date</th>
                <th>Return_date</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($loanUser as $Userloan)
            <tr>
                <td>{{ $Userloan->user->name }}</td>
                <td>{{ $Userloan->book->title }}</td>
                <td>{{ $Userloan->Status}}</td>
                <td>{{ $Userloan->Borrow_Date }}</td>
                <td>{{ $Userloan->Return_Date }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>