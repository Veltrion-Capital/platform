@php
    $countries = [
        'Afghanistan',
        'Albania',
        'Algeria',
        'American Samoa',
        'Andorra',
        'Angola',
        'Anguilla',
        'Antarctica',
        'Antigua and Barbuda',
        'Argentina',
        'Armenia',
        'Aruba',
        'Australia',
        'Austria',
        'Azerbaijan',
        'Bahamas',
        'Bahrain',
        'Bangladesh',
        'Barbados',
        'Belarus',
        'Belgium',
        'Belize',
        'Benin',
        'Bermuda',
        'Bhutan',
        'Bolivia',
        'Bosnia and Herzegowina',
        'Botswana',
        'Bouvet Island',
        'Brazil',
        'British Indian Ocean Territory',
        'Brunei Darussalam',
        'Bulgaria',
        'Burkina Faso',
        'Burundi',
        'Cambodia',
        'Cameroon',
        'Canada',
        'Cape Verde',
        'Cayman Islands',
        'Central African Republic',
        'Chad',
        'Chile',
        'China',
        'Christmas Island',
        'Cocos (Keeling) Islands',
        'Colombia',
        'Comoros',
        'Congo',
        'Congo, the Democratic Republic of the',
        'Cook Islands',
        'Costa Rica',
        "Cote d'Ivoire",
        'Croatia (Hrvatska)',
        'Cuba',
        'Cyprus',
        'Czech Republic',
        'Denmark',
        'Djibouti',
        'Dominica',
        'Dominican Republic',
        'East Timor',
        'Ecuador',
        'Egypt',
        'El Salvador',
        'Equatorial Guinea',
        'Eritrea',
        'Estonia',
        'Ethiopia',
        'Falkland Islands (Malvinas)',
        'Faroe Islands',
        'Fiji',
        'Finland',
        'France',
        'France Metropolitan',
        'French Guiana',
        'French Polynesia',
        'French Southern Territories',
        'Gabon',
        'Gambia',
        'Georgia',
        'Germany',
        'Ghana',
        'Gibraltar',
        'Greece',
        'Greenland',
        'Grenada',
        'Guadeloupe',
        'Guam',
        'Guatemala',
        'Guinea',
        'Guinea-Bissau',
        'Guyana',
        'Haiti',
        'Heard and Mc Donald Islands',
        'Holy See (Vatican City State)',
        'Honduras',
        'Hong Kong',
        'Hungary',
        'Iceland',
        'India',
        'Indonesia',
        'Iran (Islamic Republic of)',
        'Iraq',
        'Ireland',
        'Israel',
        'Italy',
        'Jamaica',
        'Japan',
        'Jordan',
        'Kazakhstan',
        'Kenya',
        'Kiribati',
        "Korea, Democratic People's Republic of",
        'Korea, Republic of',
        'Kuwait',
        'Kyrgyzstan',
        "Lao, People's Democratic Republic",
        'Latvia',
        'Lebanon',
        'Lesotho',
        'Liberia',
        'Libyan Arab Jamahiriya',
        'Liechtenstein',
        'Lithuania',
        'Luxembourg',
        'Macau',
        'Macedonia, The Former Yugoslav Republic of',
        'Madagascar',
        'Malawi',
        'Malaysia',
        'Maldives',
        'Mali',
        'Malta',
        'Marshall Islands',
        'Martinique',
        'Mauritania',
        'Mauritius',
        'Mayotte',
        'Mexico',
        'Micronesia, Federated States of',
        'Moldova, Republic of',
        'Monaco',
        'Mongolia',
        'Montserrat',
        'Morocco',
        'Mozambique',
        'Myanmar',
        'Namibia',
        'Nauru',
        'Nepal',
        'Netherlands',
        'Netherlands Antilles',
        'New Caledonia',
        'New Zealand',
        'Nicaragua',
        'Niger',
        'Nigeria',
        'Niue',
        'Norfolk Island',
        'Northern Mariana Islands',
        'Norway',
        'Oman',
        'Pakistan',
        'Palau',
        'Panama',
        'Papua New Guinea',
        'Paraguay',
        'Peru',
        'Philippines',
        'Pitcairn',
        'Poland',
        'Portugal',
        'Puerto Rico',
        'Qatar',
        'Reunion',
        'Romania',
        'Russian Federation',
        'Rwanda',
        'Saint Kitts and Nevis',
        'Saint Lucia',
        'Saint Vincent and the Grenadines',
        'Samoa',
        'San Marino',
        'Sao Tome and Principe',
        'Saudi Arabia',
        'Senegal',
        'Seychelles',
        'Sierra Leone',
        'Singapore',
        'Slovakia (Slovak Republic)',
        'Slovenia',
        'Solomon Islands',
        'Somalia',
        'South Africa',
        'South Georgia and the South Sandwich Islands',
        'Spain',
        'Sri Lanka',
        'St. Helena',
        'St. Pierre and Miquelon',
        'Sudan',
        'Suriname',
        'Svalbard and Jan Mayen Islands',
        'Swaziland',
        'Sweden',
        'Switzerland',
        'Syrian Arab Republic',
        'Taiwan, Province of China',
        'Tajikistan',
        'Tanzania, United Republic of',
        'Thailand',
        'Togo',
        'Tokelau',
        'Tonga',
        'Trinidad and Tobago',
        'Tunisia',
        'Turkey',
        'Turkmenistan',
        'Turks and Caicos Islands',
        'Tuvalu',
        'Uganda',
        'Ukraine',
        'United Arab Emirates',
        'United Kingdom',
        'United States',
        'United States Minor Outlying Islands',
        'Uruguay',
        'Uzbekistan',
        'Vanuatu',
        'Venezuela',
        'Vietnam',
        'Virgin Islands (British)',
        'Virgin Islands (U.S.)',
        'Wallis and Futuna Islands',
        'Western Sahara',
        'Yemen',
        'Yugoslavia',
        'Zambia',
        'Zimbabwe',
    ];
    
    shuffle($countries);
    $countries = array_slice($countries, 0, 100);
    $popups = [];
    
    foreach ($countries as $minute => $country) {
        $type = ['deposit', 'widthdrawal'][rand(0, 1)];
        if ($type == 'deposit') {
            $amount = rand(100, 20000);
        } else {
            $amount = rand(499, 59999);
        }
        array_push($popups, ' New ' . $type . ' from ' . $country . ' just now <br> <b>' . formatAmount($amount) . '</b> end');
    }
    
