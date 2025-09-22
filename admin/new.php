<?php
session_start();
include("../db.php");
if(isset($_GET["success"]))
{
  echo "new post published";
}
?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="admin.css">
    <title>Admin Blog</title>
  </head>
  <body>
     <nav class="navbar navbar-expand-lg navbar-light mynav">
  <a class="navbar-brand" href="index.php"><img width="100px" src="../img/images.png"></a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
    <div class="navbar-nav">
      <a class="nav-item nav-link active" href="post.php">Posts <span class="sr-only">(current)</span></a>
      <a class="nav-item nav-link active" href="new.php">New</a>
      
    </div>
  </div>
</nav>
    <div class="container">
        <form>
            <div class="form-group">
                <label>Post Title</label>
                <input type="text" class="form-control" name="title">
            </div>
            <div class="form-group">
                <label>Content</label>
                <textarea class="form-control" rows="3" name="content"></textarea>
            </div>
            <input type="submit" class="btn btn-primary" name="submit" value="Publish">
        </form>
    </div>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
  </body>
</html>
<?php
if(isset($_GET["submit"]))//يعني لما تنضغط الكبسة 
{
$title = $_GET["title"];
$content = $_GET["content"];
if($title =="" && $content == "")
{
  echo "you didnt write anything";
}
else{
$sql = "INSERT INTO posts (title, content) Values ('".$title."', '".$content."')";
if(!mysqli_query($conn, $sql))
{
    echo "something went wrong!";
}else{
    header("Location: new.php?success");
}
}

}

?>
