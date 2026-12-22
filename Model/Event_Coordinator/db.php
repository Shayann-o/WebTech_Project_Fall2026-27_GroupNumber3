
<?php

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "event_co";

    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->pass,
            $this->dbname
        );

        if($this->conn->connect_error)
        {
            die("Database Connection Failed " . $this->conn->connect_error);
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct()
    {
        if($this->conn)
        {
            $this->conn->close();
        }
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

    public function createCoordinator(
        $name,
        $studentID,
        $email,
        $phone,
        $department,
        $clubName,
        $position,
        $password
    )
    {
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
            $hashPassword
        );

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

    public function loginCoordinator($email, $password)
    {
        $sql = "SELECT id, full_name, club_name, password_hash
                FROM coordinators
                WHERE email = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("s", $email);

        $stmt->execute();

        $Coordinator = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        if($Coordinator &&
           password_verify($password, $Coordinator["password_hash"]))
        {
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
        $description
    )
    {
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
            $description
        );

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

    public function createExpense(
        $coordinatorID,
        $eventID,
        $category,
        $amount,
        $expenseDate,
        $description,
        $receiptReference
    )
    {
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
            $receiptReference
        );

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

    public function updateEventSchedule(
        $coordinatorID,
        $eventID,
        $newDate,
        $newTime,
        $newVenue,
        $reason
    )
    {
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
            $coordinatorID
        );

        $success = $stmt->execute() && $stmt->affected_rows == 1;

        $stmt->close();

        if(!$success)
        {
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
            $coordinatorID
        );

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

    public function assignVolunteer(
    $coordinatorID,
    $eventID,
    $volunteerID,
    $assignmentDate,
    $responsibility,
    $notes
    )
    {
    $sql = "INSERT INTO volunteer_assignments
            (coordinator_id, event_id, volunteer_id,
            assignment_date, responsibility, notes,
            event_name, volunteer_name)

            SELECT
                ?, e.id, v.id, ?, ?, ?,
                e.event_name, v.full_name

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
        $coordinatorID
    );

    $success = $stmt->execute() && $stmt->affected_rows == 1;

    $stmt->close();

    return $success;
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

    while($row = $result->fetch_assoc())
    {
        $events[] = $row;
    }

    $stmt->close();

    return $events;
    }
    

}
?>
