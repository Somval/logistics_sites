<!DOCTYPE html>
<html>

<head>
    <title>flagship</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.min.css">
</head>

<body>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            background: linear-gradient(135deg, #DF1411, #E4E5E6);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Form container */
        .register-container {
            width: 100%;
            max-width: 400px;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2);
        }

        .register-form h2 {
            text-align: center;
            color: #DF1411;
            margin-bottom: 20px;
        }

        /* Input groups */
        .input-group {
            margin-bottom: 15px;
        }

        .input-group label {
            display: block;
            color: #333;
            font-weight: 500;
            margin-bottom: 5px;
        }

        .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            transition: border 0.3s ease;
        }

        .input-group input:focus {
            border-color: #DF1411;
            outline: none;
        }

        /* Button styling */
        button {
            width: 100%;
            padding: 12px;
            background-color: #DF1411;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: black;
        }

        /* Login link */
        .login-link {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .login-link a {
            color: #DF1411;
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .register-container {
                margin: 20px;
                padding: 25px;
            }

            .register-form h2 {
                font-size: 20px;
            }
        }
    </style>


    <div class="register-container" style="margin-top: 100px;">
        <div class="row">
            <div class="col-md-6 col-md-push-3">
                <h3>user login</h3>
                <form action="../include/passwordsub.php" method="post">
                    <div class="form-group">
                        <div class="input-group">
                            <label for="password">Enter New password</label>
                            <input type="password" id="password" name="password" placeholder="Enter password" required>
                        </div>
                        <div class="input-group">
                            <label for="email">Email Address</label>
                            <input type="" value="<?php echo $_GET['email'] ?>" name="email">
                        </div>

                        
                    <div class="form-group">
                        <button name="submit" type="submit"  value="Submit">Login</button>
                        
                    </div>


                </form>
            </div>
        </div>
    </div>




    <script type="text/javascript" src="../assets/js/jquery-3.2.1.min.js"></script>
    <script type="text/javascript" src="../assets/js/bootstrap.js"></script>
</body>

</html>