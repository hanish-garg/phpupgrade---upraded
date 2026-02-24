<?php
declare(strict_types=1);

class App
{
    private string $name = 'PHP App';
    
    public function run(): void
    {
        echo "Welcome to {$this->name}!\n";
        echo "PHP Version: " . PHP_VERSION . "\n";
        echo "Current Time: " . date('Y-m-d H:i:s') . "\n";
    }
}

$app = new App();
$app->run();
