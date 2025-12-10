<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Venta;

class NuevaVentaNotification extends Notification
{
    use Queueable;

    public $venta;

    public function __construct(Venta $venta)
    {
        $this->venta = $venta;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Nueva venta registrada')
            ->line('Se ha registrado una nueva venta en el sistema.')
            ->line('Cliente: ' . $this->venta->cliente->nombre)
            ->line('Monto: $' . number_format($this->venta->monto, 2))
            ->action('Ver ventas', url('/ventas'));
    }

    public function toDatabase($notifiable)
    {
        return [
            'mensaje' => 'Se ha registrado una nueva venta.',
            'venta_id' => $this->venta->id,
            'cliente' => $this->venta->cliente->nombre,
            'monto' => $this->venta->monto,
        ];
    }
}