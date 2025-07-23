<?php

namespace App\Console\Commands;

use Domain\WebSocket\Handlers\TerminalHandler;
use Illuminate\Console\Command;
use Ratchet\App;

class WebSocketServer extends Command
{
    protected $signature = 'app:web-socket-serve';

    protected $description = 'Command description';

    public function handle(): void
    {
        $app = new App('careerconnect.test', 6001, '0.0.0.0');
        $app->route('/master-terminal', new TerminalHandler(), ['*']);
        $this->info('WebSocket server running on wss://careerconnect.test:6001/master-terminal');
        $app->run();
    }
}
