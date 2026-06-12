var Tixia = (function () {
    var e = $(window).width(),
        i = function () {
            if (jQuery(".dz-theme-mode").length > 0) {
                jQuery(".dz-theme-mode").on("click", function () {
                    jQuery(this).toggleClass("active"),
                        jQuery(this).hasClass("active")
                            ? (jQuery("body").attr("data-theme-version", "dark"),
                              setCookie("version", "dark"),
                              jQuery("#theme_version").val("dark"),
                              jQuery(".nav-header .logo-abbr").attr("src", "images/logo-white.png"),
                              jQuery(".nav-header .logo-compact").attr("src", "images/logo-text-white.png"),
                              jQuery(".nav-header .brand-title").attr("src", "images/logo-text-white.png"),
                              setCookie("logo_src", "images/logo-white.png"),
                              setCookie("logo_src2", "images/logo-text-white.png"))
                            : (jQuery("body").attr("data-theme-version", "light"),
                              setCookie("version", "light"),
                              jQuery("#theme_version").val("light"),
                              jQuery(".nav-header .logo-abbr").attr("src", "images/logo.png"),
                              jQuery(".nav-header .logo-compact").attr("src", "images/logo-text.png"),
                              jQuery(".nav-header .brand-title").attr("src", "images/logo-text.png"),
                              setCookie("logo_src", "images/logo.png"),
                              setCookie("logo_src2", "images/logo-text.png")),
                        $(".default-select").selectpicker("refresh");
                });
                var e = getCookie("version");
                jQuery("body").attr("data-theme-version", e),
                    jQuery(".dz-theme-mode").removeClass("active"),
                    setTimeout(function () {
                        "dark" === jQuery("body").attr("data-theme-version") && jQuery(".dz-theme-mode").addClass("active");
                    }, 1500);
            }
        },
        c = function () {
            $("#checkAll, #checkAll4, #checkAll1, #checkAll2, #checkAll5").on("change", function () {
                $("td input, .email-list .custom-checkbox input").prop("checked", $(this).prop("checked"));
            }),
                $(".checkAllInput").on("click", function () {
                    jQuery(this).closest(".ItemsCheckboxSec").find('input[type="checkbox"]').prop("checked", !0);
                }),
                $(".unCheckAllInput").on("click", function () {
                    jQuery(this).closest(".ItemsCheckboxSec").find('input[type="checkbox"]').prop("checked", !1);
                });
        },
        l = function () {
            let e = new Date(),
                t = e.getFullYear(),
                n = document.getElementsByClassName("current-year");
            for (let a of n) a.innerHTML = t;
        },
        s = function () {
            $(".nav-control").on("click", function () {
                $("#main-wrapper").toggleClass("menu-toggle"), $(".hamburger").toggleClass("is-active");
            });
        },
        r = function () {
            for (
                var e = window.location,
                    t = $("ul#menu a")
                        .filter(function () {
                            return this.href == e;
                        })
                        .addClass("mm-active")
                        .parent()
                        .addClass("mm-active");
                t.is("li");

            )
                t = t.parent().addClass("mm-show").parent().addClass("mm-active");
        },
        d = function () {
            jQuery("#ckeditor").length > 0 &&
                ClassicEditor.create(document.querySelector("#ckeditor"), { simpleUpload: { uploadUrl: "ckeditor-upload.php" } })
                    .then((e) => {
                        window.editor = e;
                    })
                    .catch((e) => {
                        console.error(e.stack);
                    });
        },
        u = function () {
            $(".custom-file-input").on("change", function () {
                var e = $(this).val().split("\\").pop();
                $(this).siblings(".custom-file-label").addClass("selected").html(e);
            });
        },
        h = function () {
            $("ul#menu>li").on("click", function () {
                let e = $("body").attr("data-sidebar-style");
                "mini" === e && (console.log($(this).find("ul")), $(this).find("ul").stop());
            });
        },
        m = function () {
            var e = window.outerHeight,
                e = window.outerHeight;
            (e > 0 ? e : screen.height) && $(".content-body").css("min-height", e + 60 + "px");
        },
        f = function () {
            $('a[data-action="collapse"]').on("click", function (e) {
                e.preventDefault(), $(this).closest(".card").find('[data-action="collapse"] i').toggleClass("mdi-arrow-down mdi-arrow-up"), $(this).closest(".card").children(".card-body").collapse("toggle");
            }),
                $('a[data-action="expand"]').on("click", function (e) {
                    e.preventDefault(), $(this).closest(".card").find('[data-action="expand"] i').toggleClass("icon-size-actual icon-size-fullscreen"), $(this).closest(".card").toggleClass("card-fullscreen");
                }),
                $('[data-action="close"]').on("click", function () {
                    $(this).closest(".card").removeClass().slideUp("fast");
                }),
                $('[data-action="reload"]').on("click", function () {
                    var e = $(this);
                    e.parents(".card").addClass("card-load"),
                        e.parents(".card").append('<div class="card-loader"><i class=" ti-reload rotate-refresh"></div>'),
                        setTimeout(function () {
                            e.parents(".card").children(".card-loader").remove(), e.parents(".card").removeClass("card-load");
                        }, 2e3);
                });
        },
        g = function () {
            let e = $(".header").innerHeight();
            $(window).scroll(function () {
                "horizontal" === $("body").attr("data-layout") &&
                    "static" === $("body").attr("data-header-position") &&
                    "fixed" === $("body").attr("data-sidebar-position") &&
                    ($(this.window).scrollTop() >= e ? $(".deznav").addClass("fixed") : $(".deznav").removeClass("fixed"));
            });
        },
        p = function () {
            e <= 991 &&
                (jQuery(".menu-tabs .nav-link").on("click", function () {
                    jQuery(this).hasClass("open")
                        ? (jQuery(this).removeClass("open"), jQuery(".fixed-content-box").removeClass("active"), jQuery(".hamburger").show())
                        : (jQuery(".menu-tabs .nav-link").removeClass("open"), jQuery(this).addClass("open"), jQuery(".fixed-content-box").addClass("active"), jQuery(".hamburger").hide());
                }),
                jQuery(".close-fixed-content").on("click", function () {
                    jQuery(".fixed-content-box").removeClass("active"), jQuery(".hamburger").removeClass("is-active"), jQuery("#main-wrapper").removeClass("menu-toggle"), jQuery(".hamburger").show();
                }));
        },
        v = function () {
            jQuery(".bell-link").on("click", function () {
                jQuery(".chatbox").addClass("active");
            }),
                jQuery(".chatbox-close").on("click", function () {
                    jQuery(".chatbox").removeClass("active");
                });
        },
        b = function () {
            $(".btn-number").on("click", function (e) {
                e.preventDefault(), (fieldName = $(this).attr("data-field")), (type = $(this).attr("data-type"));
                var t = $("input[name='" + fieldName + "']"),
                    n = parseInt(t.val());
                isNaN(n) ? t.val(0) : "minus" == type ? t.val(n - 1) : "plus" == type && t.val(n + 1);
            });
        },
        _ = function () {
            var e = jQuery("body").data("layout");
            jQuery(".schedule-event-inner").length > 0 &&
                jQuery(".schedule-event-inner")
                    .unbind()
                    .on("click", function () {
                        jQuery(".event-sidebar").toggleClass("active");
                    }),
                ("horizontal" == e || "vertical" == e) &&
                    1400 >= jQuery(window).width() &&
                    (jQuery(".event-sidebar").removeClass("active"),
                    jQuery(".event-btn")
                        .unbind()
                        .on("click", function () {
                            jQuery(".event-sidebar").toggleClass("active");
                        }));
        };
    return {
        init: function () {
            c(), s(), r(), u(), h(), m(), f(), g(), p(), v(), b(), _(), d(), i(), l();
        },
        load: function () {
            t(), n(), _();
        },
        resize: function () {
            (e = $(window).width()), _();
        },
    };
})();
jQuery(document).ready(function () {
    $('[data-bs-toggle="popover"]').popover();
    ("use strict");
    Tixia.init();
}),
    jQuery(window).on("load", function () {
        "use strict";
        Tixia.load();
    }),
    jQuery(window).on("resize", function () {
        "use strict";
        Tixia.resize();
    });
