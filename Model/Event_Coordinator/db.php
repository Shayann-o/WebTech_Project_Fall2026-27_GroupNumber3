<?php

class Database
{
	private $host = "localhost";
	private $user = "root";
	private $pass = "";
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

	public function clubNameExists($clubName)
	{
		$sql = "SELECT id FROM clubs WHERE club_name = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("s", $clubName);
		$stmt->execute();

		$result = $stmt->get_result();
		$exists = $result->num_rows > 0;

		$stmt->close();

		return $exists;
	}

	public function coordinatorExists($email, $studentID)
	{
		$sql = "SELECT id FROM coordinators
                WHERE email = ? OR student_id = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("ss", $email, $studentID);
		$stmt->execute();
		$stmt->store_result();

		$exist = $stmt->num_rows > 0;

		$stmt->close();

		return $exist;
	}

	public function emailExists($email)
	{
		$sql = "SELECT id FROM coordinators WHERE email = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("s", $email);
		$stmt->execute();
		$stmt->store_result();

		$exist = $stmt->num_rows > 0;

		$stmt->close();

		return $exist;
	}

	public function studentIdExists($studentID)
	{
		$sql = "SELECT id FROM coordinators WHERE student_id = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("s", $studentID);
		$stmt->execute();
		$stmt->store_result();

		$exist = $stmt->num_rows > 0;

		$stmt->close();

		return $exist;
	}

	public function createCoordinator(
		$name,
		$studentID,
		$email,
		$phone,
		$department,
		$clubName,
		$position,
		$password,
	) {
		$hashPassword = password_hash($password, PASSWORD_DEFAULT);

		$sql = "INSERT INTO coordinators
                (full_name, student_id, email, phone, department,
                 club_name, position, password_hash)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

		$stmt = $this->conn->prepare($sql);

		$stmt->bind_param(
			"ssssssss",
			$name,
			$studentID,
			$email,
			$phone,
			$department,
			$clubName,
			$position,
			$hashPassword,
		);

		$success = $stmt->execute();

		$stmt->close();

		return $success;
	}

	public function loginCoordinator($email, $password)
	{
		$sql = "SELECT id, full_name, email, club_name, password_hash
                FROM coordinators
                WHERE email = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("s", $email);
		$stmt->execute();

		$Coordinator = $stmt->get_result()->fetch_assoc();

		$stmt->close();

		if (
			$Coordinator &&
			password_verify($password, $Coordinator["password_hash"])
		) {
			return $Coordinator;
		}

		return null;
	}

	public function createEvent(
		$coordinatorID,
		$eventName,
		$eventType,
		$eventDate,
		$eventTime,
		$venue,
		$participantLimit,
		$guestDetails,
		$description,
	) {
		$sql = "INSERT INTO events
                (coordinator_id, event_name, event_type,
                 event_date, event_time, venue,
                 participant_limit, guest_details, description)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

		$stmt = $this->conn->prepare($sql);

		$stmt->bind_param(
			"isssssiss",
			$coordinatorID,
			$eventName,
			$eventType,
			$eventDate,
			$eventTime,
			$venue,
			$participantLimit,
			$guestDetails,
			$description,
		);

		$success = $stmt->execute();

		$stmt->close();

		return $success;
	}

	public function coordinatorOwnsEvent($coordinatorID, $eventID)
	{
		$sql = "SELECT id FROM events WHERE id = ? AND coordinator_id = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("ii", $eventID, $coordinatorID);
		$stmt->execute();
		$stmt->store_result();

		$owns = $stmt->num_rows > 0;
		$stmt->close();

		return $owns;
	}

	public function createExpense(
		$coordinatorID,
		$eventID,
		$category,
		$amount,
		$expenseDate,
		$description,
		$receiptReference,
	) {
		if (!$this->coordinatorOwnsEvent($coordinatorID, $eventID)) {
			return false;
		}

		$sql = "INSERT INTO expense_reports
                (coordinator_id, event_id, category, amount,
                 expense_date, description, receipt_reference)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

		$stmt = $this->conn->prepare($sql);

		$stmt->bind_param(
			"iisdsss",
			$coordinatorID,
			$eventID,
			$category,
			$amount,
			$expenseDate,
			$description,
			$receiptReference,
		);

		$success = $stmt->execute();

		$stmt->close();

		return $success;
	}

	public function getExpenses($coordinatorID)
	{
		$sql = "SELECT
                er.id,
                er.category,
                er.amount,
                er.expense_date,
                er.description,
                er.receipt_reference,
                er.submitted_at,
                e.event_name
            FROM expense_reports er
            JOIN events e ON er.event_id = e.id
            WHERE er.coordinator_id = ?
            ORDER BY er.submitted_at DESC, er.id DESC";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $coordinatorID);
		$stmt->execute();

		$result = $stmt->get_result();
		$expenses = $result->fetch_all(MYSQLI_ASSOC);

		$stmt->close();

		return $expenses;
	}