@endphp


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title> {{ ct($page_title, 'c') }} | {{ websiteInfo('website_name') }}</title>
    <meta name="author" content="support@veltrioncapital.co.za">
    <meta name="author" content="support@veltrioncapital.co.za">
    <meta name="description" content="{{ json_decode(websiteInfo('meta'))->description }}">
    <meta name="keywords" content="{{ json_decode(websiteInfo('meta'))->keywords }}">
    {{-- Open Graph / Facebook --}}
    <meta property="og:type" content="Crypto Trading">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:title" content="{{ $page_title }} | {{ websiteInfo('website_name') }}">
    <meta property="og:description" content="{{ json_decode(websiteInfo('meta'))->description }}">
    <meta property="og:image" content="{{ asset('public/assets/imgs/' . json_decode(websiteInfo('meta'))->banner) }}">
    {{-- Twitter - --}}
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ request()->url() }}">
    <meta property="twitter:title" content="{{ $page_title }} | {{ websiteInfo('website_name') }}">
    <meta property="twitter:description" content="{{ json_decode(websiteInfo('meta'))->description }}">
    <meta property="twitter:image"
        content="{{ asset('public/assets/imgs/' . json_decode(websiteInfo('meta'))->banner) }}">
    <meta name="robots" content="{{ json_decode(websiteInfo('meta'))->robots }}">


    {{-- Favicon --}}
    <link rel="apple-touch-icon" href="{{ asset('public/assets/imgs/' . json_decode(websiteInfo('meta'))->favicon) }}">
    <link rel="icon" href="{{ asset('public/assets/imgs/' . json_decode(websiteInfo('meta'))->favicon) }}">
    <meta name="msapplication-TileColor" content="#060818">
    <meta name="theme-color" content="#060818">



    {{-- Google recaptcha --}}
    {!! ReCaptcha::htmlScriptTagJsApi() !!}
    <!-- Scripts CDN -->

    <!-- BootStrap Link -->
    <link rel="stylesheet" href="{{ asset('public/assets/themes/prius/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/themes/prius/assets/css/animate.css') }}">

    <!-- Icon Link -->
    <link rel="stylesheet" href="{{ asset('public/assets/themes/prius/assets/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/themes/prius/assets/css/line-awesome.min.css') }}">

    <!-- Plugings Link -->
    <link rel="stylesheet" href="{{ asset('public/assets/themes/prius/assets/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/themes/prius/assets/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/themes/prius/assets/css/odometer.css') }}">

    <!-- Custom Link -->
    <link rel="stylesheet" href="{{ asset('public/assets/themes/prius/assets/css/main.css') }}">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    @include('preloaders.loading')

    @yield('content')

    <!-- Footer Section Starts Here -->
