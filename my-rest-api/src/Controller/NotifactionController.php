<?php

namespace Src\Controller;

use Src\TableGateways\NotifactionGateway;

class NotifactionController
{
    private $requestMethod;
    private $notificationId;
    private $NotifactionGateway;

    public function __construct($db, $requestMethod, $notificationId)
    {
        $this->NotifactionGateway = new NotifactionGateway($db);
        $this->requestMethod = $requestMethod;
        $this->notificationId = $notificationId;
    }

    private function getAll()
    {
        return [
            'status_code_header' => 'HTTP/1.1 200 OK',
            'body' => json_encode(
                $this->NotifactionGateway->findAll()
            )
        ];
    }

    private function update()
    {
        $result = $this->NotifactionGateway->update(
            $this->notificationId
        );

        return [
            'status_code_header' => $result
                ? 'HTTP/1.1 200 OK'
                : 'HTTP/1.1 500 Internal Server Error',

            'body' => json_encode([
                'success' => $result
            ])
        ];
    }

    public function processRequest()
    {
        switch ($this->requestMethod) {

            case 'GET':
                $response = $this->getAll();
                break;

            case 'PUT':
                $response = $this->update();
                break;

            default:
                $response = [
                    'status_code_header' => 'HTTP/1.1 405 Method Not Allowed',
                    'body' => json_encode([
                        'message' => 'Method Not Allowed'
                    ])
                ];
                break;
        }

        header($response['status_code_header']);
        header('Content-Type: application/json; charset=UTF-8');

        echo $response['body'];
    }
}
