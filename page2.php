<?php
$url = 'https://httpbin.org/get';
$headers = get_headers($url, true);
$result = print_r($headers, true);

include 'includes/header.php';
?>

    <h2>Результат функции get_headers</h2>

    <textarea readonly rows="20" class="mono"><?php echo htmlspecialchars($result); ?></textarea>

    <a href="index.php" class="button-link">Назад к форме</a>

<?php include 'includes/footer.php'; ?>
