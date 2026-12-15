<?php
require 'db_config.php';
kb_paginated_list($con, "id, name, username, email, phone, usertype, profile_picture, registrationdate, lastlogindate, blocked, is_verified", "users");
