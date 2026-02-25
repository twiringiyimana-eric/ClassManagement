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
                    <td>Logout</td>
                </tr>
            </table>
        </div>
           <div class="main-contents">
                 <h1 style="text-align:center">Classes Portal</h1>
                    <hr>
                    <form method="POST" align="center">
                        <label for="">Students</label>
                        <input type="text" name="student" id="">
                        <label for="">Courses</label>
                        <input type="text" name="courses" id="">
                        <label for="">Marks</label>
                        <input type="text" name="marks" id="">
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
                     <h1 align="center">View Class</h1>
                     <table border="1" width="90%" align="center"cellpadding="10"cellspacing="0">
                        <tr>
                            <td>Fname</td>
                            <td>Lname</td>
                            <td>Courses</td>
                            <td>Marks</td>
                            <td>Decision</td>
                        </tr>
                        <tr>
                            


                        
                        
                        
                     </table>
           </div>
    </div>
</body>
</html>