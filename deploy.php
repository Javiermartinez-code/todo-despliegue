<?php
namespace Deployer;

require 'recipe/laravel.php';

// Config

set('application', 'todo-despliegue-jmartinez');
set('repository', 'https://github.com/Javiermartinez-code/todo-despliegue.git');
set('branch', 'main'); 
set('git_tty', true); // hacer git clone con una terminal interactiva para poder ver la salida en directo.

add('shared_files', []);
add('shared_dirs', []);
add('writable_dirs', []);

// Hosts

host('54.158.245.181')
    ->set('remote_user', 'jmartinez-deployer')
    ->set('identity_file', '~/.ssh/id_rsa')
    ->set('deploy_path', '/var/www/todo-jmartinez/html');

task('build', function () {
    run('cd {{release_path}} && build');
});

task('reload:php-fpm', function () {
    run('sudo /etc/init.d/php8.5-fpm restart');
});
after('deploy', 'reload:php-fpm');

// Hooks

after('deploy:failed', 'deploy:unlock');
before('deploy:symlink', 'artisan:migrate'); # migrar antes de cambiar current
