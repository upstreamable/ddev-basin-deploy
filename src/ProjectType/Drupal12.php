<?php

function drushIsAtLeast(string $lockFile, string $min = '15.0.0'): ?bool
{
    $lock = json_decode(file_get_contents($lockFile), true, 512, JSON_THROW_ON_ERROR);

    $packages = array_merge($lock['packages'] ?? [], $lock['packages-dev'] ?? []);

    foreach ($packages as $package) {
        if (($package['name'] ?? '') !== 'drush/drush') {
            continue;
        }

        // Normalize: drop a leading "v" and any pre-release/build suffix
        // ("15.0.0-rc1" -> "15.0.0", "v15.1.0-beta2" -> "15.1.0").
        $version = ltrim($package['version'], 'vV');
        $base = preg_split('/[-+]/', $version, 2)[0];

        return version_compare($base, $min, '>=');
    }

    return null; // drush/drush is not installed
}

$cli = drushIsAtLeast(getenv('DDEV_COMPOSER_ROOT') . '/composer.lock', '15.0.0') ? 'dr' : 'drush';

return [
    'cron' => 'ddev ' . $cli . ' cron',
    'beforeSymlinkTasks' => [
        [
            'name' => 'Composer install',
            'shell' => 'ddev composer install --no-interaction --no-dev --optimize-autoloader',
            'args' => [
                'chdir' => '{{ ansistrano_release_path }}',
            ],
        ],
        [
            'name' => 'Deploy drupal',
            'shell' => 'ddev ' . $cli . ' deploy',
            'args' => [
                'chdir' => '{{ ansistrano_release_path }}',
            ],
        ],
    ],
    'envFiles' => [
        'web' => <<<ENVVARS
            DRUPAL_ENABLED_SPLITS=production
            COMPOSER_NO_DEV=1
            DRUPAL_UPDATE_NOTIFICATION_EMAILS=admin@example.com
            ENVVARS,
    ],
];
