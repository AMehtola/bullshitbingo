<?php
// Tietokantayhteys
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bulbingo";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Yhteys epäonnistui: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");


// 25 satunnaista sana
$sql = "SELECT word FROM words ORDER BY RAND() LIMIT 25";
$result = $conn->query($sql);

$words = [];
if ($result && $result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    $words[] = $row['word'];
  }

}
$conn->close();
?>

<!DOCTYPE html>
<html lang="fi">
<head>
  <meta charset="UTF-8">
  <title>Bullshit Bingo</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      text-align: center;
      background: url('image.jpg') no-repeat center center fixed; 
      background-size: cover;
      margin: 0;
      padding: 0;
    }
    h1 { 
      margin: 20px; 
      color: white;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
    }
    #board {
      border-collapse: collapse;
      margin: 20px auto;
      box-shadow: 0 0 15px rgba(0,0,0,0.4);
      background: rgba(255,255,255,0.9);
    }
    td {
      border: 2px solid #333;
      padding: 20px;
      width: 120px;
      height: 120px;
      text-align: center;
      vertical-align: middle;
      background: white;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s, color 0.3s;
      user-select: none;
    }
    td.clicked { background: #4caf50; color: white; }
    button {
      margin-top: 15px;
      padding: 10px 20px;
      font-size: 16px;
      background: #2196f3;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    button:hover { background: #0b7dda; }
  </style>
</head>
<body>
  <h1>Bullshit Bingo</h1>
  <p style="color:white; text-shadow:1px 1px 3px black;">Klikkaa ruutuja ja yritä saada BINGO!</p>
  <table id="board">
    <?php
    $i = 0;
    for ($row=0; $row<5; $row++) {
      echo "<tr>";
      for ($col=0; $col<5; $col++) {
        $word = isset($words[$i]) ? $words[$i] : "";
        echo "<td>$word</td>";
        $i++;
      }
      echo "</tr>";
    }
    ?>
  </table>
  <button onclick="location.reload()">Uusi peli</button>

  <script>
    const cells = document.querySelectorAll("#board td");

    cells.forEach(cell => {
      cell.addEventListener("click", () => {
        cell.classList.toggle("clicked");
        checkBingo();
      });
    });

    function checkBingo() {
      const size = 5;
      let board = [];
      cells.forEach((cell, i) => {
        board[i] = cell.classList.contains("clicked");
      });

      let bingo = false;

      
      for (let r = 0; r < size; r++) {
        let rowWin = true;
        for (let c = 0; c < size; c++) {
          if (!board[r*size + c]) rowWin = false;
        }
        if (rowWin) bingo = true;
      }

      
      for (let c = 0; c < size; c++) {
        let colWin = true;
        for (let r = 0; r < size; r++) {
          if (!board[r*size + c]) colWin = false;
        }
        if (colWin) bingo = true;
      }

      
      let diag1 = true, diag2 = true;
      for (let i = 0; i < size; i++) {
        if (!board[i*size + i]) diag1 = false;
        if (!board[i*size + (size-1-i)]) diag2 = false;
      }
      if (diag1 || diag2) bingo = true;

      if (bingo) {
        setTimeout(() => alert("🎉 BINGO! 🎉"), 100);
      }
    }
  </script>
</body>
</html>
