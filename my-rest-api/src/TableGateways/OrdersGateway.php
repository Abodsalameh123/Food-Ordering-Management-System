<?php
namespace Src\TableGateways;

use PDO;

class OrdersGateway
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function findAll()
    {
        $statement = $this->db->query(
            'SELECT orders.id, users.full_name AS user_name,
                    orders.phone_number, orders.location, orders.order_name,
                    orders.order_type, orders.total_price, orders.qte
             FROM orders
             INNER JOIN users ON users.id = orders.user_id
             ORDER BY orders.id DESC'
        );

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $statement = $this->db->prepare(
            'SELECT orders.id, users.full_name AS user_name,
                    orders.phone_number, orders.location, orders.order_name,
                    orders.order_type, orders.total_price, orders.qte
             FROM orders
             INNER JOIN users ON users.id = orders.user_id
             WHERE orders.id = :id'
        );
        $statement->bindValue(':id', (int) $id, PDO::PARAM_INT);
        $statement->execute();

        $order = $statement->fetch(PDO::FETCH_ASSOC);

        return $order ?: null;
    }

    public function findUserIdByName($userName)
    {
        $statement = $this->db->prepare(
            'SELECT id
             FROM users
             WHERE username = :username
             ORDER BY id
             LIMIT 1'
        );
        $statement->execute([
            'username' => trim($userName),
        ]);

        $userId = $statement->fetchColumn();

        return $userId ? (int) $userId : null;
    }

    public function insert(array $input)
    {
        $statement = $this->db->prepare(
            'INSERT INTO orders
                (user_id, phone_number, location, order_name, order_type, total_price, qte)
             VALUES
                (:user_id, :phone_number, :location, :order_name, :order_type, :total_price, :qte)'
        );

        $statement->execute([
            'user_id' => (int) $input['user_id'],
            'phone_number' => trim($input['phone_number']),
            'location' => trim($input['location']),
            'order_name' => trim($input['order_name']),
            'order_type' => $input['order_type'],
            'total_price' => $input['total_price'],
            'qte' => (int) $input['qte']
        ]);

        $order_Id = $this->db->lastInsertId();

        return $order_Id;

    }

    public function update($id, array $input)
    {
        $statement = $this->db->prepare(
            'UPDATE orders
             SET user_id = :user_id,
                 phone_number = :phone_number,
                 location = :location,
                 order_name = :order_name,
                 order_type = :order_type,
                 total_price = :total_price,
                 qte = :qte
             WHERE id = :id'
        );

        $statement->execute([
            'id' => (int) $id,
            'user_id' => (int) $input['user_id'],
            'phone_number' => trim($input['phone_number']),
            'location' => trim($input['location']),
            'order_name' => trim($input['order_name']),
            'order_type' => $input['order_type'],
            'total_price' => $input['total_price'],
            'qte' => (int) $input['qte']
        ]);

        return $statement->rowCount();
    }

    public function delete($id)
    {
        $statement = $this->db->prepare('DELETE FROM orders WHERE id = :id');
        $statement->bindValue(':id', (int) $id, PDO::PARAM_INT);
        $statement->execute();

        return $statement->rowCount();
    }
}
