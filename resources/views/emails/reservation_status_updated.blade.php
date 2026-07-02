@extends('emails.layout')

@section('content')
    <h2>Estimado(a) {{ $reservation->name }},</h2>
    <p>Te escribimos para informarte sobre el estado de tu solicitud de consejería pastoral privada en la Iglesia Peniel.</p>
    
    <p>Tu cita ha sido <strong>
        @if($reservation->status === 'approved')
            <span style="color: #D0A352;">APROBADA y CONFIRMADA</span>
        @else
            <span style="color: #EF4444;">CANCELADA</span>
        @endif
    </strong>.</p>
    
    <p>A continuación se detallan los datos de la cita:</p>
    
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
                <td style="padding: 12px; font-weight: bold; color: {{ $reservation->status === 'approved' ? '#D0A352' : '#EF4444' }};">
                    {{ $reservation->status === 'approved' ? 'Confirmada / Aprobada' : 'Cancelada' }}
                </td>
            </tr>
            @if($reservation->notes)
            <tr>
                <td style="padding: 12px; font-weight: bold; color: #001243; vertical-align: top;">Preferencia / Motivo:</td>
                <td style="padding: 12px; color: #4B5563; line-height: 1.5;">{{ $reservation->notes }}</td>
            </tr>
            @endif
        </tbody>
    </table>
    
    @if($reservation->status === 'approved')
        <p><strong>¿Qué sigue ahora?</strong></p>
        <p>Un pastor se pondrá en contacto contigo muy pronto (por teléfono, WhatsApp o correo) para indicarte si la sesión se realizará de forma presencial o enviarte el enlace de Zoom para la llamada virtual.</p>
        <p>Agradecemos tu paciencia y confianza. Estaremos listos para escucharte y bendecirte en este tiempo de consejería.</p>
    @else
        <p>Si consideras que esto es un error, o deseas reprogramar tu cita para otro día u horario, por favor ingresa nuevamente a nuestra sección de contacto en el sitio web y selecciona una nueva fecha disponible.</p>
    @endif
    
    <p>Que la gracia y el amor sanador del Señor Jesucristo inunden tu corazón.</p>
@endsection
