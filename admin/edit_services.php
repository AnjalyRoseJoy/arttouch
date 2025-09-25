<?php require('../config/autoload.php'); ?>

<?php
	include("header.php");
   $dao=new DataAccess();
   $info=$dao->getData('*','services','service_id='.$_GET['id']);
   $file=new FileUpload();
   
   $elements=array(
      "service_name"=>$info[0]['service_name'],
      "service_image"=>""
   );

	$form = new FormAssist($elements,$_POST);

   $labels=array(
      'service_name'=>"Material Name", 
      'service_image'=>"Material Image"
   );

   $rules=array(
      "service_name"=>array("required"=>true,"minlength"=>3,"maxlength"=>30,"alphaspaceonly"=>true),
      "service_image"=>array('filerequired'=>false)
   );
    
    
   $validator = new FormValidator($rules,$labels);

   if(isset($_POST["btn_update"]))
   {
      if($validator->validate($_POST))
      {
         $data = array(
            'service_name' => trim($_POST['service_name']),
         );
         if (!empty($_FILES['service_image']['name'])) {
            try {
                $fileName = $file->doUploadRandom(
                    $_FILES['service_image'],
                    array('.jpg', '.png', '.jpeg'),
                    1000000, // 1MB limit
                    5,
                    '../uploads'
                );
                
                // Delete old image if exists
                if (!empty($material['service_image'])) {
                    @unlink('../uploads/'.$material['service_image']);
                }
                
                $data['service_image'] = $fileName;
            } catch (Exception $e) {
                $_SESSION['error'] = "File upload failed: ".$e->getMessage();
                //header("Location: edit_services.php?id=".$service_id);
                exit();
            }
        }
        
         $condition='service_id='.$_GET['id'];
         if(isset($flag))
			{	
            $data['service_image']=$fileName;
			}
         if($dao->update($data,'services',$condition))
         {
            $msg="Successfullly Updated";
         }
         else
         {
            $msg="Failed";
         } 
?>

<span style="color:red;"><?php echo $msg; ?></span>

<?php
    
      }
   }
?>

<html>
<head>
	<style>
		.form{
		border:3px solid blue;
		}
	</style>
</head>

<body>
<div id="layoutSidenav_content">
<form action="" method="POST" enctype="multipart/form-data" >
 
<div class="row">
   <div class="col-12">
      Service Name:

      <?= $form->textBox('service_name',array('class'=>'form-control')); ?>
      <?= $validator->error('service_name'); ?>

   </div>
</div>

<div class="row">
   <div class="col-12">
      Service Image:
      
      <?= $form->fileField('service_image',array('class'=>'form-control')); ?>

   </div>
</div>
<br>
<button type="submit" name="btn_update"  >UPDATE</button>
</form>
</div>
</body>
</html>