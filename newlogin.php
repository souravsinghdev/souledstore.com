
// this code genrated by chatgpt soo this code will be not in use 

<?php 
session_start();

// Redirect if already logged in
if (isset($_SESSION['number'])) {
    header("Location: index.php");
    exit;
}

// Initialize error message
$error = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $number = trim($_POST['number']);

    // Validate phone number: Only digits and must be 10 digits
    if (!preg_match("/^\d{10}$/", $number)) {
        $error = "Please enter a valid 10-digit phone number.";
    } else {
        // Replace this with DB check in production
        if ($number === "9876543210") {
            $_SESSION['number'] = $number;
             header("Location: index.php");
            exit;
        } else {
            $error = "Login failed. Invalid phone number.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <?php include 'common/head.php'; ?>
    <title>Login</title>
    <style>
        body {
            background-color: #e6e7e8 !important;
        }
        .error-msg {
            color: red;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <?php include 'common/header.php'; ?>
    
    <div class="mx-auto" style="width: 500px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 my-5">
                    <div class="text-center bg-white box pt-5 pb-5 mt-5 ms-2 me-2">
                        <div class="ms-3 me-3">
                            <h6 class="mb-4" style="font-weight: 400; color: #58595b;">Login with The Souled Store</h6>  
                            <div class="d-flex ms-4 me-4">
                                <div class="col-lg-6 col-md-6 col-sm-6">
                                    <div class="pt-2 pb-2 border border-1" style="background-color: #407879;">
                                        <span class="text-white">LOGIN</span>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6">
                                    <div class="pt-2 pb-2 border border-1">
                                        <span><a href="register.php">REGISTER</a></span>
                                    </div>
                                </div>
                            </div>
                            <form class="new-changes-border" action="login.php" method="post" style="background-color: #f4f0f2;">
                                <div class="d-flex mt-4 pb-4">
                                    <div class="col-lg-6 col-md-6 col-sm-6 ps-3 pe-3">
                                        <div class="border border-secondary rounded bg-white pt-2 pb-2">
                                            <span><img src="assets/imgs/facebook.png" width="20px"/></span>
                                            <span>facebook</span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 ps-3 pe-3">
                                        <div class="border border-secondary rounded bg-white border-end pt-2 pb-2">
                                            <span><img src="assets/imgs/google.png" width="20px" /></span>
                                            <span>Google</span>
                                        </div>
                                    </div>
                                </div>
                                <h6 class="text-center font-family pb-3">- OR -</h6>

                                <?php if ($error): ?>
                                    <p class="error-msg"><?= htmlspecialchars($error) ?></p>
                                <?php endif; ?>

                                <input type="text" name="number" required autofocus maxlength="10"
                                       placeholder="Enter Phone Number"
                                       class="input-size ps-2" pattern="\d{10}" title="Enter a 10-digit phone number"/>
                                <br/><br/>
                                <button type="submit" class="mb-3 button-changes" style="width: 305px;">PROCEED</button><br />
                                <span style="font-size: 15px;"><a href="#">New User?</a></span>
                                <span class="decoration"><a href="register.php" class="text-danger">Create Account</a></span>
                                <br/><br/>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- footer start here-->
    <?php include 'common/footer.php'; ?>
    <!---footer end here -->
</body>
</html>