	public function updateEventSchedule(
		$coordinatorID,
		$eventID,
		$newDate,
		$newTime,
		$newVenue,
		$reason,
	) {
		$sql = "INSERT INTO schedule_changes
                (coordinator_id, event_id, new_date,
                 new_time, new_venue, reason)
                SELECT ?, id, ?, ?, ?, ?
                FROM events
                WHERE id = ? AND coordinator_id = ?";

		$stmt = $this->conn->prepare($sql);

		$stmt->bind_param(
			"issssii",
			$coordinatorID,
			$newDate,
			$newTime,
			$newVenue,
			$reason,
			$eventID,
			$coordinatorID,
		);

		$success = $stmt->execute() && $stmt->affected_rows == 1;

		$stmt->close();

		if (!$success) {
			return false;
		}

		$sql = "UPDATE events
                SET event_date = ?, event_time = ?, venue = ?
                WHERE id = ? AND coordinator_id = ?";

		$stmt = $this->conn->prepare($sql);

		$stmt->bind_param(
			"sssii",
			$newDate,
			$newTime,
			$newVenue,
			$eventID,
			$coordinatorID,
		);

		$success = $stmt->execute();

		$stmt->close();

		return $success;
	}

	public function getScheduleChanges($coordinatorID)
	{
		$sql = "SELECT
                sc.id,
                sc.new_date,
                sc.new_time,
                sc.new_venue,
                sc.reason,
                sc.changed_at,
                e.event_name
            FROM schedule_changes sc
            JOIN events e ON sc.event_id = e.id
            WHERE sc.coordinator_id = ?
            ORDER BY sc.changed_at DESC, sc.id DESC";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $coordinatorID);
		$stmt->execute();

		$result = $stmt->get_result();
		$changes = $result->fetch_all(MYSQLI_ASSOC);

		$stmt->close();

		return $changes;
	}

	public function getVolunteers()
	{
		$sql = "SELECT id, full_name, student_id, skills, phone, is_available
                FROM volunteers
                WHERE is_available = 1
                ORDER BY id ASC";

		$result = $this->conn->query($sql);

		return $result->fetch_all(MYSQLI_ASSOC);
	}

	public function assignVolunteer(
		$coordinatorID,
		$eventID,
		$volunteerID,
		$assignmentDate,
		$responsibility,
		$notes,
	) {
		$sql = "INSERT INTO volunteer_assignments
                (coordinator_id, event_id, volunteer_id,
                 assignment_date, responsibility, notes)
                SELECT
                    ?, e.id, v.id, ?, ?, ?
                FROM events e
                INNER JOIN volunteers v
                    ON v.id = ?
                WHERE e.id = ?
                  AND e.coordinator_id = ?
                  AND v.is_available = 1";

		$stmt = $this->conn->prepare($sql);

		$stmt->bind_param(
			"isssiii",
			$coordinatorID,
			$assignmentDate,
			$responsibility,
			$notes,
			$volunteerID,
			$eventID,
			$coordinatorID,
		);

		$success = $stmt->execute() && $stmt->affected_rows == 1;

		$stmt->close();

		return $success;
	}

	public function getVolunteerAssignments($coordinatorID)
	{
		$sql = "SELECT
                va.id,
                va.assignment_date,
                va.responsibility,
                va.notes,
                va.assigned_at,
                e.event_name,
                v.full_name AS volunteer_name,
                v.student_id AS volunteer_student_id
            FROM volunteer_assignments va
            JOIN events e ON va.event_id = e.id
            JOIN volunteers v ON va.volunteer_id = v.id
            WHERE va.coordinator_id = ?
            ORDER BY va.assigned_at DESC, va.id DESC";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $coordinatorID);
		$stmt->execute();

		$result = $stmt->get_result();
		$assignments = $result->fetch_all(MYSQLI_ASSOC);

		$stmt->close();

		return $assignments;
	}

	public function getEvents($coordinatorID)
	{
		$sql = "SELECT * FROM events
                WHERE coordinator_id = ?
                ORDER BY event_date ASC, event_time ASC";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $coordinatorID);
		$stmt->execute();

		$result = $stmt->get_result();

		$events = [];

		while ($row = $result->fetch_assoc()) {
			$events[] = $row;
		}

		$stmt->close();

		return $events;
	}

	public function getConnection()
	{
		return $this->conn;
	}
}

?>
