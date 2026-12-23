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

	public function emailExists($email)
	{
		$sql = "SELECT id FROM executives WHERE email = ?";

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
		$sql = "SELECT id FROM executives WHERE studentId = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("s", $studentId);
		$stmt->execute();
		$stmt->store_result();

		$exist = $stmt->num_rows > 0;

		$stmt->close();

		return $exist;
	}

	public function clubMembershipExists($clubMemberId)
	{
		$sql = "SELECT id FROM club_memberships WHERE club_member_id = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("s", $clubMemberId);
		$stmt->execute();
		$stmt->store_result();

		$exist = $stmt->num_rows > 0;

		$stmt->close();

		return $exist;
	}

	public function clubMemberIdTaken($clubMemberId)
	{
		$sql = "SELECT id FROM executives WHERE clubMemberId = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("s", $clubMemberId);
		$stmt->execute();
		$stmt->store_result();

		$exist = $stmt->num_rows > 0;

		$stmt->close();

		return $exist;
	}

	
	public function registerExecutive($data)
	{
		$sql = "INSERT INTO executives
            (fullName, studentId, clubMemberId, email, phone,
             department, semester, club, currentRole, applyingRole,
             statement, password)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

		$stmt = $this->conn->prepare($sql);
		$hashedPassword = password_hash($data["password"], PASSWORD_DEFAULT);
		$semester = (int) $data["semester"];
		$clubMemberId =
			$data["clubMemberId"] === "" || $data["clubMemberId"] === null
				? null
				: $data["clubMemberId"];

		$stmt->bind_param(
			"ssssssisssss",
			$data["fullName"],
			$data["studentId"],
			$clubMemberId,
			$data["email"],
			$data["phone"],
			$data["department"],
			$semester,
			$data["club"],
			$data["currentRole"],
			$data["applyingRole"],
			$data["statement"],
			$hashedPassword,
		);

		$success = $stmt->execute();
		$stmt->close();

		return $success;
	}

	
	public function getExecutiveByIdentifier($identifier)
	{
		$sql = "SELECT
                e.id,
                e.fullName,
                e.studentId,
                e.clubMemberId,
                e.email,
                e.club,
                e.applyingRole,
                e.password,
                e.account_status,
                c.id AS club_id
            FROM executives e
            JOIN clubs c ON e.club = c.club_name
            WHERE e.email = ? OR e.studentId = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("ss", $identifier, $identifier);
		$stmt->execute();

		$result = $stmt->get_result();
		$executive = $result->fetch_assoc();

		$stmt->close();

		return $executive;
	}

	public function isExecutiveActive($executiveId)
	{
		$sql = "SELECT id FROM executives WHERE id = ? AND account_status = 'Active'";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $executiveId);
		$stmt->execute();
		$stmt->store_result();

		$active = $stmt->num_rows > 0;
		$stmt->close();

		return $active;
	}

	
	public function saveAnnouncement($data)
	{
		$sql = "INSERT INTO announcements
            (executive_id, audience, title, body)
            VALUES (?, ?, ?, ?)";

		$stmt = $this->conn->prepare($sql);

		$stmt->bind_param(
			"isss",
			$data["executive_id"],
			$data["audience"],
			$data["title"],
			$data["body"],
		);

		$success = $stmt->execute();
		$stmt->close();

		return $success;
	}

	public function getAnnouncements($clubName)
	{
		$sql = "SELECT
                a.id,
                a.audience,
                a.title,
                a.body,
                a.created_at,
                e.fullName
            FROM announcements a
            JOIN executives e ON a.executive_id = e.id
            WHERE e.club = ?
            ORDER BY a.created_at DESC, a.id DESC";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("s", $clubName);
		$stmt->execute();

		$result = $stmt->get_result();
		$announcements = $result->fetch_all(MYSQLI_ASSOC);

		$stmt->close();

		return $announcements;
	}


	public function getClubMembers($clubId)
	{
		$sql = "SELECT
                cm.id AS membership_id,
                cm.member_id,
                cm.club_member_id,
                cm.`current_role`,
                cm.status,
                m.student_id,
                m.full_name,
                m.department
            FROM club_memberships cm
            JOIN members m ON cm.member_id = m.id
            WHERE cm.club_id = ? AND cm.status = 'Active'
            ORDER BY cm.id ASC";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $clubId);
		$stmt->execute();

		$result = $stmt->get_result();
		$members = $result->fetch_all(MYSQLI_ASSOC);

		$stmt->close();

		return $members;
	}

	public function updateMemberRole($membershipId, $clubId, $newRole)
	{
		$sql = "UPDATE club_memberships
            SET `current_role` = ?
            WHERE id = ? AND club_id = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("sii", $newRole, $membershipId, $clubId);
		$success = $stmt->execute();
		$stmt->close();

		return $success;
	}

	
	public function getAllAccounts($statusFilter = "All")
	{
		$accounts = [];
		$validStatuses = ["Pending", "Active", "Deactivated"];
		$useFilter = in_array($statusFilter, $validStatuses, true);

		$queries = [
			"SELECT m.id, m.full_name AS name, m.student_id AS identifier, m.email,
                    'Member' AS role, COALESCE(c.club_name, 'Not Assigned') AS club_name,
                    m.account_status, m.created_at
             FROM members m
             LEFT JOIN clubs c ON m.club_id = c.id",
			"SELECT e.id, e.fullName AS name, e.studentId AS identifier, e.email,
                    'Executive' AS role, e.club AS club_name,
                    e.account_status, e.created_at
             FROM executives e",
			"SELECT co.id, co.full_name AS name, co.student_id AS identifier, co.email,
                    'Coordinator' AS role, co.club_name AS club_name,
                    co.account_status, co.created_at
             FROM coordinators co",
			"SELECT t.id, t.name AS name, t.student_id AS identifier, t.email,
                    'Treasurer' AS role, c.club_name AS club_name,
                    t.account_status, t.created_at
             FROM treasurers t
             JOIN clubs c ON t.club_id = c.id",
		];

		foreach ($queries as $baseSql) {
			if ($useFilter) {
				$stmt = $this->conn->prepare(
					$baseSql . " WHERE account_status = ?",
				);
				$stmt->bind_param("s", $statusFilter);
				$stmt->execute();
				$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
				$stmt->close();
			} else {
				$result = $this->conn->query($baseSql);
				$rows = $result->fetch_all(MYSQLI_ASSOC);
			}

			foreach ($rows as $row) {
				$accounts[] = $row;
			}
		}

		usort($accounts, function ($a, $b) {
			$order = ["Pending" => 1, "Active" => 2, "Deactivated" => 3];
			$oa = $order[$a["account_status"]] ?? 4;
			$ob = $order[$b["account_status"]] ?? 4;
			if ($oa !== $ob) {
				return $oa - $ob;
			}
			return strcmp($b["created_at"], $a["created_at"]);
		});

		return $accounts;
	}

	public function countActiveExecutives()
	{
		$sql = "SELECT COUNT(*) AS cnt FROM executives WHERE account_status = 'Active'";
		$result = $this->conn->query($sql);
		$row = $result->fetch_assoc();

		return (int) ($row["cnt"] ?? 0);
	}

	public function updateAccountStatus($role, $accountId, $newStatus)
	{
		$tableMap = [
			"Member" => "members",
			"Executive" => "executives",
			"Coordinator" => "coordinators",
			"Treasurer" => "treasurers",
		];

		$validStatuses = ["Pending", "Active", "Deactivated"];

		if (
			!isset($tableMap[$role]) ||
			!in_array($newStatus, $validStatuses, true)
		) {
			return false;
		}

		$table = $tableMap[$role];
		$sql = "UPDATE {$table} SET account_status = ? WHERE id = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("si", $newStatus, $accountId);
		$success = $stmt->execute() && $stmt->affected_rows >= 0;
		$stmt->close();

		return $success;
	}


	public function saveExecutiveBudgetRequest($data)
	{
		$sql = "INSERT INTO budget_requests
            (requester_id, requester_role, club_id, event_id, title,
             category, requested_amount, description, status)
            VALUES (?, 'Executive', ?, NULL, ?, ?, ?, ?, 'Pending')";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param(
			"iissds",
			$data["requester_id"],
			$data["club_id"],
			$data["title"],
			$data["category"],
			$data["requested_amount"],
			$data["description"],
		);

		$success = $stmt->execute();
		$stmt->close();

		return $success;
	}

	public function getExecutiveBudgetRequests($clubId)
	{
		$sql = "SELECT
                br.id,
                br.title,
                br.category,
                br.requested_amount,
                br.approved_amount,
                br.description,
                br.status,
                br.reviewed_at,
                br.created_at,
                ex.fullName AS requester_name,
                t.name AS reviewer_name
            FROM budget_requests br
            JOIN executives ex ON br.requester_id = ex.id
            LEFT JOIN treasurers t ON br.reviewed_by = t.id
            WHERE br.club_id = ? AND br.requester_role = 'Executive'
            ORDER BY br.created_at DESC, br.id DESC";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $clubId);
		$stmt->execute();

		$result = $stmt->get_result();
		$requests = $result->fetch_all(MYSQLI_ASSOC);

		$stmt->close();

		return $requests;
	}

	public function getConnection()
	{
		return $this->conn;
	}
}

?>