<style>
  .vc-footer{background:#080E18;border-top:1px solid #1F2E47;color:#94A3B8;padding:36px 0 22px}
  .vc-footer-brand{font-size:1.15rem;font-weight:700;letter-spacing:.08em;color:#FFF!important;text-transform:uppercase;text-decoration:none!important}
  .vc-footer-brand span{color:#D4A853}
  .vc-footer-inline{display:flex;flex-wrap:wrap;gap:14px 20px;list-style:none;padding:0;margin:0}
  .vc-footer-inline a{color:#94A3B8!important;font-size:.88rem;text-decoration:none!important;transition:.2s}
  .vc-footer-inline a:hover{color:#D4A853!important}
  .vc-socials{display:flex;align-items:center;gap:10px}
  .vc-social-btn{width:36px;height:36px;border-radius:8px;background:#131E30;border:1px solid #1F2E47;color:#D4A853!important;display:inline-flex;align-items:center;justify-content:center;text-decoration:none!important;transition:.2s}
  .vc-social-btn:hover{background:#D4A853;color:#080E18!important;border-color:#D4A853;transform:translateY(-2px)}
  .vc-footer-bar{border-top:1px solid #1F2E47;margin-top:24px;padding-top:16px;font-size:.82rem;color:#64748B}
</style>
<footer class="vc-footer">
  <div class="container">
    <div class="row g-3 align-items-center justify-content-between">
      <div class="col-lg-5">
        <a href="{{ url('/') }}" class="vc-footer-brand">VELTRION <span>CAPITAL</span></a>
        <p style="color:#94A3B8!important;font-size:.86rem;line-height:1.5;margin:6px 0 0;">
          Structured digital asset investment &amp; portfolio management &middot; <a href="mailto:support@veltrioncapital.co.za" style="color:#D4A853!important;text-decoration:none;">support@veltrioncapital.co.za</a>
        </p>
      </div>
      <div class="col-lg-4">
        <ul class="vc-footer-inline">
          <li><a href="{{ url('/') }}">Home</a></li>
          <li><a href="{{ url('/') }}#about">About</a></li>
          <li><a href="{{ url('/') }}#plans">Plans</a></li>
          <li><a href="{{ url('/') }}#calculator">Calculator</a></li>
          <li><a href="{{ url('/') }}#faq">FAQ</a></li>
          <li><a href="{{ url('/') }}#contact">Contact</a></li>
          @auth
            <li><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
          @else
            <li><a href="{{ route('login') }}">Sign In</a></li>
          @endauth
        </ul>
      </div>
      <div class="col-lg-3 d-flex lg:justify-content-end">
        <div class="vc-socials">
          <a href="https://facebook.com" target="_blank" rel="noopener" class="vc-social-btn" aria-label="Facebook">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
          </a>
          <a href="https://instagram.com" target="_blank" rel="noopener" class="vc-social-btn" aria-label="Instagram">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
          </a>
          <a href="https://youtube.com" target="_blank" rel="noopener" class="vc-social-btn" aria-label="YouTube">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31.4 31.4 0 0 0 24 12a31.4 31.4 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
          </a>
          <a href="https://x.com" target="_blank" rel="noopener" class="vc-social-btn" aria-label="X">
            <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
          </a>
          <a href="https://t.me" target="_blank" rel="noopener" class="vc-social-btn" aria-label="Telegram">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M21.9 3.6c-.3-.3-.8-.4-1.2-.2L2.5 10.7c-.5.2-.8.6-.8 1.1 0 .5.3.9.8 1.1l4.6 1.5 1.8 5.5c.1.4.5.7.9.8h.2c.4 0 .7-.2.9-.5l2.6-3.2 4.8 3.5c.2.2.5.3.8.3.2 0 .4 0 .6-.1.4-.2.7-.6.8-1l2.7-15c.1-.5-.1-.9-.3-1.1zM9.8 14.3l8.5-7.6-6.9 8.7-.4 3.1-1.2-4.2z"/></svg>
          </a>
        </div>
      </div>
    </div>
    <div class="vc-footer-bar d-flex flex-wrap justify-content-between align-items-center gap-2">
      <span>&copy; {{ date('Y') }} Veltrion Capital. All rights reserved.</span>
      <span style="color:#D4A853;">veltrioncapital.co.za</span>
    </div>
  </div>
</footer>
<!-- Footer Section Ends Here -->


    <a href="#0" class="scrollToTop"><i class="las la-rocket"></i></a>
    <script src="{{ asset('public/assets/themes/prius/assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/assets/themes/prius/assets/js/slick.min.js') }}"></script>
    <script src="{{ asset('public/assets/themes/prius/assets/js/nice-select.js') }}"></script>
    <script src="{{ asset('public/assets/themes/prius/assets/js/odometer.min.js') }}"></script>
    <script src="{{ asset('public/assets/themes/prius/assets/js/viewport.jquery.js') }}"></script>
    <script src="{{ asset('public/assets/themes/prius/assets/js/main.js') }}"></script>

    {{-- calculate profit --}}
    <script>
        $(document).ready(function() {
            //disable amount field
            $("#calc_plan_amount").prop('readonly', true);
            $("#cal_submit_button").on('click', function(e) {
                e.preventDefault();
            });
            $("#cal_plan").on('change', function() {
                $('#result-wrapper').removeClass('hidden');
                var calc_result_name = $("#cal_plan").val();
                var calc_result_amount_type = $("#cal_plan").find(':selected').data('amount_type');
                var calc_result_min_amount = $("#cal_plan").find(':selected').data('min_amount');
                var calc_result_max_amount = $("#cal_plan").find(':selected').data('max_amount');
                var calc_result_return = $("#cal_plan").find(':selected').data('return');
                var calc_result_return_type = $("#cal_plan").find(':selected').data('return_type');
                var calc_result_duration = $("#cal_plan").find(':selected').data('duration');
                var calc_result_duration_type = $("#cal_plan").find(':selected').data('duration_type');

                //show selected plan details to the user
                $("#calc_result_name").html(calc_result_name);
                $("#calc_result_min_amount").html("{{ websiteInfo('general_currency') }}" +
                    calc_result_min_amount);

                $("#calc_result_return_type").html(calc_result_return_type);
                $("#calc_result_duration").html(calc_result_duration);
                $("#calc_result_duration_type").html(calc_result_duration_type);
                if (calc_result_amount_type === 'range') {
                    $("#calc_result_max_amount").html(' - ' + " {{ websiteInfo('general_currency') }}" +
                        calc_result_max_amount);
                }

                //hide error and results
                $("#errorDiv").html('');
                $("#final_result").html('');

                //check return type 
                if (calc_result_return_type === 'fixed') {
                    $("#calc_result_return").html("{{ websiteInfo('general_currency') }}" +
                        calc_result_return);
                } else {
                    $("#calc_result_return").html(calc_result_return + "%");
                }

                $('#calc_result').show();



                //for fixed plan, set amount value and make it ready only
                if (calc_result_amount_type === 'fixed') {
                    $("#calc_plan_amount").val(calc_result_max_amount).prop('readonly', true);
                    var start_calculation = true;
                } else {
                    //remove readonly
                    $("#calc_plan_amount").prop('readonly', false).val('');
                    //set min and max
                    $("#calc_plan_amount").attr({
                        'max': calc_result_max_amount,
                        'min': calc_result_min_amount,
                    });

                }

                $("#cal_submit_button").on('click', function(e) {
                    //check if the min and max followed                        
                    var calc_entered_amount = $("#calc_plan_amount").val();
                    if (calc_entered_amount > calc_result_max_amount || calc_entered_amount <
                        calc_result_min_amount) {
                        var start_calculation = false;
                        var error_message =
                            "Maximum and minumum amount for selected plan is {{ websiteInfo('general_currency') }}" +
                            calc_result_max_amount +
                            " and {{ websiteInfo('general_currency') }}" +
                            calc_result_min_amount + " respectively";
                    } else {
                        var start_calculation = true;
                    }

                    $('#result-wrapper').removeClass('hidden');
                    if (start_calculation === false) {
                        $("#errorDiv").html(error_message);
                        $("#final_result").html('');

                    } else {
                        //calculate profit
                        if (calc_result_return_type === 'fixed') {
                            let result = +calc_entered_amount + +calc_result_return;
                            $('#calc_result').show();
                            $('#final_result').html(
                                'You will earn {{ websiteInfo('general_currency') }}' +
                                result + ' after ' + calc_result_duration +
                                calc_result_duration_type + '(s)');
                        } else {
                            let calculated = calc_result_return / 100 * calc_entered_amount;
                            let result = +calc_entered_amount + +calculated;
                            $("#errorDiv").html('');
                            $('#final_result').html(
                                'You will earn {{ websiteInfo('general_currency') }}' +
                                result + ' after ' + calc_result_duration +
                                calc_result_duration_type + '(s)');
                        }

                        setTimeout(function() {
                            $('#result-wrapper').addClass('hidden');
                        }, 5000);
                    }

                })
            });


        });

        $(document).ready(function() {
            $('.coin-marquee-header-signature').html(
                '<a href="https://veltrioncapital.co.za" style="font-size: 10px" target="_blank" >Powered by <br> Veltrion Capital </a>'
            );
        });
    </script>

    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">
    </script>
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'en'
            }, 'google_translate_element');
        }
    </script>

    <script>
        $(window).on('load', function() {
            $(".goog-logo-link").empty();
            $('.goog-te-gadget').html($('.goog-te-gadget').children());
            $('#preloader').hide();
            setTimeout(function() {
                var popups = "{{ json_encode($popups) }}";
                popups = JSON.stringify(popups);
                popups = popups.replace('&quot;', '').replace('[', '').replace(']', '').split(
                    'end&quot;,&quot;');
                var popup = popups[Math.floor(Math.random() * 20)];
                popup = popup.replace('&lt;br&gt; &lt;b&gt;', '<br> <b>').replace('&lt;/b&gt;', '</b>');
                Swal.fire({
                    position: 'top-start',
                    //icon: 'success',
                    html: popup,
                    showConfirmButton: false,
                    timer: 7000,
                    background: "#D7A31F",
                    color: "#0e1726",
                    toast: true,

                });
            }, 2000);


            setInterval(function() {
                var popups = "{{ json_encode($popups) }}";
                popups = JSON.stringify(popups);
                popups = popups.replace('&quot;', '').replace('[', '').replace(']', '').split(
                    'end&quot;,&quot;');
                var popup = popups[Math.floor(Math.random() * 100)];
                popup = popup.replace('&lt;br&gt; &lt;b&gt;', '<br> <b>').replace('&lt;/b&gt;', '</b>');
                Swal.fire({
                    position: 'top-start',
                    //icon: 'success',
                    html: popup,
                    showConfirmButton: false,
                    timer: 7000,
                    background: "#D7A31F",
                    color: "#0e1726",
                    toast: true,

                })
            }, 60000);

        })
    </script>

    @yield('script')

    {{-- whatsapp chat --}}
    @if (json_decode(websiteInfo('whatsapp'))->status == 'enabled')
        @include('whatsapp')
    @endif
    {{-- whatsapp chat --}}
    {{-- custom javascript --}}

    {!! json_decode(websiteInfo('custom_js')) !!}

    {{-- Live chat --}}
    @if (websiteInfo('livechat') == 'enabled')
        {!! websiteInfo('livechat_script') !!}
    @endif

</body>


</html>
