<?php
namespace Src\TableGateways;

use PDO;

class BurgerGateway
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function findAll()
    {
        $statement = $this->db->query('SELECT * FROM burgers');

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $statement = $this->db->prepare(
            'SELECT * FROM burgers WHERE id = :id'
        );
        $statement->bindValue(':id', (int) $id, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function insert(array $input)
    {
        $statement = $this->db->prepare(
            'INSERT INTO burgers (burger_name, burger_meal_price, burger_sandwich_price)
             VALUES (:burger_name, :burger_meal_price, :burger_sandwich_price)'
        );

        $statement->execute([
            'burger_name' => $input['burger_name'],
            'burger_meal_price' => $input['burger_meal_price'],
            'burger_sandwich_price' => $input['burger_sandwich_price']
        ]);

        return $statement->rowCount();
    }

    public function update($id, array $input)
    {
        $statement = $this->db->prepare(
            'UPDATE burgers
             SET burger_name = :burger_name,
                 burger_meal_price = :burger_meal_price,
                 burger_sandwich_price = :burger_sandwich_price
             WHERE id = :id'
        );

        $statement->execute([
            'id' => (int) $id,
            'burger_name' => $input['burger_name'],
            'burger_meal_price' => $input['burger_meal_price'],
            'burger_sandwich_price' => $input['burger_sandwich_price']
        ]);

        return $statement->rowCount();
    }

    public function delete($id)
    {
        $statement = $this->db->prepare('DELETE FROM burgers WHERE id = :id');
        $statement->bindValue(':id', (int) $id, PDO::PARAM_INT);
        $statement->execute();

        return $statement->rowCount();
    }
}
