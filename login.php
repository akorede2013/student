<?php

session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Login - Student Portal</title>


    <style>

        * {
            box-sizing: border-box;
        }


        body {

            margin: 0;

            font-family: Arial, sans-serif;

            background: #f4f6f9;

            min-height: 100vh;

            display: flex;

            justify-content: center;

            align-items: center;

        }


        .login-container {

            width: 100%;

            max-width: 420px;

            padding: 20px;

        }


        .login-card {

            background: #ffffff;

            padding: 40px;

            border-radius: 12px;

            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.10);

        }


        .login-card h1 {

            margin: 0 0 8px;

            text-align: center;

            color: #062d6e;

            font-size: 28px;

        }


        .login-card p {

            margin: 0 0 30px;

            text-align: center;

            color: #777;

            font-size: 15px;

        }


        .form-group {

            margin-bottom: 20px;

        }


        .form-group label {

            display: block;

            margin-bottom: 8px;

            font-weight: bold;

            color: #333;

        }


        .form-group input {

            width: 100%;

            padding: 13px;

            border: 1px solid #d5d9df;

            border-radius: 6px;

            font-size: 15px;

            outline: none;

        }


        .form-group input:focus {

            border-color: #1683d8;

            box-shadow: 0 0 0 3px rgba(22, 131, 216, 0.10);

        }


        .login-button {

            width: 100%;

            padding: 13px;

            border: none;

            border-radius: 6px;

            background: #062d6e;

            color: #ffffff;

            font-size: 16px;

            font-weight: bold;

            cursor: pointer;

        }


        .login-button:hover {

            background: #1683d8;

        }

    </style>

</head>


<body>


<div class="login-container">


    <div class="login-card">


        <h1>
            Student Portal
        </h1>


        <p>
            Login to your account
        </p>


        <form
            method="POST"
            action="login-process.php"
        >


            <div class="form-group">

                <label>
                    Username
                </label>

                <input
                    type="text"
                    name="username"
                    required
                    autocomplete="username"
                >

            </div>


            <div class="form-group">

                <label>
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                >

            </div>


            <button
                type="submit"
                class="login-button"
            >
                Login
            </button>


        </form>


    </div>


</div>


</body>

</html>