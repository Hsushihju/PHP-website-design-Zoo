<html>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<head>
  <title>主頁</title>
  <link rel="stylesheet" type="text/css" href="zoo.css">

</head>
<body>
  <div class="wrapper">
    <div class="header">
      <h1 class="title">華沙動物園</h1>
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

        <main>
    <section class="intro">
      <h2>歡迎來到華沙動物園</h2>
      <p>華沙動物園是一處奇幻與自然共融的樂園，擁有豐富多樣的動物種類，從溫馴的羊、優雅的長頸鹿與河馬，到雄偉的大象與迅捷的羚羊。肉食區展示獅子、老虎、花豹、鬣狗與棕熊的野性之美。而可愛動物區則有萌萌的小熊貓、刺蝟、北極兔與銀喉長尾山雀，令人心都融化！還有一些「有點兇」的角色，像佛羅里達沼澤貓與百步蛇，讓人又怕又愛。更奇幻的是這裡還住著龍—秦徹與今汐、靈珠與魔丸、四不像等神祕生物！當然，各式各樣的貓貓從緬因貓到貓貓糕也在等你來探訪！</p>
    </section>

   <a href="animal.php" class="section-row animal-row">
  <h3>動物</h3>
  <div class="carousel-container" id="animal-carousel">
    <div class="carousel-track">
      <?php
      $types = ["grass", "meat", "cute", "angry", "magic", "cat"];
      foreach ($types as $type) {
        for ($i = 1; $i <= 5; $i++) {
          echo "<img src='image/$type/animal_$i.jpg' class='carousel-item'>";
        }
      }
      ?>
    </div>
  </div>
</a>


 <a href="shop.php" class="section-row shop-row">
  <h3>商店</h3>
  <div class="carousel-container" id="shop-carousel">
    <div class="carousel-track">
      <?php
      $products = [
        1 => ["name" => "黑白熊雙層玻璃杯", "price" => 390, "img" => "image/shop/1.jpg"],
        2 => ["name" => "黑熊漫遊抱枕組", "price" => 420, "img" =>  "image/shop/2.jpg"], 
        3 => ["name" => "大貓熊圍兜", "price" => 250, "img" => "image/shop/3.jpg"], 
        4 => ["name" => "穿山甲摺疊扇", "price" => 120, "img" => "image/shop/4.jpg"], 
        5 => ["name" => "<110年園慶> 動物玻璃杯", "price" => 120, "img" =>  "image/shop/5.jpg"], 
        6 => ["name" => "穿山甲變色杯", "price" => 500, "img" => "image/shop/6.jpg"], 
        7 => ["name" => "河馬造型變色杯", "price" => 500, "img" => "image/shop/7.jpg"], 
        8 => ["name" => "大貓熊抱枕", "price" => 400, "img" =>  "image/shop/8.jpg"], 
        9 => ["name" => "大貓熊螢幕擦拭貼", "price" => 100, "img" => "image/shop/9.png"],
        10 => ["name" => "<110年園慶> 主題物種金屬吊飾", "price" => 100, "img" => "image/shop/10.jpg"],
        11 => ["name" => "黑熊頭巾", "price" => 270, "img" => "image/shop/11.jpg"],
        12 => ["name" => "TPzoo小書包", "price" => 195, "img" => "image/shop/12.jpg"],
      ];

      foreach ($products as $id => $item) {
        echo "<img src='{$item['img']}' class='carousel-item' alt='{$item['name']}'>";
      }
      ?>
    </div>
  </div>
</a>


    <a href="game.php" class="section-row game-row">
      <h3>遊戲</h3>
    </a>
    </section>

  </main>
    <p>聯絡我們：info@warsawzoo.com | 電話：02-1234-5678</p>
    </div>
    <footer class="footer">
      <h1>Copyright © 2025 第8組</h1>
    </footer>
   <script>
function cloneForLoop(trackId) {
  const track = document.querySelector(`#${trackId} .carousel-track`);
  const clones = track.innerHTML;
  track.innerHTML += clones; // 複製一份圖片讓動畫無縫接軌
}

cloneForLoop("animal-carousel");
cloneForLoop("shop-carousel");
</script>

</body>
</html>

