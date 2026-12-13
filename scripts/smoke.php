<?php
require 'phpquest/app/bootstrap.php';
$dir = App\Sandbox::makeRunDirectory();
file_put_contents($dir.'/t.php', "<?php echo extension_loaded('pdo_sqlite') ? 'sqlite-yes' : 'sqlite-no'; echo '|'; echo ini_get('open_basedir'); echo '|'; \$pdo = new PDO('sqlite::memory:'); echo 'pdo-ok';");
var_export(App\Sandbox::runPhp($dir.'/t.php', [], '', 3, $dir));
App\Sandbox::deleteDirectory($dir);
