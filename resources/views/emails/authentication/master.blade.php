<x-mail::message>
# Master Login Credentials

Dear {{ $user->name }},

Please find the master login credentials below. Kindly ensure these details are kept confidential.

**Site URL:** [<a href="{{ env('APP_URL') }}" target="_blank">{{ env('APP_URL') }}</a>](#)<br>
**Login ID:** {{ $user->username }}<br>
**Password:** {{ $password }}

Should you have any questions or require assistance, please do not hesitate to reach out.

Thank you for your attention.

Best regards,
{{ config('app.name') }}
</x-mail::message>
