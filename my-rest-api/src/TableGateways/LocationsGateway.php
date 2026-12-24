<?php

namespace Src\TableGateways;

use PDO;

class LocationsGateway
{
    private $db = null;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function findAll()
    {
        $sql = "SELECT id, image, title, phone_number FROM locations";

        $statement = $this->db->query($sql);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $sql = "SELECT id, image, title, phone_number
                FROM locations
                WHERE id = :id";

        $statement = $this->db->prepare($sql);
        $statement->execute(['id' => $id]);

        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function insert(array $input)
    {
        $sql = "INSERT INTO locations
                (image, title, phone_number)
                VALUES (:image, :title, :phone_number)";

        try {
            $statement = $this->db->prepare($sql);

            $statement->execute([
                'image' => $input['image'],
                'title' => $input['title'],
                'phone_number' => $input['phone_number']
            ]);

            return $statement->rowCount();

        } catch (\PDOException $e) {
            exit($e->getMessage());
        }
    }

    public function update($id, array $input)
    {
        $sql = "UPDATE locations
                SET image = :image,
                    title = :title,
                    phone_number = :phone_number
                WHERE id = :id";

        try {
            $statement = $this->db->prepare($sql);

            $statement->execute([
                'id' => (int) $id,
                'image' => $input['image'],
                'title' => $input['title'],
                'phone_number' => $input['phone_number']
            ]);

            return $statement->rowCount();

        } catch (\PDOException $e) {
            exit($e->getMessage());
        }
    }

    public function delete($id)
    {
        $sql = "DELETE FROM locations WHERE id = :id";

        try {
            $statement = $this->db->prepare($sql);

            $statement->execute([
                'id' => (int) $id
            ]);

            return $statement->rowCount();

        } catch (\PDOException $e) {
            exit($e->getMessage());
        }
    }
}
