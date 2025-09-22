<?php
session_start();

$cards = [
  1 => ["name" => "羊", "type" => "草食", "attack" => 10, "image" => "image/grass/animal_1.jpg"],
  2 => ["name" => "大象", "type" => "草食", "attack" => 90, "image" => "image/grass/animal_2.jpg"],
  3 => ["name" => "犀牛", "type" => "草食", "attack" => 80, "image" => "image/grass/animal_5.jpg"],
  4 => ["name" => "花豹", "type" => "肉食", "attack" => 40, "image" => "image/meat/animal_4.jpg"],
  5 => ["name" => "獅子", "type" => "肉食", "attack" => 50, "image" => "image/meat/animal_1.jpg"],
  6 => ["name" => "棕熊", "type" => "肉食", "attack" => 60, "image" => "image/meat/animal_5.jpg"],
  7 => ["name" => "貓貓", "type" => "可愛捏", "attack" => 01, "image" => "image/cute/animal_2.jpg"],
  8 => ["name" => "龍", "type" => "奇幻", "attack" => 1000, "image" => "image/magic/animal_4.jpg"],
];

$playerCard = null;
$cpuCard = null;
$result = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $playerId = rand(1, count($cards));
  $cpuId = rand(1, count($cards));
  $playerCard = $cards[$playerId];
  $cpuCard = $cards[$cpuId];

  if ($playerCard["attack"] > $cpuCard["attack"]) {
    $result = "你贏了！🎉";
  } elseif ($playerCard["attack"] < $cpuCard["attack"]) {
    $result = "你輸了... 😢";
  } else {
    $result = "平手！🤝";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>卡牌對決</title>
  <link rel="stylesheet" href="zoo.css">
  <style>
    /* 套用和徽章遊戲相同的樣式 */
    .container {
      display: flex;
      gap: 40px;
    }
    .left, .right {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .left {
      flex: 1;
      text-align: center;
    }
    .right {
      flex: 1;
      text-align: center;
    }
    .card-image {
      width: 150px;
      height: 150px;
      object-fit: cover;
      margin-bottom: 10px;
    }
    .vs {
      font-size: 24px;
      margin: 20px 0;
    }
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="header">
      <h1 class="title">卡牌對決遊戲</h1>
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

    <div class="container">
      <div class="left">
        <h2>點擊開始對決！</h2>
        <form method="post">
          <button type="submit">開始對決</button>
        </form>

        <?php if ($playerCard): ?>
          <div class="vs">
            <strong><?= $result ?></strong>
          </div>
        <?php endif; ?>
      </div>

      <div class="right">
        <?php if ($playerCard && $cpuCard): ?>
          <div style="display: flex; justify-content: space-around; align-items: center;">
            <div>
              <h3>你</h3>
              <img src="<?= $playerCard['image'] ?>" class="card-image">
              <p><?= $playerCard["name"] ?> (<?= $playerCard["type"] ?>)</p>
              <p>攻擊力：<?= $playerCard["attack"] ?></p>
            </div>
            <div>
              <h3>電腦</h3>
              <img src="<?= $cpuCard['image'] ?>" class="card-image">
              <p><?= $cpuCard["name"] ?> (<?= $cpuCard["type"] ?>)</p>
              <p>攻擊力：<?= $cpuCard["attack"] ?></p>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <footer class="footer">
      <h1>Copyright © 2025 第8組</h1>
    </footer>
  </div>
</body>
</html>
