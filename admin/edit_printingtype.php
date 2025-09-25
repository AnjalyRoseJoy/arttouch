<?php require('../config/autoload.php'); ?>

<?php include("header.php");
   
   $dao=new DataAccess();
   $info=$dao->getData('*','printing_type','type_id='.$_GET['id']);

   $elements=array(
      "type_name"=>$info[0]['type_name']
   );

	$form = new FormAssist($elements,$_POST);

   $labels=array(
      'type_name'=>"Printing type Name" 
   );

   $rules=array(
      "type_name"=>array("required"=>true,"minlength"=>2 ,"maxlength"=>30,"alphaspaceonly"=>true)
   );
    
   $validator = new FormValidator($rules,$labels);

   if(isset($_POST["btn_update"]))
   {
      if($validator->validate($_POST))
      {
         $data=array(
            'type_name'=>$_POST['type_name']
         );

         $condition='type_id='.$_GET['id'];

         if($dao->update($data,'printing_type',$condition))
         {
            $msg="Successfullly Updated";
            header('location:edit_printingtype.php');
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
         Printing Type Name:

         <?= $form->textBox('type_name',array('class'=>'form-control')); ?>
         <?= $validator->error('type_name'); ?>

      </div>
   </div>

   <br>
   <button type="submit" name="btn_update"  >UPDATE</button>

</form>
</div>
</body>
</html>