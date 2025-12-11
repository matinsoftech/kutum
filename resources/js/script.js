// Adds "user-profile-sidebar" class , user profile sidebar logic
if ($(window).width() < 1023) {
    $(".profile-sidebar-init").addClass("user-profile-sidebar");
}

$(".open-profile-sidebar").on("click", () => {
    $(".user-profile-sidebar").addClass("open");
})

$(".user-profile-sidebar").on("click", function (e) {
    if ($(e.target).closest(".user-profile-section").length > 0) {
        return;
    }
    $(".user-profile-sidebar").removeClass("open");
});

$(".close-user-profile-section").on("click", () => {
    $(".user-profile-sidebar").removeClass("open");
})
