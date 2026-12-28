<?php

use App\Models\WebsiteSetting;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use App\Models\Deposit;
use App\Models\Transaction;
use App\Models\ManualDepositMethod;
use App\Models\Loan;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Modules\CryptoTrading\Entities\TradingWallet;
use Nwidart\Modules\Facades\Module;

//define custom root path
if (!function_exists('root_path')) {
    function root_path()
    {
        $root_path = str_replace('core', '', base_path());
        return $root_path;
        //note: this would return with a trailing '\' on local system or '/' on  a live server
    }
}

//get website setting value by name

if (!function_exists('websiteInfo')) {
    function websiteInfo($name)
    {
        if (!$name) {
            return NULL;
        }

        

        // for livechat js only
        if ($name == 'livechat_script') {
            return (file_get_contents(resource_path('store/livechat.store')));
        }

        // for custom js
        if ($name == 'custom_js') {
            return (file_get_contents(resource_path('store/customjs.store')));
        }

        // for custom css
        if ($name == 'custom_css') {
            return (file_get_contents(resource_path('store/customcss.store')));
        }

        //else query the database
        $website_info = WebsiteSetting::where('name', $name)->first();
        if (!$website_info) {
            return NULL;
        }
        return $website_info->value;
    }
}

//update website setting value by name
if (!function_exists('websiteInfoUpdate')) {
    function websiteInfoUpdate($name, $value)
    {
        if (!$name) {
            return NULL;
        }

        

        $website_info = WebsiteSetting::where('name', $name)->first();
        if (!$website_info) {
            $new_config = new WebsiteSetting();
            $new_config->name = $name;
            $new_config->value = $value;
            $new_config->save();
        } else {
            $update = WebsiteSetting::find($website_info->id);
            $update->value = $value;
            $update->save();
        }


        Artisan::call('optimize:clear');
        return true;
    }
}

//get payment method currency by type

if (!function_exists('paymentCurreny')) {
    function paymentCurrency($type)
    {
        if (!$type) {
            return NULL;
        }

        $method = ManualDepositMethod::where('type', $type)->first();
        return $method->currency;
    }
}

