<?php 
include("header.php"); 
include("db.php"); 
?>

<?php 
     if(isset($_GET["id"])){
        $id = $_GET["id"];
    
        $query = "SELECT * FROM students where `id` = '$id'" ;
        $result = mysqli_query($connect, $query);

        if (!$result) {
            die("Query failed: " . mysqli_error($connect));
        }
        else{
        $row = mysqli_fetch_assoc($result);
       
     }
}

?>

        <?php 
    if(isset($_POST["update_students"])){  

    if(isset($_GET["id_new"])){
        $idnew = $_GET["id_new"];
    }

    $Name = $_POST["Name"];
    $Email = $_POST["Email"];
    $Password = $_POST["Password"];
    $Gender = $_POST["Gender"];
    $age = $_POST["age"];
    $Address = $_POST["Address"];
    $PhoneNumber = $_POST["PhoneNumber"];
    $Date = $_POST["Date"];
    $Image = $_FILES["Image"]["name"];
    $tempFile = $_FILES["Image"]["tmp_name"];
    if(!empty($Image)){
        move_uploaded_file($tempFile, "upload_images/".$Image);
    }
    else{
        $Image = $row['Image'];
    }
    $query = "UPDATE `students` 
              SET `Name` = '$Name',
                  `Email` = '$Email',
                  `Password`= '$Password',
                  `Gender`= '$Gender',
                  `Date`= '$Date',
                  `age` = '$age',
                  `Address`= '$Address',
                  `PhoneNumber`= '$PhoneNumber',
                  `Image` = '$Image'

              WHERE `id` = '$idnew'";

    $result = mysqli_query($connect, $query);

    if (!$result) {
        die("Query failed: " . mysqli_error($connect));
    }
    else{
        header("location:index.php?update_msg=Data has been updated successfully...");
    }
}
   

?>

<form action="update_page.php?id_new=<?php echo $id; ?>" 
      method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
    
    <div class="row">

        <div class="col-md-6 mb-3">
            <div class="form-group">
                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                <input type="text" id="name" name="Name" class="form-control" required
                pattern="^[A-Za-z\s]+$" placeholder="Enter your full name">
                <div class="invalid-feedback">Please enter a valid name (letters only)</div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="form-group">
                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" id="email" name="Email" class="form-control" required
                pattern="^[a-zA-Z.]+@[a-z0-9.-]+\.[a-z]{3,}$" placeholder="Enter your email">
                <div class="invalid-feedback">Please enter a valid email address</div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="form-group">
                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                <input type="password" id="password" name="Password" class="form-control" required
                pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&])[a-zA-Z\d!@#$%^&]{8,}$" 
                placeholder="Enter password">
                <div class="invalid-feedback">Password must be 8-10 chars with uppercase, lowercase, number & special char</div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="form-group">
                <label for="gender" class="form-label">Gender <span class="text-danger">*</span></label>
                <select id="gender" name="Gender" class="form-select" required>
                    <option value="">----Select Gender----</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>     
                </select>
                <div class="invalid-feedback">Please select your gender</div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="form-group">
                <label for="age" class="form-label">Age <span class="text-danger">*</span></label>
                <input type="number" name="age" class="form-control" value="<?php echo $row['age'] ?>" required
                min="18" max="50" placeholder="Enter age">
                <div class="invalid-feedback">Age must be between 18 and 50</div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="form-group">
                <label for="phone_number" class="form-label">Phone Number <span class="text-danger">*</span></label>
                <input type="tel" id="phone_number" name="PhoneNumber" class="form-control" 
                pattern="^[0-9]{10}$" required placeholder="Enter 10-digit phone number">
                <div class="invalid-feedback">Please enter a phone number</div>
            </div>
        </div>

        <div class="col-12 mb-3">
            <div class="form-group">
                <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                <input type="text" id="address" name="Address" class="form-control" required
                placeholder="Enter your address">
                <div class="invalid-feedback">Please enter your address</div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="form-group">
                <label for="date" class="form-label">Date <span class="text-danger">*</span></label>
                <input type="date" id="date" name="Date" class="form-control" 
                value="<?php echo date('Y-m-d') ?>" required>
                <div class="invalid-feedback">Please select a date</div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="form-group">
                <label for="file" class="form-label">Upload Profile</label>
                <?php if(!empty($row['Image'])) {?>
                <div class="mb-2">
                    <img src="upload_images/<?php echo $row['Image']; ?>" alt="" width="70" height="70" class="rounded border">
                </div>
                <?php }?>
                <input type="file" id="Image" name="Image" class="form-control"
                accept=".jpg, .jpeg, .png, .gif">
                <small class="text-muted">Allowed File Type: jpg, jpeg, png, gif</small>
            </div>
        </div>

        <div class="col-12 mt-3">
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="submit" class="btn btn-success" name="update_students">UPDATE</button>
            </div>
        </div>
    </div>
</form>




<?php include("footer.php"); ?>