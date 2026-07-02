@extends('emails.layout')

@section('content')
    <h2>Nueva Solicitud de Consejería Pastoral</h2>
    <p>Se ha registrado una nueva solicitud de consejería pastoral a través del formulario público del sitio web. Los detalles se muestran a continuación:</p>
    
    <table style="width: 100%; border: 1px solid #E5E7EB; border-radius: 8px; margin-bottom: 24px; font-size: 14px;">
        <tbody>
            <tr style="border-bottom: 1px solid #E5E7EB;">
                <td style="padding: 12px; font-weight: bold; color: #001243; width: 30%;">Nombre:</td>
                <td style="padding: 12px; color: #4B5563;">{{ $reservation->name }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #E5E7EB;">
                <td style="padding: 12px; font-weight: bold; color: #001243;">Correo:</td>
                <td style="padding: 12px; color: #4B5563;">
                    <a href="mailto:{{ $reservation->email }}" style="color: #365A7C; text-decoration: underline;">{{ $reservation->email }}</a>
                </td>
            </tr>
            @if($reservation->phone)
            <tr style="border-bottom: 1px solid #E5E7EB;">
                <td style="padding: 12px; font-weight: bold; color: #001243;">Teléfono:</td>
                <td style="padding: 12px; color: #4B5563;">{{ $reservation->phone }}</td>
            </tr>
            @endif
            <tr style="border-bottom: 1px solid #E5E7EB;">
                <td style="padding: 12px; font-weight: bold; color: #001243;">Fecha de Cita:</td>
                <td style="padding: 12px; color: #4B5563;">{{ $reservation->date->translatedFormat('l, d \d\e F \d\e Y') }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #E5E7EB;">
                <td style="padding: 12px; font-weight: bold; color: #001243;">Horario solicitado:</td>
                <td style="padding: 12px; color: #4B5563;">
                    {{ \Carbon\Carbon::parse($reservation->counselingSlot->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($reservation->counselingSlot->end_time)->format('g:i A') }}
                </td>
            </tr>
            @if($reservation->notes)
            <tr>
                <td style="padding: 12px; font-weight: bold; color: #001243; vertical-align: top;">Motivo / Notas:</td>
                <td style="padding: 12px; color: #4B5563; line-height: 1.5;">{{ $reservation->notes }}</td>
            </tr>
            @endif
        </tbody>
    </table>
    
    <div class="cta-container">
        <a href="{{ url('/dashboard/reservas') }}" class="cta-button" target="_blank">Gestionar Reservas en el Dashboard</a>
    </div>
    
    <p>Por favor, ingrese al panel administrativo para aprobar o rechazar esta reserva y coordinar la consejería con el solicitante.</p>
@endsection
