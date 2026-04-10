<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <h2>Dashboard</h2>
    <div id="userData"></div>
    <button onclick="logout()">Logout</button>
    <p id="msg"></p>

    <script>
        async function loadData(){
            let token = localStorage.getItem('token');

            if (!token) {
                window.location.href = "/";
                return;
            }

            let response = await fetch("/api/auth/user", {
                headers: {
                    "Authorization": "Bearer " + token
                }
            });
            let data = await response.json();
                console.log(data, 23);
            if (data.id) {
                document.getElementById("userData").innerHTML = `
                    <h3>Welcome ${data.name}</h3>
                    <p>Username: ${data.username}</p>
                    <p>Phone: ${data.phone}</p>
                `;
            } else {
                window.location.href = "/";
            }

            //console.log(123);

        }

        async function logout(){
            let token = localStorage.getItem('token');

            await fetch('/api/auth/logout',{
                method: "POST",
                headers:{
                    "Authorizatio" : "Bearer" + token
                },
            });

            localStorage.removeItem("token");
            window.location.href="/";

        }

        loadData();
    </script>
</body>
</html>