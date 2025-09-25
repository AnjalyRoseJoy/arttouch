<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="SignUp_LogIn_Form.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
  <body>
      <style type="text/css">
              .valErr{
                  color:red!important;
                  font-size: 12px;
                  display: block;
                  margin-top: 5px;
                  position: absolute;
                  bottom: -20px;
                  left: 0;
              }
              .input-box {
                  position: relative;
                  margin-bottom: 25px;
              }
  </style>
  <?php
    require('../../config/autoload.php'); 
    $dao=new DataAccess();
    
    $elements=array(
        "email"=>"",
        "password"=>""
    );
    $form=new FormAssist($elements,$_POST);
    $rules=array(
        'email'=>array('required'=>true),
        'password'=>array('required'=>true),
    );
    $validator=new FormValidator($rules);
    
    if(isset($_POST['login']))
    {
        if($validator->validate($_POST))
        {
            $email = $_POST['email'];
            $password = $_POST['password'];
            
            // Get user by email (stored in username field)
            $users = $dao->getData("*", "users", "username='$email'");
            
            if($users && count($users) > 0) {
                $user = $users[0]; // Get the first user found
                
                // Verify the password against the hashed password
                if(password_verify($password, $user['password'])) {
                    // Login successful
                    session_start();
                    $_SESSION['email'] = $user['username']; // username field contains email
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['name'] = $user['name'];
                    
                    echo "<script> alert('Login successful!');</script> ";
                    echo "<script> location.replace('../sales/afterindex.php'); </script>";
                } else {
                    $msg = "Invalid password";
                    echo "<script> alert('Invalid password');</script> ";
                }
            } else {
                $msg = "User not found";
                echo "<script> alert('User not found');</script> ";
            }
        }
    }
    ?>
    <!-- credits to the writter @leonam-silva-de-souza -->
      <div class="container">
          <div class="form-box login">
              <form method="post" action="">
                  <h1>Login</h1>
                  <div class="input-box">
                      <input type="text" name="email" placeholder="Email ID" required>
                      <i class='bx bxs-user'></i>
                  </div>
                  <div class="input-box">
                      <input type="password" name="password" placeholder="Password" required>
                      <i class='bx bxs-lock-alt' ></i>
                  </div>
                  <div class="forgot-link">
                      <a href="#">Forgot Password?</a>
                  </div>
                  <button type="submit" class="btn" name="login">Login</button>
                  <!--p>or login with social platforms</!--p>
                  <div-- class="social-icons">
                      <a href="#"><i class='bx bxl-google' ></i></a>
                      <a href="#"><i class='bx bxl-facebook' ></i></a>
                      <a href="#"><i class='bx bxl-github' ></i></a>
                      <a href="#"><i class='bx bxl-linkedin' ></i></a>
                  </div-->
              </form>
          </div>

          <div class="form-box register">
              <form action="registration.php">
                  <h1>Registration</h1>
                  <div class="input-box">
                      <input type="text" placeholder="Username" required>
                      <i class='bx bxs-user'></i>
                  </div>
                  <div class="input-box">
                      <input type="text" placeholder="Email" required>
                      <i class='bx bxs-envelope' ></i>
                  </div>
                  <div class="input-box">
                      <input type="text" placeholder="Phone No" required>
                      <i class='bx bxs-phone' ></i>
                  </div>
                  <div class="input-box">
                      <input type="password" placeholder="Password" required>
                      <i class='bx bxs-lock-alt' ></i>
                  </div>
                  <div class="input-box">
                      <input type="password" placeholder="Confirm Password" required>
                      <i class='bx bxs-lock-alt' ></i>
                  </div>
                  <button type="submit" class="btn">Register</button>
                  <!--p>or register with social platforms</p>
                  <div class="social-icons">
                      <a href="#"><i class='bx bxl-google' ></i></a>
                      <a href="#"><i class='bx bxl-facebook' ></i></a>
                      <a href="#"><i class='bx bxl-github' ></i></a>
                      <a href="#"><i class='bx bxl-linkedin' ></i></a>
                  </div-->
              </form>
          </div>

          <div class="toggle-box">
              <div class="toggle-panel toggle-left">
                  <h1>Hello, Welcome!</h1>
                  <p>Don't have an account?</p>
                  <button class="btn register-btn">Register</button>
              </div>

              <div class="toggle-panel toggle-right">
                  <h1>Welcome Back!</h1>
                  <p>Already have an account?</p>
                  <button class="btn login-btn">Login</button>
              </div>
          </div>
      </div>

      <script src="SignUp_LogIn_Form.js"></script>
      <script>
          // Keep login form active by default
          document.addEventListener('DOMContentLoaded', function() {
              // Login form is active by default (no 'active' class)
          });
      </script>
  </body>
</html>
