let category_nav_list = document.querySelector(".category_nav_list");
function open_categ_list(){
    category_nav_list.classList.toggle("active");
}

var swiper = new Swiper(".slide-swp", {
    pagination: {
      el: ".swiper-pagination",
      dynamicBullests: true,
      clickable:true
    },
  autoplay:{
    delay:3500,
  },
  loop:true
  });