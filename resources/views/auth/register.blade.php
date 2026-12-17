<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <title>Document</title>
</head>

<body>
    <section class="bg-primary min-vh-100">
        <div class="d-flex justify-content-center align-items-center min-vh-100">
            <div class="card col-6 " style="border-radius:30px;">
                <div class="card-body">
                    <h1 class="text-center">Register Page</h1>

                    <form id="formRegister">

                        <div class="form-floating mt-4">
                            <input type="text" name="name" placeholder="Input Name" class="form-control" id="name">
                            <label for="name">Input Name</label>

                            <div class="form-floating mt-3">
                                <input type="email" name="email" placeholder="Input Email" class="form-control"
                                    id="email">
                                <label for="email">Input Email</label>

                                <div class="form-floating mt-3">
                                    <input type="password" name="password" placeholder="Input Password"
                                        class="form-control" id="password">
                                    <label for="password">Input Password</label>
                                </div>

                                <button class="btn btn-primary mt-4 w-100">Register</button>
                    </form>

                </div>
                <p id="result"></p>
            </div>
        </div>
    </section>

    <script>
        const send = document.getElementById('formRegister');

        send.addEventListener('submit', async function (event) {
            event.preventDefault();

            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            const Term = await fetch('/api/register', {

                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },

                body: JSON.stringify({
                    'name': name,
                    'email': email,
                    'password': password,
                })
            });

            const dataJson = await Term.json();

            document.getElementById('result').textContent = dataJson.message;

            if (Term.ok) {
                window.location.href = dataJson.redirect;
            }
        });
    </script>
</body>

</html>