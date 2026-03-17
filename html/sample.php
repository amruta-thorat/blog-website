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
        <script src="https://kit.fontawesome.com/3ba36d107d.js" crossorigin="anonymous"></script>
        <style>
            .col-sm-2{
                height: 100vh;
            }
        </style>
    </head>

    <body>
        <div class="container-fluid bg-black text-white p-4">
    
    <div class="row">
        <div class="col-sm-6">
            <h1>Dashboard</h1>
        </div>
        <div class="col-sm-6  d-flex justify-content-end pe-4 fs-4 pt-2">
        <i class="fa-solid fa-circle-user fs-3 pt-1 p-2"></i>
        <p>Sharda</p></div>
    </div>
</div>
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-2 bg-black p-3">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link text-white p-3 fs-4" href="profile.php">Profile</a>
                </li>
                    <li class="nav-item">
                    <a class="nav-link text-white p-3 fs-4" href="dashboard.php">Blog Post</a>
                </li>
                <li  class="nav-item">
                    <a class="nav-link text-white p-3 fs-4" href="report.php">Report</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white p-3 fs-4" href="notification.php">Notification</a>
                </li>
            </ul>
        </div>
        <div class="col-sm-10">
            <div class=" container shadow mt-3 h-100">
                <h2 class="fw-blod text-center">Report</h2>
                <table class="table"> 
                   <thead class="border-black"> 
                        <tr>
                            <th>id</th>
                            <th>name</th>
                            <th>image</th>
                            <th>information</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $username="root";
                    $servername="localhost";
                    $db="trees_db";
                    $password="";
                    $conn=new mysqli($servername, $username, $password, $db);
                    $sql="select * from blog_table";
                    $result=mysqli_query($conn,$sql);
                    while($abc=mysqli_fetch_array($result)){
                    ?>
                        <tr>
                            <td>
                                <?php
                                echo $abc[0];
                                ?>
                            </td>
                            <td>
                            <?php
                                echo $abc[2];
                                ?>
                            </td>
                            <td><img src=" <?php echo "../images/".$abc[3]; ?>" alt="" class="img-thumbnail" width="150">
                           </td>
                            <td>
                            <?php
                                echo $abc[4];
                                ?>
                            </td>
                        </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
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