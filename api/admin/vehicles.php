<?php
require_once __DIR__ . '/../../includes/auth.php';

requireAdmin();

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id) {
        $stmt = db()->prepare('SELECT * FROM vehicles WHERE id = ?');
        $stmt->execute([$id]);
        $vehicle = $stmt->fetch();
        if (!$vehicle) jsonResponse(['success' => false, 'message' => 'Not found.'], 404);

        $stmt = db()->prepare('SELECT * FROM vehicle_images WHERE vehicle_id = ? ORDER BY is_main DESC');
        $stmt->execute([$id]);
        $images = $stmt->fetchAll();
        foreach ($images as &$img) {
            $img['url'] = getVehicleImageUrl($img['image_path']);
        }
        $vehicle['images'] = $images;
        jsonResponse(['success' => true, 'vehicle' => $vehicle]);
    }

    $stmt = db()->query('SELECT v.*, ' . sqlVehicleMainImage() . ' as main_img
        FROM vehicles v ORDER BY v.created_at DESC');
    $vehicles = $stmt->fetchAll();
    foreach ($vehicles as &$v) {
        $v['image_url'] = getVehicleImageUrl($v['main_img'] ?? $v['main_image']);
    }
    jsonResponse(['success' => true, 'vehicles' => $vehicles]);
}

if ($method === 'POST') {
    requireCSRF();
    $action = $_POST['action'] ?? 'create';

    if ($action === 'create' || $action === 'update') {
        $id       = (int)($_POST['id'] ?? 0);
        $name     = trim($_POST['vehicle_name'] ?? '');
        $brand    = trim($_POST['brand'] ?? '');
        $model    = trim($_POST['model'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $fuel     = trim($_POST['fuel_type'] ?? '');
        $trans    = trim($_POST['transmission'] ?? '');
        $seats    = (int)($_POST['seating_capacity'] ?? 2);
        $regNo    = trim($_POST['registration_number'] ?? '');
        $price    = (float)($_POST['rental_price_per_day'] ?? 0);
        $desc     = trim($_POST['description'] ?? '');
        $status   = trim($_POST['availability_status'] ?? 'available');

        if (empty($name) || empty($brand) || empty($model) || empty($regNo) || $price <= 0) {
            jsonResponse(['success' => false, 'message' => 'Required fields missing.']);
        }

        if ($action === 'create') {
            $stmt = db()->prepare('SELECT id FROM vehicles WHERE registration_number = ?');
            $stmt->execute([$regNo]);
            if ($stmt->fetch()) {
                jsonResponse(['success' => false, 'message' => 'Registration number already exists.']);
            }

            $stmt = db()->prepare(
                'INSERT INTO vehicles (vehicle_name, brand, model, category, fuel_type, transmission, seating_capacity, registration_number, rental_price_per_day, description, availability_status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([$name, $brand, $model, $category, $fuel, $trans, $seats, $regNo, $price, $desc, $status]);
            $vehicleId = (int)db()->lastInsertId();
        } else {
            $stmt = db()->prepare(
                'UPDATE vehicles SET vehicle_name=?, brand=?, model=?, category=?, fuel_type=?, transmission=?, seating_capacity=?, registration_number=?, rental_price_per_day=?, description=?, availability_status=? WHERE id=?'
            );
            $stmt->execute([$name, $brand, $model, $category, $fuel, $trans, $seats, $regNo, $price, $desc, $status, $id]);
            $vehicleId = $id;
        }

        // Handle image uploads
        if (!empty($_FILES['images']['name'][0])) {
            $needsMainImage = $action === 'create' || !vehicleHasMainImage($vehicleId);
            $isFirst = true;
            foreach ($_FILES['images']['name'] as $key => $filename) {
                if (empty($filename)) continue;
                $file = [
                    'name' => $_FILES['images']['name'][$key],
                    'type' => $_FILES['images']['type'][$key],
                    'tmp_name' => $_FILES['images']['tmp_name'][$key],
                    'error' => $_FILES['images']['error'][$key],
                    'size' => $_FILES['images']['size'][$key],
                ];
                $result = uploadImage($file, VEHICLE_UPLOAD_DIR, 'vehicle');
                if ($result['success']) {
                    $isMain = ($isFirst && $needsMainImage) ? 1 : 0;
                    $stmt = db()->prepare('INSERT INTO vehicle_images (vehicle_id, image_path, is_main) VALUES (?, ?, ?)');
                    $stmt->execute([$vehicleId, $result['filename'], $isMain]);
                    if ($isMain) {
                        setVehicleMainImage($vehicleId, $result['filename']);
                        $needsMainImage = false;
                    }
                    $isFirst = false;
                }
            }
        }

        jsonResponse(['success' => true, 'message' => 'Vehicle ' . ($action === 'create' ? 'added' : 'updated') . ' successfully.', 'vehicle_id' => $vehicleId]);
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = db()->prepare('SELECT image_path FROM vehicle_images WHERE vehicle_id = ?');
        $stmt->execute([$id]);
        foreach ($stmt->fetchAll() as $img) {
            deleteFile(VEHICLE_UPLOAD_DIR . '/' . $img['image_path']);
        }
        $stmt = db()->prepare('DELETE FROM vehicles WHERE id = ?');
        $stmt->execute([$id]);
        jsonResponse(['success' => true, 'message' => 'Vehicle deleted.']);
    }

    if ($action === 'delete_image') {
        $imageId = (int)($_POST['image_id'] ?? 0);
        $stmt = db()->prepare('SELECT * FROM vehicle_images WHERE id = ?');
        $stmt->execute([$imageId]);
        $img = $stmt->fetch();
        if ($img) {
            deleteFile(VEHICLE_UPLOAD_DIR . '/' . $img['image_path']);
            $stmt = db()->prepare('DELETE FROM vehicle_images WHERE id = ?');
            $stmt->execute([$imageId]);
        }
        jsonResponse(['success' => true, 'message' => 'Image deleted.']);
    }

    if ($action === 'set_main_image') {
        $imageId = (int)($_POST['image_id'] ?? 0);
        $vehicleId = (int)($_POST['vehicle_id'] ?? 0);
        $stmt = db()->prepare('SELECT image_path FROM vehicle_images WHERE id = ? AND vehicle_id = ?');
        $stmt->execute([$imageId, $vehicleId]);
        $img = $stmt->fetch();
        if (!$img) {
            jsonResponse(['success' => false, 'message' => 'Image not found.'], 404);
        }
        setVehicleMainImage($vehicleId, $img['image_path']);
        jsonResponse(['success' => true, 'message' => 'Main image updated.']);
    }
}

jsonResponse(['success' => false, 'message' => 'Invalid request.'], 400);
