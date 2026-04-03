<?php
return [
    'cron' => 'ddev exec -s nextcloud -u www-data "php -f /var/www/html/cron.php"',
    'afterUpdateCodeTasks' => [
        [
            'name' => 'Enable strict transport security',
            'ansible.builtin.replace' => [
                'regexp' => '^\s*#+\s*(add_header Strict-Transport-Security)',
                'replace' => '\1',
                'dest' => '{{ ansistrano_release_path }}/.ddev/nextcloud.conf',
            ]
        ],
        [
            'name' => 'Add hostname to nginx nextcloud configuration',
            'ansible.builtin.replace' => [
                'regexp' => '^\s*server_name\s+\$\{DDEV_HOSTNAME\};\s*$',
                'replace' => 'server_name {{ (ddev_hostname_config.content | b64decode | from_yaml).additional_fqdns | first }};',
                'dest' => '{{ ansistrano_release_path }}/.ddev/nextcloud.conf',
            ]
        ],
    ],
    'ansibleVars' => [
        'ddev_cron_job_minute' => '*/5',
        'ddev_cron_job_hour' => '*',
    ],
    'envFiles' => [
        'nextcloud' =>
            <<<ENVVARS
            SMTP_HOST=smtp.example.com
            SMTP_SECURE=yes
            SMTP_NAME=username
            SMTP_PASSWORD=password
            MAIL_FROM_ADDRESS=username
            MAIL_DOMAIN=example.com
            ENVVARS,
    ],
];
