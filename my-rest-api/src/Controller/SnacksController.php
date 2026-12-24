<?php
namespace Src\Controller;

use Src\TableGateways\SnacksGateway;

class SnacksController
{
    private $db;
    private $requestMethod;
    private $snackId;
    private $snacksGateway;

    public function __construct($db, $requestMethod, $snackId)
    {
        $this->db = $db;
        $this->snacksGateway = new SnacksGateway($this->db);
        $this->requestMethod = $requestMethod;
        $this->snackId = $snackId;
    }

    public function processRequest()
    {
        switch ($this->requestMethod) {

            case 'GET':
                if ($this->snackId) {
                    $response = $this->getSnack($this->snackId);
                } else {
                    $response = $this->getAllSnacks();
                }
                break;

            case 'POST':
                $response = $this->createSnackFromRequest();
                break;

            case 'PUT':
                $response = $this->updateSnackFromRequest($this->snackId);
                break;

            case 'DELETE':
                $response = $this->deleteSnack($this->snackId);
                break;

            default:
                $response = $this->notFoundResponse();
                break;
        }

        header($response['status_code_header']);
        echo $response['body'];
    }

    private function getAllSnacks()
    {
        $result = $this->snacksGateway->findAll();

        $response['body'] = json_encode($result);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';

        return $response;
    }

    private function getSnack($id)
    {
        $result = $this->snacksGateway->find($id);

        if (!$result) {
            return $this->notFoundResponse();
        }

        $response['body'] = json_encode($result);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';

        return $response;
    }

    private function createSnackFromRequest()
    {
        $input = json_decode(file_get_contents('php://input'), true);

        if (!$this->validateSnack($input)) {
            return $this->unprocessableEntityResponse();
        }

        $this->snacksGateway->insert($input);

        $response['status_code_header'] = 'HTTP/1.1 201 Created';
        $response['body'] = json_encode([
            'message' => 'Snack created successfully'
        ]);

        return $response;
    }

    private function updateSnackFromRequest($id)
    {
        $result = $this->snacksGateway->find($id);

        if (!$result) {
            return $this->notFoundResponse();
        }

        $input = (array) json_decode(file_get_contents('php://input'), true);

        if (!$this->validateSnack($input)) {
            return $this->unprocessableEntityResponse();
        }

        $this->snacksGateway->update($id, $input);

        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        $response['body'] = json_encode([
            'message' => 'Snack updated successfully'
        ]);

        return $response;
    }

    private function deleteSnack($id)
    {
        $result = $this->snacksGateway->find($id);

        if (!$result) {
            return $this->notFoundResponse();
        }

        $this->snacksGateway->delete($id);

        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        $response['body'] = json_encode([
            'message' => 'Snack deleted successfully'
        ]);

        return $response;
    }

    private function validateSnack($input)
    {
        if (
            !isset($input['snack_name']) ||
            !isset($input['snack_meal_price']) ||
            !isset($input['snack_sandwich_price'])
        ) {
            return false;
        }

        if (
            empty(trim($input['snack_name'])) ||
            !is_numeric($input['snack_meal_price']) ||
            !is_numeric($input['snack_sandwich_price'])
        ) {
            return false;
        }

        if (
            $input['snack_meal_price'] < 0 ||
            $input['snack_sandwich_price'] < 0
        ) {
            return false;
        }

        return true;
    }

    private function unprocessableEntityResponse()
    {
        $response['status_code_header'] = 'HTTP/1.1 422 Unprocessable Entity';

        $response['body'] = json_encode([
            'error' => 'Invalid input'
        ]);

        return $response;
    }

    private function notFoundResponse()
    {
        $response['status_code_header'] = 'HTTP/1.1 404 Not Found';

        $response['body'] = json_encode([
            'error' => 'Not Found'
        ]);

        return $response;
    }
}
