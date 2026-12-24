<?php
namespace Src\Controller;
use Src\TableGateways\PersonGateway;

class PersonController
{
    private $db;
    private $requestMethod;
    private $userId;
    private $personGateway;
    public function __construct($db, $requestMethod, $userId)
    {
        $this->db = $db;
        $this->personGateway = new PersonGateway($this->db);
        $this->requestMethod = $requestMethod;
        $this->userId = $userId;
    }
    public function processRequest()
    {
        switch ($this->requestMethod) {
            case 'GET':
                if ($this->userId) {
                    $response = $this->getPerson($this->userId);
                } else {
                    $response = $this->getAllPersons();
                }
                break;
            case 'POST':
                $response = $this->createPersonFromRequest();
                break;
            case 'PUT':
                $response = $this->updatePersonFromRequest($this->userId);
                break;
            case 'DELETE':
                $response = $this->deletePerson($this->userId);
                break;
            default:
                $response = $this->notFoundResponse();
                break;
        }
        header($response['status_code_header']);
        echo $response['body'];
    }
    private function getAllPersons()
    {
        $result = $this->personGateway->findAll();
        $response['body'] = json_encode($result);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        return $response;
    }
    private function getPerson($id)
    {
        $result = $this->personGateway->find($id);
        if (!$result) {
            return $this->notFoundResponse();
        }
        $response['body'] = json_encode($result);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        return $response;
    }
    private function createPersonFromRequest()
    {
        $input = json_decode(file_get_contents('php://input'), true); // Decode the JSON input into an associative array
        $validationError = $this->validatePerson($input);
        if ($validationError !== null) {
            return $this->unprocessableEntityResponse($validationError);
        }
        if ($this->personGateway->validationEmailnotRepiet($input)) {

            $response['status_code_header'] = 'HTTP/1.1 422 Unprocessable Entity';

            $response['body'] = json_encode([
                'error' => 'Email already exists'
            ]);

            return $response;
        }
        $this->personGateway->insert($input);
        $response['status_code_header'] = 'HTTP/1.1 201 Created';
        $response['body'] = json_encode([
            'message' => 'Person created successfully'
        ]);
        return $response;
    }
    private function updatePersonFromRequest($id)
    {
        $result = $this->personGateway->find($id);

        if (!$result) {
            return $this->notFoundResponse();
        }

        $input = (array) json_decode(file_get_contents('php://input'), TRUE);

        $validationError = $this->validatePerson($input);
        if ($validationError !== null) {
            return $this->unprocessableEntityResponse($validationError);
        }

        $this->personGateway->update($id, $input);

        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        $response['body'] = json_encode(['msg' => 'update']);

        return $response;
    }
    private function deletePerson($id)
    {
        $result = $this->personGateway->find($id);
        if (!$result) {
            return $this->notFoundResponse();
        }

        if ($this->personGateway->hasOrders($id)) {
            return $this->userHasOrdersResponse();
        }

        try {
            $this->personGateway->delete($id);
        } catch (\PDOException $error) {
            if (isset($error->errorInfo[1]) && (int) $error->errorInfo[1] === 1451) {
                return $this->userHasOrdersResponse();
            }

            throw $error;
        }

        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        $response['body'] = json_encode([
            'message' => 'Person deleted successfully'
        ]);
        return $response;
    }

    private function userHasOrdersResponse()
    {
        return [
            'status_code_header' => 'HTTP/1.1 409 Conflict',
            'body' => json_encode([
                'error' => 'Cannot delete this user because existing orders are linked to the account.'
            ])
        ];
    }
    private function validatePerson($input)
    {
        if (!is_array($input)) {
            return 'Request body must be a valid JSON object.';
        }

        foreach (['full_name', 'email', 'username', 'phone_number', 'location'] as $field) {
            if (!isset($input[$field]) || !is_string($input[$field]) || trim($input[$field]) === '') {
                return $field . ' is required.';
            }
        }

        if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
            return 'email must be a valid email address.';
        }

        if (!preg_match('/^[\p{L}\p{N}_.-]{3,30}$/u', $input['username'])) {
            return 'username must be 3-30 letters, numbers, dots, dashes, or underscores.';
        }

        if (!preg_match('/^[\p{N}+\-\s()]{7,20}$/u', $input['phone_number'])) {
            return 'phone_number must contain 7-20 digits and optional +, spaces, dashes, or parentheses.';
        }

        return null;
    }
    private function unprocessableEntityResponse($message = 'Invalid input')
    {
        $response['status_code_header'] = 'HTTP/1.1 422 Unprocessable Entity';
        $response['body'] = json_encode([
            'error' => $message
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