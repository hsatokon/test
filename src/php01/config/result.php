<?php
$my_name = htmlspecialchars($_POST["my_name"], ENT_QUOTES);
$product = htmlspecialchars($_POST["product"], ENT_QUOTES);
$number = htmlspecialchars($_POST["number"], ENT_QUOTES);

print "私の名前は、" . $my_name . "<br />";
print "ご希望の商品は、" . $product . "<br />";
print "注文数は、" . $number;
?>