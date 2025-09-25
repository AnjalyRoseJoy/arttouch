<?php require('../config/autoload.php'); ?>

<?php
	include("header.php");
   $dao=new DataAccess();
   $info=$dao->getData('*','t_shirt','tshirt_id='.$_GET['id']);
   $file=new FileUpload();
   
   $elements=array(
      "service_id"=>$info[0]['service_id'],
      "tshirt_name"=>$info[0]['tshirt_name'],
      "tshirt_image"=>""
   );

	$form = new FormAssist($elements,$_POST);

   $labels=array(
      'service_id'=>"Service Name", 
      'tshirt_name'=>"Tshirt type Name", 
      'tshirt_image'=>"Tshirt type Image"
   );

   $rules=array(
      "service_id"=>array("required"=>true),
      "tshirt_name"=>array("required"=>true,"minlength"=>3,"maxlength"=>30,"alphaspaceonly"=>true),
      "tshirt_image"=>array('filerequired'=>false)
   );
    
    
   $validator = new FormValidator($rules,$labels);

   if(isset($_POST["btn_update"]))
   {
      if($validator->validate($_POST))
      {
         $data = array(
            'service_id' => $_POST['service_id'],
            'tshirt_name' => trim($_POST['tshirt_name']),
         );
         if (!empty($_FILES['tshirt_image']['name'])) {
            try {
                $fileName = $file->doUploadRandom(
                    $_FILES['tshirt_image'],
                    array('.jpg', '.png', '.jpeg'),
                    1000000, // 1MB limit
                    5,
                    '../uploads'
                );
                
                // Delete old image if exists
                if (!empty($tshirt['tshirt_image'])) {
                    @unlink('../uploads/'.$tshirt['tshirt_image']);
                }
                
                $data['tshirt_image'] = $fileName;
            } catch (Exception $e) {
                $_SESSION['error'] = "File upload failed: ".$e->getMessage();
                header("Location: edit_tshirt.php?id=".$tshirt_id);
                exit();
            }
        }
        
         $condition='tshirt_id='.$_GET['id'];
         if(isset($flag))
			{	
            $data['tshirt_image']=$fileName;
			}
         if($dao->update($data,'t_shirt',$condition))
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

      <?php 
         $options = $dao->createOptions('service_name', 'service_id',"services");
         echo $form->dropDownList('service_id',array('class'=>'form-control'),$options); 
      ?>
      <?= $validator->error('service_id'); ?>

   </div>
</div>

<div class="row">
   <div class="col-12">
      Tshirt Type Name:

      <?= $form->textBox('tshirt_name',array('class'=>'form-control')); ?>
      <?= $validator->error('tshirt_name'); ?>

   </div>
</div>

<div class="row">
   <div class="col-12">
      Tshirt Type Image:
      
      <?= $form->fileField('tshirt_image',array('class'=>'form-control')); ?>

   </div>
</div>
<br>
<button type="submit" name="btn_update"  >UPDATE</button>
</form>
</div>
</body>
</html>