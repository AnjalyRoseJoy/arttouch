<?php require('../config/autoload.php'); ?>

<?php include("header.php");
   
   $dao=new DataAccess();
   $info=$dao->getData('*','size','size_id='.$_GET['id']);

   $elements=array(
      "size_name"=>$info[0]['size_name'],
   );

	$form = new FormAssist($elements,$_POST);

   $labels=array(
      'size_name'=>"Size" 
   );

   $rules=array(
      "size_name"=>array("required"=>true,"minlength"=>1 ,"maxlength"=>10,"alphaspaceonly"=>true)
   );
    
   $validator = new FormValidator($rules,$labels);

   if(isset($_POST["btn_update"]))
   {
      if($validator->validate($_POST))
      {
         $data=array(
            'size_name'=>$_POST['size_name']
         );

         $condition='size_id='.$_GET['id'];

         if($dao->update($data,'size',$condition))
         {
            $msg="Successfullly Updated";
            header('location:edit_size.php');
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
<form action="" method="POST" >
 
   <div class="row">
      <div class="col-12">
         Size:

         <?= $form->textBox('size_name',array('class'=>'form-control')); ?>
         <?= $validator->error('size_name'); ?>

      </div>
   </div>

   <br>
   <button type="submit" name="btn_update"  >UPDATE</button>

</form>
</div>
</body>
</html>