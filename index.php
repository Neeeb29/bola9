<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Simulasi Akurasi Bola 9</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #006400, #228B22);
      color: #fff;
      text-align: center;
      padding: 20px;
    }

    h2 {
      margin-bottom: 20px;
      text-shadow: 2px 2px 4px #000;
    }

    form {
      background: rgba(0, 0, 0, 0.4);
      padding: 20px;
      border-radius: 12px;
      display: inline-block;
      margin-bottom: 25px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.5);
    }

    label {
      font-weight: bold;
    }

    input[type="number"] {
      width: 70px;
      padding: 5px;
      margin: 5px;
      border-radius: 6px;
      border: none;
      text-align: center;
    }

    input[type="submit"] {
      margin-top: 15px;
      padding: 10px 20px;
      background: #FFD700;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      color: #000;
      transition: 0.3s;
    }

    input[type="submit"]:hover {
      background: #FFA500;
      transform: scale(1.05);
    }

    .result {
      background: rgba(0, 0, 0, 0.5);
      padding: 15px;
      border-radius: 12px;
      margin: 20px auto;
      width: 300px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.4);
    }

    .canvas {
      position: relative;
      width: 600px;
      height: 400px;
      background: #006400;
      border: 4px solid #333;
      margin: 30px auto;
      border-radius: 12px;
      box-shadow: inset 0 0 20px rgba(0,0,0,0.7);
      overflow: hidden;
    }

    .ball {
      position: absolute;
      width: 30px;
      height: 30px;
      background: yellow;
      color: black;
      font-weight: bold;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 0 10px #fff;
      transform: translate(-50%, -50%);
      z-index: 2;
    }

    .hole {
      position: absolute;
      width: 40px;
      height: 40px;
      background: black;
      color: white;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      transform: translate(-50%, -50%);
      box-shadow: inset 0 0 10px #333;
      z-index: 2;
    }

    .line {
      position: absolute;
      height: 3px;
      background: red;
      transform-origin: 0 50%;
      z-index: 1;
    }
  </style>
</head>
<body>
  <h2>🎱 Simulasi Akurasi Bola 9 Masuk Lubang</h2>

  <form method="post">
    <label>Posisi Bola 9 (x, y):</label><br>
    X: <input type="number" name="ball_x" required>
    Y: <input type="number" name="ball_y" required><br><br>

    <label>Posisi Lubang (x, y):</label><br>
    X: <input type="number" name="hole_x" required>
    Y: <input type="number" name="hole_y" required><br><br>

    <input type="submit" value="Hitung Akurasi">
  </form>

  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ball_x = $_POST['ball_x'];
    $ball_y = $_POST['ball_y'];
    $hole_x = $_POST['hole_x'];
    $hole_y = $_POST['hole_y'];

    $distance = sqrt(pow($hole_x - $ball_x, 2) + pow($hole_y - $ball_y, 2));
    $angle = atan2($hole_y - $ball_y, $hole_x - $ball_x) * (180 / pi());

    // Simulasi akurasi berdasarkan jarak
    if ($distance < 50) {
      $accuracy = "🔥 Tinggi";
    } elseif ($distance < 150) {
      $accuracy = "⚡ Sedang";
    } else {
      $accuracy = "❌ Rendah";
    }

    echo "<div class='result'>";
    echo "<h3>Hasil Simulasi</h3>";
    echo "📏 Jarak ke lubang: " . round($distance, 2) . " px<br>";
    echo "📐 Sudut tembakan: " . round($angle, 2) . "°<br>";
    echo "🎯 Akurasi: <strong>$accuracy</strong>";
    echo "</div>";

    // Hitung panjang & posisi garis
    $line_length = $distance;
    $line_left = $ball_x;
    $line_top = $ball_y;
    $line_angle = $angle;

    // Visualisasi
    echo "<div class='canvas'>";
    echo "<div class='ball' style='left: {$ball_x}px; top: {$ball_y}px;'>9</div>";
    echo "<div class='hole' style='left: {$hole_x}px; top: {$hole_y}px;'>O</div>";
    echo "<div class='line' style='left: {$line_left}px; top: {$line_top}px; width: {$line_length}px; transform: rotate({$line_angle}deg);'></div>";
    echo "</div>";
  }
  ?>
</body>
</html>
