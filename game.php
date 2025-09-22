<html>
<head>
  <meta charset="utf-8">
  <title>遊戲</title>
  <link rel="stylesheet" type="text/css" href="zoo.css">
  <style>
body {
  background-image: url('image/gameground.png'); 
  background-size: cover;
  background-repeat: no-repeat;
  background-position: center 200px;
}


    .arcade-menu {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      gap: 40px;
    }

.game-card {
  background: white;          
  color: black;               
  border: 4px solid #444;
  border-radius: 16px;
  padding: 20px;
  width: 220px;
  text-align: center;
  transition: 0.3s;
  box-shadow: 0 0 10px #000;
  cursor: pointer;
}


    .game-card img {
      width: 100%;
      border-radius: 10px;
      margin-bottom: 10px;
    }

.game-card.selected,
.game-card:hover {
  border-color: #f0f;
  box-shadow: 0 0 20px #f0f;
  transform: scale(1.1);
}

  </style>
</head>
<body>
  <div class="wrapper">
    <div class="header">
      <h1 class="title">選擇遊戲模式</h1>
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

  <div class="arcade-menu">
<div class="game-card selected" data-href="game1.php" tabindex="0">
  <img src="image/game1.jpg" alt="卡牌對決">
  <h2>卡牌對決</h2>
</div>
<div class="game-card" data-href="game2.php" tabindex="0">
  <img src="image/game2.jpg" alt="抽徽章">
  <h2>抽徽章</h2>
</div>

  </div>

<script>
  const cards = document.querySelectorAll('.game-card');
  let currentIndex = 0;

  function updateSelection(index) {
    cards.forEach(card => card.classList.remove('selected'));
    cards[index].classList.add('selected');
  }


  cards.forEach((card, index) => {
    card.addEventListener('click', () => {
      const href = card.getAttribute('data-href');
      window.location.href = href;
    });
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowRight') {
      currentIndex = (currentIndex + 1) % cards.length;
      updateSelection(currentIndex);
    } else if (e.key === 'ArrowLeft') {
      currentIndex = (currentIndex - 1 + cards.length) % cards.length;
      updateSelection(currentIndex);
    } else if (e.key === 'Enter') {
      const href = cards[currentIndex].getAttribute('data-href');
      window.location.href = href;
    }
  });

  updateSelection(currentIndex);
</script>
  <footer class="footer">
    <h1>Copyright © 2025 第8組</h1>
  </footer>
</body>
</html> 