<?php
require 'db_config.php';
kb_paginated_list($con, "id, categoryname, categorydescription", "category");
