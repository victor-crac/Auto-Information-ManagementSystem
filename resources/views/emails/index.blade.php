<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice from {{ $appName }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        .email-container {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 300;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 18px;
            margin-bottom: 20px;
            color: #2c3e50;
        }
        .message {
            background-color: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin: 25px 0;
            border-radius: 0 4px 4px 0;
        }
        .invoice-details {
            background-color: #e9ecef;
            border-radius: 6px;
            padding: 20px;
            margin: 25px 0;
        }
        .invoice-details h3 {
            margin-top: 0;
            color: #495057;
            font-size: 16px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #dee2e6;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: 600;
            color: #6c757d;
        }
        .detail-value {
            color: #495057;
        }
        .attachment-info {
            background-color: #d1ecf1;
            border: 1px solid #bee5eb;
            border-radius: 4px;
            padding: 15px;
            margin: 20px 0;
            display: flex;
            align-items: center;
        }
        .attachment-icon {
            width: 24px;
            height: 24px;
            margin-right: 10px;
            fill: #0c5460;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 25px 30px;
            text-align: center;
            border-top: 1px solid #dee2e6;
        }
        .footer p {
            margin: 5px 0;
            color: #6c757d;
            font-size: 14px;
        }
        .contact-info {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
        }
        @media (max-width: 600px) {
            body {
                padding: 10px;
            }
            .header, .content, .footer {
                padding: 20px;
            }
            .detail-row {
                flex-direction: column;
            }
            .detail-label {
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <h1>{{ $appName }}</h1>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="greeting">
                Hello {{ $company->name }},
            </div>

            <p>We hope this message finds you well. Please find your invoice attached to this email.</p>

            <div class="message">
                <strong>Invoice Details:</strong><br>
                We have prepared your invoice and attached it as a PDF document for your records. Please review the invoice and process payment according to the terms specified.
            </div>

            <!-- Invoice Information -->
            <div class="invoice-details">
                <h3>📋 Invoice Information</h3>
                <div class="detail-row">
                    <span class="detail-label">Company:</span>
                    <span class="detail-value">{{ $company->name }}</span>
                </div>
                @if($company->registration_number)
                <div class="detail-row">
                    <span class="detail-label">Registration Number:</span>
                    <span class="detail-value">{{ $company->registration_number }}</span>
                </div>
                @endif
                @if($company->license_number)
                <div class="detail-row">
                    <span class="detail-label">License Number:</span>
                    <span class="detail-value">{{ $company->license_number }}</span>
                </div>
                @endif
                <div class="detail-row">
                    <span class="detail-label">Invoice Date:</span>
                    <span class="detail-value">{{ $invoice->created_at->format('F j, Y') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Invoice ID:</span>
                    <span class="detail-value">#{{ str_pad($invoice->id, 6, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>

            <!-- Attachment Information -->
            <div class="attachment-info">
                <svg class="attachment-icon" viewBox="0 0 24 24">
                    <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z" />
                </svg>
                <div>
                    <strong>📎 Attachment:</strong> {{ $invoice->filename }}<br>
                    <small style="color: #6c757d;">Please download and save this PDF for your records</small>
                </div>
            </div>

            <p>If you have any questions about this invoice or need any clarification, please don't hesitate to contact us using the information provided below.</p>

            <p>Thank you for your business!</p>

            <p style="margin-top: 30px;">
                Best regards,<br>
                <strong>{{ $appName }} Team</strong>
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>{{ $appName }}</strong></p>
            @if(config('mail.from.address'))
            <p>📧 {{ config('mail.from.address') }}</p>
            @endif
            @if(config('app.url'))
            <p>🌐 {{ config('app.url') }}</p>
            @endif
            
            <div class="contact-info">
                <p style="font-size: 12px; color: #868e96;">
                    This email was sent automatically. Please do not reply to this email address.
                </p>
            </div>
        </div>
    </div>
</body>
</html>