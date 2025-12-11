<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Profile</title>

    <!-- Extrenal Css -->

    <!-- Bootstrap v5.1.3 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet">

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
    <link rel="stylesheet" href="{{ asset('css/gallery-lightbox.css') }}">
</head>

<body>

    <main class="mt-5">
        <div class="profile-feed-section">
            <div class="container">
                <div class="row">
                    <div class="col-8">
                        <div class="wrap">
                            <!--  -->
                            <div class="feed-profile rounded overflow-hidden">
                                <figure class="cover-picture">
                                    <img class="object-cover"
                                        src="https://themes.stackbros.in/social_r/assets/05-C1743GBx.jpg"
                                        alt="cover pic">
                                </figure>
                                <div class="px-4 pb-4">
                                    <!--  -->
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex gap-4 justify-content-between">
                                            <figure class="profile-picture">
                                                <img class="object-cover rounded-circle"
                                                    src="https://randomuser.me/api/portraits/men/15.jpg"
                                                    alt="Profile picture">
                                            </figure>
                                            <div>
                                                <h5 class="mb-0">Sam Lanson </h5>
                                                <small class="text-clr mb-0">250 connections</small>
                                            </div>
                                        </div>
                                        <div class="d-flex gap-3">
                                            <button class="btn btn-sec-danger border-0 px-3"><i
                                                    class="fa-solid fa-pen"></i>
                                                Edit Profile</button>
                                            <button class="btn bg-sec rounded"><i
                                                    class="fa-solid fa-ellipsis text-white"></i></button>
                                        </div>
                                    </div>
                                    <!--  -->
                                    <div class="text-clr d-flex gap-3">
                                        <p class="mb-0">
                                            <i class="fa-solid fa-briefcase"></i>
                                            Lead Developer
                                        </p>
                                        <p class="mb-0">
                                            <i class="fa-solid fa-location-dot"></i>
                                            New Hampshire
                                        </p>
                                        <p class="mb-0">
                                            <i class="fa-regular fa-calendar"></i>
                                            Joined on Nov 26, 2019
                                        </p>
                                    </div>
                                </div>
                                <div class="hl"></div>
                                <ul class="nav p-3 feed-tabs gap-3 align-items-center" role="tablist">
                                    <li role="presentation">
                                        <h6 class="active text-gray mb-0" id="pills-feed-tab" data-bs-toggle="pill"
                                            data-bs-target="#pills-feed" type="button" role="tab"
                                            aria-controls="pills-feed" aria-selected="true">Feed</h6>
                                    </li>
                                    <li role="presentation">
                                        <h6 class="text-gray mb-0" id="pills-about-tab" data-bs-toggle="pill"
                                            data-bs-target="#pills-about" type="button" role="tab"
                                            aria-controls="pills-about" aria-selected="false">About</h6>
                                    </li>
                                </ul>
                            </div>
                            <!--  -->

                            <!-- User Feed Section Start -->
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="pills-feed" role="tabpanel"
                                    aria-labelledby="pills-feed-tab">
                                    <div class="create-post-sec">
                                        <div class="d-flex gap-4">
                                            <figure class="pb-0">
                                                <img style="width: 3rem;height: 3rem;"
                                                    class="object-cover rounded-circle"
                                                    src="https://randomuser.me/api/portraits/men/15.jpg" alt="">
                                            </figure>
                                            <form class="w-100" action="">
                                                <textarea class="web-input w-100" name="post" id=""
                                                    placeholder="Share your thoughts..."></textarea>
                                            </form>
                                        </div>
                                        <!-- Button Group -->
                                        <div class="d-flex mt-3">
                                            <button class="btn bg-sec rounded text-white">
                                                <small>
                                                    <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                        viewBox="0 0 16 16" class="text-success pe-2" height="20"
                                                        width="20" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M.002 3a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-12a2 2 0 0 1-2-2zm1 9v1a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V9.5l-3.777-1.947a.5.5 0 0 0-.577.093l-3.71 3.71-2.66-1.772a.5.5 0 0 0-.63.062zm5-6.5a1.5 1.5 0 1 0-3 0 1.5 1.5 0 0 0 3 0">
                                                        </path>
                                                    </svg>
                                                    Photo
                                                </small>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="pills-about" role="tabpanel"
                                    aria-labelledby="pills-about-tab">About</div>
                            </div>
                            <!-- User Feed Section End -->
                        </div>
                    </div>

                    <!--  -->
                    <div class="col-4">
                        <!-- About Section Start -->
                        <div class="profile-about text-clr">
                            <h5 class="fw-bold text-white">About</h5>
                            <p>
                                He moonlights difficult engrossed it, sportsmen. Interested has all Devonshire
                                difficulty
                                gay assistance joy.
                            </p>
                            <div class="mt-2">
                                <i class="fa-regular fa-calendar"></i> Born: <strong>October 20, 1990</strong>
                            </div>
                            <div class="mt-2">
                                <i class="fa-regular fa-heart"></i> Status: <strong>Single</strong>
                            </div>
                            <div class="mt-2"><i class="fa-regular fa-envelope"></i> Email: <strong>abc@xyz.com</strong>
                            </div>
                        </div>
                        <!-- About Section End -->

                        <!-- Experience Section Start -->
                        <div class="profile-experience mt-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="fw-bold">Experience</h5>
                                <button class="btn btn-sec"><i class="fa-solid fa-plus"></i></button>
                            </div>
                            <div class="experiences">
                                <!--  -->
                                <div class="experience row mt-2">
                                    <div class="col-2">
                                        <img style="width: 55px;" src="{{ asset('images/mega-icon.svg') }}" alt="">
                                    </div>
                                    <div class="col-10">
                                        <h6>Apple Computer, Inc.</h6>
                                        <p class="mini-fnt text-clr mb-0">May 2015 – Present Employment</p>
                                        <p class="mini-fnt text-clr">Duration 8 mos <button
                                                class="btn btn-sec mini-fnt">Edit</button></p>
                                    </div>
                                </div>
                                <!--  -->
                                <!--  -->
                                <div class="experience row mt-2">
                                    <div class="col-2">
                                        <img style="width: 55px;" src="{{ asset('images/mega-icon.svg') }}" alt="">
                                    </div>
                                    <div class="col-10">
                                        <h6>Apple Computer, Inc.</h6>
                                        <p class="mini-fnt text-clr mb-0">May 2015 – Present Employment</p>
                                        <p class="mini-fnt text-clr">Duration 8 mos <button
                                                class="btn btn-sec mini-fnt">Edit</button></p>
                                    </div>
                                </div>
                                <!--  -->
                                <!--  -->
                                <div class="experience row mt-2">
                                    <div class="col-2">
                                        <img style="width: 55px;" src="{{ asset('images/mega-icon.svg') }}" alt="">
                                    </div>
                                    <div class="col-10">
                                        <h6>Apple Computer, Inc.</h6>
                                        <p class="mini-fnt text-clr mb-0">May 2015 – Present Employment</p>
                                        <p class="mini-fnt text-clr">Duration 8 mos <button
                                                class="btn btn-sec mini-fnt">Edit</button></p>
                                    </div>
                                </div>
                                <!--  -->
                            </div>
                        </div>
                        <!-- Experience Section End -->

                        <!-- Profile Photos Start -->
                        <div class="profile-photos mt-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="fw-bold">Photos</h5>
                                <button class="btn btn-sec ms-auto">See all photos</button>
                            </div>
                            <div class="photos mt-4" data-gallery="profile-gallery">
                                <figure class="img gallery-img">
                                    <img src="{{ asset('images/profile-my1.jpg') }} />
                                </figure>
                                <figure class="img gallery-img">
                                    <img src="{{ asset('images/profile-my2.jpg') }} />
                                </figure>
                                <figure class="img gallery-img">
                                    <img src="{{ asset('images/profile-my3.jpg') }} />
                                </figure>
                                <figure class="img gallery-img">
                                    <img src="{{ asset('images/profile-my4.jpg') }} />
                                </figure>
                                <figure class="img gallery-img">
                                    <img src="{{ asset('images/profile-my5.jpg') }} />
                                </figure>
                            </div>
                        </div>
                        <!-- Profile Photos End -->

                        <!-- Friends Section Start -->
                        <div class="user-friends mt-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="fw-bold">Friends <small><mark class="rounded px-2">230</mark></small></h5>
                                <button class="btn btn-sec ms-auto">See all friends</button>
                            </div>

                            <div class="friends row mt-4">
                                <!--  -->
                                <div class="col-6 py-2">
                                    <div class="friend">
                                        <img class="d-block object-cover rounded-circle mx-auto"
                                            src="https://themes.stackbros.in/social_r/assets/01-DSmaVzM7.jpg"
                                            alt="Profile">
                                        <h6 class="text-center mt-3 mb-0">Frances Guerrero</h6>
                                        <p class="text-clr mini-fnt">50 mutual connections</p>
                                        <div class="d-flex gap-2 justify-content-center">
                                            <button class="bg-primary rounded border-0 py-2 px-3"><i
                                                    class="fa-regular fa-message text-white"></i></button>
                                            <button class="bg-danger rounded border-0 py-2 px-3"><i
                                                    class="fa-solid fa-user-xmark text-white"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <!--  -->

                                <!--  -->
                                <div class="col-6 py-2">
                                    <div class="friend story">
                                        <img class="d-block object-cover rounded-circle mx-auto"
                                            src="https://themes.stackbros.in/social_r/assets/01-DSmaVzM7.jpg"
                                            alt="Profile">
                                        <h6 class="text-center mt-3 mb-0">Frances Guerrero</h6>
                                        <p class="text-clr mini-fnt">50 mutual connections</p>
                                        <div class="d-flex gap-2 justify-content-center">
                                            <button class="bg-primary rounded border-0 py-2 px-3"><i
                                                    class="fa-regular fa-message text-white"></i></button>
                                            <button class="bg-danger rounded border-0 py-2 px-3"><i
                                                    class="fa-solid fa-user-xmark text-white"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <!--  -->
                                <!--  -->
                                <div class="col-6 py-2">
                                    <div class="friend">
                                        <img class="d-block object-cover rounded-circle mx-auto"
                                            src="https://themes.stackbros.in/social_r/assets/01-DSmaVzM7.jpg"
                                            alt="Profile">
                                        <h6 class="text-center mt-3 mb-0">Frances Guerrero</h6>
                                        <p class="text-clr mini-fnt">50 mutual connections</p>
                                        <div class="d-flex gap-2 justify-content-center">
                                            <button class="bg-primary rounded border-0 py-2 px-3"><i
                                                    class="fa-regular fa-message text-white"></i></button>
                                            <button class="bg-danger rounded border-0 py-2 px-3"><i
                                                    class="fa-solid fa-user-xmark text-white"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <!--  -->

                                <!--  -->
                                <div class="col-6 py-2">
                                    <div class="friend story">
                                        <img class="d-block object-cover rounded-circle mx-auto"
                                            src="https://themes.stackbros.in/social_r/assets/01-DSmaVzM7.jpg"
                                            alt="Profile">
                                        <h6 class="text-center mt-3 mb-0">Frances Guerrero</h6>
                                        <p class="text-clr mini-fnt">50 mutual connections</p>
                                        <div class="d-flex gap-2 justify-content-center">
                                            <button class="bg-primary rounded border-0 py-2 px-3"><i
                                                    class="fa-regular fa-message text-white"></i></button>
                                            <button class="bg-danger rounded border-0 py-2 px-3"><i
                                                    class="fa-solid fa-user-xmark text-white"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <!--  -->
                            </div>

                        </div>
                        <!-- Friends Section End -->
                    </div>
                    <!--  -->
                </div>
            </div>
        </div>
    </main>

    <script src="https://talknep.com/assets/frontend/js/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p"
        crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/gallery-lightbox.js') }}"></script>
</body>

</html>
