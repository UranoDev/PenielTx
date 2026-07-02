<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Notificación Iglesia Peniel' }}</title>
    <style>
        /* Base styles */
        body {
            margin: 0;
            padding: 0;
            width: 100% !important;
            height: 100% !important;
            background-color: #F8F8F8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #111827;
            -webkit-font-smoothing: antialiased;
        }
        table {
            border-collapse: collapse;
            border-spacing: 0;
        }
        img {
            border: 0;
            outline: none;
            text-decoration: none;
        }
        
        /* Container and Content card */
        .wrapper {
            background-color: #F8F8F8;
            padding: 40px 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #FFFFFF;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border: 1px solid #E5E7EB;
        }
        
        /* Brand Header */
        .header {
            background-color: #001243; /* Navy */
            padding: 30px;
            text-align: center;
            border-bottom: 4px solid #D0A352; /* Gold */
        }
        .header h1 {
            color: #FFFFFF;
            margin: 10px 0 0 0;
            font-family: Georgia, 'Times New Roman', Times, serif;
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .header .subtitle {
            color: #D0A352;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-top: 5px;
        }
        
        /* Body Content */
        .content {
            padding: 40px 30px;
            line-height: 1.6;
            font-size: 15px;
        }
        .content h2 {
            font-family: Georgia, 'Times New Roman', Times, serif;
            color: #001243;
            font-size: 20px;
            font-weight: bold;
            margin-top: 0;
            margin-bottom: 20px;
        }
        .content p {
            margin-top: 0;
            margin-bottom: 16px;
            color: #4B5563;
        }
        
        /* Call to Action */
        .cta-container {
            text-align: center;
            margin: 30px 0;
        }
        .cta-button {
            display: inline-block;
            background-color: #D0A352;
            color: #FFFFFF !important;
            text-decoration: none !important;
            font-weight: bold;
            padding: 12px 30px;
            border-radius: 30px;
            font-size: 14px;
            box-shadow: 0 3px 6px rgba(208, 163, 82, 0.3);
        }
        
        /* Footer details */
        .footer {
            background-color: #040C22;
            padding: 30px;
            text-align: center;
            font-size: 12px;
            color: #9CA3AF;
        }
        .footer p {
            margin: 0 0 10px 0;
        }
        .footer a {
            color: #D0A352;
            text-decoration: none;
        }
        .footer .divider {
            margin: 0 8px;
            color: #374151;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            
            <!-- Brand Header -->
            <div class="header">
                <!-- If there's an image, we can use a logo. For now, text is secure and clean -->
                <h1>Peniel</h1>
                <div class="subtitle">Tequisquiapan · Iglesia Cristiana</div>
            </div>
            
            <!-- Email Body Content -->
            <div class="content">
                @yield('content')
            </div>
            
            <!-- Institutional Footer -->
            <div class="footer">
                <p>&copy; {{ date('Y') }} Iglesia Cristiana Peniel Tequisquiapan.</p>
                <p>Carr. Tequisquiapan, Querétaro, México.</p>
                <p>
                    <a href="{{ url('/') }}" target="_blank">Nuestro Sitio Web</a>
                    <span class="divider">|</span>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', function_exists('setting') ? setting('whatsapp_number', '52123456789') : '52123456789') }}" target="_blank">Contactar por WhatsApp</a>
                </p>
            </div>
            
        </div>
    </div>
</body>
</html>