<html>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<head>
  <title>抽徽章</title>
  <link rel="stylesheet" type="text/css" href="zoo.css">
  <style>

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
    }

    .draw-box {
      width: 200px;
      height: 200px;
      margin: 0 auto;
      background: url('image/game2/box.jpg') no-repeat center/contain;
      cursor: pointer;
    }

    .result {
      margin-top: 20px;
      font-size: 18px;
    }

    .badge-image {
      width: 100px;
      height: 100px;
      margin: 10px auto 0;
      display: none;
      display: block;
    }

    .badge-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 15px;
      margin-top: 20px;
    }

    .badge-slot {
      text-align: center;
    }

    .placeholder-box {
      width: 80px;
      height: 80px;
      background-color: #ddd;
      margin: 0 auto 5px;
      border-radius: 8px;
    }
    .badge-slot img {
      width: 80px;
      height: 80px;
      display: block;
      margin: 0 auto 5px;
    }

    .locked {
      filter: grayscale(100%) brightness(0.3);
    }

  </style>
</head>
<body>
  <div class="wrapper">
    <div class="header">
      <h1 class="title">抽徽章遊戲</h1>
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
      <h2>點擊箱子抽徽章！</h2>
      <div class="draw-box" id="drawBox"></div>
      <div class="result" id="result"></div>
      <img id="badgeImage" class="badge-image">
    </div>

 
    <div class="right">
      <h2>徽章圖鑑</h2>
      <div class="badge-grid" id="badgeGrid"></div>
    </div>
  </div>

  <script>
    const badgeCount = 9;
    const badgeGrid = document.getElementById("badgeGrid");
    const resultText = document.getElementById("result");
    const badgeImage = document.getElementById("badgeImage");


    function getOwnedBadges() {
      return JSON.parse(localStorage.getItem("ownedBadges")) || [];
    }


    function setOwnedBadges(badges) {
      localStorage.setItem("ownedBadges", JSON.stringify(badges));
    }

    localStorage.removeItem("ownedBadges");
    
    function updateCollection() {
      badgeGrid.innerHTML = "";
      const owned = getOwnedBadges();

      for (let i = 1; i <= badgeCount; i++) {
        const slot = document.createElement("div");
        slot.className = "badge-slot";

        if (owned.includes(i)) {
          const img = document.createElement("img");
          img.src = `image/game2/${i}.jpg`;
          slot.appendChild(img);
        } else {
          const placeholder = document.createElement("div");
          placeholder.className = "placeholder-box";
          slot.appendChild(placeholder);
        }

        const label = document.createElement("div");
        label.textContent = owned.includes(i) ? "" : "徽章 #" + i;

        slot.appendChild(label);
        badgeGrid.appendChild(slot);
      }
    }



   function drawBadge() {
      const badgeId = Math.floor(Math.random() * badgeCount) + 1;
      resultText.textContent = `抽到徽章 #${badgeId}`;
      badgeImage.src = `image/game2/${badgeId}.jpg`;
      badgeImage.style.display = "block";

      let owned = getOwnedBadges();
      let isNew = false;

      if (!owned.includes(badgeId)) {
        owned.push(badgeId);
        setOwnedBadges(owned);
        updateCollection();
        isNew = true;
      }

      // ✅ 檢查是否集滿所有徽章
      if (owned.length === badgeCount && isNew) {
        setTimeout(() => {
          alert("🎉 恭喜你已收集完成所有徽章！");
        }, 300); // 延遲一點顯示，讓圖片先載入
      }
    }


    document.getElementById("drawBox").addEventListener("click", () => {
      resultText.textContent = "抽卡中...";
      badgeImage.style.display = "none";
      setTimeout(drawBadge, 300);
    });

    updateCollection();

  </script>
  </div>
    <footer class="footer">
      <h1>Copyright © 2025 第8組</h1>
    </footer>
</body>
</html>
