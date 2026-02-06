<?php 

class employee{
    public $emp_name;
    public $emp_id;
    public $emp_designation;
    public function __construct($n,$i,$d)
{
     $this->emp_name=$n;
     $this->emp_id=$i;
     $this->emp_designation=$d;  
     echo"<br>object is created<br>";
}                                                                  // by sumit
public function display()                                         //05/02/2026
{
    echo"employee name:{$this->emp_name}<br>";
    echo"employee id:{$this->emp_id}<br>";
    echo"employee designation:{$this->emp_designation}<br><br>";
}
function __destruct()
{
   echo"<br>object is destroyed";
}
}

if(isset($_POST['submit']))
    {
        $emp_name=$_POST['emp_name'];
        $emp_id=$_POST['emp_id'];
        $emp_designation=$_POST['emp_designation'];
        $emp1=new employee($emp_name,$emp_id,$emp_designation);
        $emp1->display();
    }
   
/*$emp1=new employee("sumit",19,"nothing");
$n="sujay";
$i=100;
$d="trusty";
$emp2=new employee($n,$i,$d);
$emp1->display();
$emp2->display();
alka alka */
 ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="emp5.2.php" method="post">
     Employee name:<br>
     <input type ="text" name="emp_name"><br>
     Employee id:<br>
     <input type ="text" name="emp_id"><br>
     Employee designation:<br>
     <input type ="text" name="emp_designation"><br>
     <input type="submit" name="submit" value="submit"><br>
    </form>
</body>
</html>
