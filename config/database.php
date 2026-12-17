<?php

error_log("DATABASE FILE VERSION: TEST 123");

error_log("HOST: " . (getenv('DB_HOST') !== false ? "FOUND" : "MISSING"));
error_log("PORT: " . (getenv('DB_PORT') !== false ? "FOUND" : "MISSING"));
error_log("NAME: " . (getenv('DB_NAME') !== false ? "FOUND" : "MISSING"));
error_log("USER: " . (getenv('DB_USERNAME') !== false ? "FOUND" : "MISSING"));
error_log("PASS: " . (getenv('DB_PASSWORD') !== false ? "FOUND" : "MISSING"));

exit("DATABASE TEST");