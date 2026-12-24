<?php
namespace Src\TableGateways;

require_once __DIR__ . '/../../bootstrap.php';

use PDO;

class SnacksGateway
{
    private $db = null;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function findAll()
    {
        $statement = "
            SELECT
                *
            FROM
                snacks;
        ";

        $statement = $this->db->query($statement);

        $result = $statement->fetchAll(PDO::FETCH_ASSOC);

        return $result;
    }

    public function find($id)
    {
        $statement = "
            SELECT
                *
            FROM
                snacks
            WHERE
                id = :id;
        ";

        $statement = $this->db->prepare($statement);
        $statement->bindParam(':id', $id);
        $statement->execute();

        $result = $statement->fetch(PDO::FETCH_ASSOC);

        return $result;
    }

    public function insert(array $input)
    {
        $sql = "INSERT INTO snacks
        (snack_name, snack_meal_price, snack_sandwich_price)
        VALUES (:snack_name, :snack_meal_price, :snack_sandwich_price)";

        try {

            $statement = $this->db->prepare($sql);

            $statement->execute([
                'snack_name' => $input['snack_name'],
                'snack_meal_price' => $input['snack_meal_price'],
                'snack_sandwich_price' => $input['snack_sandwich_price']
            ]);

            return $statement->rowCount();

        } catch (\PDOException $e) {

            exit($e->getMessage());

        }
    }

    public function update($id, array $input)
    {
        $sql = "UPDATE snacks
        SET
            snack_name = :snack_name,
            snack_meal_price = :snack_meal_price,
            snack_sandwich_price = :snack_sandwich_price
        WHERE id = :id";

        try {

            $statement = $this->db->prepare($sql);

            $statement->execute([
                'id' => (int) $id,
                'snack_name' => $input['snack_name'],
                'snack_meal_price' => $input['snack_meal_price'],
                'snack_sandwich_price' => $input['snack_sandwich_price']
            ]);

            return $statement->rowCount();

        } catch (\PDOException $e) {

            exit($e->getMessage());

        }
    }

    public function delete($id)
    {
        $statement = "
            DELETE FROM snacks
            WHERE id = :id;
        ";

        try {

            $statement = $this->db->prepare($statement);
            $statement->execute(array('id' => $id));

            return $statement->rowCount();

        } catch (\PDOException $e) {

            exit($e->getMessage());

        }
    }
}
