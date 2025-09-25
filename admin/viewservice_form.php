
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
                    
                        <th>Service Id</th>
                        <th>Service Name</th>
                        <th>Service Image</th>

                        <th>EDIT/DELETE</th>
                 
                    </tr>
<?php
    
    $actions=array(
        'edit'=>array('label'=>'Edit','link'=>'edit_services.php','params'=>array('id'=>'service_id'),'attributes'=>array('class'=>'btn btn-success')),
        'delete'=>array('label'=>'Delete','link'=>'editstudents.php','params'=>array('id'=>'service_id'),'attributes'=>array('class'=>'btn btn-success'))
    );

    $config=array(
        'srno'=>true,
        'hiddenfields'=>array('service_id'),
        'images'=>array(
                    'field'=>'service_image',
                    'path'=>'../uploads/',
                    'attributes'=>array('style'=>'width:100px;')
                ) 
    );

    $join=array(); 

    $fields=array(
        'service_id',
        'service_name',
        'service_image'
    );

    $users=$dao->selectAsTable($fields,'services as s',1,$join,$actions,$config);
    
    echo $users;
                    
?>
             
                </table>
            </div>    
        </div><!-- End row -->
    </div><!-- End container -->
</div><!-- End container_gray_bg -->
</div>