<?php
namespace Src\Controller;

use Src\TableGateways\BurgerGateway;

class BurgerController
{
    private $requestMethod;
    private $burgerId;
    private $burgerGateway;

    public function __construct($db, $requestMethod, $burgerId)
    {
        $this->burgerGateway = new BurgerGateway($db);
        $this->requestMethod = $requestMethod;
        $this->burgerId = $burgerId;
    }

    public function processRequest()
    {
        switch ($this->requestMethod) {
            case 'GET':
                $response = $this->burgerId
                    ? $this->getBurger($this->burgerId)
                    : $this->getAllBurgers();
                break;
            case 'POST':
                $response = $this->createBurgerFromRequest();
                break;
            case 'PUT':
                $response = $this->updateBurgerFromRequest($this->burgerId);
                break;
            case 'DELETE':
                $response = $this->deleteBurger($this->burgerId);
                break;
            default:
                $response = $this->notFoundResponse();
                break;
        }

        header($response['status_code_header']);
        echo $response['body'];
    }

    private function getAllBurgers()
    {
        return [
            'status_code_header' => 'HTTP/1.1 200 OK',
            'body' => json_encode($this->burgerGateway->findAll())
        ];
    }

    private function getBurger($id)
    {
        $burger = $this->burgerGateway->find($id);

        if (!$burger) {
            return $this->notFoundResponse();
        }

        return [
            'status_code_header' => 'HTTP/1.1 200 OK',
            'body' => json_encode($burger)
        ];
    }

    private function createBurgerFromRequest()
    {
        $input = json_decode(file_get_contents('php://input'), true);

        if (!$this->validateBurger($input)) {
            return $this->unprocessableEntityResponse();
        }

        $this->burgerGateway->insert($input);

        return [
            'status_code_header' => 'HTTP/1.1 201 Created',
            'body' => json_encode(['message' => 'Burger created successfully'])
        ];
    }

    private function updateBurgerFromRequest($id)
    {
        if (!$this->burgerGateway->find($id)) {
            return $this->notFoundResponse();
        }

        $input = json_decode(file_get_contents('php://input'), true);

        if (!$this->validateBurger($input)) {
            return $this->unprocessableEntityResponse();
        }

        $this->burgerGateway->update($id, $input);

        return [
            'status_code_header' => 'HTTP/1.1 200 OK',
            'body' => json_encode(['message' => 'Burger updated successfully'])
        ];
    }

    private function deleteBurger($id)
    {
        if (!$this->burgerGateway->find($id)) {
            return $this->notFoundResponse();
        }

        $this->burgerGateway->delete($id);

        return [
            'status_code_header' => 'HTTP/1.1 200 OK',
            'body' => json_encode(['message' => 'Burger deleted successfully'])
        ];
    }

    private function validateBurger($input)
    {
        return is_array($input)
            && isset(
            $input['burger_name'],
            $input['burger_meal_price'],
            $input['burger_sandwich_price']
        )
            && is_string($input['burger_name'])
            && trim($input['burger_name']) !== ''
            && is_numeric($input['burger_meal_price'])
            && is_numeric($input['burger_sandwich_price'])
            && $input['burger_meal_price'] >= 0
            && $input['burger_sandwich_price'] >= 0;
    }

    private function unprocessableEntityResponse()
    {
        return [
            'status_code_header' => 'HTTP/1.1 422 Unprocessable Entity',
            'body' => json_encode(['error' => 'Invalid input'])
        ];
    }

    private function notFoundResponse()
    {
        return [
            'status_code_header' => 'HTTP/1.1 404 Not Found',
            'body' => json_encode(['error' => 'Not Found'])
        ];
    }
}
