$(document).ready(function () {

  // Banner Carousel
  $("#banner-area .owl-carousel").owlCarousel({
    loop: true,
    margin: 10,
    nav: true,
    dots: true,
    autoplay: true,
    autoplayTimeout: 3000,
    items: 1
  });

  // Top Sale Carousel
  $("#top-sale .owl-carousel").owlCarousel({
    loop: true,
    nav: true,
    dots: false,
    responsive: {
      0: { items: 1 },
      600: { items: 3 },
      1000: { items: 5 }
    }
  });

  // New Phones Carousel
  $("#new-phones .owl-carousel").owlCarousel({
    loop: true,
    nav: false,
    dots: true,
    responsive: {
      0: { items: 1 },
      600: { items: 3 },
      1000: { items: 5 }
    }
  });

  // Special Price — Isotope Filter
  var $grid = $('#special-price .row').isotope({
    itemSelector: '.grid-item',
    layoutMode: 'fitRows',
    fitRows: {
      gutter: 0
    }
  });

  $('#filters').on('click', 'button', function () {
    var filterValue = $(this).attr('data-filter');
    $grid.isotope({ filter: filterValue });
    $('#filters button').removeClass('is-checked');
    $(this).addClass('is-checked');
  });

  // Recalculate layout after images load
  $grid.imagesLoaded(function () {
    $grid.isotope('layout');
  });

  //blogs owl carousel
  $("#blogs-carousel").owlCarousel({
    loop: false,
    nav: false,
    dots: true,
    responsive: {
      0: { items: 1 },
      600: { items: 2 },
      1000: { items: 3 }
    }
  });

});