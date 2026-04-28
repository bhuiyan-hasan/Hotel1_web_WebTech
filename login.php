<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - Hotel Management</title>
    <style>
        body { font-family: 'Segoe UI'; background: #2c3e50; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); width: 300px; }
        h2 { text-align: center; color: #333; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #2980b9; }
    </style>

    <script>
        function validateLogin() {
            var user = document.getElementById("username").value;
            var pass = document.getElementById("password").value;
            if (user == "" || pass == "") {
                alert("Error: Username and Password are required!");
                return false; // Stops form from submitting
            }
            return true; 
        }
    </script>
</head>
<body>


<div class="login-card">
    <h2>Admin Login</h2>
    <form action="auth_controller.php" method="POST" onsubmit="return validateLogin()">
        <input type="text" name="username" id="username" placeholder="Username (e.g. Hasan)">
        <input type="password" name="password" id="password" placeholder="ID (e.g. 22-XXXXX-X)">
        <button type="submit" name="login">Sign In</button>
    </form>
</div>



</body>
</html>