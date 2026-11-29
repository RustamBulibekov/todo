<?php

namespace Deployer;

require 'recipe/laravel.php';

// Application configuration

set('application', 'todo');

set('repository', 'https://github.com/RustamBulibekov/todo.git');
set('branch', 'main');

set('keep_releases', 5);

set('writable_mode', 'acl');
set('http_user', 'www-data');

add('shared_files', []);
add('shared_dirs', []);
add('writable_dirs', []);

// Production server

host('production')
    ->setHostname('184.195.139.111')
    ->setRemoteUser('rbulibekov-deployer')
    ->setIdentityFile(getenv('HOME') . '/Загрузки/labsuser (2).pem')
    ->setDeployPath('/var/www/lan-cipfpbatoi-rbulibekov/html');

// Build frontend

task('build:assets', function () {
    run('cd {{release_path}} && npm ci');
    run('cd {{release_path}} && npm run build');
});

// Restart PHP-FPM

task('reload:php-fpm', function () {
    run('sudo -n /usr/bin/systemctl restart php8.5-fpm');
});

// Hooks

after('deploy:vendors', 'build:assets');

after('deploy:failed', 'deploy:unlock');

after('deploy', 'reload:php-fpm');


