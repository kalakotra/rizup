jQuery.noConflict();

(function($) {
	$(document).ready(function() {
		$(".hamburger").click(function() {
			$(".hamburger").toggleClass("is-active");
			$("#mobileMenu").toggleClass("is-active");
		});

		$("#mobileMenu .arrow").on("click", function() {
			var myHolder = $(this).parent();
			myHolder.toggleClass("active");
		});

		// page popup
		if ($('#pagePopupWindow').length > 0) {
			//$('#pagePopupWindow').modal('show');
			let localStoragePopupStatus = localStorage.getItem('pagePopupWindowCookie');
			if (localStoragePopupStatus != 'closed') {
				$('#pagePopupWindow').modal('show');
			} else {
				$("#pagePopupWindow").remove();
			}
			$("#pagePopupWindow .modalClose").on('click', function() {
				localStorage.setItem('pagePopupWindowCookie', 'closed');
			});
		}

		$("#locationFilter").change(function() {
    		if ($("#locationFilter").val() != "" ) {
    			$(".LocationListHolder").hide();
    			$( $("#locationFilter").val() ).show();
    		} else {
    			$(".LocationListHolder").show();
    		}
    	});

		$(window).scroll(function() {
			if ($(document).scrollTop() > 100) {
				$('body').addClass('scrolled');
			} else {
				$('body').removeClass('scrolled');
			}
		});

		$("#teamHolder button").on("click", function() {
			/*$("#teamHolder button").not(this).each(function() {
				if ($(this).hasClass("collapsed") === false) {
					$(this).addClass("collapsed");
					$($(this).data("bs-target")).removeClass("show");
				}
			});

			if ($("#teamHolder button:not(.collapsed)").length == 0) {
				setTimeout(function() {
					$("#teamHolder .accordion-group .collapse").addClass("show");
					$("#teamHolder button").removeClass("collapsed");
				}, 400);
				
			}*/
		});

		$("#contactWidgetRegionDD").on("change", function() {
			if ($(this).find(":selected").data("url") != "") {
				window.location.href = $(this).find(":selected").data("url");
			} 
		});

		if ($("#gMapHolder").length > 0) {

        	//typeof(google)
        	setTimeout(function() {
				var geocoder;
				var map;
				var markers = [];
				var markerInfo = [];
				var markerIcon = [];
				var infowindow = new google.maps.InfoWindow;
				var bounds = new google.maps.LatLngBounds();

				//http://chart.apis.google.com/chart?chst=d_map_pin_letter&chld=%E2%80%A2|00D900

				$("#gMapHolder").children().each(function() {
					markers.push($(this).html());
					markerInfo.push($(this).attr("data-info"));
					if ($(this).attr("data-color") != "") {
						markerIcon.push($(this).attr("data-color"));
					} else {
						markerIcon.push("EA4335");
					}
					
				});

				geocoder = new google.maps.Geocoder();
				var latlng = new google.maps.LatLng(48.0379005,14.9628568);
				var mapOptions = {
					zoom: 8,
					scrollwheel: false,
					center: latlng/*,
					styles: [{"featureType":"all","elementType":"labels.text.fill","stylers":[{"saturation":36},{"color":"#333333"},{"lightness":40}]},{"featureType":"all","elementType":"labels.text.stroke","stylers":[{"visibility":"on"},{"color":"#ffffff"},{"lightness":16}]},{"featureType":"all","elementType":"labels.icon","stylers":[{"visibility":"off"}]},{"featureType":"administrative","elementType":"geometry.fill","stylers":[{"color":"#fefefe"},{"lightness":20}]},{"featureType":"administrative","elementType":"geometry.stroke","stylers":[{"color":"#fefefe"},{"lightness":17},{"weight":1.2}]},{"featureType":"administrative.locality","elementType":"labels.text.fill","stylers":[{"color":"#333333"}]},{"featureType":"landscape","elementType":"geometry","stylers":[{"color":"#f5f5f5"},{"lightness":20}]},{"featureType":"poi","elementType":"geometry","stylers":[{"color":"#f5f5f5"},{"lightness":21}]},{"featureType":"poi.park","elementType":"geometry","stylers":[{"color":"#dedede"},{"lightness":21}]},{"featureType":"road.highway","elementType":"geometry.fill","stylers":[{"color":"#ffffff"},{"lightness":17}]},{"featureType":"road.highway","elementType":"geometry.stroke","stylers":[{"color":"#ffffff"},{"lightness":29},{"weight":0.2}]},{"featureType":"road.arterial","elementType":"geometry","stylers":[{"color":"#ffffff"},{"lightness":18}]},{"featureType":"road.local","elementType":"geometry","stylers":[{"color":"#ffffff"},{"lightness":16}]},{"featureType":"transit","elementType":"geometry","stylers":[{"color":"#f2f2f2"},{"lightness":19}]},{"featureType":"water","elementType":"geometry","stylers":[{"color":"#e9e9e9"},{"lightness":17}]}]*/
					
				}
				map = new google.maps.Map(document.getElementById('gMapHolder'), mapOptions);
				geocoder.geocode( { 'address': "Bremen, Germany"}, function(results, status) {
					if (status == 'OK') {
						//map.setCenter(results[0].geometry.location);
					}
				});

				var myCounter = 0;
				markers.forEach(function(value, index) {
					setTimeout(function() {
						geocoder.geocode( { 'address': value}, function(results, status) {
							//var myIcon = "https://chart.apis.google.com/chart?chst=d_map_pin_letter&chld=%E2%80%A2|" + markerIcon[index];
							var myIcon = '/_resources/themes/riz-up/images/mapicons/' + markerIcon[index] + '.png'
							myIcon = myIcon.toLowerCase();
							if (status == 'OK') {
								marker = new google.maps.Marker({
									position: results[0].geometry.location,
									map: map,
									icon: myIcon
								});

								bounds.extend(results[0].geometry.location);
								map.setCenter(results[0].geometry.location);
								//map.fitBounds(results[0].geometry.viewport);

								google.maps.event.addListener(marker, 'click', (function(marker, index) {
									return function() {
										infowindow.setContent(markerInfo[index]);
										infowindow.open(map, marker);
									}
								})(marker, index));
							}
						});
					}, index*200);
					
					myCounter = index;
				});
				setTimeout(function() { map.fitBounds(bounds); }, myCounter*300);
			}, 2000);

		}

		$(".newsletterFormLink").on("click", function() {
			$("#NewsletterFormHolder").show("slow");
			setTimeout(function() {
				$('html, body').animate({
			        scrollTop: $( "#NewsletterFormHolder" ).offset().top
			    }, 600);
			    return false;
			}, 500);
		});

		if (window.location.hash == "#NewsletterFormHolder") {
			$(".newsletterFormLink").trigger("click");
		}

		
		// Enable AOS in PageController::init() function first!!!
		AOS.init({
			// Global settings:
			disable: false, // accepts following values: 'phone', 'tablet', 'mobile', boolean, expression or function
			startEvent: 'DOMContentLoaded', // name of the event dispatched on the document, that AOS should initialize on
			initClassName: 'aos-init', // class applied after initialization
			animatedClassName: 'aos-animate', // class applied on animation
			useClassNames: false, // if true, will add content of `data-aos` as classes on scroll
			disableMutationObserver: false, // disables automatic mutations' detections (advanced)
			debounceDelay: 50, // the delay on debounce used while resizing window (advanced)
			throttleDelay: 99, // the delay on throttle used while scrolling the page (advanced)


			// Settings that can be overridden on per-element basis, by `data-aos-*` attributes:
			offset: 120, // offset (in px) from the original trigger point
			delay: 0, // values from 0 to 3000, with step 50ms
			duration: 800, // values from 0 to 3000, with step 50ms
			easing: 'ease', // default easing for AOS animations
			once: false, // whether animation should happen only once - while scrolling down
			mirror: false, // whether elements should animate out while scrolling past them
			anchorPlacement: 'top-bottom', // defines which position of the element regarding to window should trigger the animation

		});
		
	});
}(jQuery));
