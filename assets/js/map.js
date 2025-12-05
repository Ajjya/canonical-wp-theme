document.addEventListener("DOMContentLoaded", function () {
  const mapSvg = document.querySelector("#mapContact");

  if (mapSvg) {
    const mapWidth = mapSvg.getAttribute("width");
    const mapHeight = mapSvg.getAttribute("height");
    let mapMarkers = document.querySelectorAll("#mapContact .map_markers");
    let markerCards = document.querySelectorAll(".office_card");
    mapMarkers.forEach((item) => {
      const markerX = item.firstElementChild.getAttribute("cx");
      const markerY = item.firstElementChild.getAttribute("cy");
      const cardLeft = markerX ? (markerX / mapWidth) * 100 : 0;
      const cardTop = (markerY / mapHeight) * 100;
      const markerCard = document.getElementById(item.id + "Card");
      markerCard.style.top = cardTop + "%";
      markerCard.style.left = cardLeft + "%";
      markerCard.style.maxWidth = 100 - cardLeft + "%";

      item.addEventListener("click", function (e) {
        e.preventDefault();
        const btn = event.target.closest("g");
        markerCards.forEach((card) => {
          card.classList.add("hide_content_text");
        });
        const targetCard = document.getElementById(btn.id + "Card");
        targetCard.classList.toggle("hide_content_text");
      });
    });
  }
});
