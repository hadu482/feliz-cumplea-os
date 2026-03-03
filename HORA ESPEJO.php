<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>🪞 Reloj en el Espejo</title>
  <style>
    body {
      background-color: black;
      color: white;
      font-family: Arial, sans-serif;
      text-align: center;
      padding-top: 50px;
    }
    label {
      color: yellow;
      font-size: 16px;
    }
    input {
      font-size: 18px;
      text-align: center;
      margin: 10px;
    }
    button {
      background-color: green;
      color: white;
      font-size: 16px;
      padding: 5px 15px;
      border: none;
      cursor: pointer;
    }
    #resultado {
      margin-top: 20px;
      font-size: 20px;
      color: cyan;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <h2>🪞 Reloj en el Espejo</h2>
  <form method="post">
    <label for="hora">Hora en el espejo (HH:MM):</label><br>
    <input type="text" name="hora" id="hora" placeholder="01:45"><br>
    <button type="submit">Calcular</button>
  </form>

  <div id="resultado">
    <?php
    function hora_real($tiempo) {
        try {
            list($h, $m) = explode(":", $tiempo);
            $h = intval($h);
            $m = intval($m);

            if ($m == 0) {
                $h = 12 - $h;
                $m = 0;
            } else {
                $h = 11 - $h;
                $m = 60 - $m;
            }
            if ($h < 0) $h += 12;
            if ($h == 12) $h = 0;

            return sprintf("%02d:%02d", $h, $m);
        } catch (Exception $e) {
            return "Formato inválido";
        }
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $hora_espejo = $_POST["hora"];
        $resultado = hora_real($hora_espejo);
        echo "Hora real: " . $resultado;
    }
    ?>
  </div>
</body>
</html>