<?php

namespace Domain\WebSocket\Handlers;

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;

class TerminalHandler implements MessageComponentInterface
{
    public function onOpen(ConnectionInterface $conn): void
    {
        $conn->shell = proc_open(
            '/bin/bash',
            [
                ['pipe', 'r'], // STDIN
                ['pipe', 'w'], // STDOUT
                ['pipe', 'w'], // STDERR
            ],
            $pipes
        );
        $conn->pipes = $pipes;
    }

    public function onMessage(ConnectionInterface $conn, $msg): void
    {
        fwrite($conn->pipes[0], $msg);
        while ($output = fgets($conn->pipes[1])) {
            $conn->send($output);
        }
    }

    public function onClose(ConnectionInterface $conn): void
    {
        fclose($conn->pipes[0]);
        fclose($conn->pipes[1]);
        proc_close($conn->shell);
    }

    public function onError(ConnectionInterface $conn, \Exception $e): void
    {
        $conn->close();
    }
}