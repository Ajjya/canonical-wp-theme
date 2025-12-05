document.addEventListener("DOMContentLoaded", function () {

  let moreBtns = document.querySelectorAll('.showMoreContent');


  moreBtns.forEach((item) => {
      item.addEventListener('click', function (e) {
        e.preventDefault();
        let btn = event.target;
        let parentBioPart = btn.parentElement.classList.toggle("hide_content_text");
      });
  });

});