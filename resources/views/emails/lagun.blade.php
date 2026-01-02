<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from www.webstrot.com/html/wedding/wedding_invitation_card_03/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 05 Dec 2025 11:10:29 GMT -->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lagun Invitation</title>
    <!-- fav icon link -->
    <link rel="shortcut icon" type="images/png" href="{{asset('assets/invitation-theme/images/favicon.ico')}}">
</head>

<body>
    <section class="w-100">
        <div class="Wedding_card_main_wrapper">
            <div class="wedding_inner_box style-1">
                <div class="top_title_box reveal-wrapper">
                    <h1 data-aos="zoom-in" data-aos-duration="2000" data-aos-delay="100">Save The Date</h1>
                </div>
                <h5 class="middle_title">
                    THE WEDDING OF
                </h5>
                <h2 class="name_title" data-aos="zoom-in" data-aos-duration="2000" data-aos-delay="200">
                    {{ $card->groom_name ?? 'NA' }} & {{ $card->bride_name ?? 'NA' }}
                </h2>
                <div class="date_box">
                    <h3>
                        {{ $card->date ? \Carbon\Carbon::parse($card->date)->format('d M Y') : 'NA' }}
                    </h3>
                  
                </div>
                <h4 class="venue_txt">
                    {{ $card->address ?? 'NA' }}
                </h4>
            </div>
            <form action="{{ route('card.lagun') }}" method="get">
                <input type="hidden" name="guestId" value="{{ $guest->id ?? '' }}">
                <input type="hidden" name="cardId" value="{{ $card->id ?? '' }}">
                <button type="submit">
                    View Invitation
                </button>
            </form>
            <span class="flower_vector_box1 floating">
                <img src="{{ asset('assets/invitation-theme/images/flower_vector1.svg') }}" alt="">
            </span>
            <span class="flower_vector_box2 floating">
                <img src="{{ asset('assets/invitation-theme/images/flower_vector2.svg') }}" alt="">
            </span>
            <span class="flower_vector_img_box1">
                <img src="{{ asset('assets/invitation-theme/images/leave_vector_img_rs.png') }}" alt="">
            </span>
            <span class="flower_vector_img_box2">
                <img src="{{ asset('assets/invitation-theme/images/leave_vector_img_rs2.png') }}" alt="">
            </span>
        </div>
    </section>
</body>
<!-- Mirrored from www.webstrot.com/html/wedding/wedding_invitation_card_03/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 05 Dec 2025 11:10:37 GMT -->
</html>
