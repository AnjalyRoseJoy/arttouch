<?php 

    require('../config/autoload.php'); 
    include("header.php");

    $file=new FileUpload();
    $elements=array("design_name"=>"",
     "image"=>""
    );

    $form=new FormAssist($elements,$_POST);

    $dao=new DataAccess();

    $labels=array(
        'name'=>"Printing design",
        'image'=>"" 
    );

    $rules=array(
        "name"=>array("required"=>true,"minlength"=>3,"maxlength"=>30,"alphaspaceonly"=>true )
    );
    
    $validator = new FormValidator($rules,$labels);

    if(isset($_POST["btn_insert"]))
    {

        if($validator->validate($_POST))
        {
	
		

            $data=array(
                'name'=>$_POST['name']
		    );
  
            if($dao->insert($data,"printing design"))
            {
                echo "<script> alert('New record created successfully');</script> ";
                header('location:printing_design.php');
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

    <form action="" method="POST" enctype="multipart/form-data">
 
    <div class="row">
        <div class="col-12">
            Design Name:

            <?= $form->textBox('design_name',array('class'=>'form-control')); ?>
            <?= $validator->error('design_name'); ?>

        </div>
    </div>

    <br>

    <button type="submit" name="btn_insert"  >Submit</button>
</form>


</body>

</html>


