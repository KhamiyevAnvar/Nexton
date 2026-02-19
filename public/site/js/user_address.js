$(document).ready(function () {
  // user address
  $(".add-new-address-country").select2();

  function openClosePopup(clickBut, popup) {
    clickBut.click(function () {
      popup.toggleClass("active_popup");
    });
  }

  var popup = $("#add-new-modal");
  var addressAddButton = $(".address-add-button");
  var addressAddPopupClose = $(".add-new-address-cancel");

  openClosePopup(addressAddButton, popup);
  openClosePopup(addressAddPopupClose, popup);
});
