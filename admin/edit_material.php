<?php require('../config/autoload.php'); ?>

<?php
	include("header.php");
   $dao=new DataAccess();
   $info=$dao->getData('*','material','material_id='.$_GET['id']);
   $file=new FileUpload();
   
   $elements=array(
      "mname"=>$info[0]['material_name'],
      "mimage"=>""
   );

	$form = new FormAssist($elements,$_POST);

   $labels=array(
      'mname'=>"Material Name", 
      'mimage'=>"Material Image"
   );

   $rules=array(
      "mname"=>array("required"=>true,"minlength"=>3,"maxlength"=>30,"alphaspaceonly"=>true),
      "mimage"=>array('filerequired'=>false)
   );
    
    
   $validator = new FormValidator($rules,$labels);

   if(isset($_POST["btn_update"]))
   {
      if($validator->validate($_POST))
      {
         $data = array(
            'material_name' => trim($_POST['mname']),
         );
         if (!empty($_FILES['mimage']['name'])) {
            try {
                $fileName = $file->doUploadRandom(
                    $_FILES['mimage'],
                    array('.jpg', '.png', '.jpeg'),
                    1000000, // 1MB limit
                    5,
                    '../uploads'
                );
                
                // Delete old image if exists
                if (!empty($material['material_image'])) {
                    @unlink('../uploads/'.$material['material_image']);
                }
                
                $data['material_image'] = $fileName;
            } catch (Exception $e) {
                $_SESSION['error'] = "File upload failed: ".$e->getMessage();
                header("Location: edit_material.php?id=".$material_id);
                exit();
            }
        }
        
         $condition='material_id='.$_GET['id'];
         if(isset($flag))
			{	
            $data['mimage']=$fileName;
			}
         if($dao->update($data,'material',$condition))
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
            Material Name:

            <?= $form->textBox('mname',array('class'=>'form-control')); ?>
            <?= $validator->error('mname'); ?>

         </div>
      </div>

      <div class="row">
         <div class="col-12">
            Material Image:
      
            <?= $form->fileField('mimage',array('class'=>'form-control')); ?>

         </div>
      </div>
      <br>
      <button type="submit" name="btn_update"  >UPDATE</button>
   </form>
</div>
</body>
</html>