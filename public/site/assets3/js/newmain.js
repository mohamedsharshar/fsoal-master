
	  		


$(".open-sidebar-filter").click(function(){
  $(".sidebar-filter").toggleClass("shoooow");
});


$(".close-sidebar-filter").click(function(){
  $(".sidebar-filter").removeClass("shoooow");
});

			
			
            $(".modal-toggle").on("click", function (e) {
                e.preventDefault();
                $("body").toggleClass("modal-open");
                $(".modal-am").toggleClass("show");
            });

            $(".btn-close").on("click", function (e) {
                e.preventDefault();
                $("body").removeClass("modal-open");
                $(".modal-am").removeClass("show");
            });

            $(".modal-overlay").on("click", function (e) {
                e.preventDefault();
                $("body").removeClass("modal-open");
                $(".modal-am").removeClass("show");
            });
			
			/*
			
			            $(".exper-toggle").on("click", function (e) {
                e.preventDefault();
                $(".sesrching-side").addClass("sesrching-open");
            });
			
			
			
						            $(".ex-xlose").on("click", function (e) {
                e.preventDefault();
                $(".sesrching-side").removeClass("sesrching-open");
            });
			*/
			
			

			            $(".delete-action").on("click", function (e) {
                e.preventDefault();
                $("body").toggleClass("delete-open");
                $(".modal-delete").toggleClass("show");
            });

            $(".btn-close").on("click", function (e) {
                e.preventDefault();
                $("body").removeClass("delete-open");
                $(".modal-delete").removeClass("show");
            });

            $(".btn-cancel").on("click", function (e) {
                e.preventDefault();
                $("body").removeClass("delete-open");
                $(".modal-delete").removeClass("show");
            });

            $(".modal-overlay").on("click", function (e) {
                e.preventDefault();
                $("body").removeClass("delete-open");
                $(".modal-delete").removeClass("show");
            });
			
			
			
			
			
			
			
						
			            $(".edit3-action").on("click", function (e) {
                e.preventDefault();
                $("body").toggleClass("edit3-open");
                $(".modal-edit3").toggleClass("show");
            });

            $(".btn-close").on("click", function (e) {
                e.preventDefault();
                $("body").removeClass("edit3-open");
                $(".modal-edit3").removeClass("show");
            });

            $(".btn-cancel").on("click", function (e) {
                e.preventDefault();
                $("body").removeClass("edit3-open");
                $(".modal-edit3").removeClass("show");
            });

            $(".modal-overlay").on("click", function (e) {
                e.preventDefault();
                $("body").removeClass("edit3-open");
                $(".modal-edit3").removeClass("show");
            });
			
			
								
			            $(".restore-action").on("click", function (e) {
                e.preventDefault();
                $("body").toggleClass("restore-open");
                $(".modal-restore").toggleClass("show");
            });

            $(".btn-close").on("click", function (e) {
                e.preventDefault();
                $("body").removeClass("restore-open");
                $(".modal-restore").removeClass("show");
            });

            $(".btn-cancel").on("click", function (e) {
                e.preventDefault();
                $("body").removeClass("restore-open");
                $(".modal-restore").removeClass("show");
            });

            $(".modal-overlay").on("click", function (e) {
                e.preventDefault();
                $("body").removeClass("restore-open");
                $(".modal-restore").removeClass("show");
            });	
			
			
			
	             $(".rt-control").on("click", function (e) {
                e.preventDefault();
                $(".moob-board").toggleClass("active");

            });
			
			/*
				             $("#upgrade_service_btn").on("click", function (e) {
                e.preventDefault();
                $(".upgrade_sputs").addClass("active");

            });
			
			
						
				             $(".close-addon").on("click", function (e) {
                e.preventDefault();
                $(".upgrade_sputs").removeClass("active");

            });
			*/
			
			
			
			
			var $temp = $("<input>");
var $url = $(location).attr('href');

$('.clipboard').on('click', function() {
  $("body").append($temp);
  $temp.val($url).select();
  document.execCommand("copy");
  $temp.remove();
    $(".cop-txt").addClass("active");
  $(".cop-txt").text("تم نسخ الرابط");
})

			
			
		/*	
$("form").on("change", ".file-upload-field", function(){ 
    $(this).parent(".file-upload-wrapper").attr("data-text",         $(this).val().replace(/.*(\/|\\)/, '') );
});
*/


