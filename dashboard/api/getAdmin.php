<?php
require 'db_config.php';
kb_paginated_list($con, "id, firstname, lastname, username, email, `group`", "admin");
