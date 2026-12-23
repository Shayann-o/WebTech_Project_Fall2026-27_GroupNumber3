<?php

class Database
{
	private $host = "localhost";
	private $user = "clubkit_user";
	private $pass = "clubkit123";
	private $dbname = "clubkit";

	private $conn;

	public function __construct()
	{
		$this->conn = new mysqli(
			$this->host,
			$this->user,
			$this->pass,
			$this->dbname,
		);

		if ($this->conn->connect_error) {
			die("Database Connection Failed: " . $this->conn->connect_error);
		}

		$this->conn->set_charset("utf8mb4");
	}

	public function __destruct()
	{
		if ($this->conn) {
			$this->conn->close();
		}
	}

	public function getClubs()
	{
		$sql = "SELECT id, club_name FROM clubs ORDER BY club_name";

		$result = $this->conn->query($sql);

		return $result->fetch_all(MYSQLI_ASSOC);
	}

	public function clubExists($clubId)
	{
		$sql = "SELECT id FROM clubs WHERE id = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $clubId);
		$stmt->execute();

		$result = $stmt->get_result();
		$exists = $result->num_rows > 0;

		$stmt->close();

		return $exists;
	}

	public function getClubNameById($clubId)
	{
		$sql = "SELECT club_name FROM clubs WHERE id = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $clubId);
		$stmt->execute();

		$row = $stmt->get_result()->fetch_assoc();
		$stmt->close();

		return $row ? $row["club_name"] : "";
	}

	// Check whether an email is already registered
	public function userExists($email)
	{
		$sql = "SELECT id FROM members WHERE email = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("s", $email);
		$stmt->execute();
		$stmt->store_result();

		$exist = $stmt->num_rows > 0;

		$stmt->close();

		return $exist;
	}

	// Check whether a student ID is already registered
	public function studentIdExists($studentId)
	{
		$sql = "SELECT id FROM members WHERE student_id = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("s", $studentId);
		$stmt->execute();
		$stmt->store_result();

		$exist = $stmt->num_rows > 0;

		$stmt->close();

		return $exist;
	}

	public function emailExistsForOther($email, $memberId)
	{
		$sql = "SELECT id FROM members WHERE email = ? AND id != ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("si", $email, $memberId);
		$stmt->execute();
		$stmt->store_result();

		$exist = $stmt->num_rows > 0;

		$stmt->close();

		return $exist;
	}

	public function studentIdExistsForOther($studentId, $memberId)
	{
		$sql = "SELECT id FROM members WHERE student_id = ? AND id != ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("si", $studentId, $memberId);
		$stmt->execute();
		$stmt->store_result();

		$exist = $stmt->num_rows > 0;

		$stmt->close();

		return $exist;
	}

	// Ensure member has a club_memberships record when linked to a club
	public function ensureClubMembership($memberId, $clubId)
	{
		if (empty($clubId)) {
			return true;
		}

		$checkSql = "SELECT id FROM club_memberships WHERE member_id = ? AND club_id = ?";
		$stmt = $this->conn->prepare($checkSql);
		$stmt->bind_param("ii", $memberId, $clubId);
		$stmt->execute();
		$stmt->store_result();
		$alreadyMember = $stmt->num_rows > 0;
		$stmt->close();

		if ($alreadyMember) {
			return true;
		}

		$maxResult = $this->conn->query("SELECT COALESCE(MAX(id), 0) AS max_id FROM club_memberships");
		$maxRow = $maxResult->fetch_assoc();
		$nextNum = 1001 + (int) $maxRow["max_id"];

		while (true) {
			$clubMemberId = "CM-" . $nextNum;
			$dupStmt = $this->conn->prepare("SELECT id FROM club_memberships WHERE club_member_id = ?");
			$dupStmt->bind_param("s", $clubMemberId);
			$dupStmt->execute();
			$dupStmt->store_result();
			$taken = $dupStmt->num_rows > 0;
			$dupStmt->close();

			if (!$taken) {
				break;
			}
			$nextNum++;
		}

		$insertSql = "INSERT INTO club_memberships
            (member_id, club_id, club_member_id, `current_role`, status)
            VALUES (?, ?, ?, 'General Member', 'Active')";

		$insertStmt = $this->conn->prepare($insertSql);
		$insertStmt->bind_param("iis", $memberId, $clubId, $clubMemberId);
		$result = $insertStmt->execute();
		$insertStmt->close();

		return $result;
	}

	// Register a new member
	public function registerMember($data)
	{
		$sql = "INSERT INTO members
            (full_name, student_id, email, phone, department,
             semester, club_id, areas_of_interest, registration_reason, password_hash)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

		$stmt = $this->conn->prepare($sql);

		$hashedPassword = password_hash($data["password"], PASSWORD_DEFAULT);
		$clubId = (int) $data["club_id"];

		$stmt->bind_param(
			"ssssssisss",
			$data["full_name"],
			$data["student_id"],
			$data["email"],
			$data["phone"],
			$data["department"],
			$data["semester"],
			$clubId,
			$data["areas_of_interest"],
			$data["registration_reason"],
			$hashedPassword,
		);

		$success = $stmt->execute();
		$memberId = $this->conn->insert_id;
		$stmt->close();

		if ($success && $memberId > 0 && $clubId > 0) {
			$this->ensureClubMembership($memberId, $clubId);
		}

		return $success;
	}

