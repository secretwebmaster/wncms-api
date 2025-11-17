<?php

return [

    // Enable/Disable logging globally
    'log_enabled' => true,

    // Maximum log retention in days (0 = keep forever)
    'log_retention_days' => 180,

    // IP restriction enabled
    'check_ip' => false,

    // If true, reject request when IP not in allowed list
    'block_invalid_ip' => true,

    // If true, dispatch Api log to queue
    'queue_logging' => true,

    // Queue name (optional)
    'queue' => 'default',

];
