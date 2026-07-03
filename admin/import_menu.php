<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Smalot\PdfParser\Parser;

/*
=========================================
ID nhà hàng
=========================================
*/

$restaurant_id = isset($_GET['restaurant_id'])
    ? (int)$_GET['restaurant_id']
    : 0;

if ($restaurant_id <= 0) {
    die("Thiếu restaurant_id");
}

/*
=========================================
Đường dẫn PDF
=========================================
*/

$pdfFile = __DIR__ . "/../uploads/menus/restaurant_" . $restaurant_id . ".pdf";

if (!file_exists($pdfFile)) {
    die("Không tìm thấy file PDF.");
}

/*
=========================================
Đọc PDF
=========================================
*/

$parser = new Parser();

$pdf = $parser->parseFile($pdfFile);

$text = $pdf->getText();

echo "<h2>Nội dung PDF</h2>";

echo "<pre>";
echo htmlspecialchars($text);
echo "</pre>";

echo "<hr>";

/*
=========================================
Tách dòng
=========================================
*/

$lines = preg_split("/\r\n|\n|\r/", $text);

/*
=========================================
Regex nhận diện nhiều kiểu menu
=========================================
*/

$patterns = [

    '/^\d+\.\s*(.*?)\s*\.{2,}\s*([\d\.,]+)\s*(VNĐ|VND|đ)?$/iu',

    '/^(.*?)\s*[-–]\s*([\d\.,]+)\s*(VNĐ|VND|đ)?$/iu',

    '/^(.*?)\s+([\d\.,]+)\s*(VNĐ|VND|đ)?$/iu',

    '/^(.*?)\s*\.{2,}\s*([\d\.,]+)$/iu'

];


foreach ($lines as $line) {

    $line = trim($line);

    if ($line == "") {
        continue;
    }

    $matched = false;

    foreach ($patterns as $pattern) {

        if (preg_match($pattern, $line, $matches)) {

            $matched = true;

            $dish_name = trim($matches[1]);

            $price = preg_replace(
                '/[^0-9]/',
                '',
                $matches[2]
            );

            if ($dish_name == "") {
                continue;
            }

            if ($price == "") {
                continue;
            }

            $dish_safe = mysqli_real_escape_string(
                $conn,
                $dish_name
            );

            echo "🍽 <b>$dish_name</b> - "
                . number_format($price)
                . " VNĐ";

            echo "<br>";

            /*
            =========================================
            Kiểm tra món đã tồn tại chưa
            =========================================
            */

            $check = mysqli_query(

                $conn,

                "SELECT menu_id

                FROM restaurant_menu

                WHERE restaurant_id = $restaurant_id

                AND dish_name = '$dish_safe'"

            );

            if (mysqli_num_rows($check) > 0) {

                mysqli_query(

                    $conn,

                    "UPDATE restaurant_menu

                    SET price = '$price'

                    WHERE restaurant_id = $restaurant_id

                    AND dish_name = '$dish_safe'"

                );

                echo "🔄 Đã cập nhật giá";
            } else {

                mysqli_query(

                    $conn,

                    "INSERT INTO restaurant_menu(

                        restaurant_id,
                        dish_name,
                        price

                    )

                    VALUES(

                        '$restaurant_id',
                        '$dish_safe',
                        '$price'

                    )"

                );
                echo "✅ Đã thêm";
            }

            echo "<hr>";
            break;
        }
    }

    if (!$matched) {

        echo "❌ Không nhận diện: ";

        echo htmlspecialchars($line);

        echo "<br>";
    }
}

echo "<h3>Hoàn thành!</h3>";
