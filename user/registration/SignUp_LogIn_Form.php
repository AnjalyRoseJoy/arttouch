<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login/Signup Form</title>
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
        "username"=>"",
        "email"=>"",
        "phone"=>"",
        "password"=>"",
        "cpassword"=>""
    );


    $form=new FormAssist($elements,$_POST);
    //$file=new FileUpload();
    $labels=array(
        'username'=>"Username",
        'email'=>"Email Id",
        "phone"=>"Phone Number",
        "password"=>"Password",
        "cpassword"=>"Confirm Password"
    );

    $rules=array(
        "username"=>array("required"=>true,"minlength"=>3,"maxlength"=>50,"alphaspaceonly"=>true),
        "email"=>array("required"=>true,"email"=>true,"unique"=>array("field"=>"username","table"=>"users")),
    
        "phone"=>array("required"=>true,"integeronly"=>true,"minlength"=>10,"maxlength"=>10),
    
        "password"=>array("required"=>true),
        "cpassword"=>array("required"=>true,"compare"=>array("comparewith"=>"password","operator"=>"=")),
    );
    
    
    $validator = new FormValidator($rules,$labels);

    if(isset($_POST['register']))
    {
        if($validator->validate($_POST))
        {
            // code for insertion 
		
            $data=array(
				'username'=>$_POST['email'],
				'name'=>$_POST['username'],
				'phone'=>$_POST['phone'],
				'password'=>password_hash($_POST['password'], PASSWORD_DEFAULT),
				'status'=>1
			);
			if($dao->insert($data,'users'))
			{
				$msg="Inserted Successfully";
			}
			else
				$msg="insertion failed";
		}
		else
		{
			// Validation failed - stay on the same page
			$msg="Please correct the errors below";
		}
    }

if(isset($_POST['home']))
{
echo "<script> alert('New account created successfully');</script> ";
   echo"<script> location.replace('displaycategory.php'); </script>";

}

?>
    <!-- credits to the writter @leonam-silva-de-souza -->
      <div class="container">
          <div class="form-box login">
              <form action="login.php">
                  <h1>Login</h1>
                  <div class="input-box">
                      <input type="text" placeholder="Email ID" required>
                      <i class='bx bxs-user'></i>
                  </div>
                  <div class="input-box">
                      <input type="password" placeholder="Password" required>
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
              <form method="post" action="registration.php">
                    <h1>Registration</h1>
                    <div class="input-box">
                        <?= $form->textBox('username',array("placeholder"=>"Username")); ?>
                        <span class="valErr"><?= $validator->error('username'); ?></span>
                        <i class='bx bxs-user'></i>
                    </div>
                    <div class="input-box">
                        <?= $form->textBox('email',array("placeholder"=>"Email")); ?>
                        <span class="valErr"><?= $validator->error('email'); ?></span>
                        <i class='bx bxs-envelope' ></i>
                    </div>
                    <div class="input-box">
                        <?= $form->textBox('phone',array("placeholder"=>"Phone No")); ?>
                        <span class="valErr"><?= $validator->error('phone'); ?></span>
                        <i class='bx bxs-phone' ></i>
                    </div>
                    <div class="input-box">
                        <?= $form->passwordbox('password',array("placeholder"=>"Password")); ?>
                        <span class="valErr"><?= $validator->error('password'); ?></span>
                        <i class='bx bxs-lock-alt' ></i>
                    </div>
                    <div class="input-box">
                        <?= $form->passwordbox('cpassword',array("placeholder"=>"Confirm Password")); ?>
                        <span class="valErr"><?= $validator->error('cpassword'); ?></span>
                        <i class='bx bxs-lock-alt' ></i>
                    </div>
                    <button type="submit" class="btn" name="register">Register</button>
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
          // Keep registration form active if there are validation errors
          <?php if(isset($msg) && strpos($msg, 'Successfully') === false): ?>
              document.addEventListener('DOMContentLoaded', function() {
                  document.querySelector('.container').classList.add('active');
              });
          <?php endif; ?>
      </script>
  </body>
</html>
