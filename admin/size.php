<?php 

    require('../config/autoload.php'); 
    include("header.php");

    $file=new FileUpload();
    $elements=array("size_name"=>"");

    $form=new FormAssist($elements,$_POST);

    $dao=new DataAccess();

    $labels=array(
        'size_name'=>"size_name" 
    );

    $rules=array(
        "size_name"=>array("required"=>true,"minlength"=>1,"maxlength"=>10,"alphaonly"=>true )
    );
    
    $validator = new FormValidator($rules,$labels);

    if(isset($_POST["btn_insert"]))
    {

        if($validator->validate($_POST))
        {
	
		

            $data=array(
                'size_name'=>$_POST['size_name']
		    );
  
            if($dao->insert($data,"size"))
            {
                echo "<script> alert('New record created successfully');</script> ";
                header('location:size.php');
            }
            else
            {
                $msg="Registration failed";
            } 
?>

<span style="color:red;"><?php echo $msg; ?></span>

<?php
    
        }
        else
        echo $file->errors();
    }

?>
<html>
<head>
</head>
<body>
<div id="layoutSidenav_content">
    <form action="" method="POST" enctype="multipart/form-data">
 
    <div class="row">
        <div class="col-12">
            size:

            <?= $form->textBox('size_name',array('class'=>'form-control')); ?>
            <?= $validator->error('size_name'); ?>

        </div>
    </div>

    <br>

    <button type="submit" name="btn_insert"  >Submit</button>
</form>

</div>
</body>

</html>


