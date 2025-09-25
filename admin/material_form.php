<?php 

    require('../config/autoload.php'); 
    include("header.php");

    $file=new FileUpload();
    $elements=array(
        "mname"=>"",
        "mimage"=>""
    );

    $form=new FormAssist($elements,$_POST);

    $dao=new DataAccess();

    $labels=array(
        'mname'=>"Material Name" ,
        'mimage'=>"Material Image"
    );

    $rules=array(
        "mname"=>array("required"=>true,"minlength"=>2,"maxlength"=>30,"alphaspaceonly"=>true ),
        "mimage"=> array('filerequired'=>true)
    );
    
    $validator = new FormValidator($rules,$labels);

    if(isset($_POST["btn_insert"]))
    {

        if($validator->validate($_POST))
        {
	
            if($fileName=$file->doUploadRandom($_FILES['mimage'],array('.jpg','.png','.jpeg'),100000,5,'../uploads'))
		    {

            $data=array(
                'material_name'=>$_POST['mname'],
                'material_image'=>$fileName

		    );
  
            if($dao->insert($data,"material"))
            {
                echo "<script> alert('New record created successfully');</script> ";
                header('location:material_form.php');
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
            Material Name:

            <?= $form->textBox('mname',array('class'=>'form-control')); ?>
            <?= $validator->error('mname'); ?>

        </div>
    </div>

    <div class="row">
        <div class="col-12">
            Material Image:

            <?= $form->fileField('mimage',array('class'=>'form-control')); ?>
            <span style="color:red;"><?= $validator->error('mimage'); ?></span>

        </div>
    </div>

    <br>

    <button type="submit" name="btn_insert"  >Submit</button>
</form>

</div>
</body>

</html>


