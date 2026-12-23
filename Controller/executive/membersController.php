<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../Model/executive/db.php";

if (
    !isset($_SESSION["loged_in"]) ||
    $_SESSION["loged_in"] !== true ||
    !isset($_SESSION["executive_id"])
) {
    header("Location: ../../pages/executive/login.php");
    exit();
}

$db = new Database();


if (!$db->isExecutiveActive((int) $_SESSION["executive_id"])) {
    session_unset();
    session_destroy();
    header("Location: ../../pages/executive/login.php");
    exit();
}

$ClubID = (int) ($_SESSION["club_id"] ?? 0);
$ValidRoles = ["Executive", "Coordinator", "Volunteer", "General Member"];

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $Action = $_POST["action"] ?? "";

   
    if ($Action === "approve_exec") {
        $AccountID = (int) ($_POST["account_id"] ?? 0);
        if ($AccountID > 0 && $db->updateAccountStatus("Executive", $AccountID, "Active")) {
            $_SESSION["exec_msg"] = "Executive account approved!";
        } else {
            $_SESSION["exec_msg"] = "Failed to approve account.";
        }
    }

    
    elseif ($Action === "change_role") {
        $MembershipID = (int) ($_POST["membership_id"] ?? 0);
        $NewRole = trim($_POST["new_role"] ?? "");

        if ($MembershipID > 0 && in_array($NewRole, $ValidRoles, true)) {
            $db->updateMemberRole($MembershipID, $ClubID, $NewRole);
            $_SESSION["role_msg"] = "Member role updated!";
        }
    }

    header("Location: ../../pages/executive/members.php");
    exit();
}

$ExecMsg = $_SESSION["exec_msg"] ?? "";
$RoleMsg = $_SESSION["role_msg"] ?? "";
unset($_SESSION["exec_msg"], $_SESSION["role_msg"]);

$members = $db->getClubMembers($ClubID);

$pendingExecs = array_filter($db->getAllAccounts("Pending"), function ($acc) {
    return $acc["role"] === "Executive";
});

function getRolePillClass($role)
{
    if ($role === "Executive") return "role-exec";
    if ($role === "Coordinator") return "role-coordinator";
    if ($role === "Volunteer") return "role-volunteer";
    return "role-member";
}
?>