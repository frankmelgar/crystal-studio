<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/bootstrap.php';

$services = [
    ['name' => 'Uñas acrílicas', 'price' => '12.99', 'duration' => '90 min', 'description' => 'Diseños elegantes y personalizados para realzar tus manos.'],
    ['name' => 'Pestañas', 'price' => '17.99', 'duration' => '120 min', 'description' => 'Extensiones con efecto natural, ojo de gato, muñeca o ardilla.'],
    ['name' => 'Acri-pie', 'price' => 'Por consultar', 'duration' => '60 min', 'description' => 'Un acabado cuidado y sofisticado para tus pies.'],
];

function page_header(string $title, string $active = ''): void { ?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="description" content="Crystal Studio: uñas acrílicas, pestañas y acri-pie en El Salvador."><title><?= htmlspecialchars($title) ?> | Crystal Studio</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet"><link rel="stylesheet" href="assets/css/styles.css"></head><body><header class="site-header container"><a class="brand" href="index.php" aria-label="Crystal Studio, inicio"><img class="brand-mark" src="assets/images/brand/crystal-studio-logo.jpeg" alt="Logo Crystal Studio"><span>Crystal Studio</span></a><nav class="site-nav" aria-label="Navegación principal"><?php foreach (['inicio'=>['Inicio','index.php'],'servicios'=>['Servicios','servicios.php'],'galeria'=>['Galería','galeria.php'],'reserva'=>['Reservar','reservar.php']] as $key => [$label, $url]): ?><a class="<?= $active === $key ? 'is-active' : '' ?>" href="<?= $url ?>"><?= $label ?></a><?php endforeach; ?></nav></header>
<?php }
function page_footer(): void { ?></main><footer class="site-footer"><span>Crystal Studio</span><p>Nails · Lashes · Beauty</p></footer></body></html><?php }