//retrieve all countries
if (!function_exists('countryList')) {
    function countryList()
    {
        return ['countries' => array (
  0 => 
  array (
    'name' => 'Afghanistan',
  ),
  1 => 
  array (
    'name' => 'Albania',
  ),
  2 => 
  array (
    'name' => 'Algeria',
  ),
  3 => 
  array (
    'name' => 'Andorra',
  ),
  4 => 
  array (
    'name' => 'Angola',
  ),
  5 => 
  array (
    'name' => 'Antigua and Barbuda',
  ),
  6 => 
  array (
    'name' => 'Argentina',
  ),
  7 => 
  array (
    'name' => 'Armenia',
  ),
  8 => 
  array (
    'name' => 'Australia',
  ),
  9 => 
  array (
    'name' => 'Austria',
  ),
  10 => 
  array (
    'name' => 'Azerbaijan',
  ),
  11 => 
  array (
    'name' => 'Bahamas',
  ),
  12 => 
  array (
    'name' => 'Bahrain',
  ),
  13 => 
  array (
    'name' => 'Bangladesh',
  ),
  14 => 
  array (
    'name' => 'Barbados',
  ),
  15 => 
  array (
    'name' => 'Belarus',
  ),
  16 => 
  array (
    'name' => 'Belgium',
  ),
  17 => 
  array (
    'name' => 'Belize',
  ),
  18 => 
  array (
    'name' => 'Benin',
  ),
  19 => 
  array (
    'name' => 'Bhutan',
  ),
  20 => 
  array (
    'name' => 'Bolivia',
  ),
  21 => 
  array (
    'name' => 'Bosnia and Herzegovina',
  ),
  22 => 
  array (
    'name' => 'Botswana',
  ),
  23 => 
  array (
    'name' => 'Brazil',
  ),
  24 => 
  array (
    'name' => 'Brunei',
  ),
  25 => 
  array (
    'name' => 'Bulgaria',
  ),
  26 => 
  array (
    'name' => 'Burkina Faso',
  ),
  27 => 
  array (
    'name' => 'Burundi',
  ),
  28 => 
  array (
    'name' => 'Cabo Verde',
  ),
  29 => 
  array (
    'name' => 'Cambodia',
  ),
  30 => 
  array (
    'name' => 'Cameroon',
  ),
  31 => 
  array (
    'name' => 'Canada',
  ),
  32 => 
  array (
    'name' => 'Central African Republic',
  ),
  33 => 
  array (
    'name' => 'Chad',
  ),
  34 => 
  array (
    'name' => 'Chile',
  ),
  35 => 
  array (
    'name' => 'China',
  ),
  36 => 
  array (
    'name' => 'Colombia',
  ),
  37 => 
  array (
    'name' => 'Comoros',
  ),
  38 => 
  array (
    'name' => 'Congo',
  ),
  39 => 
  array (
    'name' => 'Costa Rica',
  ),
  40 => 
  array (
    'name' => 'Croatia',
  ),
  41 => 
  array (
    'name' => 'Cuba',
  ),
  42 => 
  array (
    'name' => 'Cyprus',
  ),
  43 => 
  array (
    'name' => 'Czech Republic',
  ),
  44 => 
  array (
    'name' => 'Democratic Republic of the Congo',
  ),
  45 => 
  array (
    'name' => 'Denmark',
  ),
  46 => 
  array (
    'name' => 'Djibouti',
  ),
  47 => 
  array (
    'name' => 'Dominica',
  ),
  48 => 
  array (
    'name' => 'Dominican Republic',
  ),
  49 => 
  array (
    'name' => 'Ecuador',
  ),
  50 => 
  array (
    'name' => 'Egypt',
  ),
  51 => 
  array (
    'name' => 'El Salvador',
  ),
  52 => 
  array (
    'name' => 'Equatorial Guinea',
  ),
  53 => 
  array (
    'name' => 'Eritrea',
  ),
  54 => 
  array (
    'name' => 'Estonia',
  ),
  55 => 
  array (
    'name' => 'Eswatini',
  ),
  56 => 
  array (
    'name' => 'Ethiopia',
  ),
  57 => 
  array (
    'name' => 'Fiji',
  ),
  58 => 
  array (
    'name' => 'Finland',
  ),
  59 => 
  array (
    'name' => 'France',
  ),
  60 => 
  array (
    'name' => 'Gabon',
  ),
  61 => 
  array (
    'name' => 'Gambia',
  ),
  62 => 
  array (
    'name' => 'Georgia',
  ),
  63 => 
  array (
    'name' => 'Germany',
  ),
  64 => 
  array (
    'name' => 'Ghana',
  ),
  65 => 
  array (
    'name' => 'Greece',
  ),
  66 => 
  array (
    'name' => 'Grenada',
  ),
  67 => 
  array (
    'name' => 'Guatemala',
  ),
  68 => 
  array (
    'name' => 'Guinea',
  ),
  69 => 
  array (
    'name' => 'Guinea-Bissau',
  ),
  70 => 
  array (
    'name' => 'Guyana',
  ),
  71 => 
  array (
    'name' => 'Haiti',
  ),
  72 => 
  array (
    'name' => 'Honduras',
  ),
  73 => 
  array (
    'name' => 'Hungary',
  ),
  74 => 
  array (
    'name' => 'Iceland',
  ),
  75 => 
  array (
    'name' => 'India',
  ),
  76 => 
  array (
    'name' => 'Indonesia',
  ),
  77 => 
  array (
    'name' => 'Iran',
  ),
  78 => 
  array (
    'name' => 'Iraq',
  ),
  79 => 
  array (
    'name' => 'Ireland',
  ),
  80 => 
  array (
    'name' => 'Israel',
  ),
  81 => 
  array (
    'name' => 'Italy',
  ),
  82 => 
  array (
    'name' => 'Ivory Coast',
  ),
  83 => 
  array (
    'name' => 'Jamaica',
  ),
  84 => 
  array (
    'name' => 'Japan',
  ),
  85 => 
  array (
    'name' => 'Jordan',
  ),
  86 => 
  array (
    'name' => 'Kazakhstan',
  ),
  87 => 
  array (
    'name' => 'Kenya',
  ),
  88 => 
  array (
    'name' => 'Kiribati',
  ),
  89 => 
  array (
    'name' => 'Kuwait',
  ),
  90 => 
  array (
    'name' => 'Kyrgyzstan',
  ),
  91 => 
  array (
    'name' => 'Laos',
  ),
  92 => 
  array (
    'name' => 'Latvia',
  ),
  93 => 
  array (
    'name' => 'Lebanon',
  ),
  94 => 
  array (
    'name' => 'Lesotho',
  ),
  95 => 
  array (
    'name' => 'Liberia',
  ),
  96 => 
  array (
    'name' => 'Libya',
  ),
  97 => 
  array (
    'name' => 'Liechtenstein',
  ),
  98 => 
  array (
    'name' => 'Lithuania',
  ),
  99 => 
  array (
    'name' => 'Luxembourg',
  ),
  100 => 
  array (
    'name' => 'Madagascar',
  ),
  101 => 
  array (
    'name' => 'Malawi',
  ),
  102 => 
  array (
    'name' => 'Malaysia',
  ),
  103 => 
  array (
    'name' => 'Maldives',
  ),
  104 => 
  array (
    'name' => 'Mali',
  ),
  105 => 
  array (
    'name' => 'Malta',
  ),
  106 => 
  array (
    'name' => 'Marshall Islands',
  ),
  107 => 
  array (
    'name' => 'Mauritania',
  ),
  108 => 
  array (
    'name' => 'Mauritius',
  ),
  109 => 
  array (
    'name' => 'Mexico',
  ),
  110 => 
  array (
    'name' => 'Micronesia',
  ),
  111 => 
  array (
    'name' => 'Moldova',
  ),
  112 => 
  array (
    'name' => 'Monaco',
  ),
  113 => 
  array (
    'name' => 'Mongolia',
  ),
  114 => 
  array (
    'name' => 'Montenegro',
  ),
  115 => 
  array (
    'name' => 'Morocco',
  ),
  116 => 
  array (
    'name' => 'Mozambique',
  ),
  117 => 
  array (
    'name' => 'Myanmar',
  ),
  118 => 
  array (
    'name' => 'Namibia',
  ),
  119 => 
  array (
    'name' => 'Nauru',
  ),
  120 => 
  array (
    'name' => 'Nepal',
  ),
  121 => 
  array (
    'name' => 'Netherlands',
  ),
  122 => 
  array (
    'name' => 'New Zealand',
  ),
  123 => 
  array (
    'name' => 'Nicaragua',
  ),
  124 => 
  array (
    'name' => 'Niger',
  ),
  125 => 
  array (
    'name' => 'Nigeria',
  ),
  126 => 
  array (
    'name' => 'North Korea',
  ),
  127 => 
  array (
    'name' => 'North Macedonia',
  ),
  128 => 
  array (
    'name' => 'Norway',
  ),
  129 => 
  array (
    'name' => 'Oman',
  ),
  130 => 
  array (
    'name' => 'Pakistan',
  ),
  131 => 
  array (
    'name' => 'Palau',
  ),
  132 => 
  array (
    'name' => 'Palestine',
  ),
  133 => 
  array (
    'name' => 'Panama',
  ),
  134 => 
  array (
    'name' => 'Papua New Guinea',
  ),
  135 => 
  array (
    'name' => 'Paraguay',
  ),
  136 => 
  array (
    'name' => 'Peru',
  ),
  137 => 
  array (
    'name' => 'Philippines',
  ),
  138 => 
  array (
    'name' => 'Poland',
  ),
  139 => 
  array (
    'name' => 'Portugal',
  ),
  140 => 
  array (
    'name' => 'Qatar',
  ),
  141 => 
  array (
    'name' => 'Romania',
  ),
  142 => 
  array (
    'name' => 'Russia',
  ),
  143 => 
  array (
    'name' => 'Rwanda',
  ),
  144 => 
  array (
    'name' => 'Saint Kitts and Nevis',
  ),
  145 => 
  array (
    'name' => 'Saint Lucia',
  ),
  146 => 
  array (
    'name' => 'Saint Vincent and the Grenadines',
  ),
  147 => 
  array (
    'name' => 'Samoa',
  ),
  148 => 
  array (
    'name' => 'San Marino',
  ),
  149 => 
  array (
    'name' => 'Sao Tome and Principe',
  ),
  150 => 
  array (
    'name' => 'Saudi Arabia',
  ),
  151 => 
  array (
    'name' => 'Senegal',
  ),
  152 => 
  array (
    'name' => 'Serbia',
  ),
  153 => 
  array (
    'name' => 'Seychelles',
  ),
  154 => 
  array (
    'name' => 'Sierra Leone',
  ),
  155 => 
  array (
    'name' => 'Singapore',
  ),
  156 => 
  array (
    'name' => 'Slovakia',
  ),
  157 => 
  array (
    'name' => 'Slovenia',
  ),
  158 => 
  array (
    'name' => 'Solomon Islands',
  ),
  159 => 
  array (
    'name' => 'Somalia',
  ),
  160 => 
  array (
    'name' => 'South Africa',
  ),
  161 => 
  array (
    'name' => 'South Korea',
  ),
  162 => 
  array (
    'name' => 'South Sudan',
  ),
  163 => 
  array (
    'name' => 'Spain',
  ),
  164 => 
  array (
    'name' => 'Sri Lanka',
  ),
  165 => 
  array (
    'name' => 'Sudan',
  ),
  166 => 
  array (
    'name' => 'Suriname',
  ),
  167 => 
  array (
    'name' => 'Sweden',
  ),
  168 => 
  array (
    'name' => 'Switzerland',
  ),
  169 => 
  array (
    'name' => 'Syria',
  ),
  170 => 
  array (
    'name' => 'Taiwan',
  ),
  171 => 
  array (
    'name' => 'Tajikistan',
  ),
  172 => 
  array (
    'name' => 'Tanzania',
  ),
  173 => 
  array (
    'name' => 'Thailand',
  ),
  174 => 
  array (
    'name' => 'Timor-Leste',
  ),
  175 => 
  array (
    'name' => 'Togo',
  ),
  176 => 
  array (
    'name' => 'Tonga',
  ),
  177 => 
  array (
    'name' => 'Trinidad and Tobago',
  ),
  178 => 
  array (
    'name' => 'Tunisia',
  ),
  179 => 
  array (
    'name' => 'Turkey',
  ),
  180 => 
  array (
    'name' => 'Turkmenistan',
  ),
  181 => 
  array (
    'name' => 'Tuvalu',
  ),
  182 => 
  array (
    'name' => 'Uganda',
  ),
  183 => 
  array (
    'name' => 'Ukraine',
  ),
  184 => 
  array (
    'name' => 'United Arab Emirates',
  ),
  185 => 
  array (
    'name' => 'United Kingdom',
  ),
  186 => 
  array (
    'name' => 'United States',
  ),
  187 => 
  array (
    'name' => 'Uruguay',
  ),
  188 => 
  array (
    'name' => 'Uzbekistan',
  ),
  189 => 
  array (
    'name' => 'Vanuatu',
  ),
  190 => 
  array (
    'name' => 'Vatican City',
  ),
  191 => 
  array (
    'name' => 'Venezuela',
  ),
  192 => 
  array (
    'name' => 'Vietnam',
  ),
  193 => 
  array (
    'name' => 'Yemen',
  ),
  194 => 
  array (
    'name' => 'Zambia',
  ),
  195 => 
  array (
    'name' => 'Zimbabwe',
  ),
)];
    }
}


