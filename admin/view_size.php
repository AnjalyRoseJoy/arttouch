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
                        
                     <th>size_id</th>
                     <th>size_name</th>
                    
                     <th>EDIT/DELETE</th>
                      
                  </tr>
<?php
    
   $actions=array(
      'edit'=>array('label'=>'Edit','link'=>'edit_size.php','params'=>array('id'=>'size_id'),'attributes'=>array('class'=>'btn btn-success')),
      'delete'=>array('label'=>'Delete','link'=>'edit_size.php','params'=>array('id'=>'size_id'),'attributes'=>array('class'=>'btn btn-success'))
    
   );

   $config=array(
      'srno'=>true,
      'hiddenfields'=>array('size_id')  
   );
   
   $join=array(); 
   $fields=array('size_id','size_name');

   $users=$dao->selectAsTable($fields,'size as s',1,$join,$actions,$config);
    
   echo $users;
    
?>
             
               </table>
            </div>    
         </div><!-- End row -->
      </div><!-- End container -->
   </div><!-- End container_gray_bg -->
</div>
    
