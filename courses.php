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
                    <td><a href="student.php">Student</a></td>
                    <td><a href="courses.php">Courses</a></td>
                <td><a href="classes.php">Classes</a></td>

                    <td><a href="marks.php">Marks</a></td>
                    <td>L
                        ogout</td>
                </tr>
            </table>
        </div>
           <div class="main-contents">
                 <h1 style="text-align:center">Courses Portal</h1>
                    <hr>
                    <form method="POST" align="center">
                        <label for="">CourseCode</label>
                        <input type="text" name="code" id="">
                        <label for="">CoursesName</label>
                        <input type="text" name="cname" id="">
                        <label for="">Credit</label>
                        <input type="text" name="credit" id="">
                        <input type="submit" name="submit" value="Add">
                        <?php
                        include'connectipn.php';
                        if(isset($_POST['submit'])){
                        $code=$_POST['code'];
                        $cname=$_POST['cname'];
                        $credit=$_POST['credit'];
                        $insert=mysqli_query($con,"insert into courses  values('','$code','$cname','$credit')");
                        if($insert){
                           echo "<script>alert('Student added successful')</script>";
                          echo "<script>location.href='courses.php'</script>";

                        }else{
                                                     echo "<script>alert('Record Failed')</script>";
  
                        }
                        }
                        
                        ?>


                    </form>
                     <hr>
                     <h1 align="center">View Courses</h1>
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
                            $query=mysqli_query($con,"select * from courses");
                            while($row=mysqli_fetch_array($query)){                                                
                            
                            ?>
                            <td><?php echo $row['CourseCode']?></td>
                          <td><?php echo $row['CoursesName']?></td>
                         <td><?php echo $row['Credit']?></td>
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