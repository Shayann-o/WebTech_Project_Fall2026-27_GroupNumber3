
<?php

require_once __DIR__ . "/../../Model/member/db.php";

$db = new Database();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["checkStudentID"]))
{
    $StudentID = trim($_POST["StudentID"] ?? "");

    $pattern = '/^(?:[01]\d|2[0-6])-\d{5}-[1-3]$/';

    if ($StudentID == "")
    {
        echo "";
    }
    else if (!preg_match($pattern, $StudentID))
    {
        echo "Enter a Valid Student ID (e.g, 22-12345-1)";
    }
    else if ($db->studentIdExists($StudentID))
    {
        echo "Student ID Already Registered";
    }
    else
    {
        echo "Student ID Available";
    }
}

?>
