
<?php

class CategorieModel
{
    public function getAll(): array
    {
        $db = Flight::db();

        $sql = "SELECT * FROM categorie ORDER BY id ASC";

        $stmt = $db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
