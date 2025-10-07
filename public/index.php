<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/../src/Model/Agent.php';
require_once __DIR__ . '/../src/Model/Buyer.php';
require_once __DIR__ . '/../src/Model/Property.php';
require_once __DIR__ . '/../src/Model/Listing.php';
require_once __DIR__ . '/../src/Service/ListingService.php';

//function h(string $s) : string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

// inicializamos servicios con ejemplos
    $service = new ListingService();

    $agent = new Agent("Maria Lopez", "maria@propi.com");

    $buyer = new Buyer("Juan Perez", "juan@comprador.com", 5000);

    $p1 = new Property("P-001", "Loft Escalón", "San Salvador", "Cozy house in San Salvador", 135000, 60, 3, ["Parqueo","Seguridad"], $agent);
    $p2 = new Property("P-002", "Apto Vista Volcán", "Santa Tecla", "Modern apartment with volcano view", 155000, 72, 3, ["Parqueo","Piscina","Seguridad"], $agent);
    $p3 = new Property("P-003", "Garden Apartment", "San Salvador", "Charming garden apartment", 149000, 69, 2, ["Parqueo"], $agent);
    $p4 = new Property("P-004", "Casa Colonial", "Antiguo Cuscatlán", "Beautiful colonial house", 250000, 120, 4, ["Parqueo","Piscina","Seguridad","Jardín"], $agent);

    $l1 = new Listing("L-001", $p1, $agent);
    $l2 = new Listing("L-002", $p2, $agent);
    $l3 = new Listing("L-003", $p3, $agent);
    $l4 = new Listing("L-004", $p4, $agent);


    $service->add($l1);
    $service->add($l2);
    $service->add($l3);
    $service->add($l4);

    $service->publish("L-001");
    $service->publish("L-002");
    $service->publish("L-003");
    $service->reserve("L-003");



    $_SESSION['service'] = serialize($service);



$sortedListings = $service->sorted();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Real Estate Listings</title>
    <style>
  body{font-family:system-ui; margin:20px;}
  table{border-collapse:collapse; width:100%;}
  th,td{border:1px solid #ddd; padding:8px; font-size:14px}
  th{background:#f7f7f7}
  .btn{padding:4px 8px; border:1px solid #ccc; text-decoration:none; border-radius:6px; margin-right:6px;}
</style>
</head>
<body>
    <h2>Real Estate Listings</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>City</th>
                <th>Estado</th>
                <th>Price</th>
                <th>Area (m²)</th>
                <th>Bedrooms</th>
                <th>Price/m²</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sortedListings as $listing): $p=$listing->property(); ?>
                <tr>
                    <td><?= $listing->id() ?></td>
                    <td><?= $p->title() ?></td>
                    <td><?= $p->city() ?></td>
                    <td><?= $listing->status() ?></td>
                    <td><?= $p->price() ?></td>
                    <td><?= $p->areaM2() ?></td>
                    <td><?= $p->bedrooms() ?></td>
                    <td><?= $p->pricePerM2() ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
