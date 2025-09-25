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
                        
                        <th>Color Id</th>
                        <th>Color Name</th>
                    
                        <th>EDIT/DELETE</th>
                     
                    </tr>
<?php
    
    $actions=array(
        'edit'=>array('label'=>'Edit','link'=>'edit_color.php','params'=>array('id'=>'color_id'),'attributes'=>array('class'=>'btn btn-success')),
        'delete'=>array('label'=>'Delete','link'=>'edit_color.php','params'=>array('id'=>'color_id'),'attributes'=>array('class'=>'btn btn-success'))
    
    );

    $config=array(
        'srno'=>true,
        'hiddenfields'=>array('color_id')
        
        
    );

   
    $join=array(); 
    $fields=array(
        'color_id',
        'color_name'
    );

    $users=$dao->selectAsTable($fields,'color as s',1,$join,$actions,$config);
    
    echo $users;
                    
?>
             
                </table>
            </div>        
        </div><!-- End row -->
    </div><!-- End container -->
</div><!-- End container_gray_bg -->
</div>