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
                     
                  <th>Tshirt type Id</th>
                  <th>Service Name</th>
                  <th>Tshirt type Name</th>
                  <th>Tshirt type Image</th>
                    
                  <th>EDIT/DELETE</th>
                         
               </tr>
<?php
    
   $actions=array(
      'edit'=>array('label'=>'Edit','link'=>'edit_tshirt.php','params'=>array('id'=>'tshirt_id'),'attributes'=>array('class'=>'btn btn-success')),
      'delete'=>array('label'=>'Delete','link'=>'edit_tshirt.php','params'=>array('id'=>'tshirt_id'),'attributes'=>array('class'=>'btn btn-success'))
   );

   $config=array(
      'srno'=>true,
      'hiddenfields'=>array('tshirt_id'),
      'images'=>array(
                  'field'=>'tshirt_image',
                  'path'=>'../uploads/',
                  'attributes'=>array('style'=>'width:100px;')
               ) 
   );

   $join=array(); 
   $fields=array(
      'tshirt_id',
      'service_name',
      'tshirt_name',
      'tshirt_image'
   );
   $join=array(
      'services as s'=>array('s.service_id=t.service_id','join'),
   );
   $fields=array('tshirt_id','s.service_name','tshirt_name','tshirt_image');


   $users=$dao->selectAsTable($fields,'t_shirt as t',1,$join,$actions,$config);
    
   echo $users;
    
?>
             
            </table>
         </div>    
      </div><!-- End row -->
   </div><!-- End container -->
</div><!-- End container_gray_bg -->
</div>
    
