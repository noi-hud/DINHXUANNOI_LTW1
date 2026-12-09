<?php
echo "<h3>1. File tồn tại, nhúng 2 lần</h3>";
include "includes/footer.php";
include_once "includes/footer.php";   

echo "<h3>2. File không tồn tại</h3>";
include "khong_co.php";              
echo "Dòng này vẫn hiện<br>";
require "khong_co.php";             
echo "Dòng này KHÔNG hiện";