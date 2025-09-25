<?php 

    require('../config/autoload.php'); 
    include("header.php");

    $file=new FileUpload();
    $elements=array("type_name"=>"");

    $form=new FormAssist($elements,$_POST);

    $dao=new DataAccess();

    $labels=array(
        'type_name'=>"Printing Type" 
    );

    $rules=array(
        "type_name"=>array("required"=>true,"minlength"=>1,"maxlength"=>30)
    );
    
    $validator = new FormValidator($rules,$labels);

    if(isset($_POST["btn_insert"]))
    {

        if($validator->validate($_POST))
        {
	
		

            $data=array(
                'type_name'=>$_POST['type_name']
		    );
  
            if($dao->insert($data,"printing_type"))
            {
                echo "<script> alert('New record created successfully');</script> ";
                header('location:printing_type.php');
            }
            else
            {
                $msg="Registration failed";
                echo "<span style='color:red;'>".$msg."</span>";
            } 
?>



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
            Printing type:

            <?= $form->textBox('type_name',array('class'=>'form-control')); ?>
            <?= $validator->error('type_name'); ?>

        </div>
    </div>

    <br>

    <button type="submit" name="btn_insert"  >Submit</button>
</form>
</div>

</body>

</html>


