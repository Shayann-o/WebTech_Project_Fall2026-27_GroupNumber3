<?php
session_start();

require_once __DIR__ . "/../../../Model/member/db.php";

if (
	!isset($_SESSION["logged_in"]) ||
	$_SESSION["logged_in"] !== true ||
	!isset($_SESSION["member_id"])
) {
	header("Location: Login.php");
	exit();
}

$db = new Database();

// Live account status check
if (!$db->isMemberActive($_SESSION["member_id"])) {
	session_unset();
	session_destroy();
	header("Location: Login.php");
	exit();
}
$MemberID = $_SESSION["member_id"];
$Member = $db->getMemberById($MemberID);
$Clubs = $db->getClubs();

$Errors = $_SESSION["profile_errors"] ?? [];
$Old = $_SESSION["profile_old"] ?? [];
$Message = $_SESSION["profile_message"] ?? "";
$MessageType = $_SESSION["profile_message_type"] ?? "";

unset($_SESSION["profile_errors"]);
unset($_SESSION["profile_old"]);
unset($_SESSION["profile_message"]);
unset($_SESSION["profile_message_type"]);

$StudentIDValue = $Old["student_id"] ?? ($Member["student_id"] ?? "");
$NameValue = $Old["full_name"] ?? ($Member["full_name"] ?? "");
$EmailValue = $Old["email"] ?? ($Member["email"] ?? "");
$PhoneValue = $Old["phone"] ?? ($Member["phone"] ?? "");
$DepartmentValue = $Old["department"] ?? ($Member["department"] ?? "");
$SemesterValue = $Old["semester"] ?? ($Member["semester"] ?? "");
$ClubValue = $Old["club_id"] ?? ($Member["club_id"] ?? "");
$InterestValue = $Old["areas_of_interest"] ?? ($Member["areas_of_interest"] ?? "");

$Semesters = [
	"1st Semester",
	"2nd Semester",
	"3rd Semester",
	"4th Semester",
	"5th Semester",
	"6th Semester",
	"7th Semester",
	"8th Semester",
	"9th Semester",
	"10th Semester",
	"11th Semester",
	"12th Semester",
];

if ($SemesterValue !== "" && !in_array($SemesterValue, $Semesters, true)) {
	array_unshift($Semesters, $SemesterValue);
}
?>
<!doctype html>
<html>
	<head>
		<meta charset="UTF-8" />
		<title>Update Member Profile</title>

		<link rel="stylesheet" href="../../Design/member/member.css" />

		<script src="../../js/pages/member/update_profile.js"></script>
	</head>

	<body>
		<div class="register-container">
			<div class="register-header">
				<h1>Update Your Profile</h1>
				<p>Edit your personal and academic information</p>
			</div>

			<form
				action="../../../Controller/member/ProfileController.php"
				method="POST"
			>
				<fieldset class="application-form">
					<legend>Personal Information</legend>

					<div class="form-row">
						<div class="form-group">
							<label for="student-id">Student ID</label>

							<input
								type="text"
								id="student-id"
								name="student-id"
								placeholder="Enter student ID"
								value="<?= htmlspecialchars($StudentIDValue) ?>"
							/>
							<p id="StudentIDError" class="error-message"><?= htmlspecialchars($Errors["StudentIDError"] ?? "") ?></p>
						</div>

						<div class="form-group">
							<label for="name">Full Name</label>

							<input
								type="text"
								id="name"
								name="name"
								placeholder="Enter your full name"
								value="<?= htmlspecialchars($NameValue) ?>"
							/>
							<p id="NameError" class="error-message"><?= htmlspecialchars($Errors["NameError"] ?? "") ?></p>
						</div>
					</div>

					<div class="form-row">
						<div class="form-group">
							<label for="email">University Email</label>

							<input
								type="text"
								id="email"
								name="email"
								placeholder="Enter university email"
								value="<?= htmlspecialchars($EmailValue) ?>"
							/>
							<p id="EmailError" class="error-message"><?= htmlspecialchars($Errors["EmailError"] ?? "") ?></p>
						</div>

						<div class="form-group">
							<label for="phone">Phone Number</label>

							<input
								type="text"
								id="phone"
								name="phone"
								placeholder="Enter phone number"
								value="<?= htmlspecialchars($PhoneValue) ?>"
							/>
							<p id="PhoneError" class="error-message"><?= htmlspecialchars($Errors["PhoneError"] ?? "") ?></p>
						</div>
					</div>
				</fieldset>

				<br />

				<fieldset class="application-form">
					<legend>Academic Information</legend>

					<div class="form-row">
						<div class="form-group">
							<label for="department">Department</label>

							<select id="department" name="department">
								<option value="">Select Department</option>
								<?php foreach (["CSE", "EEE", "BBA", "English", "Other"] as $Dept): ?>
									<option value="<?= $Dept ?>" <?= $DepartmentValue === $Dept ? "selected" : "" ?>>
										<?= $Dept ?>
									</option>
								<?php endforeach; ?>
							</select>
							<p id="DepartmentError" class="error-message"><?= htmlspecialchars($Errors["DepartmentError"] ?? "") ?></p>
						</div>

						<div class="form-group">
							<label for="semester">Semester</label>

							<select id="semester" name="semester">
								<option value="">Select Semester</option>
								<?php foreach ($Semesters as $Sem): ?>
									<option value="<?= htmlspecialchars($Sem) ?>" <?= $SemesterValue === $Sem ? "selected" : "" ?>>
										<?= htmlspecialchars($Sem) ?>
									</option>
								<?php endforeach; ?>
							</select>
							<p id="SemesterError" class="error-message"><?= htmlspecialchars($Errors["SemesterError"] ?? "") ?></p>
						</div>
					</div>
				</fieldset>

				<br />

				<fieldset class="application-form">
					<legend>Club Information</legend>

					<div class="form-group">
						<label for="club">Club Name</label>

						<select id="club" name="club">
							<option value="">Select Club</option>
							<?php foreach ($Clubs as $club): ?>
								<option
									value="<?= $club["id"] ?>"
									<?= (string) $ClubValue === (string) $club["id"] ? "selected" : "" ?>>
									<?= htmlspecialchars($club["club_name"]) ?>
								</option>
							<?php endforeach; ?>
						</select>
						<p id="ClubError" class="error-message"><?= htmlspecialchars($Errors["ClubError"] ?? "") ?></p>
					</div>

					<div class="form-group">
						<label for="interest">Areas of Interest</label>

						<textarea
							id="interest"
							name="interest"
							placeholder="Enter your areas of interest"
						><?= htmlspecialchars($InterestValue) ?></textarea>
						<p id="InterestError" class="error-message"><?= htmlspecialchars($Errors["InterestError"] ?? "") ?></p>
					</div>
				</fieldset>

				<?php if ($Message != ""): ?>
					<p style="text-align: center; font-weight: bold; color: <?= $MessageType === "success" ? "green" : "red" ?>;">
						<?= htmlspecialchars($Message) ?>
					</p>
				<?php endif; ?>

				<br />

				<button type="submit" class="Submit_button">
					Update Profile
				</button>

				<button type="reset">Reset Changes</button>
			</form>

			<p class="bottom-text">
				<a href="member_dashboard.php">Back to Dashboard</a>
			</p>
		</div>
	</body>
</html>
