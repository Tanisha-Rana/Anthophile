

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Anthophile</title>

    <style>
        body {
            font-family: "Poppins", sans-serif;
            background-color: #e8f5e9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-container {
            background: #ffffff;
            width: 380px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            text-align: center;
        }

        .login-container h2 {
            margin-bottom: 25px;
            color: #2e7d32;
            font-weight: 600;
        }

        .form-group {
            text-align: left;
            margin-bottom: 18px;
        }

        label {
            font-size: 14px;
            color: #2e7d32;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            border: 1px solid #c8e6c9;
            border-radius: 8px;
            outline: none;
            transition: 0.3s;
            font-size: 14px;
        }

        input:focus {
            border-color: #66bb6a;
            box-shadow: 0 0 5px rgba(102,187,106,0.5);
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background-color: #2e7d32;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s;
        }

        .login-btn:hover {
            background-color: #1b5e20;
        }
    </style>
</head>

<body>

    <div class="login-container">
        <h2>Admin Login</h2>
        

        <form action="" method="POST">


            <div class="form-group">
                <label for="email">Admin Email</label>
                <input type="email" name="email" id="email" required placeholder="Enter admin email" value="<?php if(isset($_COOKIE['email'])){ echo $_COOKIE['email'];}?>">
            </div>

            <div class="form-group">
                <label for="password">Admin Password</label>
                <input type="password" name="password" id="password" required placeholder="Enter password" value="<?php if(isset($_COOKIE['password'])){ echo $_COOKIE['password'];}?>">
            </div>
             <div class="form-check">



                      <input class="form-check-input primary" type="checkbox" value="rem" name="rem">

                      <label class="form-check-label text-dark" for="flexCheckChecked">
                        Remeber this Device
                      </label>
                    </div>

            <button type="submit" name="admin_login" class="login-btn">Login</button>

        </form>
    </div>

</body>
</html>
