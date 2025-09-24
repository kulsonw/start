<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Hitung Volume Kubus</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f9f9f9;
      padding: 20px;
    }
    .container {
      background: white;
      padding: 20px;
      max-width: 400px;
      margin: auto;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    input, button {
      padding: 8px;
      margin-top: 10px;
      width: 100%;
      border-radius: 5px;
      border: 1px solid #ccc;
    }
    button {
      background: purple;
      color: white;
      font-weight: bold;
      cursor: pointer;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Hitung Volume Kubus</h2>
  <form method="post">
    <label for="sisi">Masukkan panjang sisi (cm):</label>
    <input type="number" name="sisi" id="sisi" required>
    <button type="submit" name="hitung">Hitung</button>
  </form>

  <?php
  if ($_POST) {
    $sisi = $_POST['sisi'];
    $volume = $sisi * $sisi * $sisi;
    echo "<p>Volume kubus dengan sisi <b>$sisi cm</b> adalah <b>$volume cm³</b></p>";
  }
    echo '<a href="index.php">Back to Home</a>';
  ?>
</div>

</body>
</html>