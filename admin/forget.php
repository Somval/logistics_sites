<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <title>Document</title>
</head>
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

<body>
    <div class="register-container">
        <form action="../include/checkmail.php" method="POST" class="registration-form">
           
                <!-- Email field -->
                <div class="input-group">
                    <label for="email">ENTER YOUR EMAIL</label>
                    <input type="email" id="email" name="email" placeholder="Enter email" required>
                </div>

                <!-- Email field -->
                

                <button name="submit" type="submit">Submit</button>
               
        </form>
        
    </div>

    

    
</body>

</html>