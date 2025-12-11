<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Home</title>

    <!-- Extrenal Css -->

    <!-- Bootstrap v5.1.3 CSS -->
    <link href  ="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome Free 6.0.0 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">


    <!-- Google fonts Start  -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">

    <!-- Owl Carousel v2.3.4 CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <!-- Hero Section -->
    <div class="hero-section sec-x-pad">
        <div class="container">
            <h1 class="hero-title">Download The Best<br>Social App</h1>
            <p class="hero-subtitle para-fnt">See resolved goodness felicity shy civility domestic had but perceive
                laughing six
                did far.
            </p>
            <div class="cta-container d-flex justify-content-center align-items-center gap-3">
                <button class="signup-btn">Sign up free</button>
                <div class="rating-section">
                    <div class="stars d-block">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <span class="rating-text">"I can't believe it's free!"</span>
                </div>
            </div>
            <div class="row align-items-center justify-content-center gap-4">
                <div class="col-12 col-lg-4">
                    <img class="d-block mx-auto  ms-lg-auto mx-lg-0 rounded" src="{{ asset('images/app-image.jpg') }}" alt="">
                </div>
                <div class="col-12 col-lg-7">
                    <img style="width: 100%;" class="rounded" src="{{ asset('images/website-image.jpg') }}" alt="">
                </div>
            </div>
        </div>

        <div class="decors">
            <img class="h-300px blur-9 w-auto decor-1" src="{{ asset('images/star.svg') }}" alt="image">
            <img class="h-300px blur-9 w-auto decor-2" src="{{ asset('images/heart.svg') }}" alt="image">
            <img class="d-none d-md-block h-300px blur-9 w-auto decor-3 top-50 start-50" src="images/play.svg"
                alt="image">
        </div>
    </div>

    <!-- Characteristics Section -->
    <div class="sec-x-pad">
        <div class="container">
            <h2 class="sec-title">More than messaging</h2>
            <p class="sec-subtitle text-center">Express besides it present if at an opinion visitor.</p>

            <div class="features-grid">
                <!-- Feature 1: Voice and Video Calls -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <img src="{{ asset('images/play.svg') }}" />
                    </div>
                    <h3 class="feature-title">Voice and video calls</h3>
                    <p class="sec-subtitle">
                        Place voice no arises along to. Parlors waiting so against me no. Wishing calling is warrant
                        settled was lucky.
                    </p>
                </div>

                <!-- Feature 2: Auto Save Contacts -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <img src="{{ asset('images/heart.svg') }}" />
                    </div>
                    <h3 class="feature-title">Auto save contacts</h3>
                    <p class="sec-subtitle">
                        Handsome met debating sir dwelling age material. As style lived he worse dried. visitors
                        subjects distance.
                    </p>
                </div>

                <!-- Feature 3: End to End Encryption -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <img src="{{ asset('images/star.svg') }}" />
                    </div>
                    <h3 class="feature-title">End to end encryption</h3>
                    <p class="sec-subtitle">
                        Yet uncommonly his ten who diminution astonished. Demesne new manners savings staying had.
                    </p>
                </div>
            </div>
        </div>
    </div>


    <!-- Features Section Start -->
    <div class="features-section sec-x-pad">
        <div class="container">
            <div class="row align-items-center gap-4 gap-md-0">
                <div class="col-12 col-md-4">
                    <h3 class="sec-title text-start lh-md mb-2">Take a look at our big set of features</h3>
                    <p class="sec-subtitle text-start min-txt-w">
                        Express besides it present if at an opinion visitor.
                    </p>
                    <button class="download-btn fw-medium px-4 py-2">Download now</button>
                </div>
                <div class="col-12 col-md-8">
                    <div class="d-flex wallet">
                        <div>
                            <img style="height: 50px;" class="w-auto" src="{{ asset('images/chat.svg') }}" alt="image">
                            <h4 class="mt-4 feature-title">Built-in digital wallet</h4>
                            <p class="sec-subtitle mid-txt-w">
                                Yet uncommonly his ten who diminution astonished. Demesne new manners savings staying
                                had.
                                Under
                                folly balls.
                            </p>
                        </div>
                        <div>
                            <img class="chat d-none d-md-block" src="{{ asset('images/chat-message.jpg') }}" alt="">
                        </div>
                    </div>
                </div>
            </div>
            <div class="features-grid mt-4">
                <!-- Feature 1: Voice and Video Calls -->
                <div class="feature-card">
                    <img src="{{ asset('images/haha.svg" class="mb-4 text-start" style="height: 50px;') }}" />
                    <h3 class="feature-title">Voice and video calls</h3>
                    <p class="sec-subtitle">
                        Place voice no arises along to. Parlors waiting so against me no. Wishing calling is warrant
                        settled was lucky.
                    </p>
                </div>

                <!-- Feature 2: Auto Save Contacts -->
                <div class="feature-card">
                    <img src="{{ asset('images/notifications.jpg" class="mb-4 text-start" style="height: 50px;') }}" />
                    <h3 class="feature-title">Auto save contacts</h3>
                    <p class="sec-subtitle">
                        Handsome met debating sir dwelling age material. As style lived he worse dried. visitors
                        subjects distance.
                    </p>
                </div>

                <!-- Feature 3: End to End Encryption -->
                <div class="feature-card">
                    <img src="{{ asset('images/like.jpg" class="mb-4 text-start" height="50px') }}" />
                    <h3 class="feature-title">End to end encryption</h3>
                    <p class="sec-subtitle">
                        Yet uncommonly his ten who diminution astonished. Demesne new manners savings staying had.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Get Discovered -->
    <div class="discovered-section sec-x-pad">
        <div class="container position-relative">
            <div class="row main align-items-center gap-5 gap-md-0">
                <div class="col-12 col-md-6 pe-4 position-relative">
                    <img src="{{ asset('images/users-using.jpg') }}" class="rounded-circle mx-auto ms-md-auto mx-md-0 d-block"
                        alt="user using">
                    <div class="messages d-none d-md-block">
                        <div class="single d-flex align-items-center gap-3">
                            <img src="https://randomuser.me/api/portraits/men/16.jpg" alt="">
                            <p class="mb-0">Happy Birthday&nbsp;&nbsp;🎂</p>
                        </div>
                        <div class="single d-flex align-items-center gap-3">
                            <img src="https://randomuser.me/api/portraits/men/17.jpg" alt="">
                            <p class="mb-0">New request&nbsp;&nbsp;🤘</p>
                        </div>
                        <div class="single d-flex align-items-center gap-3">
                            <img src="https://randomuser.me/api/portraits/men/18.jpg" alt="">
                            <p class="mb-0">Congratulations&nbsp;&nbsp;🎂</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <h3 class="sec-title text-start mb-3">Get Discovered</h3>
                    <p class="sec-subtitle text-start mb-3 lh-base mid-txt-w para-fnt">
                        Enjoy special interactive features such as Live Battles, Interactive Gifts, Happy Moments &
                        Exclusive Posts to help you rise the ranks and grow your audience!
                    </p>
                    <button class="btn btn-primary ms-auto">Let's start</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Call Section -->

    <div class="video-call-section sec-x-pad">
        <div class="container position-relative">
            <div class="row align-items-center justify-content-end gap-5 gap-md-0">
                <div class="col-12 col-md-6 col-lg-5 order-2 order-md-1">
                    <h3 class="sec-title text-start mb-4 font-medium">Video call</h3>
                    <div class="d-flex gap-4 align-items-start mb-3">
                        <img src="{{ asset('images/play.svg" style="width: 3rem;') }}" alt="">
                        <div>
                            <h5 class="fw-bold">Meet creators</h5>
                            <p class="sec-subtitle text-start mid-txt-w">In no impression assistance contrasted Manners
                                she wishing justice
                                hastily.</p>
                        </div>
                    </div>
                    <div class="d-flex gap-4 align-items-start">
                        <img src="{{ asset('images/like.svg" style="width: 3rem;') }}" alt="">
                        <div>
                            <h5 class="fw-bold">Meet creators</h5>
                            <p class="sec-subtitle text-start mid-txt-w">In no impression assistance contrasted Manners
                                she wishing justice
                                hastily.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 order-1 order-md-2">
                    <img class="rounded-circle" style="width: 100%;max-width: 450px;" src="images/video-call1.webp"
                        alt="">
                </div>
            </div>
            <!-- decors -->
            <div class="decors">
                <img class="h-300px blur-9 w-auto decor-4" src="{{ asset('images/like.jpg') }}" alt="image">
            </div>
        </div>
    </div>

    <!-- Download App  -->
    <div class="download-section sec-x-pad">
        <div class="container">
            <div class="wrap">
                <h2 class="sec-title mb-3">People prefer to message</h2>
                <p class="hero-subtitle para-fnt">
                    Frequently sufficient to be unaffected. The furnished she concluded depending procuring concealed.
                </p>
                <div class="app-icons d-flex justify-content-center gap-4">
                    <img src="{{ asset('images/apple-store.svg') }}" alt="">
                    <img src="{{ asset('images/google-play.svg') }}" alt="">
                </div>
                <div>
                    <ul class="d-flex justify-content-center mt-4 gap-4">
                        <li class="nav-item"> Easy set-up </li>
                        <li class="nav-item"> Free Forever </li>
                        <li class="nav-item"> Secure </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery v3.6.0 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <!-- Bootstrap Bundle JS (Includes Popper) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>

    <!-- Owl Carousel v2.3.4 JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

</body>

</html>
