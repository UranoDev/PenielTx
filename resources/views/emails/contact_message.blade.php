@extends('emails.layout', ['title' => 'Nuevo Mensaje de Contacto'])

@section('content')
    <h2>Nuevo Mensaje Recibido</h2>
    <p>Se ha recibido un nuevo mensaje a través del formulario de contacto del sitio web. A continuación se detallan los datos:</p>

    <table style="width: 100%; border-collapse: collapse; margin-top: 20px; margin-bottom: 20px;">
        <tr>
            <td style="padding: 10px; border-bottom: 1px solid #E5E7EB; font-weight: bold; width: 30%; color: #001243;">Nombre:</td>
            <td style="padding: 10px; border-bottom: 1px solid #E5E7EB; color: #4B5563;">{{ $contactMessage->name }}</td>
        </tr>
        <tr>
            <td style="padding: 10px; border-bottom: 1px solid #E5E7EB; font-weight: bold; color: #001243;">Correo electrónico:</td>
            <td style="padding: 10px; border-bottom: 1px solid #E5E7EB; color: #4B5563;">
                <a href="mailto:{{ $contactMessage->email }}" style="color: #D0A352; text-decoration: none;">{{ $contactMessage->email }}</a>
            </td>
        </tr>
        <tr>
            <td style="padding: 10px; border-bottom: 1px solid #E5E7EB; font-weight: bold; color: #001243;">Asunto:</td>
            <td style="padding: 10px; border-bottom: 1px solid #E5E7EB; color: #4B5563;">{{ $contactMessage->subject }}</td>
        </tr>
        <tr>
            <td style="padding: 10px; border-bottom: 1px solid #E5E7EB; font-weight: bold; color: #001243;">Fecha y Hora:</td>
            <td style="padding: 10px; border-bottom: 1px solid #E5E7EB; color: #4B5563;">{{ $contactMessage->created_at->format('d/m/Y H:i:s') }}</td>
        </tr>
    </table>

    <div style="background-color: #F8F8F8; padding: 20px; border-radius: 8px; border-left: 4px solid #D0A352; margin-bottom: 30px;">
        <h3 style="margin-top: 0; color: #001243; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px;">Mensaje:</h3>
        <p style="margin: 0; white-space: pre-wrap; font-style: italic; color: #4B5563;">{{ $contactMessage->message }}</p>
    </div>

    <div class="cta-container">
        <a href="{{ route('dashboard.contact_messages.show', $contactMessage->id) }}" class="cta-button" target="_blank">
            Ver Mensaje en el Dashboard
        </a>
    </div>
@endsection
