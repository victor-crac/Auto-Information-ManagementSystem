<x-mail::message>
# Dear {{ $company->name }},

@if($stage == 'first')
This is a friendly reminder that your membership for {{ now()->year }} is due for renewal.
@elseif($stage == 'second')
This is a second reminder – our records show your membership has not yet been renewed.
@else
**FINAL NOTICE:** Your membership will lapse if not renewed by the end of this month.
@endif

<x-mail::button :url="'https://yourpaymentlink.com'">
Renew Now
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
