<?php

namespace Src\Controller;

use Src\TableGateways\LocationsGateway;

class LocationsController
{
    private $db;
    private $requestMethod;
    private $locationId;
    private $LocationsGateway;

    public function __construct($db, $requestMethod, $locationId)
    {
        $this->db = $db;
        $this->requestMethod = $requestMethod;
        $this->locationId = $locationId;

        $this->LocationsGateway = new LocationsGateway($this->db);
    }

    public function processRequest()
    {
        switch ($this->requestMethod) {

            case 'GET':
                $response = $this->locationId
                    ? $this->get($this->locationId)
                    : $this->getAll();
                break;

            case 'POST':
                $response = $this->createFromRequest();
                break;

            case 'PUT':
                $response = $this->updateFromRequest($this->locationId);
                break;

            case 'DELETE':
                $response = $this->delete($this->locationId);
                break;

            default:
                $response = $this->notFoundResponse();
                break;
        }

        header($response['status_code_header']);
        echo $response['body'];
    }

    private function getAll()
    {
        $result = $this->LocationsGateway->findAll();

        return [
            'status_code_header' => 'HTTP/1.1 200 OK',
            'body' => json_encode($result)
        ];
    }

    private function get($id)
    {
        $result = $this->LocationsGateway->find($id);

        if (!$result) {
            return $this->notFoundResponse();
        }

        return [
            'status_code_header' => 'HTTP/1.1 200 OK',
            'body' => json_encode($result)
        ];
    }

    private function createFromRequest()
    {
        $image = $_FILES['image'] ?? null;
        $title = $_POST['title'] ?? null;
        $phone_number = $_POST['phone_number'] ?? null;

        $input = [
            'image' => $image,
            'title' => $title,
            'phone_number' => $phone_number
        ];

        if (!$this->validate($input, true)) {
            return $this->unprocessableEntityResponse();
        }

        $pathstoredb = $this->processimg($input['image']);

        if (!$pathstoredb) {
            return $this->unprocessableEntityResponse();
        }

        $input['image'] = $pathstoredb;

        $this->LocationsGateway->insert($input);

        return [
            'status_code_header' => 'HTTP/1.1 201 Created',
            'body' => json_encode([
                'message' => 'Location created successfully'
            ])
        ];
    }

    private function updateFromRequest($id)
    {
        $result = $this->LocationsGateway->find($id);

        if (!$result) {
            return $this->notFoundResponse();
        }

        $title = $_POST['title'] ?? null;
        $phone_number = $_POST['phone_number'] ?? null;
        $image = $_FILES['image'] ?? null;

        $input = [
            'title' => $title,
            'phone_number' => $phone_number,
            'image' => $image
        ];

        if (!$this->validate($input, false)) {
            return $this->unprocessableEntityResponse();
        }

        // Keep old image if no new image is uploaded
        $imagePath = $result['image'];

        if ($image && $image['error'] !== UPLOAD_ERR_NO_FILE) {

            $newImage = $this->processimg($image);

            if (!$newImage) {
                return $this->unprocessableEntityResponse();
            }

            $imagePath = $newImage;
        }

        $input['image'] = $imagePath;

        $this->LocationsGateway->update($id, $input);

        if ($image && $image['error'] === UPLOAD_ERR_OK) {
            $this->deleteOldImg($result['image']);
        }

        return [
            'status_code_header' => 'HTTP/1.1 200 OK',
            'body' => json_encode([
                'message' => 'Location updated successfully'
            ])
        ];
    }

    private function delete($id)
    {
        $result = $this->LocationsGateway->find($id);

        if (!$result) {
            return $this->notFoundResponse();
        }

        $this->LocationsGateway->delete($id);

        $this->deleteOldImg($result['image']);

        return [
            'status_code_header' => 'HTTP/1.1 200 OK',
            'body' => json_encode([
                'message' => 'Location deleted successfully'
            ])
        ];
    }

    private function validate($input, $requireImage = true)
    {
        if (
            !isset($input['title']) ||
            empty(trim($input['title']))
        ) {
            return false;
        }

        if (
            !isset($input['phone_number']) ||
            empty(trim($input['phone_number']))
        ) {
            return false;
        }

        if ($requireImage) {

            if (
                !isset($input['image']) ||
                $input['image']['error'] !== UPLOAD_ERR_OK
            ) {
                return false;
            }

        } elseif (
            isset($input['image']) &&
            $input['image']['error'] !== UPLOAD_ERR_OK &&
            $input['image']['error'] !== UPLOAD_ERR_NO_FILE
        ) {
            return false;
        }

        return true;
    }

    private function unprocessableEntityResponse()
    {
        return [
            'status_code_header' => 'HTTP/1.1 422 Unprocessable Entity',
            'body' => json_encode([
                'error' => 'Invalid input'
            ])
        ];
    }

    private function notFoundResponse()
    {
        return [
            'status_code_header' => 'HTTP/1.1 404 Not Found',
            'body' => json_encode([
                'error' => 'Location not found'
            ])
        ];
    }

    private function processimg($inputImg)
    {
        if (
            !isset($inputImg) ||
            $inputImg['error'] !== UPLOAD_ERR_OK
        ) {
            return false;
        }

        // Check image size (5MB)
        if ($inputImg['size'] > 5 * 1024 * 1024) {
            return false;
        }

        // Check actual MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $inputImg['tmp_name']);


        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowedTypes[$mimeType])) {
            return false;
        }

        // Verify valid image
        if (getimagesize($inputImg['tmp_name']) === false) {
            return false;
        }

        // Generate random filename
        $extension = $allowedTypes[$mimeType];
        $fileName = bin2hex(random_bytes(16)) . '.' . $extension;

        // Upload directory
        $uploadDir = __DIR__ . '/../../../material-dashboard-dark-edition-v2.1.0/uploads/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $destination = $uploadDir . $fileName;

        if (!move_uploaded_file($inputImg['tmp_name'], $destination)) {
            return false;
        }

        return 'uploads/' . $fileName;
    }

    private function deleteOldImg($imagePath)
    {
        $fullPath = __DIR__ . '/../../../material-dashboard-dark-edition-v2.1.0/' . $imagePath;

        if (file_exists($fullPath) && is_file($fullPath)) {
            return unlink($fullPath);
        }

        return false;
    }
}
