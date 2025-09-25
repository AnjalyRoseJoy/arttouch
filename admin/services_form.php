<?php 

    require('../config/autoload.php'); 
    include("header.php");

    $file=new FileUpload();
    $elements=array(
        "sname"=>"",
        "simage"=>""
    );

    $form=new FormAssist($elements,$_POST);

    $dao=new DataAccess();

    $labels=array(
        'sname'=>"Service Name" ,
        'simage'=>"Service Image"
    );

    $rules=array(
        "sname"=>array("required"=>true,"minlength"=>3,"maxlength"=>30,"alphaspaceonly"=>true ),
        "simage"=> array('filerequired'=>true)
    );
    
    $validator = new FormValidator($rules,$labels);

    if(isset($_POST["btn_insert"]))
    {

        if($validator->validate($_POST))
        {
            if($fileName=$file->doUploadRandom($_FILES['simage'],array('.jpg','.png','.jpeg'),100000,5,'../uploads'))
		    {
                $data=array(
                    'service_name'=>$_POST['sname'],
                    'service_image'=>$fileName
		        );
  
                if($dao->insert($data,"services"))
                {
                    echo "<script> alert('New record created successfully');</script> ";
                    header('location:services_form.php');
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
            Service Name:

            <?= $form->textBox('sname',array('class'=>'form-control')); ?>
            <?= $validator->error('sname'); ?>

        </div>
    </div>

    <div class="row">
        <div class="col-12">
            Service Image:

            <?= $form->fileField('simage',array('class'=>'form-control')); ?>
            <span style="color:red;"><?= $validator->error('simage'); ?></span>

        </div>
    </div>

    
    <br>

    <button type="submit" name="btn_insert"  >Submit</button>
    </form>

</div>
</body>

</html>


