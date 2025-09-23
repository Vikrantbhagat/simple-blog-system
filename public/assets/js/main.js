/*

	Template Name: LIRA
    Template URI: https://devitems.com/html/lira-preview/
    Description: This is html5 template
    Author: BootExperts
    Author URI: https://devitems.com/
    Version: 1.0.2

*/
/*================================================
[  Table of contents  ]
================================================

	01. jQuery Mobile MeanMenu
	02. Home One Slide Owl Active
	03. Home Two Slide Owl Active
	04. Footer Gallery Owl Active
	05. Related Post Active
	06. Slide Post Active
	07. Home Three nivoSlider
	08. Home Four nivoSlider
	09. Mailchimp Active
	10. Masonary Section Active
	11. Magnific Popup For Image
	12. TOP Menu Stick
	13. scrollUp
	
================================================*/

(function ($) {
 "use strict";
 

	/*--
        Off Canvas Menu
    -----------------------------------*/
    /*Variables*/
    var $offCanvasNav = $('.mobile-menu'),
    $offCanvasNavSubMenu = $offCanvasNav.find('.sub-menu, .mega-menu, .menu-item ');

    /*Add Toggle Button With Off Canvas Sub Menu*/
    $offCanvasNavSubMenu.parent().prepend('<span class="mobile-menu-expand"></span>');

    /*Close Off Canvas Sub Menu*/
    $offCanvasNavSubMenu.slideUp();

    /*Category Sub Menu Toggle*/
    $offCanvasNav.on('click', 'li a, li .mobile-menu-expand, li .menu-title', function(e) {
        var $this = $(this);
        if (($this.parent().attr('class').match(/\b(menu-item-has-children|has-children|has-sub-menu)\b/)) && ($this.attr('href') === '#' || $this.hasClass('mobile-menu-expand'))) {
            e.preventDefault();
            if ($this.siblings('ul:visible').length) {
                $this.parent('li').removeClass('active-expand');
                $this.siblings('ul').slideUp();
            } else {
                $this.parent('li').addClass('active-expand');
                $this.closest('li').siblings('li').find('ul:visible').slideUp();
                $this.closest('li').siblings('li').removeClass('active-expand');
                $this.siblings('ul').slideDown();
            }
        }
    });

    $( ".sub-menu, .mega-menu, .menu-item" ).parent( "li" ).addClass( "menu-item-has-children" );
	
	/*------ 02. Home One Slide Owl Active ------*/
   $('.active-home1').owlCarousel({
		loop: true,
		margin: 0,
		nav: true,
		dots: false,
		autoplay: true,
		autoplaytimeout: 2000,
		navText: ["<i class='icofont icofont-long-arrow-left'></i>","<i class='icofont icofont-long-arrow-right'></i>"],
		responsive:{
			0:{
				items:1
			},
			600:{
				items:1
			},
			1000:{
				items:1
			}
		}
	})
	
	/*------ 03. Home Two Slide Owl Active ------*/
	$('.active-home2').owlCarousel({
		loop:true,
		margin:0,
		nav:false,
		dots:true,
		autoplay: true,
		autoplaytimeout:2000,
		navText:["<i class='icofont icofont-long-arrow-left'></i>","<i class='icofont icofont-long-arrow-right'></i>"],
		responsive:{
			0:{
				items:1
			},
			600:{
				items:1
			},
			1000:{
				items:1
			}
		}
	})

	/*------ Slide Owl Active ------*/
	$('.slider-active').owlCarousel({
		loop: true,
		margin: 0,
		nav: true,
		dots: false,
		autoplay: true,
		autoplaytimeout: 2000,
		nav: false,
		navText: ["<i class='icofont icofont-long-arrow-left'></i>","<i class='icofont icofont-long-arrow-right'></i>"],
		responsive:{
			0:{
				items:1
			},
			600:{
				items:1
			},
			1000:{
				items:1
			}
		}
	})
	
	/*------ 04. Footer Gallery Owl Active ------*/
	$('.footer-gallery').owlCarousel({
	  loop: true,
	  margin: 0,
	  autoplay: false,
	  nav: false,
	  dots:false,
	  responsive: {
		0: {
		  items: 2
		},
		600: {
		  items: 4
		},
		1000: {
		  items: 6
		}
	  }
	}) 
	
	/*------ 05. Related Post Active ------*/
	$('.related-post-cursol').owlCarousel({
	  loop: true,
	  margin: 0,
	  autoplay: false,
	  nav: false,
	  responsive: {
		0: {
		  items: 1
		},
		576: {
		  items: 1
		},
		768: {
		  items: 2
		},
		992: {
		  items: 2
		}
	  }
	}) 
	
	/*------ 06. Slide Post Active ------*/
	$('.slide-post-cursol').owlCarousel({
	  loop: true,
	  margin: 0,
	  autoplay: false,
	  nav: true,
	  dots:false,
	  navText:["<i class='fa fa-angle-left'></i>","<i class='fa fa-angle-right'></i>"],
	  responsive: {
		0: {
		  items: 1
		},
		600: {
		  items: 1
		},
		1000: {
		  items: 1
		}
	  }
	}) 
	
	
	/*------ 09. Mailchimp Active ------*/
	$('#mc-form').ajaxChimp({
		 language: 'en',
		 callback: mailChimpResponse,
		 // ADD YOUR MAILCHIMP URL BELOW HERE!
		 url: 'http://themeshaven.us8.list-manage.com/subscribe/post?u=759ce8a8f4f1037e021ba2922&amp;id=a2452237f8'
		});
		function mailChimpResponse(resp) {
		 
		 if (resp.result === 'success') {
		  $('.mailchimp-success').html('' + resp.msg).fadeIn(900);
		  $('.mailchimp-error').fadeOut(400);
		  
		 } else if(resp.result === 'error') {
		  $('.mailchimp-error').html('' + resp.msg).fadeIn(900);
		 }  
		}
		
	/*------ 10. Masonary Section Active ------*/
	$('.grid').imagesLoaded( function() {
		
		// init Isotope
		var $grid = $('.grid').isotope({
		  itemSelector: '.grid-item',
		  percentPosition: true,
		  masonry: {
			// use outer width of grid-sizer for columnWidth
			columnWidth: '.grid-item',
		  }
		});	

	});		
	
	/*------ 11. Magnific Popup For Image ------*/
	$('.venobox').magnificPopup({
	  type: 'image',
	  gallery: {
			  enabled: true, // set to true to enable gallery
			}
	});
	
	/*------ 12. TOP Menu Stick ------*/
	$(window).on('scroll',function() {    
	   var scroll = $(window).scrollTop();
	   if (scroll < 245) {
		$("#sticky-header").removeClass("sticky");
	   }else{
		$("#sticky-header").addClass("sticky");
	   }
	});
	
	
	/*--
		Back To Top
	-----------------------------------*/
	var toTopBtn = document.getElementById('scrollUp');

	toTopBtn.addEventListener('click', function (e) {
		e.preventDefault();
		window.scrollTo({
			top: 0,
			behavior: "smooth",
		});
	});

	//hide/show button on scroll up/down
	var scrollPos = 0;

	window.addEventListener('scroll', function () {

		// detects new state and compares it with the new one
		if ((document.body.getBoundingClientRect()).top > scrollPos) {
			toTopBtn.style.display = "none";

		} else {
			toTopBtn.style.display = "block";
		}
		// saves the new position for iteration.
		scrollPos = (document.body.getBoundingClientRect()).top;
	});



	
	
})(jQuery);  