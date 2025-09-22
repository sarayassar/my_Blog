<?php
session_start();
include("../db.php");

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
        <?php 
          $sql = "SELECT * FROM posts";
          $result = mysqli_query($conn, $sql);
          if(mysqli_num_rows($result) > 0)
          {
            while($row = mysqli_fetch_assoc($result))
            {
              echo "<div class='post'>";
                echo "<h4 class='title'>".$row["title"]."</h4><hr>".
                "<p class='content'>".$row["content"]."</p>";//من الداتا بيس اخدت للاسم
                ?>
                  <a href="post.php?delete=<?php echo $row["id"]; ?>" class="btn btn-danger">Delete</a>
                <?php
                echo "</div>";
              }
          }
     ?>
</div>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
  </body>
</html>
<?php
if(isset($_GET["delete"]))
{
  $delete = $_GET["delete"];
  $sql = "DELETE FROM posts WHERE id = '".$delete."' ";
  if(!mysqli_query($conn, $sql))
  {
    echo "there was a problem deleting a post!";
  }else{
    header("Location: post.php");
  }
}


?>

