<?php
// save_order.php
header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);
if(!$data){
    echo json_encode(['success'=>false,'error'=>'No JSON recibido']); exit;
}
// limpieza básica
$mesero_id = isset($data['id_mesero']) ? substr($data['id_mesero'],0,50) : '';
$mesero_nombre = isset($data['nombre_mesero']) ? substr($data['nombre_mesero'],0,100) : '';
$mesa_num = isset($data['mesa_num']) ? substr($data['mesa_num'],0,50) : '';
$ubicacion = isset($data['ubicacion']) ? substr($data['ubicacion'],0,200) : '';
$telefono = isset($data['telefono']) ? substr($data['telefono'],0,50) : '';
$items = isset($data['items']) && is_array($data['items']) ? $data['items'] : [];

if(empty($mesero_id) || empty($mesero_nombre) || count($items)==0){
    echo json_encode(['success'=>false,'error'=>'Faltan datos obligatorios']); exit;
}

// calculos
$total = 0.0;
foreach($items as $it){
    $qty = intval($it['qty']);
    $price = floatval($it['price']);
    $total += $qty * $price;
}

// conectar DB
$servidor = "localhost"; $usuario="root"; $password=""; $db="restaurante";
$conn = new mysqli($servidor,$usuario,$password,$db);
if($conn->connect_error){ echo json_encode(['success'=>false,'error'=>'Error DB']); exit; }
$conn->set_charset("utf8mb4");

// inserta orden
$stmt = $conn->prepare("INSERT INTO orders (mesero_id, mesero_nombre, mesa_num, total, ubicacion, telefono) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssiss", $mesero_id, $mesero_nombre, $mesa_num, $total, $ubicacion, $telefono);
$ok = $stmt->execute();
if(!$ok){ echo json_encode(['success'=>false,'error'=>'Error insert order']); exit; }
$order_id = $stmt->insert_id;
$stmt->close();

// inserta items
$stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, qty, price, notes, subtotal) VALUES (?,?,?,?,?,?,?)");
foreach($items as $it){
    $pid = isset($it['product_id']) ? substr($it['product_id'],0,50) : '';
    $pname = isset($it['name']) ? substr($it['name'],0,150) : '';
    $qty = intval($it['qty']);
    $price = floatval($it['price']);
    $notes = isset($it['notes']) ? substr($it['notes'],0,255) : '';
    $subtotal = $qty * $price;
    $stmt2->bind_param("issidid", $order_id, $pid, $pname, $qty, $price, $notes, $subtotal);
    // Nota: PHP bind_param tipos - ajustar: i s s i d s d -> but PHP doesn't accept 'd' in some versions; we'll bind as strings for simplicity
    // To avoid complexity, use separate query:
    $q = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, qty, price, notes, subtotal) VALUES (?,?,?,?,?,?,?)");
    $q->bind_param("issidss", $order_id, $pid, $pname, $qty, $price, $notes, $subtotal);
    $q->execute();
    $q->close();
}
if(isset($q)){} // noop

// generar ticket .txt
$folder = __DIR__ . '/../comandas/';
if(!is_dir($folder)) mkdir($folder, 0755, true);
$ticket_name = 'comanda_' . date('Ymd_His') . "_{$order_id}.txt";
$path = $folder . $ticket_name;

$lines = [];
$lines[] = "HANA NO NIWA - COMANDA";
date_default_timezone_set('America/Mexico_City');
$lines[] = "Fecha: ".date('Y-m-d H:i:s');
$lines[] = "Mesero:\n{$mesero_nombre}";
$lines[] = "(ID: {$mesero_id})";
$lines[] = "Mesa: {$mesa_num}";
$lines[] = "Ubicación: {$ubicacion}";
$lines[] = "Teléfono: {$telefono}";
$lines[] = "-------------------------";
foreach($items as $it){
    $qty = intval($it['qty']);
    $name = $it['name'];
    $price = number_format(floatval($it['price']),2);
    $subtotal = number_format($qty * floatval($it['price']),2);
    $notes = isset($it['notes']) && $it['notes'] ? " Notas: \n {$it['notes']}" : "";
    
    // Mostramos la cantidad y precio en una línea
    $lines[] = "{$qty} x {$name}";
    $lines[] = "Costo Unitario: $ {$price}";
    // Mostramos el subtotal en la siguiente línea
    $lines[] = "Subtotal: $ {$subtotal}";
    $lines[] = "{$notes}";
    // Línea separadora para mejor lectura
    $lines[] = "";
}

$lines[] = "-------------------------";
$lines[] = "TOTAL: $ " . number_format($total,2);
$lines[] = "ID Orden: {$order_id}";

file_put_contents($path, implode(PHP_EOL, $lines));

// actualizar ticket_path en orders
$ticket_rel_path = 'comandas/' . $ticket_name;
$u = $conn->prepare("UPDATE orders SET ticket_path = ? WHERE id = ?");
$u->bind_param("si", $ticket_rel_path, $order_id);
$u->execute();
$u->close();

$conn->close();

echo json_encode(['success'=>true,'order_id'=>$order_id,'ticket_path'=>$ticket_rel_path]);
