<?php 

    require('../config/autoload.php'); 
    include("header.php");
    

    $file=new FileUpload();
    $elements=array(
        "service_id"=>"",
        "tshirt_name"=>"",
        "tshirt_image"=>""
    );

    $form=new FormAssist($elements,$_POST);

    $dao=new DataAccess();

    $labels=array(
        'service_id'=>"Service Name" ,
        'tshirt_name'=>"T-shirt Type" ,
        'tshirt_image'=>"T-shirt Image"
    );

    $rules=array(
        "service_id"=>array("required"=>true),
        "tshirt_name"=>array("required"=>true,"minlength"=>3,"maxlength"=>30,"alphaspaceonly"=>true ),
        "tshirt_image"=> array('filerequired'=>true)
    );
    
    $validator = new FormValidator($rules,$labels);

    if(isset($_POST["btn_insert"]))
    {

        if($validator->validate($_POST))
        {
            if($fileName=$file->doUploadRandom($_FILES['tshirt_image'],array('.jpg','.png','.jpeg'),100000,5,'../uploads'))
		    {
		

                $data=array(
                    'service_id'=>$_POST['service_id'],
                    'tshirt_name'=>$_POST['tshirt_name'],
                    'tshirt_image'=>$fileName
                );
  
                if($dao->insert($data,"t_shirt"))
                {
                    echo "<script> alert('New record created successfully');</script> ";
                    header('location:t-shirt_type.php');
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

            <?php
                $options = $dao->createOptions('service_name', 'service_id',"services");
                echo $form->dropDownList('service_id',array('class'=>'form-control'),$options); 
            ?>
            <?= $validator->error('service_id'); ?>

        </div>
    </div>
 
    <div class="row">
        <div class="col-12">
            T-shirt Type:


            <?= $form->textBox('tshirt_name',array('class'=>'form-control')); ?>
            <?= $validator->error('tshirt_name'); ?>

        </div>
    </div>

     <div class="row">
        <div class="col-12">
            T-shirt Image:

            <?= $form->fileField('tshirt_image',array('class'=>'form-control')); ?>
            <span style="color:red;"><?= $validator->error('tshirt_image'); ?></span>

        </div>
    </div>
    <br>

    <button type="submit" name="btn_insert"  >Submit</button>
</form>

</div>
</body>

</html>


