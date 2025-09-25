<?php 

    require('../config/autoload.php'); 
    include("header.php");

    $file=new FileUpload();
    $elements=array(
        "color_name"=>""
    );

    $form=new FormAssist($elements,$_POST);

    $dao=new DataAccess();

    $labels=array(
        'color_name'=>"color" 
    );

    $rules=array(
        "color_name"=>array("required"=>true,"minlength"=>3,"maxlength"=>30,"alphaspaceonly"=>true )
    );
    
    $validator = new FormValidator($rules,$labels);

    if(isset($_POST["btn_insert"]))
    {

        if($validator->validate($_POST))
        {

            $data=array(
                'color_name'=>$_POST['color_name']
		    );
  
            if($dao->insert($data,"color"))
            {
                echo "<script> alert('New record created successfully');</script> ";
                header('location:color.php');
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
            color Name:

            <?= $form->textBox('color_name',array('class'=>'form-control')); ?>
            <?= $validator->error('color_name'); ?>

        </div>
    </div>

    <br>

    <button type="submit" name="btn_insert"  >Submit</button>
</form>

</div>
</body>

</html>


