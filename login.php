<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <title>Login</title>
</head>
<body>
     <?php include('navbar.php'); ?>

    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="row w-100 justify-content-center">
            <div class="col-lg-3 col-md-6 col-sm-12">
                <form action="home.html" method="post">
                    <div class="form-group">
                        <label for="">User Name</label>
                        <input type="text" class="form-control" placeholder="Username">
                    </div>
                    
                    <div class="form-group mt-3 mb-3">
                        <label for="">Password</label>
                        <input type="password" class="form-control" placeholder="Password">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a type="button" class="btn btn-default" href="index.html">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>