	// Get member details for login
	public function getMemberByEmail($email)
	{
		$sql = "SELECT
                m.id,
                m.full_name,
                m.student_id,
                m.email,
                m.phone,
                m.department,
                m.semester,
                m.club_id,
                m.areas_of_interest,
                m.password_hash,
                m.account_status,
                c.club_name
            FROM members m
            LEFT JOIN clubs c ON m.club_id = c.id
            WHERE m.email = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("s", $email);
		$stmt->execute();

		$result = $stmt->get_result();
		$member = $result->fetch_assoc();

		$stmt->close();

		return $member;
	}

	public function isMemberActive($memberId)
	{
		$sql = "SELECT id FROM members WHERE id = ? AND account_status = 'Active'";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $memberId);
		$stmt->execute();
		$stmt->store_result();

		$active = $stmt->num_rows > 0;
		$stmt->close();

		return $active;
	}

	public function getMemberById($memberId)
	{
		$sql = "SELECT
                m.id,
                m.full_name,
                m.student_id,
                m.email,
                m.phone,
                m.department,
                m.semester,
                m.club_id,
                m.areas_of_interest,
                m.registration_reason,
                c.club_name
            FROM members m
            LEFT JOIN clubs c ON m.club_id = c.id
            WHERE m.id = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $memberId);
		$stmt->execute();

		$result = $stmt->get_result();
		$member = $result->fetch_assoc();

		$stmt->close();

		return $member;
	}

	public function getMemberMemberships($memberId)
	{
		$sql = "SELECT
                cm.club_member_id,
                cm.`current_role`,
                cm.status,
                c.club_name
            FROM club_memberships cm
            JOIN clubs c ON cm.club_id = c.id
            WHERE cm.member_id = ?
            ORDER BY cm.id ASC";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $memberId);
		$stmt->execute();

		$result = $stmt->get_result();
		$memberships = $result->fetch_all(MYSQLI_ASSOC);

		$stmt->close();

		return $memberships;
	}

	// Update member profile
	public function updateMemberProfile($memberId, $data)
	{
		$sql = "UPDATE members
            SET student_id = ?,
                full_name = ?,
                email = ?,
                phone = ?,
                department = ?,
                semester = ?,
                club_id = ?,
                areas_of_interest = ?
            WHERE id = ?";

		$stmt = $this->conn->prepare($sql);
		$clubId = (int) $data["club_id"];

		$stmt->bind_param(
			"ssssssisi",
			$data["student_id"],
			$data["full_name"],
			$data["email"],
			$data["phone"],
			$data["department"],
			$data["semester"],
			$clubId,
			$data["areas_of_interest"],
			$memberId,
		);

		$success = $stmt->execute();
		$stmt->close();

		if ($success && $clubId > 0) {
			$this->ensureClubMembership($memberId, $clubId);
		}

		return $success;
	}

	// Club Applications
	public function applicationExists($memberId, $clubId)
	{
		$sql = "SELECT id FROM club_applications WHERE member_id = ? AND club_id = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("ii", $memberId, $clubId);
		$stmt->execute();
		$stmt->store_result();

		$exist = $stmt->num_rows > 0;

		$stmt->close();

		return $exist;
	}

	public function saveClubApplication($data)
	{
		$sql = "INSERT INTO club_applications
            (member_id, club_id, skills, preferred_position,
             other_clubs, previous_experience, terms_accepted)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

		$stmt = $this->conn->prepare($sql);
		$termsAccepted = 1;

		$stmt->bind_param(
			"iissssi",
			$data["member_id"],
			$data["club_id"],
			$data["skills"],
			$data["preferred_position"],
			$data["other_clubs"],
			$data["previous_experience"],
			$termsAccepted,
		);

		$success = $stmt->execute();
		$stmt->close();

		return $success;
	}

	public function getMemberApplications($memberId)
	{
		$sql = "SELECT
                ca.preferred_position,
                ca.status,
                ca.applied_at,
                c.club_name
            FROM club_applications ca
            JOIN clubs c ON ca.club_id = c.id
            WHERE ca.member_id = ?
            ORDER BY ca.applied_at DESC";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $memberId);
		$stmt->execute();

		$result = $stmt->get_result();
		$applications = $result->fetch_all(MYSQLI_ASSOC);

		$stmt->close();

		return $applications;
	}

	// Member Schedules
	public function getMemberSchedule($memberId)
	{
		$sql = "SELECT * FROM member_schedules WHERE member_id = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $memberId);
		$stmt->execute();

		$result = $stmt->get_result();
		$schedule = $result->fetch_assoc();

		$stmt->close();

		return $schedule;
	}

	public function getMemberScheduleDays($scheduleId)
	{
		$sql = "SELECT available_day FROM member_schedule_days WHERE schedule_id = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $scheduleId);
		$stmt->execute();

		$result = $stmt->get_result();
		$days = [];

		while ($row = $result->fetch_assoc()) {
			$days[] = $row["available_day"];
		}

		$stmt->close();

		return $days;
	}

	public function saveMemberSchedule($memberId, $data, $days)
	{
		$existing = $this->getMemberSchedule($memberId);
		$hasJob = $data["has_part_time_job"] ? 1 : 0;

		if ($existing) {
			$scheduleId = (int) $existing["id"];

			$sql = "UPDATE member_schedules
                SET class_days = ?,
                    class_time = ?,
                    available_time = ?,
                    has_part_time_job = ?,
                    job_details = ?
                WHERE member_id = ?";

			$stmt = $this->conn->prepare($sql);
			$stmt->bind_param(
				"sssisi",
				$data["class_days"],
				$data["class_time"],
				$data["available_time"],
				$hasJob,
				$data["job_details"],
				$memberId,
			);
			$success = $stmt->execute();
			$stmt->close();

			if (!$success) {
				return false;
			}
		} else {
			$sql = "INSERT INTO member_schedules
                (member_id, class_days, class_time, available_time,
                 has_part_time_job, job_details)
                VALUES (?, ?, ?, ?, ?, ?)";

			$stmt = $this->conn->prepare($sql);
			$stmt->bind_param(
				"isssis",
				$memberId,
				$data["class_days"],
				$data["class_time"],
				$data["available_time"],
				$hasJob,
				$data["job_details"],
			);
			$success = $stmt->execute();
			$scheduleId = $this->conn->insert_id;
			$stmt->close();

			if (!$success || $scheduleId <= 0) {
				return false;
			}
		}

		$delStmt = $this->conn->prepare("DELETE FROM member_schedule_days WHERE schedule_id = ?");
		$delStmt->bind_param("i", $scheduleId);
		$delStmt->execute();
		$delStmt->close();

		$dayStmt = $this->conn->prepare(
			"INSERT INTO member_schedule_days (schedule_id, available_day) VALUES (?, ?)",
		);

		foreach ($days as $day) {
			$dayStmt->bind_param("is", $scheduleId, $day);
			$dayStmt->execute();
		}

		$dayStmt->close();

		return true;
	}

	// Event Feedback & Event Visibility
	// Listing/history allows Scheduled and Completed events only
	// (never Pending Approval, Rejected, or Cancelled).
	public function getEvents()
	{
		$sql = "SELECT id, event_name, event_date, status
            FROM events
            WHERE status IN ('Scheduled', 'Completed')
            ORDER BY event_date DESC, id DESC";

		$result = $this->conn->query($sql);

		return $result->fetch_all(MYSQLI_ASSOC);
	}

	public function eventExists($eventId)
	{
		$sql = "SELECT id FROM events WHERE id = ? AND status IN ('Scheduled', 'Completed')";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $eventId);
		$stmt->execute();

		$result = $stmt->get_result();
		$exists = $result->num_rows > 0;

		$stmt->close();

		return $exists;
	}

	// Strictly Scheduled events allowed for registration
	public function getAvailableEvents()
	{
		$sql = "SELECT id, event_name, event_date, event_time, venue
            FROM events
            WHERE status = 'Scheduled'
            ORDER BY event_date ASC, event_time ASC, id DESC";

		$result = $this->conn->query($sql);

		return $result->fetch_all(MYSQLI_ASSOC);
	}

	public function isEventAvailable($eventId)
	{
		$sql = "SELECT id FROM events WHERE id = ? AND status = 'Scheduled'";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $eventId);
		$stmt->execute();

		$result = $stmt->get_result();
		$available = $result->num_rows > 0;

		$stmt->close();

		return $available;
	}

	public function feedbackExists($memberId, $eventId)
	{
		$sql = "SELECT id FROM event_feedback WHERE member_id = ? AND event_id = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("ii", $memberId, $eventId);
		$stmt->execute();
		$stmt->store_result();

		$exist = $stmt->num_rows > 0;

		$stmt->close();

		return $exist;
	}

	public function saveEventFeedback($data)
	{
		$sql = "INSERT INTO event_feedback
            (member_id, event_id, experience_rating,
             organization_rating, suggestions, attend_again)
            VALUES (?, ?, ?, ?, ?, ?)";

		$stmt = $this->conn->prepare($sql);

		$stmt->bind_param(
			"iiiiss",
			$data["member_id"],
			$data["event_id"],
			$data["experience_rating"],
			$data["organization_rating"],
			$data["suggestions"],
			$data["attend_again"],
		);

		$success = $stmt->execute();
		$stmt->close();

		return $success;
	}

	public function getConnection()
	{
		return $this->conn;
	}
}

?>
