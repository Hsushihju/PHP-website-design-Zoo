<?php
session_start();

// 商品資料：含圖片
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

// 加入購物車
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['product_id'])) {
    $product_id = (int)$_POST['product_id'];
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    if (!isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] = 0;
    }
    $_SESSION['cart'][$product_id]++;
}

// 移除商品
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['remove_id'])) {
    $remove_id = (int)$_POST['remove_id'];
    unset($_SESSION['cart'][$remove_id]);
}

// 清空購物車
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['clear_cart'])) {
    $_SESSION['cart'] = [];
}

// 結帳邏輯
$checkout_total = null;
$checkout_done = false;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['checkout'])) {
    $cart = $_SESSION['cart'] ?? [];
    $checkout_total = 0;
    foreach ($cart as $id => $qty) {
        if (isset($products[$id])) {
            $checkout_total += $products[$id]['price'] * $qty;
        }
    }
    $_SESSION['cart'] = []; // 清空購物車
    $checkout_done = true;
}
?>
<html>
<head>
  <meta charset="utf-8">
  <title>商店</title>
  <link rel="stylesheet" type="text/css" href="zoo.css">
<head>
  <meta charset="utf-8">
  <title>商店</title>
  <link rel="stylesheet" type="text/css" href="zoo.css">
  <style>
    /* 商品區塊排版 */
    .product-grid {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
      margin-top: 20px;
      max-width: 1200px;
      margin-left: auto;
      margin-right: auto;
    }

    .product-grid ul {
      display: contents;
      padding: 0;
      margin: 0;
      list-style: none;
    }

    .product-item {
      width: 250px;
      text-align: center;
      border: 1px solid #ccc;
      padding: 15px;
      border-radius: 10px;
      background-color: #f9f9f9;
      box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.1);
      transition: transform 0.2s, box-shadow 0.2s;
    }

    .product-item:hover {
      transform: translateY(-5px);
      box-shadow: 4px 4px 12px rgba(0, 0, 0, 0.15);
    }

    .product-item img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      margin-bottom: 10px;
      border-radius: 8px;
    }

    /* 按鈕樣式 */
    button {
      padding: 6px 12px;
      margin-top: 8px;
      background-color: #f0f0f0;
      border: 1px solid #aaa;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.2s;
    }

    button:hover {
      background-color: #ddd;
    }

    /* 購物車彈窗樣式 */
    .modal {
      display: none;
      position: fixed;
      z-index: 999;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0, 0, 0, 0.4);
    }

    .modal-content {
      background-color: #fff;
      margin: 10% auto;
      padding: 20px;
      border: 2px solid #888;
      width: 60%;
      border-radius: 10px;
    }

    .modal-content ul {
      list-style: none;
      padding-left: 0;
    }

    .close {
      color: #aaa;
      float: right;
      font-size: 24px;
      font-weight: bold;
    }

    .close:hover {
      color: #000;
      cursor: pointer;
    }
  </style>
</head>

<body>
  <div class="wrapper">
    <div class="header">
      <h1 class="title">商店</h1>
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
      <h1 style="text-align:center;">商品列表</h1>
      <div class="product-grid">
        <ul>
          <?php foreach ($products as $id => $product): ?>
            <li class="product-item">
              <img src="<?= $product['img'] ?>" alt="<?= htmlspecialchars($product['name']) ?>">
              <strong><?= htmlspecialchars($product['name']) ?></strong><br>
              價格：$<?= $product['price'] ?><br>
              <form method="post">
                <input type="hidden" name="product_id" value="<?= $id ?>">
                <button type="submit">加入購物車</button>
              </form>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
            <div style="text-align: center; margin-top: 30px;">
        <button id="cartBtn">🛒 查看購物車</button>
      </div>

<div id="cartModal" class="modal">
  <div class="modal-content">
    <!-- 關閉按鈕始終存在 -->
    <span class="close">&times;</span>
    <h2>購物車內容</h2>
    <?php
    $cart = $_SESSION['cart'] ?? [];

    if ($checkout_done) {
        echo "<p style='margin-top: 20px; font-weight: bold;'>✅ 本次花費金額為：$$checkout_total</p>";
        echo "<p>歡迎您下次光臨！</p>";
    } elseif (empty($cart)) {
        echo "<p>購物車是空的。</p>";
    } else {
        echo "<ul>";
        $total = 0;
        foreach ($cart as $id => $qty) {
            $product = $products[$id];
            $subtotal = $product['price'] * $qty;
            $total += $subtotal;
            echo "<li>" . htmlspecialchars($product['name']) . " x $qty = $$subtotal ";
            echo '<form method="post" action="" style="display:inline;">
                    <input type="hidden" name="remove_id" value="' . $id . '">
                    <button type="submit">❌ 移除</button>
                  </form></li>';
        }
        echo "</ul>";
        echo "<p><strong>總金額：$$total</strong></p>";

        echo '<form method="post" action="">
                <input type="hidden" name="clear_cart" value="1">
                <button type="submit">🗑️ 清空購物車</button>
              </form>';

        echo '<form method="post" action="">
                <input type="hidden" name="checkout" value="1">
                <button type="submit" style="margin-top:10px;">💳 結帳</button>
              </form>';
    }
    ?>
  </div>
</div>



    </main>

    <footer class="footer">
      <h1>Copyright © 2025 第8組</h1>
    </footer>
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      var modal = document.getElementById("cartModal");
      var btn = document.getElementById("cartBtn");
      var span = document.getElementsByClassName("close")[0];

      btn.onclick = function () {
        modal.style.display = "block";
      }

      span.onclick = function () {
        modal.style.display = "none";
      }

      window.onclick = function (event) {
        if (event.target == modal) {
          modal.style.display = "none";
        }
      }
    });
  </script>
  <?php if ($checkout_done): ?>
<script>
  window.addEventListener("DOMContentLoaded", function () {
    document.getElementById("cartModal").style.display = "block";
  });
</script>
<?php endif; ?>

</body>
</html>
