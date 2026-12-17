<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <title>Document</title>
</head>

<body>
    <h1 class="text-center">Form</h1>

    <div class="container" style="margin-top:60px">
        <h2>Add Your Book</h2>

        <form action="/update/{{ $data->id }}" method="post">
            @csrf
            @method('PUT')

            <div class="mt-3">
               <label class="mb-1">Input Title</label>
                <input type="text" name="title" class="form-control" value="{{ $data->title }}">
            </div>
            <div class="mt-3">
               <label class="mb-1">Input Author</label>
                <input type="text" name="author" class="form-control" value="{{ $data->author }}">
            </div>
            <div class="mt-3">
               <label class="mb-1 ">Input Stock</label>
                <input type="number" min="0" name="stock" class="form-control" style="width:20%;" value="{{$data->stock}}">
            </div>

            <button class="btn btn-primary w-100 mt-4">Update Book</button>

            </form>
    </div>
</body>

</html>