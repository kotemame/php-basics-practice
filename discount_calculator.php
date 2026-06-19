<!-- 課題１ -->
<?php

// 商品情報の定義
$original_price = 5000;  // 元の価格:5000円
$discount_rate = 0.20;   // 割引率:20%

// 計算処理
$discount_amount = $original_price * $discount_rate;  // 割引額を計算
$final_price = $original_price - $discount_amount;  // 割引後の価格を計算

//結果の表示
echo "元の価格: " . number_format($original_price) . "円<br>";  // 元の価格: 5,000円
echo "割引率: " . number_format($discount_rate * 100) . "%<br>";  // 割引率: 20％
echo "割引額: " . number_format($discount_amount) . "円<br>";  // 割引額: 1,000円
echo "<strong>割引後の価格: " . number_format($final_price) . "円</strong><br>";  // 割引後の価格: 4,000円
?>

<!-- 課題２ -->
<?php

// 偶数・奇数の判定
$number = 7;

if ($number % 2 == 0) {
    echo "{$number}は偶数です";
} else {
    echo "{$number}は奇数です<br>";
}
?>

<!-- 課題３ -->
<?php

$age = 25;
$is_member = true;
$is_student = false;

// 条件1: 18歳以上かつ会員
if ($age >= 18 && $is_member) {
    echo "割引が適用されます<br>";
}

// 条件2: 65歳以上または学生
if ($age >= 65 || $is_student) {
    echo "シニア・学生割引が適用されます<br>";
}
?>

<!-- 課題4 -->
<?php

$score = 100;
echo "初期スコア: {$score}点<br>";

// 加算して代入
$score += 50;  // ボーナスステージクリア
echo "ボーナス後: {$score}点<br>";

// 減算して代入
$score -= 30;  // ダメージ
echo "ダメージ後: {$score}点<br>";

// 乗算して代入
$score *= 2;   // 2倍アイテム
echo "最終スコア: {$score}点<br>";
?>