function readFile(input) {
  if (input.files && input.files[0]) {
    var reader = new FileReader();

    reader.onload = function(e) {
      var htmlPreview =
        /*'<img width="200" src="' + e.target.result + '" />' +*/
		'<i class="text-success fa fa-check-circle"></i>' +
        '<p>' + input.files[0].name + '</p>';
      var wrapperZone = $(input).parent();
      var previewZone = $(input).parent().parent().find('.preview-zone');
      var boxZone = $(input).parent().parent().find('.preview-zone').find('.box').find('.box-body');

      wrapperZone.removeClass('dragover');
      previewZone.removeClass('hidden');
      boxZone.empty();
      boxZone.append(htmlPreview);
    };

    reader.readAsDataURL(input.files[0]);
  }
}

function reset(e) {
  e.wrap('<form>').closest('form').get(0).reset();
  e.unwrap();
}

$(".dropzone").change(function() {
  readFile(this);
});

$('.dropzone-wrapper').on('dragover', function(e) {
  e.preventDefault();
  e.stopPropagation();
  $(this).addClass('dragover');
});

$('.dropzone-wrapper').on('dragleave', function(e) {
  e.preventDefault();
  e.stopPropagation();
  $(this).removeClass('dragover');
});

$('.remove-preview').on('click', function() {
  var boxZone = $(this).parents('.preview-zone').find('.box-body');
  var previewZone = $(this).parents('.preview-zone');
  var dropzone = $(this).parents('.form-group').find('.dropzone');
  boxZone.empty();
  previewZone.addClass('hidden');
  reset(dropzone);
});


			
	  
        $(document).on("click", ".toggle-password", function () {
            $(this).toggleClass("fa-eye fa-eye-slash");
            var input = $(".pass-input");
            if (input.attr("type") == "password") {
                input.attr("type", "text");
            } else {
                input.attr("type", "password");
            }
        });
		
		
		
		
		/*
		var timeleft = 30;
    var downloadTimer = setInterval(function(){
    timeleft--;
    document.getElementById("countdowntimer").textContent = timeleft;
    if(timeleft <= 0)
        clearInterval(downloadTimer);
    },1000);
	*/
	

	
			
			

	$('.lightbox-image').fancybox({
			openEffect  : 'fade',
			closeEffect : 'fade',
			helpers : {
				media : {}
			}
		});
		
		
		
		
				  $(document).ready(function(){	
            var input = document.querySelector("#phone");
            window.intlTelInput(input, {
                // allowDropdown: false,
                // autoHideDialCode: false,
                // autoPlaceholder: "off",
                // dropdownContainer: document.body,
                // excludeCountries: ["us"],
                // formatOnDisplay: false,
                // geoIpLookup: function(callback) {
                //   $.get("http://ipinfo.io", function() {}, "jsonp").always(function(resp) {
                //     var countryCode = (resp && resp.country) ? resp.country : "";
                //     callback(countryCode);
                //   });
                // },
                // hiddenInput: "full_number",
                // initialCountry: "auto",
                // localizedCountries: { 'de': 'Deutschland' },
                // nationalMode: false,
                // onlyCountries: ['us', 'gb', 'ch', 'ca', 'do'],
                // placeholderNumberType: "MOBILE",
                // preferredCountries: ['cn', 'jp'],
                separateDialCode: true,
                utilsScript: "js/utils.js",
            });});
			
			

			
	  
	  $(document).ready(function(){
  //Chosen
  $(".multipleChosen").chosen({
      placeholder_text_multiple: "اختر المقرر الدراسي" //placeholder
	});

});
		  $(".nice-select").select2({
  	width: "100%",
	minimumResultsForSearch: -1
  });


			function countdown() {
        var seconds = 59;
        function tick() {
          var counter = document.getElementById("counter");
          seconds--;
          counter.innerHTML =
            "0:" + (seconds < 10 ? "0" : "") + String(seconds);
          if (seconds > 0) {
            setTimeout(tick, 1000);
          } else {
            document.getElementById("verifiBtn").innerHTML = `
                <div class="Btn" id="ResendBtn">
                    <button type="submit">Resend</button>
                </div>
            `;
            document.getElementById("counter").innerHTML = "";
          }
        }
        tick();
      }
      countdown();
	  
	  
	  
	  /****************************/
	/****************************/




