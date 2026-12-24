<?php
namespace Src\TableGateways;
require_once __DIR__ . '/../../bootstrap.php';
use PDO;
class PersonGateway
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
                users;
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
                users
            WHERE
                id = :id;
        ";

        $statement = $this->db->prepare($statement);
        $statement->bindParam(':id', $id);
        $statement->execute();

        $result = $statement->fetch(PDO::FETCH_ASSOC);

        return $result;
    }
    public function validationEmailnotRepiet(array $input)
    {
        $sql = "SELECT email FROM users WHERE email = :email";

        try {

            $statement = $this->db->prepare($sql);

            $statement->execute([
                'email' => $input['email']
            ]);

            return $statement->rowCount() > 0;

        } catch (\PDOException $e) {

            exit($e->getMessage());

        }
    }
    public function insert(array $input)
    {
        $sql = "INSERT INTO users
        (full_name, email, username, phone_number, location)
        VALUES (:name, :email, :user_name, :phone_number, :location)";

        try {

            $statement = $this->db->prepare($sql);

            $statement->execute([
                'name' => $input['full_name'],
                'email' => $input['email'],
                'user_name' => $input['username'],
                'phone_number' => $input['phone_number'],
                'location' => $input['location'] ?? null,
            ]);

            return $statement->rowCount();

        } catch (\PDOException $e) {

            exit($e->getMessage());

        }
    }
    public function update($id, array $input)
    {
        $sql = "UPDATE users
        SET
            full_name = :full_name,
            email = :email,
            username = :username,
            phone_number = :phone_number,
            location = :location
        WHERE id = :id";

        try {

            $statement = $this->db->prepare($sql);

            $statement->execute([
                'id' => (int) $id,
                'full_name' => $input['full_name'],
                'email' => $input['email'],
                'username' => $input['username'],
                'phone_number' => $input['phone_number'],
                'location' => $input['location'] ?? null
            ]);

            return $statement->rowCount();

        } catch (\PDOException $e) {

            exit($e->getMessage());

        }
    }
    public function delete($id)
    {
        $statement = $this->db->prepare('DELETE FROM users WHERE id = :id');
        $statement->execute(['id' => (int) $id]);

        return $statement->rowCount();
    }

    public function hasOrders($userId)
    {
        $statement = $this->db->prepare(
            'SELECT 1 FROM orders WHERE user_id = :user_id LIMIT 1'
        );
        $statement->execute(['user_id' => (int) $userId]);

        return (bool) $statement->fetchColumn();
    }

}
