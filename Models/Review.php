<?php
namespace App\Models;

class Review extends BaseModel {
    protected $table = "db.reviews";

public static function getByHero($hero_id) {
    $instance = new self();
    $sql = "SELECT * FROM " . $instance->table . " WHERE hero_id = :hero_id";
    $stmt = $instance->db->prepare($sql);
    $stmt->execute([':hero_id' => $hero_id]);
    return $stmt->fetchAll(\PDO::FETCH_OBJ);
}
}
