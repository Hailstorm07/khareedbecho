<?php
require 'db_config.php';
kb_paginated_list($con, "id, title, description, user_id, areaid, categoryid, subcategoryid, price, `condition`, adtype, image, adddate, phone, email", "product");