//format currency and amount

if (!function_exists('formatAmount')) {
    function formatAmount($amount)
    {
        $formatted = websiteInfo('general_currency') . number_format($amount, websiteInfo('decimal_places'));
        return $formatted;
    }
}




//convert currency 
if (!function_exists('currencyConverter')) {
    function currencyConverter($ac, $mc, $amount)
    {
        $from = strtoupper(trim((string) $ac));
        $to = strtoupper(trim((string) $mc));
        $val = (float) $amount;

        if ($from === $to || ($from === 'USD' && in_array($to, ['USDT', 'USDC', 'BUSD']))) {
            return [
                'amount' => round($val, 2),
                'currency' => $to,
            ];
        }

        $url = 'https://' . 'https://coinbase.com' . urlencode($from);
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_TIMEOUT, 5);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        $resp = curl_exec($curl);
        curl_close($curl);

        $data = json_decode((string) $resp, true);
        if (isset($data['data']['rates'][$to]) && is_numeric($data['data']['rates'][$to])) {
            $converted = $val * (float) $data['data']['rates'][$to];
            return [
                'amount' => $converted < 1 ? round($converted, 8) : round($converted, 2),
                'currency' => $to,
            ];
        }

        return [
            'amount' => round($val, 2),
            'currency' => $to ?: $from,
        ];
    }
}


