<!DOCTYPE html>

<html lang="en">
<!--begin::Head-->

<head>
    <!-- Google Tag Manager -->

    <!-- End Google Tag Manager -->
    <meta charset="utf-8" />
    <title>{{ __('messages.page_title') }}</title>
    <meta name="description" content="Login page example" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link rel="canonical" href="https://keenthemes.com/metronic" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <!--end::Fonts-->


    <!--begin::Page Custom Styles(used by this page)-->
    <link href="{{ asset('/assets/css/pages/login/classic/login-6.css?v=7.2.9') }}" rel="stylesheet" type="text/css" />
    <!--end::Page Custom Styles-->

    <!--begin::Global Theme Styles(used by all pages)-->
    <link href="{{ asset('/assets/plugins/global/plugins.bundle.css?v=7.2.9') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/assets/plugins/custom/prismjs/prismjs.bundle.css?v=7.2.9') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('/assets/css/style.bundle.css?v=7.2.9') }}" rel="stylesheet" type="text/css" />
    <link rel="shortcut icon" href="{{ asset('/assets/media/logos/geoliftec-title-logo.png') }}" />

    <style>
        #password-field::-ms-reveal {
            display: none;
        }
    </style>
</head>
<!--end::Head-->

<!--begin::Body-->

<body id="kt_body" class="header-fixed subheader-enabled page-loading">
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5FS8GGP" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <!--begin::Main-->
    <div class="d-flex flex-column flex-root">
        <!--begin::Login-->
        <div class="login login-6 login-signin-on login-signin-on d-flex flex-column-fluid" id="kt_login">
            <div class="d-flex flex-column flex-lg-row flex-row-fluid text-center">
                <!--begin:Aside-->
                <div class="d-flex w-100 flex-center p-15 bg-white">
                    <div class="login-wrapper">
                        <!--begin:Aside Content-->
                        <div class="text-dark-75">
                            <a href="#">
                                <img src="{{ asset('/assets/media/logos/geoliftec-logo.png') }}" class="max-h-75px"
                                    alt="" />
                            </a>
                            <h3 class="mb-8 mt-22 font-weight-bold">{{ __('messages.login_info_heading') }}</h3>
                            <p class="mb-15 text-muted font-weight-bold">
                                {{ __('messages.login_info_line') }}
                            </p>
                            <p class="mb-15 text-muted font-weight-bold">
                                {{ __('messages.not_member') }}
                            </p>
                            <a class="btn btn-md py-4 px-5 text-light" style="background: #d70504 "
                                href="https://geoliftec.com/contacto">{{ __('messages.contact_us') }}</a>
                        </div>
                        <!--end:Aside Content-->
                    </div>
                </div>
                <!--end:Aside-->

                <!--begin:Content-->
                <div class="d-flex w-100  flex-center p-15 position-relative overflow-hidden">

                    <div class="login-wrapper bg-white px-15 py-40 mt-20">
                        <!--begin:Sign In Form-->
                        <div class="login-signin">
                            <div class="text-center mb-10 mb-lg-20">
                                <h2 class="font-weight-bold">{{ __('messages.signin') }}</h2>
                                <p class="text-muted font-weight-bold">{{ __('messages.enter_user_pass') }}</p>
                            </div>
                            <form class="form text-left" id="kt_login_signin_form">
                                <div class="form-group py-2 m-0">
                                    <input class="form-control h-auto border-0 px-0 placeholder-dark-75" type="text"
                                        placeholder="{{ __('messages.username') }}" name="username"
                                        autocomplete="off" />
                                </div>
                                <div class="form-group py-2 border-top m-0">
                                    <div class="input-group border-bottom py-2">
                                        <input class="form-control h-auto border-0 px-0 placeholder-dark-75"
                                            type="password" placeholder="{{ __('messages.password') }}" name="password"
                                            id="password-field" />
                                        <div class="input-group-append">
                                            <span onclick="togglePasswordVisibility()" id="toggle-password-btn"
                                                class="btn">
                                                <i class="fa fa-eye" id="eye-icon"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>


                                <div class="text-center mt-15">
                                    <button id="kt_login_signin_submit" style="background: #d70504"
                                        class="btn shadow-sm py-4 px-9 text-light ">{{ __('messages.signin') }}</button>
                                </div>
                            </form>
                        </div>
                        <!--end:Sign In Form-->

                        <!--begin:Sign Up Form-->
                        <div class="login-signup">
                            <div class="text-center mb-10 mb-lg-20">
                                <h3 class="">Sign Up</h3>
                                <p class="text-muted font-weight-bold">Enter your details to create your account</p>
                            </div>

                            <form class="form" id="kt_login_signin_form">
                                <div class="form-group">
                                    <input
                                        class="form-control h-auto text-white bg-white-o-5 rounded-pill border-0 py-4 px-8"
                                        type="text" placeholder="Email" name="username" autocomplete="off" />
                                </div>
                                <div class="form-group">
                                    <input
                                        class="form-control h-auto text-white bg-white-o-5 rounded-pill border-0 py-4 px-8"
                                        type="password" placeholder="Password" name="password" />
                                </div>
                                {{-- <div class="form-group d-flex flex-wrap justify-content-between align-items-center px-8 opacity-60">
										<div class="checkbox-inline">
											<label class="checkbox checkbox-outline checkbox-white text-white m-0">
											<input type="checkbox" name="remember" />
											<span></span>Remember me</label>
										</div>
										<a href="javascript:;" id="kt_login_forgot" class="text-white font-weight-bold">Forget Password ?</a>
									</div> --}}
                                <div class="form-group text-center mt-10">
                                    <button id="kt_login_signin_submit"
                                        class="btn btn-pill btn-primary opacity-90 px-15 py-3">Sign In</button>
                                    &nbsp;<div class="spinner-border" role="status" id="processing"
                                        style="display:none">
                                        <span class="sr-only">Loading...</span>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!--end:Sign Up Form-->

                        <!--begin:Forgot Password Form-->
                        <div class="login-forgot">
                            <div class="text-center mb-10 mb-lg-20">
                                <h3 class="">Forgotten Password ?</h3>
                                <p class="text-muted font-weight-bold">Enter your email to reset your password</p>
                            </div>

                            <form class="form text-left" id="kt_login_forgot_form">
                                <div class="form-group py-2 m-0 border-bottom">
                                    <input class="form-control h-auto border-0 px-0 placeholder-dark-75"
                                        type="text" placeholder="Email" name="email" autocomplete="off" />
                                </div>
                                <div class="form-group d-flex flex-wrap flex-center mt-10">
                                    <button id="kt_login_forgot_submit"
                                        class="btn btn-primary btn-pill font-weight-bold px-9 py-4 my-3 mx-2">Submit</button>
                                    <button id="kt_login_forgot_cancel"
                                        class="btn btn-outline-primary btn-pill font-weight-bold px-9 py-4 my-3 mx-2">Cancel</button>
                                </div>
                            </form>
                        </div>
                        <!--end:Forgot Password Form-->
                    </div>
                    <div style="    right: 50px;top: 50px;position: absolute;">
                        <select class="form-control Langchange" id="Langchange"
                            style="width: 119px; margin-top: 16px; margin-right: 18px;" onchange="test(this);">
                            <option value="en" {{ session()->get('locale') == 'en' ? 'selected' : '' }}>English
                            </option>
                            <option value="sp" {{ session()->get('locale') == 'sp' ? 'selected' : '' }}>Spanish
                            </option>
                        </select>
                    </div>
                </div>
                <!--end:Content-->
            </div>
        </div>
        <!--end::Login-->
    </div>
    <!--end::Main-->

    <!--begin::Global Config(global config for global JS scripts)-->
    <script>
        var KTAppSettings = {
            "breakpoints": {
                "sm": 576,
                "md": 768,
                "lg": 992,
                "xl": 1200,
                "xxl": 1200
            },
            "colors": {
                "theme": {
                    "base": {
                        "white": "#ffffff",
                        "primary": "#8950FC",
                        "secondary": "#E5EAEE",
                        "success": "#1BC5BD",
                        "info": "#6993FF",
                        "warning": "#FFA800",
                        "danger": "#F64E60",
                        "light": "#F3F6F9",
                        "dark": "#212121"
                    },
                    "light": {
                        "white": "#ffffff",
                        "primary": "#EEE5FF",
                        "secondary": "#ECF0F3",
                        "success": "#C9F7F5",
                        "info": "#E1E9FF",
                        "warning": "#FFF4DE",
                        "danger": "#FFE2E5",
                        "light": "#F3F6F9",
                        "dark": "#D6D6E0"
                    },
                    "inverse": {
                        "white": "#ffffff",
                        "primary": "#ffffff",
                        "secondary": "#212121",
                        "success": "#ffffff",
                        "info": "#ffffff",
                        "warning": "#ffffff",
                        "danger": "#ffffff",
                        "light": "#464E5F",
                        "dark": "#ffffff"
                    }
                },
                "gray": {
                    "gray-100": "#F3F6F9",
                    "gray-200": "#ECF0F3",
                    "gray-300": "#E5EAEE",
                    "gray-400": "#D6D6E0",
                    "gray-500": "#B5B5C3",
                    "gray-600": "#80808F",
                    "gray-700": "#464E5F",
                    "gray-800": "#1B283F",
                    "gray-900": "#212121"
                }
            },
            "font-family": "Poppins"
        };
    </script>
    <!--end::Global Config-->

    <!--begin::Global Theme Bundle(used by all pages)-->
    <script src="{{ asset('/assets/plugins/global/plugins.bundle.js?v=7.0.5') }}"></script>
    <script src="{{ asset('/assets/plugins/custom/prismjs/prismjs.bundle.js?v=7.0.5') }}"></script>
    <script src="{{ asset('/assets/js/scripts.bundle.js?v=7.0.5') }}"></script>
    <!--end::Global Theme Bundle-->


    <!--begin::Page Scripts(used by this page)-->
    <script src="{{ asset('/assets/js/pages/custom/login/login-general.js?v=7.0.5') }}"></script>
    <!--end::Page Scripts-->
</body>
<!--end::Body-->

</html>


<script type="text/javascript">
    function togglePasswordVisibility() {
        var passwordField = document.getElementById("password-field");
        var eyeIcon = document.getElementById("eye-icon");
        if (passwordField.type === "password") {
            passwordField.type = "text";
            eyeIcon.classList.remove("fa-eye");
            eyeIcon.classList.add("fa-eye-slash");
        } else {
            passwordField.type = "password";
            eyeIcon.classList.remove("fa-eye-slash");
            eyeIcon.classList.add("fa-eye");
        }
    }
    var url = "{{ url('change/language') }}";

    window.test = function(e) {
        console.log(url + "?lang=" + e.value);
        window.location.href = url + "?lang=" + e.value;
    }
</script>
