<?php
namespace App\Models;

class Hero extends BaseModel {
    
    protected function search($search){
        $sql = 'SELECT * FROM `'.$this->table.'`
        WHERE name LIKE :search
        ';
        $pdo_statement = $this->db->prepare($sql);
        $pdo_statement->execute(
            [
                ':search' => '%' . $search . '%'
            ]
        );

        $db_item = $pdo_statement->fetchAll();

        return self::castToModel($db_item);

    }
    
    public function save () {
        // print_r('Doe de save van een hero');
        $sql = "INSERT INTO `db`.`heros` (`name`, `alias`, `short_desc`, `long_desc`, `powers`, `image`) VALUES (:name, :alias, :short_desc, :long_desc, :powers, :image)";
        $pdo_statement = $this->db->prepare($sql);
        $success = $pdo_statement->execute([
            ':name' => $this->name,
            ':alias' => $this->alias,
            ':short_desc' => $this->short_description,
            ':long_desc' => $this->long_description,
            ':powers' => $this->powers,
            ':image' => $this->image
        ]);
        
        return $success;

    }
}

