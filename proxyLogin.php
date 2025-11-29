<?php
ob_start();
include './db/dbConnect.php'; 

  $message = ''; 
  $toastClass = ''; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $userEmail = $_POST['floatingInput'];
        $password = $_POST['floatingPassword'];

        //echo $userEmail . $password;    

        //VERIFICATION OF INPUTS WITH DATABASE
        $stmt = $server->prepare("SELECT userID, userEmail, userPwd, userName FROM users WHERE userEmail = ? AND userPwd = ?");
        $stmt->bind_param("ss", $userEmail, $password); 
        $stmt->execute(); 
        $stmt->store_result(); 

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($userID, $userEmail, $dbpassword, $userName);
            $stmt->fetch();
            echo $userID;
            if($password === $dbpassword) {
                //$message = "Login successful!";
                echo "Login successful!";
                $toastClass = "bg-success";
                //START THE SESSION AND REDIRECT TO DASHBOARD - ADD PROXY
                session_start(); 
                $_SESSION['userID'] = $userID;
                $_SESSION['userEmail'] = $userEmail;
                $_SESSION['userName'] = $userName;
                header("Location: proxyAdd.php"); 
                exit();
            } else {
                //$message = "Invalid credentials. Please try again.";
                echo "Invalid credentials. Please try again.";
                $toastClass = "bg-danger"; 
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 

    <!-- bootstrap style css file link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="./_css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">

    <title>Document</title>
</head>
<body>

<!-- HEADER SECTION-->  
<?php
    include './header.php'; 
    if ($message): ?>
            <div class="toast align-items-center text-white 
            <?php echo $toastClass; ?> border-0" role="alert"
                aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <?php echo $message; ?>
                    </div>
                    <button type="button" class="btn-close
                    btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                        aria-label="Close"></button>
                </div>
            </div>
        <?php endif;
?>
<!-- END OF HEADER SECTION--> 

    <section id="loginSection" class="container" style="max-width:600px; MARGIN-TOP: 100px;">
        <form action="" method="POST"> 
            <center><img class="mb-4" src="./_img/NEW-2022-Logo-Vision-Vise.png" alt="" width="100" height="100">
            <h1 class="h3 mb-3 fw-normal">Hi, <br> Please sign in to assign proxies</h1> </center>
            <!--<center><h4>HI<?php $message ?></h4></center>-->
            <div class="form-floating"> 
                <input type="email" class="form-control" name="floatingInput" id="floatingInput" placeholder="name@example.com"> 
                <label for="floatingInput">User ID or Email</label> 
            </div> 
            <div class="form-floating"> 
                <input type="password" class="form-control" name="floatingPassword" id="floatingPassword" placeholder="Password"> 
                <label for="floatingPassword">Password</label> 
            </div> 
            <?php if ($message): ?>
            <div class="alert <?php echo $toastClass; ?> alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>
            <div class="form-check text-start my-3"> 
                <input class="form-check-input" type="checkbox" value="remember-me" id="checkDefault"> 
                <label class="form-check-label" for="checkDefault">Remember me</label> 
            </div> 
            <button class="btn btn-primary w-100 py-2" type="submit">Sign in</button> 
            <p class="mt-5 mb-3 text-body-secondary">© Copyright - 2025 - VISE</p> 
        </form> 
    </section>

<!-- FOOTER SECTION-->  
<?php
    include './footer.php';  
?>
<!-- END OF FOOTER SECTION--> 
</body>
</html>  

<?php 
    
?> 