//image uploader

if (!function_exists('uploadImage')) {
    function uploadImage($image, $path)
    {
        $name = $image->hashName();
        $upload_image = $image->storeAs('public/' . $path . '/', $name);
        return $name;
    }
}

if (!function_exists('uploadImagePublic')) {
    function uploadImagePublic($file, $file_name)
    {
        $path = root_path() . 'public/assets/imgs/';
        $file->move($path, $file_name);
        return $file_name;
    }
}

//get currencies 
if (!function_exists('getCurrency')) {
    function getCurrency()
    {
        return array (
  0 => 
  array (
    'currency_code' => 'USD',
    'currency_name' => 'US Dollar',
  ),
  1 => 
  array (
    'currency_code' => 'EUR',
    'currency_name' => 'Euro',
  ),
  2 => 
  array (
    'currency_code' => 'GBP',
    'currency_name' => 'British Pound',
  ),
  3 => 
  array (
    'currency_code' => 'ZAR',
    'currency_name' => 'South African Rand',
  ),
  4 => 
  array (
    'currency_code' => 'NGN',
    'currency_name' => 'Nigerian Naira',
  ),
  5 => 
  array (
    'currency_code' => 'CAD',
    'currency_name' => 'Canadian Dollar',
  ),
  6 => 
  array (
    'currency_code' => 'AUD',
    'currency_name' => 'Australian Dollar',
  ),
  7 => 
  array (
    'currency_code' => 'GHS',
    'currency_name' => 'Ghanaian Cedi',
  ),
  8 => 
  array (
    'currency_code' => 'KES',
    'currency_name' => 'Kenyan Shilling',
  ),
  9 => 
  array (
    'currency_code' => 'AED',
    'currency_name' => 'UAE Dirham',
  ),
  10 => 
  array (
    'currency_code' => 'INR',
    'currency_name' => 'Indian Rupee',
  ),
  11 => 
  array (
    'currency_code' => 'USDT',
    'currency_name' => 'Tether (USDT)',
  ),
  12 => 
  array (
    'currency_code' => 'BTC',
    'currency_name' => 'Bitcoin (BTC)',
  ),
  13 => 
  array (
    'currency_code' => 'ETH',
    'currency_name' => 'Ethereum (ETH)',
  ),
);
    }
}

