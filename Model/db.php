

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
	public function userExist($email)
	{
		$sql = "SELECT id FROM treasurer WHERE email = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("s", $email);
		$stmt->execute();
		$stmt->store_result();

		$exist = $stmt->num_rows > 0;

		$stmt->close();

		return $exist;
	}

	// Register a new treasurer
	public function registerTreasurer(
		$StudentID,
		$MemberID,
		$Name,
		$Email,
		$ClubName,
		$Position,
		$Experience,
		$Statement,
		$Password,
	) {
		$sql = "INSERT INTO treasurer
        (student_id, member_id, name, email, club_name,
        current_position, experience, statement, password)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

		$stmt = $this->conn->prepare($sql);

		$HashedPassword = password_hash($Password, PASSWORD_DEFAULT);

		$stmt->bind_param(
			"sssssssss",
			$StudentID,
			$MemberID,
			$Name,
			$Email,
			$ClubName,
			$Position,
			$Experience,
			$Statement,
			$HashedPassword,
		);

		$result = $stmt->execute();

		$stmt->close();

		return $result;
	}

	// Get treasurer details for login
	public function getTreasurer($email)
	{
		$sql = "SELECT * FROM treasurer WHERE email = ?";

		$stmt = $this->conn->prepare($sql);
		$stmt->bind_param("s", $email);
		$stmt->execute();

		$result = $stmt->get_result();

		$treasurer = $result->fetch_assoc();

		$stmt->close();

		return $treasurer;
	}

	// Get database connection if needed
	public function getConnection()
	{
		return $this->conn;
	}
}

?>
