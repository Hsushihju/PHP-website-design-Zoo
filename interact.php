<html>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<head>
  <title>互動</title>

  <link rel="stylesheet" type="text/css" href="zoo.css">
</head>
<body>
  <div class="wrapper">
    <div class="header">
      <h1 class="title">互動</h1>
      <img src="image/background.png" alt="背景" class="bg-pic">
    </div>
    <nav>
        <ul class="navbar">
          <li><a href="index.php">主頁</a></li>
          <li><a href="shop.php">商店</a></li>
          <li><a href="animal.php">動物</a></li>
          <li><a href="game.php">遊戲</a></li>
          <li><a href="about.php">關於我們</a></li>
        </ul>
      </nav>
    <?php

      $id = isset($_GET['id']) ? $_GET['id'] : '沒有ID';
      $name = isset($_GET['name']) ? $_GET['name'] : '沒有名稱';
      $type = isset($_GET['type']) ? $_GET['type'] : '分類不明';

      echo "<h1>$name</h1>";
      $imagePath = "image/" . htmlspecialchars($type) . "/animal_" . htmlspecialchars($id) . ".jpg";


      echo "<div class='interact-container'>";
      echo "<div class='interact-path'>
                <img src='$imagePath' alt='$name' class='interact-img'>
            ";
      echo "<div class='heart-container'>";
            for ($i = 0; $i < 5; $i++) {
                echo "<span class='heart' id='heart$i' style='font-size:40px'>♡</span>";
            }
      echo "</div>
          </div>";

      echo "<div class='interact-button-display'>
                <button onclick=\"alert('你餵了 " . htmlspecialchars($name) . "！它看起來很開心！')\" class='interact-button'>餵食</button>
                <button onclick=\"alert('你和 " . htmlspecialchars($name) . " 互動了！牠對你很有興趣！')\" class='interact-button'>互動</button>
                <a href='animal.php'><button class='interact-button'>回上一頁</button></a>
            </div>";
      echo "</div>";
    ?>

    </div>
    <script>
      let affection = 0;
      const hearts = [];

      for (let i = 0; i < 5; i++) {
        hearts.push(document.getElementById('heart' + i));
      }

      function addAffection(action) {
        if (affection >= 5) {
          alert("你的好感度已滿！");
          return;
        }

        hearts[affection].textContent = '❤️';
        affection++;

        let msg = action === 'feed'
          ? "你餵了 <?= htmlspecialchars($name) ?>！牠看起來很開心！好感度 +1"
          : "你和 <?= htmlspecialchars($name) ?> 互動了！牠對你很有興趣！好感度 +1";
        
        alert(msg);
      }

      document.querySelector('.interact-button-display').innerHTML = `
        <button onclick="addAffection('feed')" class="interact-button">餵食</button>
        <button onclick="addAffection('interact')" class="interact-button">互動</button>
        <a href='animal.php'><button class='interact-button'>回上一頁</button></a>
      `;
    </script>
    <footer class="footer">
      <h1>Copyright © 2025 第8組</h1>
    </footer>
</body>
</html>