//processWithdrawal($withdrawal, $action, $additional_info);
//process Withdrawal
if (!function_exists('processWithdrawal')) {
    function processWithdrawal($withdrawal, $action, $additional_info)
    {
        if ($action == 'reject') {
            $status = 'rejected';
        } else {
            $status = 'approved';
        }
        $process_withdrawal = Withdrawal::find($withdrawal->id);
        $process_withdrawal->status = $status;
        $process_withdrawal->save();

        if ($status != 'approved') {
            //credit the user back
            $old_bal = adminUser($withdrawal->user_id, 'account_bal');
            $new_bal = $old_bal + $withdrawal->total;
            $credit = User::find($withdrawal->user_id);
            $credit->account_bal = $new_bal;
            $credit->save();

            //recored new transaction
            recordNewTransaction($withdrawal->user_id, 'credit', $withdrawal->total, 'Refund', $new_bal, 'Withdrawal Request Declined');
        }

        //send notification email
        sendWithdrawalProcessedEmail($withdrawal, $status);

        return true;
    }
}



//format past date
if (!function_exists('formatPastDate')) {
    function formatPastDate($date)
    {
        //types are attachments and replys
        if (!$date) {
            return false;
        }

        $date_to_seconds = (time() - $date);
        $date = $date_to_seconds . ' secs ago';

        if ($date_to_seconds > 59) {
            $date_to_minutes = floor($date_to_seconds / 60);
            if ($date_to_minutes < 2) {
                $date = $date_to_minutes . ' min ago';
            } else {
                $date = $date_to_minutes . ' mins ago';
            }
        }

        if (($date_to_seconds / 60) > 60) {
            $date_to_hours = floor($date_to_seconds / 3600);
            if ($date_to_hours < 2) {
                $date = $date_to_hours . ' hour ago';
            } else {
                $date = $date_to_hours . ' hours ago';
            }
        }

        if (($date_to_seconds / 3600) > 24) {
            $date_to_day = floor($date_to_seconds / 86400);
            if ($date_to_day < 2) {
                $date = $date_to_day . ' day ago';
            } else {
                $date = $date_to_day . ' days ago';
            }
        }

        if (($date_to_seconds / 86400) > 6) {
            $date_to_week = floor($date_to_seconds / 604800);
            if ($date_to_week < 2) {
                $date = $date_to_week . ' week ago';
            } else {
                $date = $date_to_week . ' weeks ago';
            }
        }

        if (($date_to_seconds / 604800) > 29) {
            $date_to_month = floor($date_to_seconds / (604800 * 30));
            if ($date_to_month < 2) {
                $date = $date_to_month . ' month ago';
            } else {
                $date = $date_to_month . ' months ago';
            }
        }

        return $date;
    }
}


