<?php

// 商品の価格計算
$product_name = "ノートパソコン";
$price = 80000;  // ノートパソコンの価格
$quantity = 2;   // 購入する個数
$tax_rate = 0.1; // 消費税率10%

// 商品名
echo "商品名: " . $product_name . "<br>";  // 商品名:ノートパソコン

// 単価
echo "単価: " . number_format($price) . "円<br>";  // 単価:80,000円

// 購入する数量
echo "数量: " . $quantity . "個<br>";  // 数量: 2個

// 小計を計算
$subtotal = $price * $quantity;
echo "小計: " . number_format($subtotal) . "円<br>";  // 小計: 160,000円

// 消費税を計算
$tax_amount = $subtotal * $tax_rate;
echo "消費税(10%): " . number_format($tax_amount) . "円<br>";  // 消費税(10%): 16,000円

// 合計金額を計算
$total = $subtotal * (1 + $tax_rate);
echo "<b>合計金額: " . number_format($total) . "円</b><br>";  //合計金額: 176,000円
?>