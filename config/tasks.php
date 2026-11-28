<?php

return [
    'completion_recipient' => env('TASK_COMPLETION_RECIPIENT', 'tasks@example.test'),
    'completion_recipients' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('TASK_COMPLETION_RECIPIENTS', '')),
    ))),
];
