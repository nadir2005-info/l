<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $note1 = $_POST['note1'];
    $note2 = $_POST['note2'];
    $note3 = $_POST['note3'];

    // التحقق من أن القيم أرقام ومن 0 إلى 20
    if (
        is_numeric($note1) && $note1 >= 0 && $note1 <= 20 &&
        is_numeric($note2) && $note2 >= 0 && $note2 <= 20 &&
        is_numeric($note3) && $note3 >= 0 && $note3 <= 20
    ) {
        $moyenne = ($note1 + $note2 + $note3) / 3;
        echo "<h2>معدلك هو: " . number_format($moyenne, 2) . "</h2>";

        if ($moyenne >= 10) {
            echo "<p style='color:green;'>مبروك! ناجح ✅</p>";
        } else {
            echo "<p style='color:red;'>راسب ❌</p>";
        }
    } else {
        echo "<p style='color:red;'>العلامات يجب أن تكون بين 0 و 20 فقط.</p>";
    }
} else {
    echo "تم الوصول إلى الصفحة بطريقة غير صحيحة.";
}
?>
