@extends('emails.layout')

@section('content')
    <h2>¡Hola, {{ $reservation->name }}!</h2>
    <p>Hemos recibido correctamente tu solicitud de consejería pastoral privada. En la Iglesia Peniel estamos listos para escucharte, apoyarte y caminar contigo en la fe.</p>
    
    <p>A continuación se presentan los detalles de tu cita:</p>
    
    <table style="width: 100%; border: 1px solid #E5E7EB; border-radius: 8px; margin-bottom: 24px; font-size: 14px;">
        <tbody>
            <tr style="border-bottom: 1px solid #E5E7EB;">
                <td style="padding: 12px; font-weight: bold; color: #001243; width: 30%;">Fecha:</td>
                <td style="padding: 12px; color: #4B5563;">{{ $reservation->date->translatedFormat('l, d \d\e F \d\e Y') }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #E5E7EB;">
                <td style="padding: 12px; font-weight: bold; color: #001243;">Horario:</td>
                <td style="padding: 12px; color: #4B5563;">
                    {{ \Carbon\Carbon::parse($reservation->counselingSlot->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($reservation->counselingSlot->end_time)->format('g:i A') }}
                </td>
            </tr>
            <tr style="border-bottom: 1px solid #E5E7EB;">
                <td style="padding: 12px; font-weight: bold; color: #001243;">Estado:</td>
                <td style="padding: 12px; color: #D0A352; font-weight: bold;">
                    @if($reservation->status == 'pending')
                        Pendiente de aprobación
                    @elseif($reservation->status == 'approved')
                        Confirmada / Aprobada
                    @else
                        Cancelada
                    @endif
                </td>
            </tr>
            @if($reservation->notes)
            <tr>
                <td style="padding: 12px; font-weight: bold; color: #001243; vertical-align: top;">Notas / Petición:</td>
                <td style="padding: 12px; color: #4B5563; line-height: 1.5;">{{ $reservation->notes }}</td>
            </tr>
            @endif
        </tbody>
    </table>
    
    <p><strong>¿Qué sigue ahora?</strong></p>
    <p>Nuestro equipo pastoral revisará la disponibilidad de agendas. Una vez confirmada o aprobada la cita, recibirás un correo de confirmación adicional. Las consejerías pueden llevarse a cabo de forma presencial en las oficinas de la iglesia o vía Zoom, según lo que prefieras coordinar.</p>
    
    <p>Si tienes alguna duda o necesitas reagendar, puedes comunicarte con nosotros vía correo electrónico o respondiendo directamente por nuestro WhatsApp oficial.</p>
    
    <p>Que la paz y el amor sanador de Jesús guíen tu caminar hoy.</p>
@endsection
