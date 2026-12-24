<?php
namespace Src\Controller;
use Src\TableGateways\NotifactionGateway;
use Src\TableGateways\OrdersGateway;

class OrdersController
{
    private $requestMethod;
    private $orderId;
    private $ordersGateway;
    private $NotifactionGateway;

    public function __construct($db, $requestMethod, $orderId)
    {
        $this->ordersGateway = new OrdersGateway($db);
        $this->requestMethod = $requestMethod;
        $this->orderId = $orderId;
        $this->NotifactionGateway = new NotifactionGateway($db);
    }

    public function processRequest()
    {
        switch ($this->requestMethod) {
            case 'GET':
                $response = $this->orderId
                    ? $this->getOrder($this->orderId)
                    : $this->getAllOrders();
                break;
            case 'POST':
                $response = $this->createOrderFromRequest();
                break;
            case 'PUT':
                $response = $this->updateOrderFromRequest($this->orderId);
                break;
            case 'DELETE':
                $response = $this->deleteOrder($this->orderId);
                break;
            default:
                $response = [
                    'status_code_header' => 'HTTP/1.1 405 Method Not Allowed',
                    'body' => json_encode(['error' => 'Method not allowed'])
                ];
                break;
        }

        header($response['status_code_header']);
        echo $response['body'];
    }

    private function getAllOrders()
    {
        return [
            'status_code_header' => 'HTTP/1.1 200 OK',
            'body' => json_encode($this->ordersGateway->findAll())
        ];
    }

    private function getOrder($id)
    {
        $order = $this->ordersGateway->find($id);

        if (!$order) {
            return $this->notFoundResponse();
        }

        return [
            'status_code_header' => 'HTTP/1.1 200 OK',
            'body' => json_encode($order)
        ];
    }

    private function createOrderFromRequest()
    {
        $input = json_decode(file_get_contents('php://input'), true);

        if (!$this->validateOrder($input)) {
            return $this->unprocessableEntityResponse();
        }

        $userId = $this->ordersGateway->findUserIdByName($input['user_name']);
        if (!$userId) {
            return $this->userNotFoundResponse();
        }

        $input['user_id'] = $userId;
        $id_order = $this->ordersGateway->insert($input);
        $this->NotifactionGateway->insert([
            "order_id" => $id_order,
            "title" => 'طلب جديد رقم الطلب ' . $id_order
        ]);
        return [
            'status_code_header' => 'HTTP/1.1 201 Created',
            'body' => json_encode([
                'message' => 'Order created successfully',

            ])
        ];
    }

    private function updateOrderFromRequest($id)
    {
        if (!$id || !$this->ordersGateway->find($id)) {
            return $this->notFoundResponse();
        }

        $input = json_decode(file_get_contents('php://input'), true);

        if (!$this->validateOrder($input)) {
            return $this->unprocessableEntityResponse();
        }

        $userId = $this->ordersGateway->findUserIdByName($input['user_name']);
        if (!$userId) {
            return $this->userNotFoundResponse();
        }

        $input['user_id'] = $userId;
        $this->ordersGateway->update($id, $input);

        return [
            'status_code_header' => 'HTTP/1.1 200 OK',
            'body' => json_encode(['message' => 'Order updated successfully'])
        ];
    }

    private function deleteOrder($id)
    {
        if (!$id || !$this->ordersGateway->find($id)) {
            return $this->notFoundResponse();
        }

        $this->ordersGateway->delete($id);

        return [
            'status_code_header' => 'HTTP/1.1 200 OK',
            'body' => json_encode(['message' => 'Order deleted successfully'])
        ];
    }

    private function validateOrder($input)
    {
        if (!is_array($input)) {
            return false;
        }

        foreach (['user_name', 'phone_number', 'location', 'order_name'] as $field) {
            if (!isset($input[$field]) || !is_string($input[$field]) || trim($input[$field]) === '') {
                return false;
            }
        }

        if (
            !isset($input['order_type']) ||
            !in_array($input['order_type'], ['Meal', 'Sandwich'], true) ||
            !isset($input['total_price']) ||
            !is_numeric($input['total_price']) ||
            (float) $input['total_price'] < 0 ||
            !isset($input['qte']) ||
            filter_var($input['qte'], FILTER_VALIDATE_INT) === false ||
            (int) $input['qte'] < 1
        ) {
            return false;
        }

        return true;
    }

    private function userNotFoundResponse()
    {
        return [
            'status_code_header' => 'HTTP/1.1 422 Unprocessable Entity',
            'body' => json_encode([
                'error' => 'User not found. user_name must match an existing users.full_name.'
            ])
        ];
    }

    private function unprocessableEntityResponse()
    {
        return [
            'status_code_header' => 'HTTP/1.1 422 Unprocessable Entity',
            'body' => json_encode([
                'error' => 'Invalid order data. Include user_name, phone_number, location, order_name, order_type (Meal or Sandwich), non-negative total_price, and positive qte.'
            ])
        ];
    }

    private function notFoundResponse()
    {
        return [
            'status_code_header' => 'HTTP/1.1 404 Not Found',
            'body' => json_encode(['error' => 'Order not found'])
        ];
    }
}
