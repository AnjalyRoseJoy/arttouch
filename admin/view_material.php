<?php require('../config/autoload.php'); ?>

<?php

$dao=new DataAccess();

?>
<?php include('header.php'); ?>
<div id="layoutSidenav_content">
<div class="container_gray_bg" id="home_feat_1">
   <div class="container">
    	<div class="row">
         <div class="col-md-12">
            <table  border="1" class="table" style="margin-top:20px;">
               <tr>
                     
                  <th>Material Id</th>
                  <th>Material Name</th>
                  <th>Material Image</th>
                    
                  <th>EDIT/DELETE</th>
                         
               </tr>
<?php
    
   $actions=array(
      'edit'=>array('label'=>'Edit','link'=>'edit_material.php','params'=>array('id'=>'material_id'),'attributes'=>array('class'=>'btn btn-success')),
      'delete'=>array('label'=>'Delete','link'=>'edit_material.php','params'=>array('id'=>'material_id'),'attributes'=>array('class'=>'btn btn-success'))
    
   );

   $config=array(
      'srno'=>true,
      'hiddenfields'=>array('material_id'),
      'images'=>array(
                  'field'=>'material_image',
                  'path'=>'../uploads/',
                  'attributes'=>array('style'=>'width:100px;')
               ) 
   );

   $join=array(); 
   $fields=array(
      'material_id',
      'material_name',
      'material_image'
   );

   $users=$dao->selectAsTable($fields,'material as s',1,$join,$actions,$config);
    
   echo $users;
    
?>
             
            </table>
         </div>    
      </div><!-- End row -->
   </div><!-- End container -->
</div><!-- End container_gray_bg -->
</div>
    
    
