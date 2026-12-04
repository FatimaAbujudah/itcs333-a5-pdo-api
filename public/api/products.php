<?php
declare(strict_types=1);

/**
 * ITCS333 A5 starter — implement the products CRUD API per README contract.
 * Use db() from src/db.php and PREPARED STATEMENTS for all queries.
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../../src/db.php';

$pdo = db();
$method = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;
switch ($method) {
    case 'GET': 
        if (!isset($id)){
            $stmt= $pdo->prepare("SELECT * FROM products");
            $stmt->execute();
            $records = $stmt->fetchAll();
            http_response_code(200);
            echo json_encode($records);
            break;
        }
        else{
            $stmt= $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $record = $stmt->fetch();
            if (!$record) {
                http_response_code(404);
                echo json_encode(['error' => 'not found']);
                break; 
            }
            else{
                http_response_code(200);
                echo json_encode($record);
                break;
            }
        }
        
    case 'POST':  
        $data = json_decode(file_get_contents('php://input'), true);
        $errors = [];

        if (!isset($data['name']) || !is_string($data['name']) || trim($data['name']) === '') {
            $errors['name'] = 'required';
        } 
        elseif (strlen($data['name']) > 100) {
            $errors['name'] = 'too long name';
        }
        if (!isset($data['price']) || !is_numeric($data['price']) || $data['price'] < 0) {
            $errors['price'] = 'must be a number >= 0';
        }
        $stock = 0;
        if (isset($data['stock'])) {
            if (!is_int($data['stock']) || $data['stock'] < 0) {
                $errors['stock'] = 'must be an integer >= 0';
            } 
        
            else {
                $stock= $data['stock'];
            }
        }
        if (!empty($errors)){
             http_response_code(422);
            echo json_encode(['error' => 'validation', 'fields' => $errors]);
            break;
        }

        $name  = trim($data['name']);
        $price = (float) $data['price'];   

        $stmt = $pdo->prepare("INSERT INTO products (name, price, stock) VALUES (?, ?, ?)");
        $stmt->execute([$name, $price, $stock]);
        $newId = (int) $pdo->lastInsertId();
        http_response_code(201);
        echo json_encode(['id' => $newId, 'name'  => $name, 'price' => $price, 'stock' => $stock,]);
        break;

    case 'PUT':
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        if (!$stmt->fetch()) {
            http_response_code(404);
            echo json_encode(['error' => 'not found']);
            break;
        }   
        $data = json_decode(file_get_contents('php://input'), true);
        $errors = [];

        if (!isset($data['name']) || !is_string($data['name']) || trim($data['name']) === '') {
            $errors['name'] = 'required';
        } 
        elseif (strlen($data['name']) > 100) {
            $errors['name'] = 'too long name';
        }
        if (!isset($data['price']) || !is_numeric($data['price']) || $data['price'] < 0) {
            $errors['price'] = 'must be a number >= 0';
        }
        $stock = 0;
        if (isset($data['stock'])) {
            if (!is_int($data['stock']) || $data['stock'] < 0) {
                $errors['stock'] = 'must be an integer >= 0';
            } 
        
            else {
                $stock= $data['stock'];
            }
        }
        if (!empty($errors)){
             http_response_code(422);
            echo json_encode(['error' => 'validation', 'fields' => $errors]);
            break;
        }

        $name  = trim($data['name']);
        $price = (float) $data['price'];   

        $stmt = $pdo->prepare("UPDATE products SET name = ?, price = ?, stock = ? WHERE id = ?");
        $stmt->execute([$name, $price, $stock, $id]);
        http_response_code(200);
        echo json_encode(['id' => (int) $id,'name'  => $name,'price' => $price, 'stock' => $stock,]);
        break;

    case 'DELETE':
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        if (!$stmt->fetch()) {
            http_response_code(404);
            echo json_encode(['error' => 'not found']);
            break;
        }

        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        http_response_code(200);
        echo json_encode(['deleted' => true]);
        break;
    
    default:
        http_response_code(405);
        echo json_encode(['error' => 'method not allowed']);
        break;
}
// TODO: implement GET (list + ?id=), POST, PUT ?id=, DELETE ?id=
// Return the correct HTTP status codes and JSON per the contract.

