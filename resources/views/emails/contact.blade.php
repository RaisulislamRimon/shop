<x-mail::message>
# New contact message

**From:** {{ $senderName }} ({{ $senderEmail }})

**Subject:** {{ $subjectLine }}

{!! nl2br(e($messageBody)) !!}

<x-mail::button :url="'mailto:'.$senderEmail">
Reply to {{ $senderName }}
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
