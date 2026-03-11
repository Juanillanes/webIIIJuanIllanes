<?php
$hora_real = '';
$mensaje_clase = 'info'; // para cambiar color según resultado

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['hora'])) {
    $hora_espejo = trim($_POST['hora']);
    
    if (preg_match('/^(\d{1,2}):(\d{2})$/', $hora_espejo, $matches)) {
        $hh = (int)$matches[1];
        $mm = (int)$matches[2];
        
        if ($hh >= 0 && $hh <= 12 && $mm >= 0 && $mm <= 59) {
            $minutos_espejo = ($hh % 12) * 60 + $mm;
            $minutos_real   = 720 - $minutos_espejo;
            
            $hora_real_num  = ($minutos_real / 60) % 12;
            $minutos_real   = $minutos_real % 60;
            
            $hora_mostrar   = ($hora_real_num == 0) ? 12 : $hora_real_num;
            $hora_real      = sprintf("%02d:%02d", $hora_mostrar, $minutos_real);
            $mensaje_clase  = 'success';
        } else {
            $hora_real     = "Hora fuera de rango (00–12 : 00–59)";
            $mensaje_clase = 'error';
        }
    } else {
        $hora_real     = "Formato inválido. Usa HH:MM (ej: 10:45)";
        $mensaje_clase = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reloj en el Espejo - ¿Qué hora es realmente?</title>
    <style>
        :root {
            --primary: #4a6bff;
            --success: #28a745;
            --error:   #dc3545;
            --light:   #f8f9fa;
            --dark:    #343a40;
            --gray:    #6c757d;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
            padding: 2.5rem 2rem;
            width: 100%;
            max-width: 480px;
            color: var(--dark);
            text-align: center;
        }

        h1 {
            font-size: 2.1rem;
            margin-bottom: 1.2rem;
            color: var(--primary);
        }

        h2 {
            font-size: 1.4rem;
            margin-bottom: 1.8rem;
            color: var(--gray);
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
        }

        label {
            font-size: 1.1rem;
            font-weight: 500;
            color: var(--dark);
        }

        input[type="text"] {
            padding: 14px 16px;
            font-size: 1.25rem;
            border: 2px solid #ced4da;
            border-radius: 10px;
            text-align: center;
            transition: all 0.25s;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(74, 107, 255, 0.2);
        }

        button {
            background: var(--primary);
            color: white;
            border: none;
            padding: 14px 24px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.25s;
        }

        button:hover {
            background: #3a55d9;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(74, 107, 255, 0.3);
        }

        .resultado {
            margin-top: 2rem;
            padding: 1.5rem;
            border-radius: 12px;
            font-size: 1.6rem;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .success {
            background: rgba(40, 167, 69, 0.15);
            color: var(--success);
            border: 2px solid var(--success);
        }

        .error {
            background: rgba(220, 53, 69, 0.15);
            color: var(--error);
            border: 2px solid var(--error);
        }

        .info {
            background: rgba(74, 107, 255, 0.1);
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .small {
            font-size: 1rem;
            margin-top: 0.8rem;
            color: var(--gray);
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Reloj en el Espejo</h1>
    <h2>¿Qué hora ves reflejada?</h2>

    <form method="post">
        <label>Hora que ves (formato 12h)</label>
        <input type="text" name="hora" placeholder="10:00" value="<?= htmlspecialchars($_POST['hora'] ?? '') ?>" required pattern="\d{1,2}:\d{2}" title="Formato: HH:MM (ej: 9:45)">
        <button type="submit">Descubrir hora real</button>
    </form>

    <?php if ($hora_real !== ''): ?>
        <div class="resultado <?= $mensaje_clase ?>">
            <?= htmlspecialchars($hora_real) ?>
            <?php if ($mensaje_clase === 'success'): ?>
                <div class="small">← esta es la hora real</div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>