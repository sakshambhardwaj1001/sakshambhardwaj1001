<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $eid = $_POST["eid"];
    $ename = $_POST["ename"];
    $dob = $_POST["dob"];
    $designation = $_POST["designation"];
    $salary = $_POST["salary"];

    echo "<h3>Employee Details Received</h3>";
    echo "Employee ID: " . $eid . "<br>";
    echo "Employee Name: " . $ename . "<br>";
    echo "Date of Birth: " . $dob . "<br>";
    echo "Designation: " . $designation . "<br>";
    echo "Salary: " . $salary . "<br>";
}
?>
