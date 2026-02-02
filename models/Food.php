<?php
class Food {
    private $mysqli;

    public function __construct($mysqli){
        $this->mysqli = $mysqli;
    }

    // Get all foods with category
    public function getAll(){
        $result = $this->mysqli->query(
            "SELECT f.*, c.name AS category_name 
             FROM foods f 
             LEFT JOIN categories c ON f.category_id=c.id
             ORDER BY f.id DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Get food by ID
    public function getById($id){
        $stmt = $this->mysqli->prepare("SELECT * FROM foods WHERE id=?");
        $stmt->bind_param("i",$id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Create new food
    public function create($name, $price, $image, $category_id)
    {
        // Make sure $this->mysqli is valid
        if (!$this->mysqli) {
            throw new Exception('Database connection not initialized');
        }

        $stmt = $this->mysqli->prepare(
            "INSERT INTO foods (name, price, image, category_id) VALUES (?, ?, ?, ?)"
        );
        
        if (!$stmt) {
            throw new Exception('Prepare failed: ' . $this->mysqli->error);
        }
        // Debug: Ensure types match
        // s = string (name)
        // d = double/float (price)
        // s = string (image)
        // i = integer (category_id)
        $stmt->bind_param("sdsi", $name, $price, $image, $category_id);

        if (!$stmt->execute()) {
            throw new Exception('Execute failed: ' . $stmt->error);
        }

        return true;
    }



    // Update food
    public function update($id, $name, $price, $image, $category_id)
    {
        if ($image !== null) {
            $stmt = $this->mysqli->prepare(
                "UPDATE foods SET name=?, price=?, image=?, category_id=? WHERE id=?"
            );
            $stmt->bind_param("sdssi", $name, $price, $image, $category_id, $id);
        } else {
            $stmt = $this->mysqli->prepare(
                "UPDATE foods SET name=?, price=?, category_id=? WHERE id=?"
            );
            $stmt->bind_param("sdsi", $name, $price, $category_id, $id);
        }

        return $stmt->execute();
    }

    // Delete food
    public function delete($id){
        $stmt = $this->mysqli->prepare("DELETE FROM foods WHERE id=?");
        $stmt->bind_param("i",$id);
        return $stmt->execute();
    }

    /**
     * Get all foods with their categories
     */
    public function getAllWithCategory() {
        $sql = "
            SELECT f.*, c.name AS category_name
            FROM foods f
            JOIN categories c ON f.category_id = c.id
            ORDER BY f.id DESC
        ";

        $result = $this->mysqli->query($sql);

        if (!$result) {
            throw new Exception("Food query failed: " . $this->mysqli->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }
   

}
