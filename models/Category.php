<?php
class Category {
    private $mysqli;

    public function __construct($mysqli){
        $this->mysqli = $mysqli;
    }

    // Get all categories
    public function getAll(){
        $result = $this->mysqli->query("SELECT * FROM categories ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getAllCategories() {
        $sql = "SELECT * FROM categories";
        $stmt = $this->mysqli->prepare($sql);
        if (!$stmt) return [];
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Get by ID
    public function getById($id){
        $stmt = $this->mysqli->prepare("SELECT * FROM categories WHERE id=?");
        $stmt->bind_param("i",$id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($name) {
        if ($this->exists($name)) {
            echo "Duplicate detected";
            return false;
        }

        $stmt = $this->mysqli->prepare("INSERT INTO categories (name) VALUES (?)");
        if (!$stmt) {
            echo "Prepare failed: " . $this->mysqli->error;
            return false;
        }

        $stmt->bind_param("s", $name);

        if (!$stmt->execute()) {
            echo "Execute failed: " . $stmt->error;
            return false;
        }

        echo "Category inserted successfully!";
        $stmt->close();
        return true;
    }




    // Check if category exists by name
    private function exists($name, $excludeId = null) {
        $sql = "SELECT id FROM categories WHERE name=?";

        if ($excludeId !== null) {
            $sql .= " AND id != ?";
        }

        $stmt = $this->mysqli->prepare($sql);
        if ($excludeId !== null) {
            $stmt->bind_param("si", $name, $excludeId);
        } else {
            $stmt->bind_param("s", $name);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }

    // Update category
    public function update($id,$name){
        // Prevent duplicate (excluding current category)
        if ($this->exists($name, $id)) {
            return false; // or throw exception
        }
        $stmt = $this->mysqli->prepare("UPDATE categories SET name=? WHERE id=?");
        $stmt->bind_param("si",$name,$id);
        return $stmt->execute();
    }

    // Delete category
    public function delete($id){
        $stmt = $this->mysqli->prepare("DELETE FROM categories WHERE id=?");
        $stmt->bind_param("i",$id);
        return $stmt->execute();
    }
}
