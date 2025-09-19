<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Seguimiento del Pedido</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }

    .tracking-container {
      max-width: 700px;
      margin: 2rem auto;
    }

    .step {
      position: relative;
      padding-left: 40px;
      padding-top: 10px;
      padding-bottom: 10px;
      min-height: 50px;
    }

    .step::before {
      content: '';
      position: absolute;
      left: 14px;
      top: 0;
      bottom: 0;
      width: 2px;
      background-color: #ced4da;
    }

    .step:last-child::before {
      display: none;
    }

    .step-icon {
      position: absolute;
      left: 0;
      top: 0;
      width: 30px;
      height: 30px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 10;
      font-size: 1.1rem;
    }

    .completed .step-icon {
      background-color: #198754;
      color: white;
      border: 2px solid #135d3d;
    }

    .in-progress .step-icon {
      background-color: #0d6efd;
      color: white;
      border: 2px solid #0a42c7;
      animation: pulse 2s infinite;
    }

    .pending .step-icon {
      background-color: #e9ecef;
      color: #6c757d;
      border: 2px solid #ced4da;
    }

    .step-content {
      font-size: 0.95rem;
    }

    @keyframes pulse {
      0% { transform: scale(1); opacity: 1; }
      50% { transform: scale(1.05); opacity: 0.6; }
      100% { transform: scale(1); opacity: 1; }
    }
  </style>
</head>
<body>

  <div class="tracking-container">
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-primary text-white">
        <h5 class="card-title mb-0">Rastreo PED #123456 - Cod: 05-P-PIN - ORG: PEDIDO</h5>
      </div>
      <div class="card-body p-3">

        <?php
          $steps = [
            [
              'title' => 'Fecha creación pedido',
              'date' => '10 Mar 2025',
              'time' => '08:45 AM',
              'user' => 'Laura Mendoza',
              'status' => 'completed'
            ],
            [
              'title' => 'Fecha creación lote - Bodega origen: 02',
              'date' => '11 Mar 2025',
              'time' => '11:20 AM',
              'user' => 'Carlos Rojas',
              'status' => 'completed'
            ],
            [
              'title' => 'Fecha carga camión - Bodega origen: 02',
              'date' => '12 Mar 2025',
              'time' => '02:10 PM',
              'user' => 'Javier Torres',
              'status' => 'completed'
            ],
            [
              'title' => 'Fecha recepción camión - Escala C.P.D.',
              'date' => '13 Mar 2025',
              'time' => '09:00 AM',
              'user' => 'Sandra Gómez',
              'status' => 'in-progress'
            ],
            [
              'title' => 'Fecha despacho camión - Escala C.P.D.',
              'date' => null,
              'time' => null,
              'user' => null,
              'status' => 'pending'
            ],
            [
              'title' => 'Fecha recepción camión - Bodega destino: 03',
              'date' => null,
              'time' => null,
              'user' => null,
              'status' => 'pending'
            ],
          ];

          foreach ($steps as $step):
        ?>
          <div class="step <?= $step['status'] ?>">
            <div class="step-icon">
              <?php if ($step['status'] === 'completed'): ?>
                <i class="bi bi-check"></i>
              <?php elseif ($step['status'] === 'in-progress'): ?>
                <i class="bi bi-hourglass-split"></i>
              <?php else: ?>
                <span>•</span>
              <?php endif; ?>
            </div>
            <div class="step-content">
              <strong><?= $step['title'] ?></strong><br>
              <?php if ($step['date']): ?>
                <small class="text-muted">
                  <?= $step['date'] ?> - <?= $step['time'] ?>
                  <!-- <br> -->
                  <em><?= $step['user'] ?></em>
                </small>
              <?php else: ?>
                <small class="text-muted fst-italic">Pendiente de registro</small>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      
    </div>
  </div>

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons @1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <!-- Bootstrap JS (opcional) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap @5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>