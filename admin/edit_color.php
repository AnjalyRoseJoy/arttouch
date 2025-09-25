<?php require('../config/autoload.php'); ?>

<?php include("header.php");
   
   $dao=new DataAccess();
   $info=$dao->getData('*','color','color_id='.$_GET['id']);

   $elements=array(
      "color_name"=>$info[0]['color_name']
   );

	$form = new FormAssist($elements,$_POST);

   $labels=array(
      'color_name'=>"Color Name" 
   );

   $rules=array(
      "color_name"=>array("required"=>true,"minlength"=>2 ,"maxlength"=>30,"alphaonly"=>true)
   );
    
   $validator = new FormValidator($rules,$labels);

   if(isset($_POST["btn_update"]))
   {
      if($validator->validate($_POST))
      {
         $data=array(
            'color_name'=>$_POST['color_name']
         );

         $condition='color_id='.$_GET['id'];

         if($dao->update($data,'color',$condition))
         {
            $msg="Successfullly Updated";
            header('location:edit_color.php');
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
         Color Name:

         <?= $form->textBox('color_name',array('class'=>'form-control')); ?>
         <?= $validator->error('color_name'); ?>

      </div>
   </div>

   <br>
   <button type="submit" name="btn_update"  >UPDATE</button>

</form>
</div>
</body>
</html>