{{ $appName }} - Invoice
==================================================

Hello {{ $company->name }},

We hope this message finds you well. Please find your invoice attached to this email.

INVOICE DETAILS:
- Company: {{ $company->name }}
@if($company->registration_number)
- Registration Number: {{ $company->registration_number }}
@endif
@if($company->license_number)
- License Number: {{ $company->license_number }}
@endif
- Invoice Date: {{ $invoice->created_at->format('F j, Y') }}
- Invoice ID: #{{ str_pad($invoice->id, 6, '0', STR_PAD_LEFT) }}

ATTACHMENT:
📎 {{ $invoice->filename }}
Please download and save this PDF for your records.

We have prepared your invoice and attached it as a PDF document for your records. Please review the invoice and process payment according to the terms specified.

If you have any questions about this invoice or need any clarification, please don't hesitate to contact us using the information provided below.

Thank you for your business!

Best regards,
{{ $appName }} Team

--
{{ $appName }}
@if(config('mail.from.address'))
Email: {{ config('mail.from.address') }}
@endif
@if(config('app.url'))
Website: {{ config('app.url') }}
@endif

This email was sent automatically. Please do not reply to this email address.