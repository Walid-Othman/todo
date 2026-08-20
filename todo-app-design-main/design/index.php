<?php 
session_start();
?>
<?php
$conn = mysqli_connect('localhost','root','','todoapp');
if(!$conn){
    die(' error connection'. mysqli_connect_error());
} 
$sql="SELECT * FROM `taskes`";
$resolt = mysqli_query($conn,$sql);
// echo '<pre>';
// print_r(mysqli_fetch_assoc($resolt)); 
// echo'</pre>';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <title>Document</title>
</head>

<body>

  

    <div class="container">
        <div class="row">
            <div class="col-8 mx-auto">
                <form action="/handelers/store-task.php" method="POST" class="form border p-2 my-5">
                    <?php
                    if(isset( $_SESSION['success'])): ?>
                   <div class='alart alert-success text-center'>
                    <?php echo $_SESSION['success'];
                     unset( $_SESSION['success']); ?>
                   </div>
                   <?php endif;?>
                    <input type="text" name="title" class="form-control my-3 border border-success" placeholder="add new todo">
                    <input type="submit" value="Add" class="form-control btn btn-primary my-3 " placeholder="add new todo">
                </form>
            </div>
            <div class="col-12">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th   class="text-center">id</th>
                            <th   class="text-center">Task</th>
                            <!-- <th class="text-center">Update</th> -->
                            <th   class="text-center">Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $number = 1;
                         while($row = mysqli_fetch_assoc($resolt)): ?>
                            <tr>
                                <td   class="text-center">
                                   <?php 
                           echo $number;
                                    ?>
                                    </td>
                                <td   class="text-center"><?php echo $row['task'];?></td>
                                <!-- <td   class="text-center">
                                        <a href="/todo-app-design-main/handelers/update-task.php" class="btn btn-info"><i class="fa-solid fa-edit"></i> </a>
                                </td> -->
                                <td   class="text-center">
                                        <a href="/todo-app-design-main/handelers/delete-task.php?id=<?php echo $row['id']; ?>" class="btn btn-danger"><i class="fa-solid fa-trash-can"></i> </a>
                              
                                </td>
                            </tr>
                        <?php
                        $number++;
                     endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="script.js"></script>
</body>

</html>