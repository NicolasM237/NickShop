
<?php  

include('includes/header.php');
include('../middle/adminmiddle.php');
?>


<div class="container">
    <div class="rows">
         <div class="col-md-12">
              <div class="card">
                <div class="card-head">
                         <h4>  categories </h4>           
                 </div>
                 <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Image</th>
                                <th>Status</th>
                                <th>Edit</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $category = getALL("categories");

                                if(mysqli_num_rows($category) > 0 )
                                {
                                     foreach($category as $item) 
                                     {
                                        ?>
                                      <tr>
                                         <td> <?= $item['id']; ?></td>
                                         <td> <?= $item['name']; ?></td>
                                         <td> 
                                  <!--        <img src="data:uploads/jpg;charset=utf8;base64,<?php echo base64_encode($row['image']); ?>" />  -->
                                            <img src="./uploads/<?=$item['image']; ?>" width="50px" height="50px" alt="<?= $item['image']; ?>">
                                         </td>
                                         <td> 
                                            <?= $item['status'] == '0'? "Visible": "Hidden" ?>
                                        </td>
                                         <td>
                                            <a href="#" class="btn btn-primary">Edit</a>
                                         </td>
                                      </tr>

                                        <?php
                                        
                                     }   
                                }
                                else
                                {
                                    echo "No records found";
                                }
                            
                            ?>
                           
                        </tbody>
                    </table>
                 </div>
              </div>
          </div>
      </div>
 </div>

<?php  include('includes/footer.php'); ?>

