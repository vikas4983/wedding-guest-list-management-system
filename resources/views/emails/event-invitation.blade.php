<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
</head>

<body>

    {{-- Email body HTML --}}
    {!! $body !!}

    {{-- Only button visible --}}
    
    <form action="{{ route('card') }}" method="get" style="margin-top:20px;">
        <input type="hidden" name="cardId" value="{{ $cardId }}">
        <input type="hidden" name="guestId" value="{{ $guestId }}">
        <button type="submit"
            style="
                background-color:#d63384;
                color:#ffffff;
                padding:12px 20px;
                border:none;
                border-radius:6px;
                font-size:16px;
                cursor:pointer;
            ">
            View Invitation
        </button>
    </form>

</body>

</html>
