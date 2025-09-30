<?php
include 'includes/db.php';
include 'includes/header.php';

// 最新消息資料
$sql = "SELECT * FROM news ORDER BY date DESC LIMIT 5";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <title>車牌辨識與最新消息</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container mt-4">
        <main>
            <!-- 🚗 即時車牌辨識區塊 -->
            <h2 class="mb-4">即時車牌辨識</h2>
            <div class="row" id="plateCards">
                <?php for ($i = 0; $i < 15; $i++): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card" id="plateCard<?php echo $i; ?>">
                            <img src="images/default.jpg" class="card-img-top" alt="車輛照片">
                            <div class="card-body">
                                <h5 class="card-title">車牌載入中...</h5>
                                <p class="card-text">時間載入中...</p>
                            </div>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>

            <!-- 📰 最新消息區塊 -->
            <h2 class="mt-5"></h2>
            <div class="row">
                <?php while ($row = $result->fetch_assoc()):
                    $imagePath = 'images/' . htmlspecialchars($row['image']);
                ?>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="<?php echo $imagePath; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['title']); ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars($row['description']); ?></p>
                                <p class="card-text"><small class="text-muted"><?php echo htmlspecialchars($row['date']); ?></small></p>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </main>
    </div>

    <!-- 🔁 JavaScript 自動刷新車牌資料 -->
    <script>
        function refreshPlates() {
            fetch('api/latest-plates.php')
                .then(res => res.json())
                .then(data => {
                    data.forEach((plateData, index) => {
                        const card = document.getElementById(`plateCard${index}`);
                        if (card) {
                            card.querySelector('.card-title').innerText = '車牌：' + plateData.plate;
                            card.querySelector('.card-text').innerText = '時間：' + plateData.timestamp;
                            card.querySelector('img').src = 'images/' + plateData.image;
                        }
                    });
                })
                .catch(err => console.error('取得車牌失敗', err));
        }

        setInterval(refreshPlates, 3000);
        refreshPlates();
    </script>

    <?php include 'includes/footer.php'; ?>
</body>

</html>