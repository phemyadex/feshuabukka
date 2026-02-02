<?php

class Payment
{
    private $conn;

    public function __construct($mysqli)
    {
        $this->conn = $mysqli;
    }

    /**
     * Create a payment record
     */
    public function create($user_id, $reference, $amount, $status = 'success')
    {
        $sql = "
            INSERT INTO payments (user_id, reference, amount, status)
            VALUES (?, ?, ?, ?)
        ";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            die('Payment prepare failed: ' . $this->conn->error);
        }

        $stmt->bind_param(
            "isds",
            $user_id,
            $reference,
            $amount,
            $status
        );

        return $stmt->execute();
    }

    /**
     * Get all payments
     */
    public function getAll()
    {
        $sql = "
            SELECT p.*, u.name AS customer_name
            FROM payments p
            JOIN users u ON p.user_id = u.id
            ORDER BY p.id DESC
        ";

        $result = $this->conn->query($sql);

        if (!$result) {
            die('Payment query failed: ' . $this->conn->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get payment by reference
     */
    public function getByReference($ref)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM payments WHERE reference = ?"
        );

        if (!$stmt) {
            die('Payment prepare failed: ' . $this->conn->error);
        }

        $stmt->bind_param("s", $ref);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result ? $result->fetch_assoc() : null;
    }
}
