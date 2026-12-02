<?php
namespace Deployer;

require 'recipe/laravel.php';

// Nom del projecte i repositori remot
set('application', 'GymConnect');
set('repository', 'https://github.com/UnaiMarPin/gymconnect-deployer.git');
set('branch', 'main');
set('git_tty', false);
set('keep_releases', 5);

// Directoris i fitxers compartits entre desplegaments
add('shared_files', ['.env']);
add('shared_dirs', ['storage']);
add('writable_dirs', ['bootstrap/cache', 'storage']);

// Configuració del servidor remot (AWS EC2)
host('unaimartinez.cipfpbatoi.lan')
    ->set('remote_user', 'unaimartinez-deployer')
    ->set('identity_file', '/home/batoi/Descargas/ServidorDespleg.pem')
    ->set('deploy_path', '/var/www/lan-cipfpbatoi-unaimartinez/html');

// Tasca per a pujar el fitxer .env.production local a shared/.env
task('upload:env', function () {
    upload('.env.production', '{{deploy_path}}/shared/.env');
})->desc('Puja el fitxer .env de producció');

// Tasca per a reiniciar php8.5-fpm i netejar OPcache
task('reload:php-fpm', function () {
    run('sudo systemctl restart php8.5-fpm');
})->desc('Reinicia el servei php8.5-fpm');

// Flux de desplegament
before('deploy:symlink', 'artisan:migrate');
after('deploy', 'reload:php-fpm');
after('deploy:failed', 'deploy:unlock');
