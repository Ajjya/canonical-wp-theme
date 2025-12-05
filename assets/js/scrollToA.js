document.addEventListener('DOMContentLoaded', function () {
	
  document.querySelectorAll('a[href^="#"').forEach(link => {
 	  polyfill();

    link.addEventListener('click', function(e) {
        e.preventDefault();
        const href = this.getAttribute('href').split("#")[1];

        const scrollTarget = document.getElementById(href);
        if(scrollTarget !== null){
          const topOffset = 0;
          // const topOffset = document.querySelector('.scrollto').offsetHeight;
          const elementPosition = scrollTarget.getBoundingClientRect().top;
          const offsetPosition = elementPosition - topOffset;

          window.scrollBy({
              top: offsetPosition,
              behavior: 'smooth'
          });
        } else {
          if(href){
           window.location.href = pvrAjax.site_url + '/#' + href;
         } else{
          return false;
         }

       
       
      }
    });
  });
  
});