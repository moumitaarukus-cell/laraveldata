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
    <div class="container" class="mt-3">
    <form id="loginForm">
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">UserName/Phone</label>
            <input type="email" class="form-control" name="login" id="exampleInputEmail1" aria-describedby="emailHelp">
            <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Password</label>
            <input type="password" class="form-control" name="password" id="exampleInputPassword1">
        </div>
        
        <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>


<p id="msg"></p>

<script>
async function checkLogin() {
    let token = localStorage.getItem("token");

    if (!token) return; // no token → stay on login

    try {
        let response = await fetch("/api/auth/user", {
            headers: {
                "Authorization": "Bearer " + token
            }
        });

        if (response.ok) {
            // ✅ valid user → redirect
            window.location.href = "/dashboard";
        } else {
            // ❌ invalid token → remove it
            localStorage.removeItem("token");
        }

    } catch (error) {
        console.log(error);
    }
}

checkLogin();

    $('#loginForm').submit(function(e){
        e.preventDefault();
        console.log(e);
        $.ajax({
            url: 'api/auth/login',
            type: "POST",
            data:{
                login: $("input[name=login]").val(),
                password:$("input[name=password]").val()
            },
            success:function(res){
                localStorage.setItem("token", res.token);
                $("#msg").text("Login Successfully");
                window.location.href="/dashboard";
            },
            error:function(){
                $("#msg").text('Invalid Token');
            }
        })
    })
</script>
</body>
</html>