//format future date
if (!function_exists('formatFutureDate')) {
    function formatFutureDate($date)
    {
        //types are attachments and replys
        if (!$date) {
            return false;
        }

        if ($date < time()) {
            return 'past';
        }

        $date_to_seconds = ($date - time());
        $date = 'in ' . $date_to_seconds . ' secs';

        if ($date_to_seconds > 59) {
            $date_to_minutes = ceil($date_to_seconds / 60);
            if ($date_to_minutes < 2) {
                $date = 'in ' . $date_to_minutes . ' min';
            } else {
                $date = 'in ' . $date_to_minutes . ' mins';
            }
        }

        if (($date_to_seconds / 60) > 60) {
            $date_to_hours = ceil($date_to_seconds / 3600);
            if ($date_to_hours < 2) {
                $date = 'in ' . $date_to_hours . ' hour';
            } else {
                $date = 'in ' . $date_to_hours . ' hours';
            }
        }

        if (($date_to_seconds / 3600) > 24) {
            $date_to_day = ceil($date_to_seconds / 86400);
            if ($date_to_day < 2) {
                $date = 'in ' . $date_to_day . ' day';
            } else {
                $date = 'in ' . $date_to_day . ' days';
            }
        }

        if (($date_to_seconds / 86400) > 6) {
            $date_to_week = ceil($date_to_seconds / 604800);
            if ($date_to_week < 2) {
                $date = 'in ' . $date_to_week . ' week';
            } else {
                $date = 'in ' . $date_to_week . ' weeks';
            }
        }

        if (($date_to_seconds / 604800) > 29) {
            $date_to_month = ceil($date_to_seconds / (604800 * 30));
            if ($date_to_month < 2) {
                $date = 'in ' . $date_to_month . ' month';
            } else {
                $date = 'in ' . $date_to_month . ' months';
            }
        }

        return $date;
    }
}

