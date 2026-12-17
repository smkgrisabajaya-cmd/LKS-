<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <title>Document</title>
</head>

<body>

    <section style="margin-top:60px; width:100%;">
        <h1>Dashboard Admin</h1>

        <p id="result"></p>

        <div class="ms-5" style="width:100%; max-width: 850px;">
            <div class="d-flex align-items-center mt-4" style="justify-content:space-between;">
                <h1>Book List</h1>

                <a href="/form-create"><button class="btn btn-success" id="b-create">Create</button></a>
            </div>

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
                    @foreach ($dataUser as $data)
                        <tr>
                            <td>{{ $data->id }}</td>
                            <td>{{ $data->title}}</td>
                            <td>{{ $data->author}}</td>
                            <td>{{ $data->stock }}</td>

                            <td>
                                <div class="d-flex gap-2">

                                    <a href="/form-update/{{$data->id}}"><button class="btn btn-primary">Update</button></a>

                                    <form action="/delete/{{$data->id}}" method="post">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <a href="/history"><button class="btn btn-primary">History Loan</button></a>
        </div>
    </section>

    <script>
        function getToken(){
            return localStorage.getItem('token');
        }

        function getHeaders(){
            return{
                'Content-Type':'application/json',
                'Accept':'application/json',
                'Authorization':'Bearer ${getToken()}',
            };
        }

        async function index(){
            const Response=await fetch('/api/dashboardAdmin',{
                method:'GET',
                headers:getHeaders(),
                body

            })
        }


    </script>
</body>

</html>