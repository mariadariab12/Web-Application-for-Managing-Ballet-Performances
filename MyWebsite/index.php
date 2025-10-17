<?php

include 'includes/class-autoload.inc.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<header>
    <nav>
            <h3>Spectacole Balet</h3>
            <ul class="menu-member">
                <?php
                    if(isset($_SESSION["username"])) 
                    {
                ?>  
                    <li><a href="#"><?php echo $_SESSION["username"]; ?></a></li>
                    <li><a href="includes/logout.inc.php" class="header-login-a">Logout</a></li>
                    <li><a href="includes/cumpara.inc.php" class="header-login-a">Cumpără Bilet</a></li>

                    <li><a href="includes/dansator.inc.php" class="header-login-a">dansator</a></li>
                    <li><a href="includes/coregraf.inc.php" class="header-login-a">coregraf</a></li>
                    <li><a href="includes/spectacol.inc.php" class="header-login-a">spectacol</a></li>
                    <li><a href="includes/feedback.inc.php" class="header-login-a">feedback</a></li>
                    <li><a href="includes/sponsori.inc.php" class="header-login-a">Sponsori</a></li>


                <?php
                    }
                    else
                    {
                ?>
                    <!-- <li><a href="#">Sign up</a></li>
                    <li><a href="#" class="header-login-a">Login</a></li> -->


<section class="index-login">
    <div class = "wrapper">
        <div class="index-login-signup">
            
            <h3>Signup</h3>
            <p>N-ai un cont inca? Inregistreaza-te!</p>

            <form action="includes/signup.inc.php" method="post">
                <input type="text" name="username" placeholder="Username">
                <input type="password" name="pwd" placeholder="Password">
                <input type="password" name="pwdrepeat" placeholder="Repeat Password">
                <input type="text" name="email" placeholder="E-mail">
                <input type="text" name="nume" placeholder="Nume">
                <input type="text" name="prenume" placeholder="Prenume">
                <br>
                <button type="submit" name="submit">Signup</button>
            </form>
        </div>

        <div class="index-login-login">
            
            <h3>Login</h3>

            <form action="includes/login.inc.php" method="post">
            <input type="text" name="username" placeholder="Username">
            <input type="password" name="pwd" placeholder="Password">
            <br>
            <button type="submit" name="submit">Login</button>
            </form>
        </div>

    </div>
</section>

<?php  
    }
?>

        </ul>
    </nav>
</header>



</body>
</html>
