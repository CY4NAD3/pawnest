<!DOCTYPE html>
<html lang = "en">
    <head>
        <meta charset = "UTF-8">
        <title>PawNest-Login</title>
        <link rel="icon" href="../pawnest_mid/PawNest_Assets/favicon/favicon.svg" type="image/svg+xml">
        <link rel = "stylesheet" href = "..\pawnest_mid\css\login_register.css">
    </head>
    <body class = "container">
        <div class = "welcomeSection">

            <div class = "logo">
                <img src = "..\pawnest_mid\PawNest_Assets\logo\logo-horizontal-white.png" alt ="PawNest Logo">
            </div>

            <div class = "heroDog">
                <img src = "..\pawnest_mid\PawNest_Assets\mascots\hero-dog-and-cat.png" alt = "Dog and Cat">
            </div>

            <div class = "welcomeText">
                <h1>Welcome to the family</h1>
                <p>Pets, supplies and friendly sellers in one place.</p>
            </div>
        </div>

        <div class ="loginSection">
            <div class = "loginCard">

                <h1>Log in or sign up</h1>
                <p class = " subtitle">Choose how you want to use PawNest</p>

                <form action="login_process.php" method="POST" id="login_form"  novalidate>

                <div class = "userRole">

                    <label class = "role">
                        <input type="radio" name="role" value="customer" checked>Customer
                    </label>
                     <label class = "role">
                        <input type="radio" name="role" value="seller">Seller
                    </label>
                     <label class = "role">
                        <input type="radio" name="role" value="admin">Admin
                    </label>
                     <label class = "role">
                        <input type="radio" name="role" value="rider">Rider
                    </label>
                </div>

                <span class ="error" id="roleError"></span>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="text" id="email" name="email" placeholder="you@email.com"required>
                        <span class ="error" id="emailError"></span>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Enter your pasword" required>
                        <span class="error" id="passwordError"></span>
                    </div>

                    <div class="form-row">
                        <a href="forgotPassword.php">Forgot password?</a>
                    </div>

                    <button type="submit" class="btn">Log in </button>

                     <div class="register-section">
                         <p>
                             New here?
                             <a href="register.php">Create an account</a>
                         </p>
                     </div>
                </form>
            </div>
        </div>

        <script src="..\pawnest_mid\js\login.js"></script>

    </body>
</html>