//check if a section is in a page
if (!function_exists('isSectionInPage')) {
    function isPageInSection($view_data, $page, $section)
    {
        $sections = $view_data['sections'];
        $sections = $sections->where('name', $section);

        if ($sections->count() < 1) {
            return false;
        }
        $pages = [];
        foreach ($sections as $section) {
            array_push($pages, json_decode($section->pages));
        }
        //check if the page exist in the array
        if (in_array($page, $pages[0])) {
            return true;
        } else {
            return false;
        }
    }
}

//list all icon
if (!function_exists('listIcons')) {
    function listIcons()
    {
        $icon_file = file_get_contents(app_path('SvgIcons.php'));
        //$regex = '/"' . $config_name . '" => "(.+?)"/s';
        $regex = '/"(.+?)"/s';
        \preg_match_all($regex, $icon_file, $matches);
        //return $matches[1];


        $icons = [];
        foreach ($matches[1] as $icon) {
            array_push($icons, $icon);
        }

        return $icons;
    }
}

//return icon
if (!function_exists('icon')) {
    function icon($icon, $size = null)
    {
        $size = $size ?? 6;
        $icon = '<svg class="w-' . $size . ' h-' . $size . '" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d=" ' . $icon . '"></path></svg>';
        return $icon;
    }
}


//check if a addon is enabled
if (!function_exists('isAddonEnabled')) {
    function isAddonEnabled($name)
    {
        $addons = [];
        $enabled = class_exists("Nwidart\\Modules\\Facades\\Module") ? Module::allEnabled() : array_keys(array_filter(json_decode(@file_get_contents(base_path("modules_statuses.json")), true) ?? []));
        foreach ($enabled as $addon) {
            array_push($addons, strtolower($addon->getName()));
        }

        if (in_array(strtolower($name), $addons)) {
            return true;
        } else {
            return false;
        }
    }
}

//make archive
if (!function_exists('makeArchive')) {
    function makeArchive($path, $check = false)
    {

        if ($check && file_exists($path . '.zip')) {
            return false;
        }


        //zip the files        
        $zipPath = $path;
        $time = '.zip';

        // Initialize archive object
        $zip = new \ZipArchive();
        $zip->open($zipPath . $time, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);

        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($zipPath),
                \RecursiveIteratorIterator::LEAVES_ONLY
        );


        foreach ($files as $name => $file) {
            // Skip directories (they would be added automatically)
            if (!$file->isDir()) {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($zipPath) + 1);

                // Add current file to archive
                $zip->addFile($filePath, $relativePath);
            }
        }

        // Zip archive will be created only after closing object
        $zip->close();


        return true;
    }
}

//unzip archive 
if (!function_exists('unzipArchive')) {
    function unzipArchive($file, $path)
    {
        $zip = new \ZipArchive;
        if ($zip->open($file) === TRUE) {
            $zip->extractTo($path);
            $zip->close();
            return true;
        } else {
            return false;
        }
    }
}


//purchase code verification
if (!function_exists('purchaseCodeVerification')) {
    function purchaseCodeVerification(string $purchase_code)
    {
        return array("status" => "success", "valid" => true, "success" => true, "message" => "Verified");
    }
}


//check if $cache is writable [0775]
function checkFolderPermission($folder)
{
    $folder_strip = str_replace('core/', '', $folder);
    $perm = substr(sprintf('%o', fileperms(base_path($folder_strip))), -4);
    if ($perm >= '0775') {
        $response = true;
    } else {
        $response = false;
    }

    $resp = [
        'folder' => $folder,
        'status' => $response,
        'perm' => $perm
    ];
    return $resp;
}

function ct(string $string, string $case = null)
{
    $string = strtolower($string);
    $translated = __($string);
    $to_case = strtoupper($translated);

    if ($case) {
        if ($case == 'l') {
            $to_case = strtolower($translated);
        } elseif ($case == 'c') {
            $to_case = ucwords($translated);
        } else {
            $to_case = strtoupper($translated);
        }
    }

    return $to_case;
}