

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

	// Register a new treasurer
	public function registerTreasurer($data)
	{
		$sql = "INSERT INTO treasurers
            (student_id, member_id, name, email, club_id,
             current_position, experience, statement, password)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

		$stmt = $this->conn->prepare($sql);

		$hashedPassword = password_hash($data["password"], PASSWORD_DEFAULT);

		$stmt->bind_param(
			"ssssissss",
			$data["student_id"],
			$data["member_id"],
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
            FROM report_requests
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

	public function getPendingReports($clubID)
	{
		$sql = "SELECT title, report_type, period, priority, created_at
            FROM report_requests
            WHERE club_id = ? AND status = 'Pending'
            ORDER BY created_at DESC";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("i", $clubID);
		$stmt->execute();

		$result = $stmt->get_result();
		$reports = $result->fetch_all(MYSQLI_ASSOC);

		$stmt->close();

		return $reports;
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

	// Get database connection if needed
	public function getConnection()
	{
		return $this->conn;
	}
}

?>
