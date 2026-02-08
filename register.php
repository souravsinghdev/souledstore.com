<?php

 include 'common/connect.php'; 


  if ($_SERVER['REQUEST_METHOD']=="POST") {
      
      $name= htmlspecialchars($_POST['firstname']);
      $email= htmlspecialchars($_POST['email']);
      $choosepassword = htmlspecialchars($_POST['choosepassword']);
      $confirmpassword = htmlspecialchars($_POST['confirmpassword']);
      $date = htmlspecialchars($_POST['date']);
      $phonenumber = htmlspecialchars($_POST['phonenumber']); 

       
       // check if password match
       if ($choosepassword !== $confirmpassword) {


          die("passwords do not match");
       }

        $sql="insert into users (user_name,email,choose_new_password,confirm_password,date_of_birth,mobile_number) values('$name','$email','$choosepassword','$confirmpassword','$date','$phonenumber')";
        $conn->query($sql);

       $hashedPassword = password_hash($choosepassword, PASSWORD_DEFAULT);
   }

 ?> 

<!DOCTYPE html>
<html>
    <head>
        <?php include 'common/headsecond.php'; ?>
        <title>REGISTER</title>
    </head>
    <style>
        body {
            background-color: #e6e7e8 !important;
        }
    </style>

    <body>
        <?php include 'common/header.php'; ?>

        <!----- login page start from here ----->
        <div class="container">
            <div class="row">
                <div class="mx-auto" style="width: 500px;">
                    <div class="col-lg-12 col-md-12 col-12 my-3">
                        <div class="text-center bg-white box pt-5 pb-5 mt-5 ms-2 me-2">
                            <div class="ms-3 me-3">
                                <h6 class="mb-4" style="font-weight: 400; color: #58595b;">Register with The Souled Store</h6>
                                <div class="d-flex ms-4 me-4">
                                    <div class="col-lg-6 col-md-6 col-sm-6">
                                        <div class="pt-2 pb-2 ps-5 pe-5 border border-1">
                                            <span class="text-dark"><a href="login.php">LOGIN</a></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-6">
                                        <div class="pt-2 pb-2 border border-1" style="background-color: #407879;">
                                            <span>REGISTES</span>
                                        </div>
                                    </div>
                                </div>
                                <form class="new-changes-border" action="register.php" method="POST" style="background-color: #f4f0f2;">
                                    <div class="d-flex mt-4 pb-4">
                                        <div class="col-lg-6 col-md-6 col-6 ps-3 pe-3">
                                            <div class="border border-secondary rounded bg-white pt-2 pb-2">
                                                <span><img src="assets/imgs/facebook.png" width="20px" /></span>
                                                <a href="#"><span>facebook</span></a>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-6 ps-3 pe-3">
                                            <div class="border border-secondary rounded bg-white border-end pt-2 pb-2">
                                                <span><img src="assets/imgs/google.png" width="20px"/></span>
                                                <a href="#"><span>Google</span></a>
                                            </div>
                                        </div>
                                    </div>
                                    <h6 class="text-center font-family pb-3">- OR -</h6>
                                    <span class="pe-3">
                                        <input type="text" name="firstname" required maxlength="40" placeholder="First Name *" class="p-1 rounded border border-1 font" style="width: 150px;"/>
                                    </span>
                                    <span class="ps-3">
                                        <input type="text" required maxlength="40" placeholder="Last Name *" class="p-1 rounded border border-1 font" style="width: 150px;"/>
                                    </span>
                                    <input type="email" name="email" class="rounded width-changes border border-1 pt-1 pb-1 mt-4 ps-2 font" required maxlength="50" placeholder="Email ID *"/>
                                    <input type="password" name="choosepassword" class="rounded width-changes border border-1 pt-1 pb-1 mt-4 ps-2 font" required maxlength="50" placeholder="choose New password *"/>
                                    <input type="password" name="confirmpassword" class="rounded width-changes border border-1 pt-1 pb-1 mt-4 ps-2 font" required maxlength="50" placeholder="Confirm password*"/>
                                    <input type="date" name="date" class="rounded width-changes border border-1 pt-1 pb-1 mt-4 ps-2 font" required maxlength="50" placeholder="Please enter your birthdate *"/>
                                    <h6 class="contant-format-changes pt-2">(Avail 10% Birthday discount as a member)</h6>
                                    <input type="phone" name="phonenumber" class="rounded width-changes mb-4 border border-1 pt-1 pb-1 mt-4 ps-2 font" required maxlength="10" placeholder="Moblie Number(for order status update) *"/>
                                    <span>Gender</span>
                                    <span class="ps-3"><input type="radio"/>Male</span>
                                    <span class="ps-2"><input type="radio"/>Female</span>
                                    <span class="ps-2"><input type="radio"/>Other</span>
                                    <br/>
                                    <br/>
                                    <button type="submit" class="width-changes bg-color pt-1 pb-1 mb-3">REGISTER</button><br/>
                                    <span style="font-size: 15px;"><a href="#">Already a Customer?</a></span>
                                    <span class="decoration"><a href="login.php" class="text-danger">Login</a></span>
                                    <br/>
                                    <br/>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!----- login page start from here ----->
        <?php include 'common/footer.php'; ?>
        <!--- website footer end here --->
    </body>
</html>
