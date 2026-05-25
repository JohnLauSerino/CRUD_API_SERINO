<?php
class Attendance {
    private $conn;
    private $table = "attendance";

    public $id;
    public $name;
    public $date;
    public $time_in;
    public $time_out;
    public $status;
    public $created_at;

    public function __construct($db) { $this->conn = $db; }

    public function readAll() {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " ORDER BY date DESC, time_in DESC");
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE id = ? LIMIT 1");
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->name     = $row["name"];
            $this->date     = $row["date"];
            $this->time_in  = $row["time_in"];
            $this->time_out = $row["time_out"];
            $this->status   = $row["status"];
            return true;
        }
        return false;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . "
                  (name, date, time_in, time_out, status)
                  VALUES (:name, :date, :time_in, :time_out, :status)";
        $stmt = $this->conn->prepare($query);

        $this->name     = htmlspecialchars(strip_tags($this->name));
        $this->date     = htmlspecialchars(strip_tags($this->date));
        $this->time_in  = htmlspecialchars(strip_tags($this->time_in));
        $this->time_out = htmlspecialchars(strip_tags($this->time_out));
        $this->status   = htmlspecialchars(strip_tags($this->status));

        $stmt->bindParam(":name",     $this->name);
        $stmt->bindParam(":date",     $this->date);
        $stmt->bindParam(":time_in",  $this->time_in);
        $stmt->bindParam(":time_out", $this->time_out);
        $stmt->bindParam(":status",   $this->status);

        if ($stmt->execute()) { $this->id = $this->conn->lastInsertId(); return true; }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table . "
                  SET name=:name, date=:date, time_in=:time_in,
                      time_out=:time_out, status=:status
                  WHERE id=:id";
        $stmt = $this->conn->prepare($query);

        $this->name     = htmlspecialchars(strip_tags($this->name));
        $this->date     = htmlspecialchars(strip_tags($this->date));
        $this->time_in  = htmlspecialchars(strip_tags($this->time_in));
        $this->time_out = htmlspecialchars(strip_tags($this->time_out));
        $this->status   = htmlspecialchars(strip_tags($this->status));
        $this->id       = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(":name",     $this->name);
        $stmt->bindParam(":date",     $this->date);
        $stmt->bindParam(":time_in",  $this->time_in);
        $stmt->bindParam(":time_out", $this->time_out);
        $stmt->bindParam(":status",   $this->status);
        $stmt->bindParam(":id",       $this->id);

        if ($stmt->execute()) return true;
        return false;
    }

    public function delete() {
        $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(":id", $this->id);
        if ($stmt->execute()) return true;
        return false;
    }
}
?>
