<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <div class="menu" style="display: flex;">
             <h2>Admin panel</h2>
            <table  border=0 width="70%" align="center" cellpadding="0"cellspacing="10">
                <tr>
                    <td>Home</td>
                    <td><a href="student.php">Students</a></td>
                    <td><a href="courses.php">Courses</a></td>
                     <td><a href="classes.php">Classes</a></td>
                    <td><a href="marks.php">Marks</a></td>
                    <td>L
                        ogout</td>
                </tr>
            </table>
        </div>
           <div class="main-contents">
                 <h1 style="text-align:center">STUDENT'S PORTAL</h1>
                    <hr>
                    <form method="POST" align="center">
                        <label for="">Firstname</label>
                        <input type="text" name="Fname" id="">
                        <label for="">Lastname</label>
                        <input type="text" name="Lname" id="">
                        <label for="">Class</label>
                        <input type="text" name="Class" id="">
                        <input type="submit" name="submit" value="Add">
                        <?php
                        include'connectipn.php';
                        if(isset($_POST['submit'])){
                        $fname=$_POST['Fname'];
                        $lname=$_POST['Lname'];
                        $class=$_POST['Class'];
                        $insert=mysqli_query($con,"insert into student  values('','$fname','$lname','$class')");
                        if($insert){
                           echo "<script>alert('Student added successful')</script>";
                          echo "<script>location.href='student.php'</script>";

                        }else{
                                                     echo "<script>alert('Record Failed')</script>";
  
                        }
                        }
                        
                        ?>


                    </form>
                     <hr>
                     <h1 align="center">View Students</h1>
                     <table border="1" width="90%" align="center"cellpadding="10"cellspacing="0">
                        <tr>
                            <td>Fname</td>
                            <td>Lname</td>
                            <td>Class</td>
                            <td>Edit</td>
                            <td>Delete</td>
                        </tr>
                        <tr>
                            <?php
                            include'connectipn.php';
                            $query=mysqli_query($con,"select * from student");
                            while($row=mysqli_fetch_array($query)){                                                
                            
                            ?>
                            <td><?php echo $row['Fname']?></td>
                          <td><?php echo $row['Lname']?></td>
                         <td><?php echo $row['Class']?></td>
                        <td><a href="">Edit</a></td>
                        <td><a href="">Delete</a></td>



                        </tr>
                        <?php
                        }
                        
                        ?>
                     </table>
           </div>
    </div>
</body>
</html>