<?php 
include('header.php');
?>

        <main>
            <div class="container-fluid p-5">
                <div class="row">
                    <div class="col-sm-7">
                        <img src="../images/amezon.jpg" alt="" class="img-fluid">
                    </div>
                    <div class="col-sm-5">
                        <div class="rounded-3">
                            <div class="container-fluid py-5">
                                <h1 class="display-5 fw-bold">plant information</h1>
                                <p class="col-md-12 fs-5">
                                    Using a series of utilities, you can create this jumbotron, just
                                    like the one in previous versions of Bootstrap. Check out the
                                    examples below for how you can remix and restyle it to your liking.
                                </p>
                                <button class="btn btn-primary btn-lg" type="button">
                                    Example button
                                </button>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
            <hr>
 
            <div class="container">
                <div class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdrop" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="staticBackdropLabel">Registration Form</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body">
                        <form action="register_db.php" method="POST">
                            <div class="form-group">
                                <label for="">Customer Name</label>
                                <input type="text" class="form-control"  name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="">Customer Mobile no</label>
                                <input type="number" class="form-control" name="contact" required>
                            </div>
                             <div class="form-group">
                                <label for="">Customer Adress</label>
                                <input type="text" class="form-control" name="address" required>
                            </div>
                            <div class="form-group">
                                <label for="">Customer Email</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="">Customer password</label>
                                <input type="text" class="form-control mb-4" name="password" required>
                            </div>
                            <button class="btn btn-primary" type="submit" name="submit">Submit</button>
                        </form>
                      </div>
                       
                    </div>
                  </div>
                </div>
            </div>
            <div class="container">
                <div class="modal fade" id="login_page" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="login_page" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="staticBackdropLabel">Login Form</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body ">
                        <form action="login_db.php" method="post" class="p-3 text-center">
                            <div class="form-group ">
                                <input type="text" placeholder="Username" class="form-control p-2 m mt-2 mb-2" name="username">
                                </div>
                            <div class="form-group">  
                                <input type="text" placeholder="Password" class="form-control p-2 m mt-2 mb-4" name="password">
                            </div>
                            <button class="btn btn-primary p-2 ps-4 pe-4" type="submit"> log in</button>
                        </form>
                      </div>
                       
                    </div>
                  </div>
                </div>
                
            </div>
        </main> 
<div class="row">
<?php
$servername="localhost";
$username="root";
$db="trees_db";
$pass="";
$conn=new mysqli($servername,$username,$pass,$db);
$sql="SELECT * from blog_table";
$result=mysqli_query($conn,$sql);
for($j=0;$j<3;$j++){
while($data=mysqli_fetch_array($result))
{


?>
                    <div class="col-sm-4 p-4">
                        <div class="card text-center shadow h-100">
                            <div class="card-header fw-bold fs-2 border-0 bg-white"><?php echo $data[2] ;?></div>
                            <div class="card-body">
                                <img src="<?php echo "../images/".$data[3] ;?>" alt="" class="img-fluid">
                            </div>
                            <div class="card-footer border-0 bg-white p-4">
                                <button class="btn btn-primary text-white" type="button" data-bs-toggle="modal" data-bs-target="#model_<?php echo $data[2] ;?>">Explore Information</button>
                            </div>
                        </div>
                    </div>
                    <div class="modal" id="model_<?php echo $data[2] ;?>">
                <div class="modal-dialog" >
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title fw-bold"><?php echo $data[2] ;?></h2>
                            <button class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p><?php echo $data[4] ;?></p>
                        </div>
                    </div>
                </div>
            </div>
<?php
}
} 
?>

</div>

<?php 

include('footer.php');
?>