<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <title>Document</title>
</head>

<body>
    <section class="bg-success min-vh-100">
        <div class="d-flex justify-content-center align-items-center min-vh-100">
            <div class="card col-6 " style="border-radius:30px;">
                <div class="card-body">
                    <div id="result"></div>
                    <h1 class="text-center">Login Page</h1>

                    <form id="formLogin">

                        <div class="form-floating mt-3">
                            <input type="email" name="email" id="email" placeholder="Input Email" class="form-control">
                            <label for="email">Input Email</label>
                            </div>

                            <div class="form-floating mt-3">
                                <input type="password" name="password" id="password" placeholder="Input Password"
                                    class="form-control">
                                <label for="password">Input Password</label>
                            </div>

                            <button class="btn btn-primary mt-4 w-100">Login</button>
                    </form>

                </div>
            </div>
        </div>
    </section>

    <script>
        const form = document.getElementById('formLogin');

        form.addEventListener('submit', async function (event) {
            event.preventDefault();

            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            const Response = await fetch('/api/login', {

                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },

                body: JSON.stringify({
                    email: email,
                    password: password
                })
            });

            const dataJson = await Response.json();

            if (Response.ok) {
                localStorage.setItem('token', dataJson.token);

                window.location.href = dataJson.redirect;
            } else {
                document.getElementById('result').textContent = dataJson.message;
            }

        });
    </script>
</body>

</html>