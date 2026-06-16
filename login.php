<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Lady-Home Salon</title>

<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

:root{
    --beige:#E8DCCF;
    --black:#000;
    --dark:#111;
}

body{
    background:
    linear-gradient(rgba(0,0,0,.7), rgba(0,0,0,.7)),
    url("https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=1500&q=80");

    background-size:cover;
    background-position:center;

    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* LOGIN BOX */
.login-box{
    width:380px;
    background:rgba(17,17,17,0.85);
    border:1px solid rgba(232,220,207,.3);
    padding:40px;
    border-radius:20px;
    backdrop-filter:blur(10px);
    box-shadow:0 20px 40px rgba(0,0,0,.5);
}

/* TITLE */
.login-box h2{
    font-family:'Cormorant Garamond', serif;
    text-align:center;
    color:var(--beige);
    font-size:40px;
    margin-bottom:25px;
}

/* INPUTS */
.input-box{
    margin-bottom:15px;
}

.input-box input{
    width:100%;
    padding:14px;
    border-radius:10px;
    border:none;
    outline:none;
    background:#1c1c1c;
    color:white;
}

/* BUTTON */
button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:10px;
    background:var(--beige);
    color:black;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    transform:translateY(-3px);
}

/* TEXT */
.extra{
    text-align:center;
    margin-top:15px;
    color:#ccc;
    font-size:14px;
}

.extra a{
    color:var(--beige);
    text-decoration:none;
}

/* RESPONSIVE */
@media(max-width:500px){
    .login-box{
        width:90%;
        padding:30px;
    }

    .login-box h2{
        font-size:32px;
    }
}

</style>
</head>

<body>

<div class="login-box">

    <h2>Lady-Home Salon</h2>

    <form action="check.php" method="post">

        <div class="input-box">
            <input type="text" placeholder="name" name="name" required>
        </div>

        <div class="input-box">
            <input type="password" placeholder="Password" name="password" required>
        </div>

        <button type="submit">Login</button>

    </form>

    <div class="extra">
        The LogIn page is just for admin.
    </div>

</div>

</body>
</html>