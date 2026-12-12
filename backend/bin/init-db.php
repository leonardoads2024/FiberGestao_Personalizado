<?php
declare(strict_types=1);
require dirname(__DIR__) . '/src/autoload.php';
$pdo = App\Database\Connection::create();
foreach (explode(';', file_get_contents(dirname(__DIR__) . '/database/schema.sql')) as $sql) {
    if (trim($sql) !== '') $pdo->exec($sql);
}
// Atualiza também bancos criados pela versão anterior, sem apagar registros.
foreach (['pessoas'=>['telefone'=>"VARCHAR(20) NOT NULL DEFAULT ''", 'endereco'=>"VARCHAR(200) NOT NULL DEFAULT ''", 'data_nascimento'=>"VARCHAR(10) NOT NULL DEFAULT ''"], 'planos'=>['upload'=>'INT NOT NULL DEFAULT 1']] as $tabela=>$campos) {
    $existentes = $pdo->query("SHOW COLUMNS FROM `$tabela`")->fetchAll(PDO::FETCH_COLUMN);
    foreach ($campos as $campo=>$tipo) {
        if (!in_array($campo, $existentes, true)) {
            $pdo->exec("ALTER TABLE `$tabela` ADD COLUMN `$campo` $tipo");
            if ($tabela === 'planos' && $campo === 'upload') $pdo->exec('UPDATE planos SET upload = velocidade');
        }
    }
}
echo "Banco MySQL pronto.\n";
