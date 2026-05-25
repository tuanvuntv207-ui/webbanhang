<?php
session_start();
session_destroy();
echo "Session đã bị xóa. <a href='/project1/Product/list'>Vào danh sách</a>";
?>