<?php class Database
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

	// Check whether an email is already registered
	public function userExists($email)
	{
		$sql = "SELECT id FROM treasurers WHERE email = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("s", $email);
		$stmt->execute();
		$stmt->store_result();

		$exist = $stmt->num_rows > 0;

		$stmt->close();

		return $exist;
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

	public function getClubs()
	{
		$sql = "SELECT id, club_name FROM clubs ORDER BY club_name";

		$result = $this->conn->query($sql);

		return $result->fetch_all(MYSQLI_ASSOC);
	}

	public function clubMemberExists($memberId)
	{
		$sql = "SELECT id FROM club_memberships WHERE club_member_id = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("s", $memberId);
		$stmt->execute();
		$stmt->store_result();

		$exists = $stmt->num_rows > 0;

		$stmt->close();

		return $exists;
	}

	// Register a new treasurer
	public function registerTreasurer($data)
	{
		$sql = "INSERT INTO treasurers
            (student_id, member_id, name, email, club_id,
             current_position, experience, statement, password)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

		$stmt = $this->conn->prepare($sql);

		$hashedPassword = password_hash($data["password"], PASSWORD_DEFAULT);
		$memberId = ($data["member_id"] === "" || $data["member_id"] === null)
			? null
			: $data["member_id"];

		$stmt->bind_param(
			"ssssissss",
			$data["student_id"],
			$memberId,
			$data["name"],
			$data["email"],
			$data["club_id"],
			$data["current_position"],
			$data["experience"],
			$data["statement"],
			$hashedPassword,
		);

		$stmt->execute();

		$stmt->close();

		return true;
	}

	// Get treasurer details for login
	public function getTreasurerByEmail($email)
	{
		$sql = "SELECT
                t.id,
                t.student_id,
                t.name,
                t.email,
                t.club_id,
                t.password,
                t.account_status,
                c.club_name
            FROM treasurers t
            JOIN clubs c ON t.club_id = c.id
            WHERE t.email = ?";

		$stmt = $this->conn->prepare($sql);

		$stmt->bind_param("s", $email);
		$stmt->execute();

		$result = $stmt->get_result();

		$treasurer = $result->fetch_assoc();

		$stmt->close();

		return $treasurer;
	}

	public function isTreasurerActive($treasurerId)
	{
		$sql = "SELECT id FROM treasurers WHERE id = ? AND account_status = 'Active'";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $treasurerId);
		$stmt->execute();
		$stmt->store_result();

		$active = $stmt->num_rows > 0;
		$stmt->close();

		return $active;
	}

	// ------------------------------------------------------dashboard info--------------------------------------------------------------
	public function getTotalBudget($clubID)
	{
		$sql = "SELECT COALESCE(SUM(total_amount), 0) AS total_budget
            FROM budgets
            WHERE club_id = ? AND status = 'Active'";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $clubID);
		$stmt->execute();

		$result = $stmt->get_result()->fetch_assoc();

		$stmt->close();

		return $result["total_budget"];
	}

	public function getTotalExpenses($clubID)
	{
		$sql = "SELECT COALESCE(SUM(amount), 0) AS total_expenses
            FROM transactions
            WHERE club_id = ? AND transaction_type = 'Expense'";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $clubID);
		$stmt->execute();

		$result = $stmt->get_result()->fetch_assoc();

		$stmt->close();

		return $result["total_expenses"];
	}

	public function getPendingRequests($clubID)
	{
		$sql = "SELECT COUNT(*) AS pending_count
            FROM budget_requests
            WHERE club_id = ? AND status = 'Pending'";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $clubID);
		$stmt->execute();

		$result = $stmt->get_result()->fetch_assoc();

		$stmt->close();

		return $result["pending_count"];
	}

	public function getRecentTransactions($clubID)
	{
		$sql = "SELECT transaction_date, description,
                   transaction_type, amount
            FROM transactions
            WHERE club_id = ?
            ORDER BY transaction_date DESC, id DESC
            LIMIT 5";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $clubID);
		$stmt->execute();

		$result = $stmt->get_result();
		$transactions = $result->fetch_all(MYSQLI_ASSOC);

		$stmt->close();

		return $transactions;
	}

	// ------------------------------------------------------budget info--------------------------------------------------------------
	public function saveBudget($data)
	{
		$sql = "INSERT INTO budgets
            (club_id, title, total_amount, period,
             start_date, end_date, description, created_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

		$stmt = $this->conn->prepare($sql);

		$stmt->bind_param(
			"isdssssi",
			$data["club_id"],
			$data["title"],
			$data["total_amount"],
			$data["period"],
			$data["start_date"],
			$data["end_date"],
			$data["description"],
			$data["created_by"],
		);

		$stmt->execute();

		$budgetID = $this->conn->insert_id;

		$stmt->close();

		return $budgetID;
	}

	public function saveAllocation($data)
	{
		$sql = "INSERT INTO budget_allocations
            (budget_id, category, description, allocated_amount)
            VALUES (?, ?, ?, ?)";

		$stmt = $this->conn->prepare($sql);

		$stmt->bind_param(
			"issd",
			$data["budget_id"],
			$data["category"],
			$data["description"],
			$data["allocated_amount"],
		);

		$result = $stmt->execute();

		$stmt->close();

		return $result;
	}

	public function getActiveBudget($clubID)
	{
		$sql = "SELECT * FROM budgets
            WHERE club_id = ? AND status = 'Active'
            ORDER BY id DESC
            LIMIT 1";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $clubID);
		$stmt->execute();

		$result = $stmt->get_result();
		$budget = $result->fetch_assoc();

		$stmt->close();

		return $budget;
	}

	public function getAllocatedFunds($budgetID)
	{
		$sql = "SELECT COALESCE(SUM(allocated_amount), 0) AS total
            FROM budget_allocations
            WHERE budget_id = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $budgetID);
		$stmt->execute();

		$result = $stmt->get_result()->fetch_assoc();

		$stmt->close();

		return $result["total"];
	}

	public function getBudgetAllocations($budgetID)
	{
		$sql = "SELECT category, description, allocated_amount
            FROM budget_allocations
            WHERE budget_id = ?
            ORDER BY id DESC";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $budgetID);
		$stmt->execute();

		$result = $stmt->get_result();
		$allocations = $result->fetch_all(MYSQLI_ASSOC);

		$stmt->close();

		return $allocations;
	}

	// ------------------------------------------------------transaction info--------------------------------------------------------------

	public function saveTransaction($data)
	{
		$sql = "INSERT INTO transactions
            (club_id, recorded_by, transaction_type, category,
             amount, transaction_date, description, reference_no)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

		$stmt = $this->conn->prepare($sql);

		$stmt->bind_param(
			"iissdsss",
			$data["club_id"],
			$data["recorded_by"],
			$data["transaction_type"],
			$data["category"],
			$data["amount"],
			$data["transaction_date"],
			$data["description"],
			$data["reference_no"],
		);

		$stmt->execute();

		$transactionID = $this->conn->insert_id;

		$stmt->close();

		return $transactionID;
	}

	public function getTransactions($clubID, $limit = null)
	{
		$sql = "SELECT
                id,
                transaction_type,
                category,
                amount,
                transaction_date,
                description,
                reference_no
            FROM transactions
            WHERE club_id = ?
            ORDER BY transaction_date DESC, id DESC";

		if ($limit !== null) {
			$limit = (int) $limit;

			if ($limit <= 0) {
				return [];
			}

			$sql .= " LIMIT " . $limit;
		}

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $clubID);
		$stmt->execute();

		$result = $stmt->get_result();
		$transactions = $result->fetch_all(MYSQLI_ASSOC);

		$stmt->close();

		return $transactions;
	}

	// ------------------------------------------------------budget requests (from Coordinators & Executives)--------------------------------------------------------------
	public function getBudgetRequestsByClub($clubID, $statusFilter = "All")
	{
		$sql = "SELECT
                br.id,
                br.requester_id,
                br.requester_role,
                br.club_id,
                br.event_id,
                br.title,
                br.category,
                br.requested_amount,
                br.approved_amount,
                br.description,
                br.status,
                br.reviewed_by,
                br.reviewed_at,
                br.created_at,
                c.club_name,
                e.event_name,
                e.status AS event_status,
                CASE
                    WHEN br.requester_role = 'Coordinator' THEN co.full_name
                    WHEN br.requester_role = 'Executive' THEN ex.fullName
                    ELSE ''
                END AS requester_name,
                rev.name AS reviewer_name
            FROM budget_requests br
            JOIN clubs c ON br.club_id = c.id
            LEFT JOIN events e ON br.event_id = e.id
            LEFT JOIN coordinators co
                ON br.requester_role = 'Coordinator' AND br.requester_id = co.id
            LEFT JOIN executives ex
                ON br.requester_role = 'Executive' AND br.requester_id = ex.id
            LEFT JOIN treasurers rev ON br.reviewed_by = rev.id
            WHERE br.club_id = ?";

		$validStatuses = ["Pending", "Approved", "Rejected"];
		$useFilter = in_array($statusFilter, $validStatuses, true);

		if ($useFilter) {
			$sql .= " AND br.status = ?";
		}

		$sql .= " ORDER BY
            CASE br.status
                WHEN 'Pending' THEN 1
                WHEN 'Approved' THEN 2
                ELSE 3
            END,
            br.created_at DESC,
            br.id DESC";

		$stmt = $this->conn->prepare($sql);

		if ($useFilter) {
			$stmt->bind_param("is", $clubID, $statusFilter);
		} else {
			$stmt->bind_param("i", $clubID);
		}

		$stmt->execute();

		$result = $stmt->get_result();
		$requests = $result->fetch_all(MYSQLI_ASSOC);

		$stmt->close();

		return $requests;
	}

	public function reviewBudgetRequest(
		$requestId,
		$clubId,
		$treasurerId,
		$decision,
		$approvedAmount = null,
	) {
		if (!in_array($decision, ["Approved", "Rejected"], true)) {
			return false;
		}

		$this->conn->begin_transaction();

		try {
			$checkSql = "SELECT id, event_id, requested_amount, status
                FROM budget_requests
                WHERE id = ? AND club_id = ?
                FOR UPDATE";

			$checkStmt = $this->conn->prepare($checkSql);
			$checkStmt->bind_param("ii", $requestId, $clubId);
			$checkStmt->execute();
			$row = $checkStmt->get_result()->fetch_assoc();
			$checkStmt->close();

			if (!$row || $row["status"] !== "Pending") {
				$this->conn->rollback();
				return false;
			}

			if ($decision === "Approved") {
				$finalAmount =
					$approvedAmount !== null
						? (float) $approvedAmount
						: (float) $row["requested_amount"];

				$updSql = "UPDATE budget_requests
                    SET status = 'Approved',
                        approved_amount = ?,
                        reviewed_by = ?,
                        reviewed_at = NOW()
                    WHERE id = ? AND club_id = ?";

				$updStmt = $this->conn->prepare($updSql);
				$updStmt->bind_param(
					"diii",
					$finalAmount,
					$treasurerId,
					$requestId,
					$clubId,
				);

				if (!$updStmt->execute()) {
					$updStmt->close();
					$this->conn->rollback();
					return false;
				}
				$updStmt->close();

				if ($row["event_id"] !== null) {
					$evSql = "UPDATE events SET status = 'Scheduled' WHERE id = ?";
					$evStmt = $this->conn->prepare($evSql);
					$eventId = (int) $row["event_id"];
					$evStmt->bind_param("i", $eventId);

					if (!$evStmt->execute()) {
						$evStmt->close();
						$this->conn->rollback();
						return false;
					}
					$evStmt->close();
				}
			} else {
				$updSql = "UPDATE budget_requests
                    SET status = 'Rejected',
                        approved_amount = NULL,
                        reviewed_by = ?,
                        reviewed_at = NOW()
                    WHERE id = ? AND club_id = ?";

				$updStmt = $this->conn->prepare($updSql);
				$updStmt->bind_param("iii", $treasurerId, $requestId, $clubId);

				if (!$updStmt->execute()) {
					$updStmt->close();
					$this->conn->rollback();
					return false;
				}
				$updStmt->close();

				if ($row["event_id"] !== null) {
					$evSql = "UPDATE events SET status = 'Rejected' WHERE id = ?";
					$evStmt = $this->conn->prepare($evSql);
					$eventId = (int) $row["event_id"];
					$evStmt->bind_param("i", $eventId);

					if (!$evStmt->execute()) {
						$evStmt->close();
						$this->conn->rollback();
						return false;
					}
					$evStmt->close();
				}
			}

			$this->conn->commit();
			return true;
		} catch (Exception $e) {
			$this->conn->rollback();
			return false;
		}
	}

	// Get database connection if needed
	public function getConnection()
	{
		return $this->conn;
	}
}

?>
