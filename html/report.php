
<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
        <link rel="stylesheet" href="../css/style.css">
    </head>

    <body>
        <header>
            <div class="container-fluid p-3 bg-dark text-white m-0">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="fw-bold ps-4">Dashboard</h3>
                    </div>
                    <div class="col-sm-6 d-flex justify-content-end pe-5" >
                        <p>username<p>
                    </div>
                </div>
            </div>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-2 bg-dark text-white">
                        <ul class="nav flex-column pb-5 pt-5 text-center">
                            <li class="nav-item pt-1 pb-1"><a href="dashboard.php" class="nav-link text-white">Your Profile</a></li>
                            <li class="nav-item pt-1 pb-1"><a href="blog_post.php" class="nav-link text-white">Blog Post</a></li>
                            <li class="nav-item pt-1 pb-1"><a href="report.php" class="nav-link text-white">Report</a></li>
                            <li class="nav-item pt-1 pb-1"><a href="" class="nav-link text-white">notifications</a></li>
                            <li class="nav-item pt-1 pb-1"><a href="combobox.php" class="nav-link text-white">user report</a></li>
                            <li class="nav-item pt-5 pb-1"><a href="logout.php" class="btn btn-light">Log out</a></li>
                        </ul>
                    </div>
                    <div class="col-sm-10">
             <div class="container shadow p-5">
                            <h4 class="text-center fw-bold p-2">Report</h4>
                                <table class="table" border="2">
                                    <thead>
                                        <tr>
                                            <th scope="col">id</th>
                                            <th scope="col">name</th>
                                            <th scope="col">image</th>
                                            <th scope="col">Information</th>
                                        </tr>
                                    </thead>
                                    <tbody>
<?php
$servername="localhost";
$username="root";
$db="trees_db";
$pass="";
$conn=new mysqli($servername,$username,$pass,$db);
$sql="SELECT * from blog_table";
$result=mysqli_query($conn,$sql);
while($data=mysqli_fetch_array($result)){

?>
                                        <tr class="">
                                            <td scope="row"><?php echo $data[0] ?></td>
                                            <td><?php echo $data[2] ?></td>
                                            <td><img src="<?php echo "../images/".$data[3] ?>" width="100px" alt=""></td>
                                            <td><?php echo $data[4] ?></td>
                                        </tr>
                                        
                                    </tbody>
                                
<?php 
}
?>
                            </table>
                            
                        </div>
                    </div>
                </div>
            </div>

        </header>
        <main></main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Libraries -->
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
