<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Process\Process;

#[AsCommand(name: 'serve')]
class SecureServe extends Command
{
    protected $signature = 'serve {--host=127.0.0.1} {--port=8000} {--no-reload}';

    protected $description = 'Serve the application with HTTPS and preload dev data';

    public function handle(): int
    {
        @mkdir(storage_path('ssl'), 0775, true);

        $host = (string) ($this->option('host') ?? '127.0.0.1');
        $port = (int) ($this->option('port') ?? 8000);
        $backendPort = $port + 1;
        $cert = env('DEV_SSL_CERT', storage_path('ssl/cert.pem'));
        $key = env('DEV_SSL_KEY', storage_path('ssl/key.pem'));
        $hasCert = is_file($cert) && is_file($key);

        $this->call('migrate', ['--force' => true]);
        if (Schema::hasTable('users')) {
            $this->call('db:seed', ['--class' => 'Database\\Seeders\\DevDataSeeder']);
        }

        $appUrl = 'https://'.$host.':'.$port;
        putenv('APP_URL='.$appUrl);
        $_ENV['APP_URL'] = $appUrl;

        $serverScript = base_path('vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php');
        $phpBackend = new Process([PHP_BINARY, '-S', $host.':'.$backendPort, $serverScript], public_path());
        $phpBackend->start();

        if ($hasCert) {
            $caddyPath = $this->findExecutable('caddy');
            if ($caddyPath) {
                $caddyfile = $host.':'.$port."\n{\n\ttls ".$cert.' '.$key."\n\treverse_proxy ".$host.':'.$backendPort."\n}";
                $caddy = new Process([$caddyPath, 'run', '--config', '-', '--adapter', 'caddyfile']);
                $caddy->setInput($caddyfile);
                $caddy->start();
                $this->info('Server running on [https://'.$host.':'.$port.'].');
                $this->comment('  Press Ctrl+C to stop the server');
                $caddy->wait();
                $phpBackend->stop(5);

                return 0;
            }
            $this->warn('HTTPS proxy not available. Install Caddy and ensure it is in PATH.');
        } else {
            $this->warn('SSL certificates missing at '.$cert.' and '.$key.'.');
        }

        $phpHttp = new Process([PHP_BINARY, '-S', $host.':'.$port, $serverScript], public_path());
        $phpHttp->start();
        $this->info('Server running on [http://'.$host.':'.$port.'].');
        $this->comment('  Press Ctrl+C to stop the server');
        $phpHttp->wait();

        return 0;
    }

    protected function findExecutable(string $name): ?string
    {
        $proc = stripos(PHP_OS, 'WIN') !== false
            ? new Process(['where', $name])
            : new Process(['which', $name]);
        $proc->run();
        if ($proc->isSuccessful()) {
            $out = trim($proc->getOutput());
            if ($out !== '') {
                return preg_split('/\r?\n/', $out)[0];
            }
        }

        return null;
    }
}
