<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PrestamoCambiado
{
    public int $prestamoId;
    public ?int $actorId;
    public string $accion;
    public ?array $antes;
    public array $despues;

    public function __construct(
        int $prestamoId,
        ?int $actorId,
        string $accion,
        ?array $antes,
        array $despues
    ) {
        $this->prestamoId = $prestamoId;
        $this->actorId = $actorId;
        $this->accion = $accion;
        $this->antes = $antes;
        $this->despues = $despues;
    }
}
