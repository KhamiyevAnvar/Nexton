$(document).ready(function () {
  function openClosePopupMobileMenu(clickBut, popup) {
    clickBut.click(function () {
      popup.toggleClass("n-navbar-mobile-active");
    });
  }

  //navbar open close
  var mobileButtonOpen = $("#navbar_menu_button");
  var mobileButtonClose = $("#n-navbar-mobile-close-button");
  var mobileMenu = $("#n-navbar-mobile");

  openClosePopupMobileMenu(mobileButtonOpen, mobileMenu);
  openClosePopupMobileMenu(mobileButtonClose, mobileMenu);

  //  desktop user menu
  function openClosePopupUserMenu(clickBut, popup) {
    clickBut.click(function () {
      popup.toggleClass("active-dropdown");
    });

    $("body").on("click", function () {
      popup.removeClass("active-dropdown");
    });

    $(".n-navbar-user-login").on("click", function (event) {
      event.stopPropagation();
    });
  }

  //navbar user open close
  var userLoginImg = $(".n-navbar-user-login-img");
  var closeUserDropdown = $(".n-navbar-user-login-dropdown");

  openClosePopupUserMenu(userLoginImg, closeUserDropdown);

  // language dropdown

  //  mobile select lang
  var cdrop = $(".cdrop");

  $(".flaqLangItem").on("click", function updateCountry() {
    cdrop.html($(this).html());
    $(".hovcard").removeClass("hovcard-active");
  });

  cdrop.click(function () {
    $(".hovcard").toggleClass("hovcard-active");
  });
});
