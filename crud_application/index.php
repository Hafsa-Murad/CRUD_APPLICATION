<?php
session_start();
include("header.php");
include("db.php");

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
?>

<div class="box1">
   <button class="btn btn-primary mb-3 mb-sm-0" data-toggle="modal" data-target="#exampleModalLong">
    <i class="fas fa-plus-circle mr-2"></i>Add Students
    </button>
    <h2>All Students</h2>
    </div>
    <div class="table-responsive" id="form-table">
    <table class="table table-hover table-bordered table-striped">
    <thead class="thead-dark">
        <tr>
            <th class="text-center">ID</th>
            <th class="text-center">NAME</th>
            <th class="text-center">Email</th>
            <th class="text-center">Password</th>
            <th class="text-center">Gender</th>
            <th class="text-center">Date of Birth</th>
            <th class="text-center">AGE</th>
            <th class="text-center">Address</th>
            <th class="text-center">Phone Number</th>
            <th class="text-center">Profile</th>
            <th class="text-center">UPDATE</th>
            <th class="text-center">DELETE</th>

        
        </tr>
    </thead>
    <tbody>
        <?php 
  
        $userProfile =  $_SESSION['username'];
        if($userProfile == true){

        }
        else{
            header("Location: login.php");
        }

        $query = "SELECT * FROM students";
        $result = mysqli_query($connect, $query);

        if (!$result) {
            die("Query failed: " . mysqli_error($connect));
        }
        else{
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>
            <td class="text-center"> <?php echo $row['id'] ?></td>
            <td class="text-center"><?php echo $row['Name'] ?></td>
            <td class="text-center"><?php echo $row['Email'] ?></td>
            <td class="text-center"><?php echo $row['Password'] ?></td>
            <td class="text-center"><?php echo $row['Gender'] ?></td>
            <td class="text-center"><?php echo $row['Date'] ?></td>
            <td class="text-center"><?php echo $row['age'] ?></td>
            <td class="text-center"><?php echo $row['Address'] ?></td>
            <td class="text-center"><?php echo $row['PhoneNumber'] ?></td>
            
            <td><img src="upload_images/<?php echo $row['Image']; ?>" width="80" height="80" style="border-radius:50%;"></td>
            <td><a href="update_page.php?id=<?php echo $row['id']; ?>" 
            class="btn btn-success">
            <i class="fas fa-edit"></i>Update</a></td>
            <td><a href="delete_page.php?id=<?php echo $row['id']; ?>"
             class="btn btn-danger">
             <i class="fas fa-trash"></i>DELETE</a></td>
        </tr>
        <?php }
 } ?>
    </tbody>
</table>
    <div class="messages mt-3">
    <?php 
    if(isset($_GET['message'])){
       echo'<h6 class="text-success">'.$_GET['message'].'</h6>';
    }
    ?>

    <?php 
    if(isset($_GET['insert_msg'])){
       echo'<h6 class="text-success">'.$_GET['insert_msg'].'</h6>';
    }
    ?> 

     <?php 
    if(isset($_GET['update_msg'])){
       echo'<h6 class="text-success">'.$_GET['update_msg'].'</h6>';
    }
    ?>
    <?php 
    if(isset($_GET['delete_msg'])){
       echo'<h6 class="text-danger">'.$_GET['delete_msg'].'</h6>';
    }
    ?>
    </div>

    <script>
    $(document).ready(function(){
        $("#add-btn").on("submit",function(e){
           e.preventDefault();
            var name = $("#name").val();
            var email = $("#email").val();
            var password = $("#password").val();
            var gender = $("#gender").val();
            var date = $("#date").val();
            var age   = $("#age").val();
            var address= $("#address").val();
            var phone_number = $("#phone_number").val();
            var formData = new FormData(this);

            $.ajax({
                url: "insert_app.php",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(response){
                    alert(response);
                },
                error: function(xhr, status, error){
                    console.error("Error: " + error);
                }
            });
        });
    });
    </script>

   


 <form action="insert_app.php" method="POST" id="my-form"
  enctype="multipart/form-data" >
<div class="modal fade" id="exampleModalLong" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">ADD STUDENTS</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
       
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="Name" class="form-control" required

                pattern="^[A-Za-z\s]+$" >
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="Email" class="form-control" required
                pattern="[a-zA-Z.]+@[a-z0-9.-]+\.[a-z]{3,}$" >
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="Password" class="form-control" required
                pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$"
                >
            </div>
            <div class="form-group">
                <label >Gender</label>
                <select id="gender" name="Gender" class="form-control" aria-label="Default select example"
                required>
                    <option value="">----Select Gender----</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>     
            </select>
            </div>
            <div class="form-group">
                <label for="age">Age</label>
                <input type="number" id="age" name="age" class="form-control" required 
                min="18" max="50" title="Please enter a valid age between 18 and 50">
            </div>
            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" id="address" name="Address" class="form-control" required
                 >
            </div>
            <div class="form-group">
                <label for="phone_number">PhoneNumber</label>
                <input type="number" id="phone_number" name="PhoneNumber" class="form-control" required 
                pattern="^\d{10}$" >
            </div>
             <div class="form-group">
                <label for="date">Date</label>
                <input type="date" id="date" name="Date" class="form-control" required
                max="<?php echo date('Y-m-d'); ?>" >
            </div>
          
            <div class="form-group">
                <label for="file">Upload Profile</label>
                <input type="file" id="Image" name="Image" class="form-control" required
                accept=".jpg, .jpeg, .png, .gif">
                <span class="help-block" >Allowed File Type: jpg, jpeg, png, gif</span>
            </div>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <input id="add-btn" type="submit" class="btn btn-success" name="submit" value="ADD">
      </div>
    </div>
    </div>
  </div>
</div>
</form>

    <div class="text-center text-md-right mt-4">
    <button class="btn btn-primary px-4 py-2" onclick="window.location.href='logout.php'">
   <i class="fas fa-sign-out-alt mr-2"></i> LOGOUT
    </button>
    </div>

<?php include("footer.php"); ?>
