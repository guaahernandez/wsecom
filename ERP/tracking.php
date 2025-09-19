<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Seguimiento del Pedido</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f3f4f6;
      color: #1f2937;
    }

    .container {
      max-width: 800px;
      margin: 2rem auto;
      background: white;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      overflow: hidden;
    }

    .header {
      background-color: #2563eb;
      color: white;
      padding: 1.5rem;
    }

    .header h1 {
      font-size: 1.5rem;
      margin: 0;
    }

    .steps {
      position: relative;
      padding: 2rem 1.5rem;
    }

    .step {
      position: relative;
      padding-left: 4rem;
      margin-bottom: 2rem;
    }

    .step::before {
      content: '';
      position: absolute;
      left: 1rem;
      top: 0;
      bottom: 0;
      width: 2px;
      background-color: #d1d5db;
    }

    .step:last-child {
      margin-bottom: 0;
    }

    .step-icon {
      position: absolute;
      left: 0.5rem;
      top: 0.5rem;
      width: 2rem;
      height: 2rem;
      border-radius: 999px;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 10;
    }

    .completed .step-icon {
      background-color: #10b981;
      color: white;
      border: 3px solid #065f46;
    }

    .in-progress .step-icon {
      background-color: #3b82f6;
      color: white;
      border: 3px solid #2563eb;
      animation: pulse 2s infinite;
    }

    .pending .step-icon {
      background-color: #e5e7eb;
      color: #9ca3af;
      border: 3px solid #d1d5db;
    }

    .step-icon svg {
      width: 1.2rem;
      height: 1.2rem;
    }

    .step-content {
      background-color: #f9fafb;
      padding: 1rem 1.2rem;
      border-radius: 8px;
      border: 1px solid #e5e7eb;
    }

    .step-title {
      font-size: 1.1rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    .step-info {
      font-size: 0.9rem;
      color: #6b7280;
    }

    .footer {
      padding: 1rem 1.5rem;
      background-color: #f9fafb;
      border-top: 1px solid #e5e7eb;
      font-size: 0.85rem;
      color: #6b7280;
    }

    .footer a {
      color: #2563eb;
      text-decoration: underline;
    }

    @keyframes pulse {
      0% { transform: scale(1); opacity: 1; }
      50% { transform: scale(1.05); opacity: 0.6; }
      100% { transform: scale(1); opacity: 1; }
    }

    @media (max-width: 640px) {
      .steps {
        padding: 1.5rem 1rem;
      }

      .step {
        padding-left: 3.5rem;
      }

      .step-icon {
        left: 0.25rem;
        top: 0.25rem;
        width: 1.75rem;
        height: 1.75rem;
      }

      .step-content {
        padding: 0.75rem;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Seguimiento del Pedido #PED123456</h1>
    </div>

    <div class="steps">
      <?php
        $steps = [
          [
            'title' => 'Fecha de creación del pedido',
            'date' => '10 Mar 2025',
            'time' => '08:45 AM',
            'user' => 'Laura Mendoza',
            'status' => 'completed'
          ],
          [
            'title' => 'Fecha de creación del lote',
            'date' => '11 Mar 2025',
            'time' => '11:20 AM',
            'user' => 'Carlos Rojas',
            'status' => 'completed'
          ],
          [
            'title' => 'Fecha de carga del camión 1',
            'date' => '12 Mar 2025',
            'time' => '02:10 PM',
            'user' => 'Javier Torres',
            'status' => 'completed'
          ],
          [
            'title' => 'Fecha de recepción del camión 1',
            'date' => '13 Mar 2025',
            'time' => '09:00 AM',
            'user' => 'Sandra Gómez',
            'status' => 'completed'
          ],
          [
            'title' => 'Fecha de carga del camión 2',
            'date' => null,
            'time' => null,
            'user' => null,
            'status' => 'pending'
          ],
          [
            'title' => 'Fecha de recepción del camión 2',
            'date' => null,
            'time' => null,
            'user' => null,
            'status' => 'pending'
          ],
        ];

        foreach ($steps as $index => $step):
      ?>
        <div class="step <?= $step['status'] ?>">
          <div class="step-icon">
            <?php if ($step['status'] === 'completed'): ?>
              <svg viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
              </svg>
            <?php elseif ($step['status'] === 'in-progress'): ?>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <circle cx="12" cy="12" r="10" stroke-width="2" stroke-dasharray="60" stroke-dashoffset="30" />
              </svg>
            <?php else: ?>
              <span>•</span>
            <?php endif; ?>
          </div>

          <div class="step-content">
            <div class="step-title"><?= $step['title'] ?></div>
            <?php if ($step['date']): ?>
              <div class="step-info">
                <strong>Fecha:</strong> <?= $step['date'] ?> - <?= $step['time'] ?><br>
                <strong>Usuario:</strong> <?= $step['user'] ?>
              </div>
            <?php else: ?>
              <div class="step-info">Pendiente de registro</div>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="footer">
      ¿Tienes preguntas sobre tu pedido? <a href="#">Contáctanos</a>
    </div>
  </div>
</body>
</html>