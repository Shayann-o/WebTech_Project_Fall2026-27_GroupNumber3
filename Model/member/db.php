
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
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);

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

        $clubs = [];

        while ($row = $result->fetch_assoc()) {
            $clubs[] = $row;
        }

        return $clubs;
    }

    public function clubExists($clubId)
    {
        $sql = "SELECT id FROM clubs WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $clubId);
        $stmt->execute();
        $stmt->store_result();

        $exists = $stmt->num_rows > 0;

        $stmt->close();

        return $exists;
    }

    public function getClubNameById($clubId)
    {
        $sql = "SELECT club_name FROM clubs WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $clubId);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $stmt->close();

        if ($row) {
            return $row["club_name"];
        }

        return "";
    }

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

    public function ensureClubMembership($memberId, $clubId)
    {
        if ($clubId == 0) {
            return true;
        }

        $sql = "SELECT id FROM club_memberships
                WHERE member_id = ? AND club_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $memberId, $clubId);
        $stmt->execute();
        $stmt->store_result();

        $alreadyMember = $stmt->num_rows > 0;

        $stmt->close();

        if ($alreadyMember) {
            return true;
        }

        $result = $this->conn->query(
            "SELECT MAX(id) AS max_id FROM club_memberships"
        );

        $row = $result->fetch_assoc();

        $nextNum = 1001;

        if ($row["max_id"] != null) {
            $nextNum = 1001 + $row["max_id"];
        }

        $clubMemberId = "CM-" . $nextNum;

        $sql = "INSERT INTO club_memberships
                (member_id, club_id, club_member_id, current_role, status)
                VALUES (?, ?, ?, 'General Member', 'Active')";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iis", $memberId, $clubId, $clubMemberId);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

    public function registerMember($data)
    {
        $hashedPassword = password_hash(
            $data["password"],
            PASSWORD_DEFAULT
        );

        $sql = "INSERT INTO members
                (full_name, student_id, email, phone, department,
                 semester, club_id, areas_of_interest,
                 registration_reason, password_hash)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssssssisss",
            $data["full_name"],
            $data["student_id"],
            $data["email"],
            $data["phone"],
            $data["department"],
            $data["semester"],
            $data["club_id"],
            $data["areas_of_interest"],
            $data["registration_reason"],
            $hashedPassword
        );

        $success = $stmt->execute();

        $memberId = $this->conn->insert_id;

        $stmt->close();

        if ($success && $memberId > 0 && $data["club_id"] > 0) {
            $this->ensureClubMembership($memberId, $data["club_id"]);
        }

        return $success;
    }

    public function getMemberByEmail($email)
    {
        $sql = "SELECT m.id, m.full_name, m.student_id, m.email,
                       m.phone, m.department, m.semester, m.club_id,
                       m.areas_of_interest, m.password_hash,
                       m.account_status, c.club_name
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
        $sql = "SELECT id FROM members
                WHERE id = ? AND account_status = 'Active'";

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
        $sql = "SELECT m.id, m.full_name, m.student_id, m.email,
                       m.phone, m.department, m.semester, m.club_id,
                       m.areas_of_interest, m.registration_reason,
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
        $sql = "SELECT cm.club_member_id, cm.current_role,
                       cm.status, c.club_name
                FROM club_memberships cm
                JOIN clubs c ON cm.club_id = c.id
                WHERE cm.member_id = ?
                ORDER BY cm.id ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $memberId);
        $stmt->execute();

        $result = $stmt->get_result();

        $memberships = [];

        while ($row = $result->fetch_assoc()) {
            $memberships[] = $row;
        }

        $stmt->close();

        return $memberships;
    }

    public function updateMemberProfile($memberId, $data)
    {
        $sql = "UPDATE members
                SET student_id = ?, full_name = ?, email = ?,
                    phone = ?, department = ?, semester = ?,
                    club_id = ?, areas_of_interest = ?
                WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssssssisi",
            $data["student_id"],
            $data["full_name"],
            $data["email"],
            $data["phone"],
            $data["department"],
            $data["semester"],
            $data["club_id"],
            $data["areas_of_interest"],
            $memberId
        );

        $success = $stmt->execute();

        $stmt->close();

        if ($success && $data["club_id"] > 0) {
            $this->ensureClubMembership($memberId, $data["club_id"]);
        }

        return $success;
    }

    public function applicationExists($memberId, $clubId)
    {
        $sql = "SELECT id FROM club_applications
                WHERE member_id = ? AND club_id = ?";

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
            $termsAccepted
        );

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

    public function getMemberApplications($memberId)
    {
        $sql = "SELECT ca.preferred_position, ca.status,
                       ca.applied_at, c.club_name
                FROM club_applications ca
                JOIN clubs c ON ca.club_id = c.id
                WHERE ca.member_id = ?
                ORDER BY ca.applied_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $memberId);
        $stmt->execute();

        $result = $stmt->get_result();

        $applications = [];

        while ($row = $result->fetch_assoc()) {
            $applications[] = $row;
        }

        $stmt->close();

        return $applications;
    }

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
        $sql = "SELECT available_day FROM member_schedule_days
                WHERE schedule_id = ?";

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

        $hasJob = 0;

        if ($data["has_part_time_job"]) {
            $hasJob = 1;
        }

        if ($existing) {

            $scheduleId = $existing["id"];

            $sql = "UPDATE member_schedules
                    SET class_days = ?, class_time = ?,
                        available_time = ?, has_part_time_job = ?,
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
                $memberId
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
                $data["job_details"]
            );

            $success = $stmt->execute();

            $scheduleId = $this->conn->insert_id;

            $stmt->close();

            if (!$success) {
                return false;
            }
        }

        // Delete old available days
        $sql = "DELETE FROM member_schedule_days WHERE schedule_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $scheduleId);
        $stmt->execute();
        $stmt->close();

        // Insert updated available days
        $sql = "INSERT INTO member_schedule_days
                (schedule_id, available_day)
                VALUES (?, ?)";

        $stmt = $this->conn->prepare($sql);

        foreach ($days as $day) {
            $stmt->bind_param("is", $scheduleId, $day);
            $stmt->execute();
        }

        $stmt->close();

        return true;
    }

    public function getEvents()
    {
        $sql = "SELECT id, event_name, event_date, status
                FROM events
                WHERE status IN ('Scheduled', 'Completed')
                ORDER BY event_date DESC, id DESC";

        $result = $this->conn->query($sql);

        $events = [];

        while ($row = $result->fetch_assoc()) {
            $events[] = $row;
        }

        return $events;
    }

    public function eventExists($eventId)
    {
        $sql = "SELECT id FROM events
                WHERE id = ?
                AND status IN ('Scheduled', 'Completed')";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $eventId);
        $stmt->execute();
        $stmt->store_result();

        $exists = $stmt->num_rows > 0;

        $stmt->close();

        return $exists;
    }

    public function getAvailableEvents()
    {
        $sql = "SELECT id, event_name, event_date, event_time, venue
                FROM events
                WHERE status = 'Scheduled'
                ORDER BY event_date ASC, event_time ASC, id DESC";

        $result = $this->conn->query($sql);

        $events = [];

        while ($row = $result->fetch_assoc()) {
            $events[] = $row;
        }

        return $events;
    }

    public function isEventAvailable($eventId)
    {
        $sql = "SELECT id FROM events
                WHERE id = ? AND status = 'Scheduled'";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $eventId);
        $stmt->execute();
        $stmt->store_result();

        $available = $stmt->num_rows > 0;

        $stmt->close();

        return $available;
    }

    public function feedbackExists($memberId, $eventId)
    {
        $sql = "SELECT id FROM event_feedback
                WHERE member_id = ? AND event_id = ?";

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
            $data["attend_again"]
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
