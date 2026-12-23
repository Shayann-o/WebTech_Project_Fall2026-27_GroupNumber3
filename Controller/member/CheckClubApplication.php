
<?php

session_start();

require_once __DIR__ . "/../../Model/member/db.php";

if (
    !isset($_SESSION["logged_in"]) ||
    $_SESSION["logged_in"] !== true ||
    !isset($_SESSION["member_id"])
) {
    echo "Please Login Again";
    exit();
}

$db = new Database();

if (!$db->isMemberActive($_SESSION["member_id"])) {

    session_unset();
    session_destroy();

    echo "Your Account Is Not Active";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["checkClub"]))
{
    $MemberID = $_SESSION["member_id"];

    $ClubID = trim($_POST["club"] ?? "");

    if($ClubID == "")
    {
        echo "";
    }
    else if(!ctype_digit($ClubID) || !$db->clubExists((int)$ClubID))
    {
        echo "Invalid Club Selection";
    }
    else if($db->applicationExists($MemberID, (int)$ClubID))
    {
        echo "You Have Already Applied to This Club";
    }
    else
    {
        echo "You Can Apply to This Club";
    }
}
else
{
    echo "Invalid Request";
}

?>
