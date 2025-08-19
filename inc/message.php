<?php
$problemText = empty($problem) ? '-' : nl2br(htmlspecialchars($problem));
$utmString = empty($utmString) ? '-' : nl2br(htmlspecialchars($utmString));

$dateFormatted = $utcDate->format('d/m/Y H:i');
$dateMessage = "$dateFormatted (за Київським часом)";

$message = '
    <html>
        <head>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    line-height: 1.6;
                    color: #333;
                }
                .container {
                    max-width: 600px;
                    margin: 0 auto;
                    border: 1px solid #ddd;
                    border-radius: 8px;
                    padding: 20px;
                    background-color: #f9f9f9;
                }
                .header {
                    text-align: center;
                    background-color: #0073aa;
                    color: #fff;
                    padding: 10px 0;
                    font-size: 18px;
                    border-radius: 8px 8px 0 0;
                    margin-bottom: 10px;
                }
                .field {
                    margin-bottom: 10px;
                }
                .label {
                    font-weight: bold;
                }
                .footer {
                    margin-top: 20px;
                    font-size: 12px;
                    color: #777;
                    text-align: center;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">Новий лід</div>
                <div class="field">
                    <span class="label">Імя:</span> ' . htmlspecialchars($name) . '
                </div>
                <div class="field">
                    <span class="label">Телефон:</span> ' . htmlspecialchars($phone) . '
                </div>
                <div class="field">
                    <span class="label">Email:</span> ' . htmlspecialchars($email) . '
                </div>
                <div class="field">
                    <span class="label">Проблема:</span> ' . $problemText . '
                </div>
                <div class="field">
                    <span class="label">UTM-мітки:</span> ' . nl2br(htmlspecialchars($utmString)) . '
                </div>
                <div class="field">
                    <span class="label">Час запиту:</span> ' . $dateMessage . '
                </div>
            </div>
        </body>
    </html>';
