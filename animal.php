<html>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<head>
  <title>動物</title>
  <link rel="stylesheet" type="text/css" href="zoo.css">
</head>
<body>
  <div class="wrapper">
    <div class="header">
      <h1 class="title">動物</h1>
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
      echo "<br>";
      echo "<h1 class='section-title grass'>草食動物</h1>";
      echo "<br>";
      $grass = ["羊", "大象", "羚羊", "長頸鹿", "犀牛"];
      echo "<div class='row'>";
      for ($i = 1; $i <= 5; $i++) { 
        $name = $grass [$i - 1];
        echo "<div class='animal-container'>
              <a href='interact.php?type=grass&id=$i&name=$name'>
              <img src='image/grass/animal_$i.jpg' class='animal'>
              </a>
              <div class='animal-name'>$name</div>
              </div>";
      }
      echo "</div>";

      
      echo "<br>";
      echo "<h1 class='section-title meat'>肉食動物</h1>";
      echo "<br>";
      $meat = ["獅子", "老虎", "鬣狗", "花豹", "棕熊"];

      echo "<div class='row'>";
      for ($i = 1; $i <= 5; $i++) { 
        $name = $meat [$i - 1];
        echo "<div class='animal-container'>
              <a href='interact.php?type=meat&id=$i&name=$name'>
              <img src='image/meat/animal_$i.jpg' class='animal'>
              </a>
              <div class='animal-name'>$name</div>
              </div>";
      }
      echo "</div>";

      
      echo "<br>";
      echo "<h1 class='section-title cute'>可愛小動物</h1>";
      echo "<br>";
      $cute = ["小熊貓", "貓貓", "北極兔", "刺蝟", "銀喉長尾山雀"];

      echo "<div class='row'>";
      for ($i = 1; $i <= 5; $i++) { 
        $name = $cute [$i - 1];
        echo "<div class='animal-container'>
              <a href='interact.php?type=cute&id=$i&name=$name'>
              <img src='image/cute/animal_$i.jpg' class='animal'>
              </a>
              <div class='animal-name'>$name</div>
              </div>";
      }
      echo "</div>";
      echo "<br>";
      echo "<h1 class='section-title angry'>有點兇的小動物</h1>";
      echo "<br>";
      $angry = ["佛羅里達沼澤貓貓", "看起來想咬死你的貓", "比特犬", "迅猛龍", "百步蛇"];

      echo "<div class='row'>";
      for ($i = 1; $i <= 5; $i++) { 
        $name = $angry [$i - 1];
        echo "<div class='animal-container'>
              <a href='interact.php?type=angry&id=$i&name=$name'>
              <img src='image/angry/animal_$i.jpg' class='animal'>
              </a>
              <div class='animal-name'>$name</div>
              </div>";
      }
      echo "</div>";
      echo "<br>";
      echo "<h1 class='section-title magic'>奇幻生物</h1>";
      echo "<br>";
      $magic = ["龍-秦徹", "靈珠與魔丸", "四不像(有獸焉)", "龍-今汐", "黑色列空座"];

      echo "<div class='row'>";
      for ($i = 1; $i <= 5; $i++) { 
        $name = $magic  [$i - 1];
        echo "<div class='animal-container'>
              <a href='interact.php?type=magic&id=$i&name=$name'>
              <img src='image/magic/animal_$i.jpg' class='animal'>
              </a>
              <div class='animal-name'>$name</div>
              </div>";
      }
      echo "</div>";
      echo "<br>";
      echo "<h1 class='section-title cat'>各種貓貓</h1>";
      echo "<br>";
      $cat = ["緬因貓", "挪威森林貓", "鴛鴦眼貓貓", "散貓貓", "貓貓糕"];

      echo "<div class='row'>";
      for ($i = 1; $i <= 5; $i++) { 
        $name = $cat  [$i - 1];
        echo "<div class='animal-container'>
              <a href='interact.php?type=cat&id=$i&name=$name'>
              <img src='image/cat/animal_$i.jpg' class='animal'>
              </a>
              <div class='animal-name'>$name</div>
              </div>";
      }
      echo "</div>";
      echo "<br>";

  ?>
  </div>
    <footer class="footer">
      <h1>Copyright © 2025 第8組</h1>
    </footer>
</body>
</html>

