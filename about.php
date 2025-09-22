<html>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>關於我們</title>
  <link rel="stylesheet" href="zoo.css">
</head>
<body>
  <div class="wrapper">
    <div class="header">
      <h1 class="title">關於我們</h1>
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

    
      <h2>組員分工與心得</h2>
      <?php
      $team_members = [
          ["name" => "程式撰寫<br>陳新崴 ", "role" => "透過合作與溝通，不僅獲得許多實用建議，也學習用更有效率的方式撰寫程式"],
          ["name" => "程式撰寫<br>徐詩茹", "role" => "吸取期中經驗，這次改變策略，以使用者經驗為主，並感謝組員的配合，讓報告順利完成"],
          ["name" => "書面與美觀<br>林怡均", "role" => "透過與組員的密切討論，讓書面內容更貼近實作成果，也體會到非程式工作在團隊中同樣扮演著重要角色"],
          ["name" => "書面與美觀<br>李芷宣", "role" => "延續期中工作，運用過往經驗更快上手，並在書寫與編排過程中深化了對網站規劃與團隊合作的理解"]
      ];
      ?>
      <div class="team-row">
      <?php foreach ($team_members as $member): ?>
        <div class="flip-card">
          <div class="flip-card-inner">
            <div class="flip-card-front">
              <h3><?= $member['name'] ?></h3>

            </div>
            <div class="flip-card-back">
              <p><?= htmlspecialchars($member['role']) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  


      <div class="paper" style="text-align: center;">
        <h2>書面報告</h2>
        <br>
        <div class="report-links">
          <a href="期中書面報告.pdf" target="_blank">📄 期中書面報告</a>
          <a href="期末書面報告.pdf" target="_blank">📄 期末書面報告</a>
        </div>
      </div>
    </div>
  </div>

  <footer class="footer">
    <h1>Copyright © 2025 第8組</h1>
  </footer>
</body>
</html>
