<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Celebration</title>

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
</head>

<body>
    <div class="celebration-section container mt-3">
        <div class="wrap">
            <!-- Hamburger icon Start -->
            <div class="d-flex gap-3 d-lg-none align-items-center mb-3">
                <button class="btn-primary btn open-profile-sidebar">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <h6 class="fw-bold mb-0">My profile</h6>
            </div>
            <!-- Hamburger icon End -->
            <div class="row">
                <div class="col-12 col-lg-3 px-0 px-lg-1 profile-sidebar-init">
                    <aside class="user-profile-section">
                        <button class="close-user-profile-section ms-auto d-block d-lg-none py-2 me-4 bg-transparent border-0"><i class="fa-solid fa-x text-white"></i></button>
                        <div class="cover-pic">
                            <img src="images/demo-cover-pic.jpg" alt="">
                        </div>
                        <img class="profile-pic d-block mx-auto" src="https://randomuser.me/api/portraits/women/30.jpg"
                            alt="">
                        <p class="name mb-1 text-center">Sam Lanson</p>
                        <p class="sec-subtitle mini-fnt text-center mb-3">Web Developer at StackBros</p>
                        <p class="sec-subtitle text-center px-4">I'd love to change the world, but they won’t give me
                            the
                            source code.
                        </p>

                        <div class="d-flex align-items-stretch
                         justify-content-evenly pb-2 px-4">
                            <div class="">
                                <h6 class="fw-bold mb-0">256</h6>
                                <p class="sec-subtitle mini-fnt mb-0">Post</p>
                            </div>
                            <div class="vl"></div>
                            <div class="fw-bold mb-0">
                                <h6 class="fw-bold mb-0">2.5K</h6>
                                <p class="sec-subtitle mini-fnt mb-0">Post</p>
                            </div>
                            <div class="vl"></div>
                            <div>
                                <h6 class="fw-bold mb-0">365</h6>
                                <p class="sec-subtitle mini-fnt mb-0">Post</p>
                            </div>
                        </div>
                        <div class="hl my-2 px-4"></div>
                        <nav class="px-4">
                            <ul class="my-4 p-0">
                                <li class="d-flex align-items-center gap-2 mb-3">
                                    <img style="width: 1.4rem;" src="images/house-icon.svg" alt="House Icon">
                                    <h6 class="fw-bold mb-0">Feed</h6>
                                </li>
                                <li class="d-flex align-items-center gap-2 mb-3">
                                    <img style="width: 1.4rem;" src="images/connections-icon.svg" alt="House Icon">
                                    <h6 class="fw-bold mb-0">Connections</h6>
                                </li>
                                <li class="d-flex align-items-center gap-2 mb-3">
                                    <img style="width: 1.4rem;" src="images/earth-icon.svg" alt="House Icon">
                                    <h6 class="fw-bold mb-0">Latest News</h6>
                                </li>
                                <li class="d-flex align-items-center gap-2 mb-3">
                                    <img style="width: 1.4rem;" src="images/calendar-icon.svg" alt="House Icon">
                                    <h6 class="fw-bold mb-0">Events</h6>
                                </li>
                                <li class="d-flex align-items-center gap-2 mb-3">
                                    <img style="width: 1.4rem;" src="images/chats-icons.svg" alt="House Icon">
                                    <h6 class="fw-bold mb-0">Groups</h6>
                                </li>
                                <li class="d-flex align-items-center gap-2 mb-3">
                                    <img style="width: 1.4rem;" src="images/notifications-icon.svg" alt="House Icon">
                                    <h6 class="fw-bold mb-0">Notifications</h6>
                                </li>
                                <li class="d-flex align-items-center gap-2 mb-3">
                                    <img style="width: 1.4rem;" src="images/settings-icon.svg" alt="House Icon">
                                    <h6 class="fw-bold mb-0">Settings</h6>
                                </li>
                            </ul>
                        </nav>
                        <div class="hl px-4"></div>
                        <a role="btn" class="my-2 text-center d-block text-decoration-none" href="">View Profile</a>
                    </aside>
                    <ul class="d-none d-xl-flex flex-wrap justify-content-center gap-2 list-unstyled mt-3 mx-auto"
                        style="max-width: 80%;">
                        <li><a class="sec-subtitle mini-fnt text-decoration-none" href="">About</a></li>
                        <li><a class="sec-subtitle mini-fnt text-decoration-none" href="">Settings</a></li>
                        <li><a class="sec-subtitle mini-fnt text-decoration-none" href="">Support</a></li>
                        <li><a class="sec-subtitle mini-fnt text-decoration-none" href="">Docs</a></li>
                        <li><a class="sec-subtitle mini-fnt text-decoration-none" href="">Help</a></li>
                        <li><a class="sec-subtitle mini-fnt text-decoration-none" href="">Privacy & terms</a></li>
                        <li><a class="sec-subtitle mini-fnt text-decoration-none" href="">@2025</a></li>
                    </ul>
                </div>
                <div class="col-12 col-lg-8 col-xl-6 px-0 px-lg-2">
                    <!-- Today's Celebration -->
                    <div class="celebration">
                        <h4 class="fw-bold mb-3">Celebration</h4>

                        <div class="notifications mt-3">
                            <div class="notification d-flex align-items-center gap-3 py-4">
                                <div class="profile-img active">
                                    <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="">
                                    <span class="active-status"></span>
                                </div>
                                <div style="width: 100%;">
                                    <div class="row align-items-center">
                                        <h6 class="col-10 name mb-0 fw-bold d-flex align-items-center gap-2 flex-wrap">
                                            Shasank Shrestha <p class="sec-subtitle fw-normal mini-fnt mb-0">Today is
                                                her
                                                birthday</p>
                                        </h6>
                                        <!-- Split dropstart button -->
                                        <div class="dropstart ms-auto col-2">
                                            <button type="button" class="btn dropdown-toggle dropdown-nocaret"
                                                data-bs-toggle="dropdown" aria-expanded="false" id="drop-more">
                                                <i class="fa-solid fa-ellipsis ms-auto"
                                                    style="color: var(--gray-txt)"></i>
                                            </button>
                                            <ul class="dropdown-menu dark-dropdown-menu" aria-labelledby="drop-more">
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z">
                                                            </path>
                                                            <path
                                                                d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z">
                                                            </path>
                                                        </svg>
                                                        Delete</a></li>
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2M8 1.918l-.797.161A4 4 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4 4 0 0 0-3.203-3.92zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5 5 0 0 1 13 6c0 .88.32 4.2 1.22 6">
                                                            </path>
                                                        </svg>
                                                        Turn off notification</a></li>
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M5.164 14H15c-.299-.199-.557-.553-.78-1-.9-1.8-1.22-5.12-1.22-6q0-.396-.06-.776l-.938.938c.02.708.157 2.154.457 3.58.161.767.377 1.566.663 2.258H6.164zm5.581-9.91a4 4 0 0 0-1.948-1.01L8 2.917l-.797.161A4 4 0 0 0 4 7c0 .628-.134 2.197-.459 3.742q-.075.358-.166.718l-1.653 1.653q.03-.055.059-.113C2.679 11.2 3 7.88 3 7c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0c.942.19 1.788.645 2.457 1.284zM10 15a2 2 0 1 1-4 0zm-9.375.625a.53.53 0 0 0 .75.75l14.75-14.75a.53.53 0 0 0-.75-.75z">
                                                            </path>
                                                        </svg>
                                                        Mute Amanda Read
                                                    </a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <textarea rows="1" class="d-block mt-2 web-input" type="textarea"
                                        placeholder="Happy birthday dear..." style="width: 100%;"></textarea>
                                </div>
                            </div>
                            <div class="hl"></div>
                            <div class="notification d-flex align-items-center gap-3 py-4">
                                <div class="profile-img active">
                                    <img src="https://randomuser.me/api/portraits/women/45.jpg" alt="">
                                    <span class="active-status active"></span>
                                </div>
                                <div style="width: 100%;">
                                    <div class="row align-items-center">
                                        <h6 class="col-10 name mb-0 fw-bold d-flex align-items-center gap-2 flex-wrap">
                                            Shasank Shrestha <p class="sec-subtitle fw-normal mini-fnt mb-0">Today is
                                                her
                                                birthday</p>
                                        </h6>
                                        <!-- Split dropstart button -->
                                        <div class="dropstart ms-auto col-2">
                                            <button type="button" class="btn dropdown-toggle dropdown-nocaret"
                                                data-bs-toggle="dropdown" aria-expanded="false" id="drop-more">
                                                <i class="fa-solid fa-ellipsis ms-auto"
                                                    style="color: var(--gray-txt)"></i>
                                            </button>
                                            <ul class="dropdown-menu dark-dropdown-menu" aria-labelledby="drop-more">
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z">
                                                            </path>
                                                            <path
                                                                d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z">
                                                            </path>
                                                        </svg>
                                                        Delete</a></li>
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2M8 1.918l-.797.161A4 4 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4 4 0 0 0-3.203-3.92zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5 5 0 0 1 13 6c0 .88.32 4.2 1.22 6">
                                                            </path>
                                                        </svg>
                                                        Turn off notification</a></li>
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M5.164 14H15c-.299-.199-.557-.553-.78-1-.9-1.8-1.22-5.12-1.22-6q0-.396-.06-.776l-.938.938c.02.708.157 2.154.457 3.58.161.767.377 1.566.663 2.258H6.164zm5.581-9.91a4 4 0 0 0-1.948-1.01L8 2.917l-.797.161A4 4 0 0 0 4 7c0 .628-.134 2.197-.459 3.742q-.075.358-.166.718l-1.653 1.653q.03-.055.059-.113C2.679 11.2 3 7.88 3 7c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0c.942.19 1.788.645 2.457 1.284zM10 15a2 2 0 1 1-4 0zm-9.375.625a.53.53 0 0 0 .75.75l14.75-14.75a.53.53 0 0 0-.75-.75z">
                                                            </path>
                                                        </svg>
                                                        Mute Amanda Read
                                                    </a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <textarea rows="1" class="d-block mt-2 web-input" type="textarea"
                                        placeholder="Happy birthday dear..." style="width: 100%;"></textarea>
                                </div>
                            </div>
                            <div class="hl"></div>
                            <div class="notification d-flex align-items-center gap-3 py-4">
                                <div class="profile-img story">
                                    <img src="https://randomuser.me/api/portraits/women/46.jpg" alt="">
                                    <span class="active-status"></span>
                                </div>
                                <div style="width: 100%;">
                                    <div class="row align-items-center">
                                        <h6 class="col-10 name mb-0 fw-bold d-flex align-items-center gap-2 flex-wrap">
                                            Shasank Shrestha <p class="sec-subtitle fw-normal mini-fnt mb-0">Today is
                                                her
                                                birthday</p>
                                        </h6>
                                        <!-- Split dropstart button -->
                                        <div class="dropstart ms-auto col-2">
                                            <button type="button" class="btn dropdown-toggle dropdown-nocaret"
                                                data-bs-toggle="dropdown" aria-expanded="false" id="drop-more">
                                                <i class="fa-solid fa-ellipsis ms-auto"
                                                    style="color: var(--gray-txt)"></i>
                                            </button>
                                            <ul class="dropdown-menu dark-dropdown-menu" aria-labelledby="drop-more">
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z">
                                                            </path>
                                                            <path
                                                                d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z">
                                                            </path>
                                                        </svg>
                                                        Delete</a></li>
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2M8 1.918l-.797.161A4 4 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4 4 0 0 0-3.203-3.92zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5 5 0 0 1 13 6c0 .88.32 4.2 1.22 6">
                                                            </path>
                                                        </svg>
                                                        Turn off notification</a></li>
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M5.164 14H15c-.299-.199-.557-.553-.78-1-.9-1.8-1.22-5.12-1.22-6q0-.396-.06-.776l-.938.938c.02.708.157 2.154.457 3.58.161.767.377 1.566.663 2.258H6.164zm5.581-9.91a4 4 0 0 0-1.948-1.01L8 2.917l-.797.161A4 4 0 0 0 4 7c0 .628-.134 2.197-.459 3.742q-.075.358-.166.718l-1.653 1.653q.03-.055.059-.113C2.679 11.2 3 7.88 3 7c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0c.942.19 1.788.645 2.457 1.284zM10 15a2 2 0 1 1-4 0zm-9.375.625a.53.53 0 0 0 .75.75l14.75-14.75a.53.53 0 0 0-.75-.75z">
                                                            </path>
                                                        </svg>
                                                        Mute Amanda Read
                                                    </a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <textarea rows="1" class="d-block mt-2 web-input" type="textarea"
                                        placeholder="Happy birthday dear..." style="width: 100%;"></textarea>
                                </div>
                            </div>
                            <div class="hl"></div>
                            <div class="notification d-flex align-items-center gap-3 py-4">
                                <div class="profile-img story">
                                    <img src="https://randomuser.me/api/portraits/women/46.jpg" alt="">
                                    <span class="active-status"></span>
                                </div>
                                <div style="width: 100%;">
                                    <div class="row align-items-center">
                                        <h6 class="col-10 name mb-0 fw-bold d-flex align-items-center gap-2 flex-wrap">
                                            Shasank Shrestha <p class="sec-subtitle fw-normal mini-fnt mb-0">Today is
                                                her
                                                birthday</p>
                                        </h6>
                                        <!-- Split dropstart button -->
                                        <div class="dropstart ms-auto col-2">
                                            <button type="button" class="btn dropdown-toggle dropdown-nocaret"
                                                data-bs-toggle="dropdown" aria-expanded="false" id="drop-more">
                                                <i class="fa-solid fa-ellipsis ms-auto"
                                                    style="color: var(--gray-txt)"></i>
                                            </button>
                                            <ul class="dropdown-menu dark-dropdown-menu" aria-labelledby="drop-more">
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z">
                                                            </path>
                                                            <path
                                                                d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z">
                                                            </path>
                                                        </svg>
                                                        Delete</a></li>
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2M8 1.918l-.797.161A4 4 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4 4 0 0 0-3.203-3.92zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5 5 0 0 1 13 6c0 .88.32 4.2 1.22 6">
                                                            </path>
                                                        </svg>
                                                        Turn off notification</a></li>
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M5.164 14H15c-.299-.199-.557-.553-.78-1-.9-1.8-1.22-5.12-1.22-6q0-.396-.06-.776l-.938.938c.02.708.157 2.154.457 3.58.161.767.377 1.566.663 2.258H6.164zm5.581-9.91a4 4 0 0 0-1.948-1.01L8 2.917l-.797.161A4 4 0 0 0 4 7c0 .628-.134 2.197-.459 3.742q-.075.358-.166.718l-1.653 1.653q.03-.055.059-.113C2.679 11.2 3 7.88 3 7c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0c.942.19 1.788.645 2.457 1.284zM10 15a2 2 0 1 1-4 0zm-9.375.625a.53.53 0 0 0 .75.75l14.75-14.75a.53.53 0 0 0-.75-.75z">
                                                            </path>
                                                        </svg>
                                                        Mute Amanda Read
                                                    </a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <button class="btn-sec btn mt-3">View event</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Upcoming Celebration -->
                    <div class="celebration mt-4">
                        <h4 class="fw-bold mb-3">Upcoming Celebration</h4>

                        <div class="notifications mt-3">
                            <div class="notification d-flex align-items-center gap-3 py-4">
                                <div class="profile-img active">
                                    <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="">
                                    <span class="active-status"></span>
                                </div>
                                <div style="width: 100%;">
                                    <div class="row align-items-center">
                                        <h6 class="col-10 name mb-0 fw-bold d-flex align-items-center gap-2 flex-wrap">
                                            Shasank Shrestha <p class="sec-subtitle fw-normal mini-fnt mb-0">Today is
                                                her
                                                birthday</p>
                                        </h6>
                                        <!-- Split dropstart button -->
                                        <div class="dropstart ms-auto col-2">
                                            <button type="button" class="btn dropdown-toggle dropdown-nocaret"
                                                data-bs-toggle="dropdown" aria-expanded="false" id="drop-more">
                                                <i class="fa-solid fa-ellipsis ms-auto"
                                                    style="color: var(--gray-txt)"></i>
                                            </button>
                                            <ul class="dropdown-menu dark-dropdown-menu" aria-labelledby="drop-more">
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z">
                                                            </path>
                                                            <path
                                                                d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z">
                                                            </path>
                                                        </svg>
                                                        Delete</a></li>
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2M8 1.918l-.797.161A4 4 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4 4 0 0 0-3.203-3.92zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5 5 0 0 1 13 6c0 .88.32 4.2 1.22 6">
                                                            </path>
                                                        </svg>
                                                        Turn off notification</a></li>
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M5.164 14H15c-.299-.199-.557-.553-.78-1-.9-1.8-1.22-5.12-1.22-6q0-.396-.06-.776l-.938.938c.02.708.157 2.154.457 3.58.161.767.377 1.566.663 2.258H6.164zm5.581-9.91a4 4 0 0 0-1.948-1.01L8 2.917l-.797.161A4 4 0 0 0 4 7c0 .628-.134 2.197-.459 3.742q-.075.358-.166.718l-1.653 1.653q.03-.055.059-.113C2.679 11.2 3 7.88 3 7c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0c.942.19 1.788.645 2.457 1.284zM10 15a2 2 0 1 1-4 0zm-9.375.625a.53.53 0 0 0 .75.75l14.75-14.75a.53.53 0 0 0-.75-.75z">
                                                            </path>
                                                        </svg>
                                                        Mute Amanda Read
                                                    </a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <textarea rows="1" class="d-block mt-2 web-input" type="textarea"
                                        placeholder="Happy birthday dear..." style="width: 100%;"></textarea>
                                </div>
                            </div>
                            <div class="hl"></div>
                            <div class="notification d-flex align-items-center gap-3 py-4">
                                <div class="profile-img active">
                                    <img src="https://randomuser.me/api/portraits/women/45.jpg" alt="">
                                    <span class="active-status active"></span>
                                </div>
                                <div style="width: 100%;">
                                    <div class="row align-items-center">
                                        <h6 class="col-10 name mb-0 fw-bold d-flex align-items-center gap-2 flex-wrap">
                                            Shasank Shrestha <p class="sec-subtitle fw-normal mini-fnt mb-0">Today is
                                                her
                                                birthday</p>
                                        </h6>
                                        <!-- Split dropstart button -->
                                        <div class="dropstart ms-auto col-2">
                                            <button type="button" class="btn dropdown-toggle dropdown-nocaret"
                                                data-bs-toggle="dropdown" aria-expanded="false" id="drop-more">
                                                <i class="fa-solid fa-ellipsis ms-auto"
                                                    style="color: var(--gray-txt)"></i>
                                            </button>
                                            <ul class="dropdown-menu dark-dropdown-menu" aria-labelledby="drop-more">
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z">
                                                            </path>
                                                            <path
                                                                d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z">
                                                            </path>
                                                        </svg>
                                                        Delete</a></li>
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2M8 1.918l-.797.161A4 4 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4 4 0 0 0-3.203-3.92zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5 5 0 0 1 13 6c0 .88.32 4.2 1.22 6">
                                                            </path>
                                                        </svg>
                                                        Turn off notification</a></li>
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M5.164 14H15c-.299-.199-.557-.553-.78-1-.9-1.8-1.22-5.12-1.22-6q0-.396-.06-.776l-.938.938c.02.708.157 2.154.457 3.58.161.767.377 1.566.663 2.258H6.164zm5.581-9.91a4 4 0 0 0-1.948-1.01L8 2.917l-.797.161A4 4 0 0 0 4 7c0 .628-.134 2.197-.459 3.742q-.075.358-.166.718l-1.653 1.653q.03-.055.059-.113C2.679 11.2 3 7.88 3 7c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0c.942.19 1.788.645 2.457 1.284zM10 15a2 2 0 1 1-4 0zm-9.375.625a.53.53 0 0 0 .75.75l14.75-14.75a.53.53 0 0 0-.75-.75z">
                                                            </path>
                                                        </svg>
                                                        Mute Amanda Read
                                                    </a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <textarea rows="1" class="d-block mt-2 web-input" type="textarea"
                                        placeholder="Happy birthday dear..." style="width: 100%;"></textarea>
                                </div>
                            </div>
                            <div class="hl"></div>
                            <div class="notification d-flex align-items-center gap-3 py-4">
                                <div class="profile-img story">
                                    <img src="https://randomuser.me/api/portraits/women/46.jpg" alt="">
                                    <span class="active-status"></span>
                                </div>
                                <div style="width: 100%;">
                                    <div class="row align-items-center">
                                        <h6 class="col-10 name mb-0 fw-bold d-flex align-items-center gap-2 flex-wrap">
                                            Shasank Shrestha <p class="sec-subtitle fw-normal mini-fnt mb-0">Today is
                                                her
                                                birthday</p>
                                        </h6>
                                        <!-- Split dropstart button -->
                                        <div class="dropstart ms-auto col-2">
                                            <button type="button" class="btn dropdown-toggle dropdown-nocaret"
                                                data-bs-toggle="dropdown" aria-expanded="false" id="drop-more">
                                                <i class="fa-solid fa-ellipsis ms-auto"
                                                    style="color: var(--gray-txt)"></i>
                                            </button>
                                            <ul class="dropdown-menu dark-dropdown-menu" aria-labelledby="drop-more">
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z">
                                                            </path>
                                                            <path
                                                                d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z">
                                                            </path>
                                                        </svg>
                                                        Delete</a></li>
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2M8 1.918l-.797.161A4 4 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4 4 0 0 0-3.203-3.92zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5 5 0 0 1 13 6c0 .88.32 4.2 1.22 6">
                                                            </path>
                                                        </svg>
                                                        Turn off notification</a></li>
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M5.164 14H15c-.299-.199-.557-.553-.78-1-.9-1.8-1.22-5.12-1.22-6q0-.396-.06-.776l-.938.938c.02.708.157 2.154.457 3.58.161.767.377 1.566.663 2.258H6.164zm5.581-9.91a4 4 0 0 0-1.948-1.01L8 2.917l-.797.161A4 4 0 0 0 4 7c0 .628-.134 2.197-.459 3.742q-.075.358-.166.718l-1.653 1.653q.03-.055.059-.113C2.679 11.2 3 7.88 3 7c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0c.942.19 1.788.645 2.457 1.284zM10 15a2 2 0 1 1-4 0zm-9.375.625a.53.53 0 0 0 .75.75l14.75-14.75a.53.53 0 0 0-.75-.75z">
                                                            </path>
                                                        </svg>
                                                        Mute Amanda Read
                                                    </a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <textarea rows="1" class="d-block mt-2 web-input" type="textarea"
                                        placeholder="Happy birthday dear..." style="width: 100%;"></textarea>
                                </div>
                            </div>
                            <div class="hl"></div>
                            <div class="notification d-flex align-items-center gap-3 py-4">
                                <div class="profile-img story">
                                    <img src="https://randomuser.me/api/portraits/women/46.jpg" alt="">
                                    <span class="active-status"></span>
                                </div>
                                <div style="width: 100%;">
                                    <div class="row align-items-center">
                                        <h6 class="col-10 name mb-0 fw-bold d-flex align-items-center gap-2 flex-wrap">
                                            Shasank Shrestha <p class="sec-subtitle fw-normal mini-fnt mb-0">Today is
                                                her
                                                birthday</p>
                                        </h6>
                                        <!-- Split dropstart button -->
                                        <div class="dropstart ms-auto col-2">
                                            <button type="button" class="btn dropdown-toggle dropdown-nocaret"
                                                data-bs-toggle="dropdown" aria-expanded="false" id="drop-more">
                                                <i class="fa-solid fa-ellipsis ms-auto"
                                                    style="color: var(--gray-txt)"></i>
                                            </button>
                                            <ul class="dropdown-menu dark-dropdown-menu" aria-labelledby="drop-more">
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z">
                                                            </path>
                                                            <path
                                                                d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z">
                                                            </path>
                                                        </svg>
                                                        Delete</a></li>
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2M8 1.918l-.797.161A4 4 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4 4 0 0 0-3.203-3.92zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5 5 0 0 1 13 6c0 .88.32 4.2 1.22 6">
                                                            </path>
                                                        </svg>
                                                        Turn off notification</a></li>
                                                <li><a class="dropdown-item" href="#">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0"
                                                            viewBox="0 0 16 16" class="fa-fw pe-1" height="19"
                                                            width="19" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M5.164 14H15c-.299-.199-.557-.553-.78-1-.9-1.8-1.22-5.12-1.22-6q0-.396-.06-.776l-.938.938c.02.708.157 2.154.457 3.58.161.767.377 1.566.663 2.258H6.164zm5.581-9.91a4 4 0 0 0-1.948-1.01L8 2.917l-.797.161A4 4 0 0 0 4 7c0 .628-.134 2.197-.459 3.742q-.075.358-.166.718l-1.653 1.653q.03-.055.059-.113C2.679 11.2 3 7.88 3 7c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0c.942.19 1.788.645 2.457 1.284zM10 15a2 2 0 1 1-4 0zm-9.375.625a.53.53 0 0 0 .75.75l14.75-14.75a.53.53 0 0 0-.75-.75z">
                                                            </path>
                                                        </svg>
                                                        Mute Amanda Read
                                                    </a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <button class="btn-sec btn">View event</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-12 col-xl-3 p-1 mt-3 mt-lg-3 mt-xl-0">
                    <div class="row">
                        <div class="col-12 col-md-6 col-lg-6 col-xl-12">
                            <!-- Follow Suggestios Section Start -->
                            <div class="follow-suggestions">
                                <h5 class="mb-4 fw-bold">Who to follow</h5>
                                <div class="suggestions">
                                    <!-- Suggestions Start -->
                                    <div class="follow-suggestion row align-items-center mt-4">
                                        <div class="col-9 d-flex gap-3 align-items-center story">
                                            <img src="https://randomuser.me/api/portraits/men/9.jpg" alt="">
                                            <div>
                                                <h6 class="fw-bold mb-0">Lori Ferguson</h6>
                                                <p class="mini-fnt text-clr mb-0">Web developer</p>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <button class="follow-user btn-sec btn rounded-circle fw-medium ms-auto">
                                                <i class="fa-solid fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <!-- Suggestions End -->
                                    <!-- Suggestions Start -->
                                    <div class="follow-suggestion row align-items-center mt-4">
                                        <div class="col-9 d-flex gap-3 align-items-center story">
                                            <img src="https://randomuser.me/api/portraits/men/8.jpg" alt="">
                                            <div>
                                                <h6 class="fw-bold mb-0">Lori Fergusono</h6>
                                                <p class="mini-fnt text-clr mb-0">Web developer</p>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <button class="follow-user btn-sec btn rounded-circle fw-medium ms-auto">
                                                <i class="fa-solid fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <!-- Suggestions End -->
                                    <!-- Suggestions Start -->
                                    <div class="follow-suggestion row align-items-center mt-4">
                                        <div class="col-9 d-flex gap-3 align-items-center">
                                            <img src="https://randomuser.me/api/portraits/men/7.jpg" alt="">
                                            <div>
                                                <h6 class="fw-bold mb-0">Samuel Bishop</h6>
                                                <p class="mini-fnt text-clr mb-0">Web developer</p>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <button class="follow-user btn-sec btn rounded-circle fw-medium ms-auto">
                                                <i class="fa-solid fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <!-- Suggestions End -->
                                    <!-- Suggestions Start -->
                                    <div class="follow-suggestion row align-items-center mt-4">
                                        <div class="col-9 d-flex gap-3 align-items-center">
                                            <img src="https://randomuser.me/api/portraits/men/6.jpg" alt="">
                                            <div>
                                                <h6 class="fw-bold mb-0">Dennis Barrett</h6>
                                                <p class="mini-fnt text-clr mb-0">Web developer</p>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <button class="follow-user btn-sec btn rounded-circle fw-medium ms-auto">
                                                <i class="fa-solid fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <!-- Suggestions End -->
                                    <!-- Suggestions Start -->
                                    <div class="follow-suggestion row align-items-center mt-4">
                                        <div class="col-9 d-flex gap-3 align-items-center">
                                            <img src="https://randomuser.me/api/portraits/men/5.jpg" alt="">
                                            <div>
                                                <h6 class="fw-bold mb-0">Frances Guerrero</h6>
                                                <p class="mini-fnt text-clr mb-0">Web developer</p>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <button
                                                class="follow-user btn-sec btn rounded-circle fw-medium ms-auto active">
                                                <i class="fa-solid fa-plus d-none"></i>
                                                <i class="fa-solid fa-user-check fa-xs"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <!-- Suggestions End -->

                                </div>
                                <button class="btn-sec btn w-100 mt-4">View more</button>
                            </div>
                            <!-- Follow Suggestios Section End -->
                        </div>

                        <div class="col-12 col-md-6 col-lg-6 col-xl-12">
                            <!-- Todays news Start -->
                            <div class="todays-news mt-3 mt-md-0 mt-xl-3">
                                <h5 class="mb-3 fw-bold">Today's news</h5>
                                <div class="news">
                                    <!--  -->
                                    <div class="py-1">
                                        <h6><a class="text-decoration-none" href="">Ten questions you should answer
                                                truthfully</a></h6>
                                        <h6 class="text-clr">2hr</h6>
                                    </div>
                                    <!--  -->
                                    <!--  -->
                                    <div class="py-1">
                                        <h6><a class="text-decoration-none" href="">Ten questions you should answer
                                                truthfully</a></h6>
                                        <h6 class="text-clr">2hr</h6>
                                    </div>
                                    <!--  -->
                                    <!--  -->
                                    <div class="py-1">
                                        <h6><a class="text-decoration-none" href="">Ten questions you should answer
                                                truthfully</a></h6>
                                        <h6 class="text-clr">2hr</h6>
                                    </div>
                                    <!--  -->
                                    <!--  -->
                                    <div class="py-1">
                                        <h6><a class="text-decoration-none" href="">Ten questions you should answer
                                                truthfully</a></h6>
                                        <h6 class="text-clr">2hr</h6>
                                    </div>
                                    <!--  -->
                                </div>

                                <a class="text-decoration-none text-clr" href=""><i
                                        class="fa-solid fa-ellipsis fa-xl"></i>
                                    View all latest news</a>
                            </div>
                            <!-- Todays news End -->
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://talknep.com/assets/frontend/js/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p"
        crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script src="script.js"></script>
</body>

</html>
