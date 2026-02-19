$(document).ready(function () {
  // user address

  function openClosePopup(clickBut, popup) {
    clickBut.click(function () {
      popup.toggleClass("active_popup");
    });
  }

  // user cards
  var popup = $("#add-new-modal");
  var cardAddButton = $(".cards-add-button");
  var cardAddPopupClose = $(".add-new-cards-cancel");

  openClosePopup(cardAddButton, popup);
  openClosePopup(cardAddPopupClose, popup);
});
