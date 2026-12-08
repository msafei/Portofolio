<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New contact message</title>
</head>
<body style="font-family: Bricolage Grotesque, Arial, sans-serif; color: #141414; line-height: 1.6;">
    <h2 style="margin: 0 0 16px;">New contact message</h2>

    <p><strong>Name:</strong> {{ $contactMessage->name }}</p>
    <p><strong>Email:</strong> {{ $contactMessage->email }}</p>

    @if($contactMessage->subject)
        <p><strong>Subject:</strong> {{ $contactMessage->subject }}</p>
    @endif

    @if($contactMessage->service)
        <p><strong>Service:</strong> {{ $contactMessage->service }}</p>
    @endif

    <p><strong>Message:</strong></p>
    <p>{!! nl2br(e($contactMessage->message)) !!}</p>

    <p style="margin-top: 24px; color: #6E6E6E; font-size: 12px;">
        Received {{ $contactMessage->created_at }} · IP {{ $contactMessage->ip }}
    </p>
</body>
</html>