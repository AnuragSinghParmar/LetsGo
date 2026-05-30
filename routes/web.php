<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;

Route::get('/', function () {
    return view('discover');
});

Route::get('/delhi', function () {
    return view('delhi');
});

Route::get('/mumbai', function () {
    return view('mumbai');
});

Route::get('/jaipur', function () {
    return view('jaipur');
});

Route::get('/manali', function () {
    return view('manali');
});

Route::get('/varanasi', function () {
    return view('varanasi');
});

Route::get('/goa', function () {
    return view('goa');
});

Route::get('/kerala', function () {
    return view('kerala');
});

Route::get('/all-destinations', function () {
    return view('all-destinations');
});

Route::get('/discover', function () {
    return view('discover');
});

Route::get('/search', function () {
    $query = request('query');
    $dates = request('dates');
    $guests = request('guests');

    $allDestinations = [
        [
            'name' => 'Delhi',
            'url' => '/delhi',
            'img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAfZQ5wRBXBlkACwXsxqWrQFRyI20onmaFY-l8v3cuFhQQkWwtBERzN9pFXZTSxzPq2BM_iXS0v2QFD7rIqC47sBScjJCFeXoQmiLkaRj7GhFFHTVNWsTFmsi7VcEWyXqdV3455SRSczx9Unw7nUGaAofOAytjlJenBcQEUfJcxW9TS5khbWoQdc6rYpVSrjjMlJeLRyG_t0Qbf9SB4-j_m_-rgZSoMWx-KtwT1zB3W9D5EzFQx84Kk6rTpO-TWZX-Gx0Xr3yzutm-9',
            'rating' => 4.8,
            'price' => 5500,
            'description' => 'The Heart of India, where history meets the buzzing pace of a modern metropolis.',
        ],
        [
            'name' => 'Mumbai',
            'url' => '/mumbai',
            'img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAavz0GR7AkvP7pPRUqhTVxoB95nCGhxdgTLEhlFyzUYQ5KbYHPQNKr8mVOiuLq06_V9gvHiiJf67ONdsDoow8egjW9K3aSBxECpj4KJuEOYH51cGEGJ047lKL-QMtlHaNk7WDnsqCQamfinH1q3l32-9YyWFNHMidMFGrsWLsBqDgqVp1OFi6PxcgkuqIvFhAvu_5uoSRUJgaoB9nCsq6qIYH0Cp4ViR9RkRr79XhQuLsZJV3fxWy5XG4JaTK2cFH9k20gXAI3M35R',
            'rating' => 4.7,
            'price' => 6200,
            'description' => 'The Gateway to India, a vibrant blend of colonial architecture and seaside glamour.',
        ],
        [
            'name' => 'Varanasi',
            'url' => '/varanasi',
            'img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAPkNlOf-TIzt09DD-yia_SYN-adLBOLBSJXOmoHkW7P4g0K4Wo3_Aip1epCyS2x12w2mky8aXKbNDDAZ2HyXia8hZ7PxhdLp0Z_qX08gZrb3Jb9NwdQZ1QbY7TA154jTwqHi81Z1EIFxMTVI3leIArT0KMWlGzQOLxxex-9OAJk6wRAbDB8YIgtW6vilQ4CR2o1cwVCVbVANVe2OdipJv_71kA8koq-QBh8nJl9BbcfQb_CKEvLnY62Ny1-OrlvOlIp7Uv5cCals5S',
            'rating' => 4.9,
            'price' => 4800,
            'description' => 'The Spiritual Capital, where time stands still on the banks of the sacred Ganges.',
        ],
        [
            'name' => 'Goa',
            'url' => '/goa',
            'img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDzI-K_44CTcwlUa8jwSz7xLkCeO6vt9zkFofx8w2UorcW5G1Umi9LS5jZjpwzn5xdOlOF8sJiba-E8F6QBQczuxObxUqPaoyInLSfxSCyoK7kc57ytHY9Xw0ywElK23A0Yl6ShQsj5qizasTChQlYUfTmHMjsBsKB3Lclet4WQZtZ787wg1lzG542HRUKd7-G8lo-mPeOzO30cydFwB3U9pdX9rxJ6lMH7IKKG63HUgdRcoNshi3b-Ccc8RUDoWuRyPSDiCmRpRucV',
            'rating' => 4.6,
            'price' => 7000,
            'description' => 'The Sunshine State, offering golden beaches, vibrant nightlife, and Portuguese soul.',
        ],
        [
            'name' => 'Jaipur',
            'url' => '/jaipur',
            'img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBuhLeHcUXwoefuxrnUPgSBL9ME-wNLyMmi9o8Dn-M9kjJp26MLKwG_O6ZxrtX9pHwCiBNMK_Cx0MMmxNBCxt18ut4i-hd5c9MyOEAm6MGB_ItH5BBjX3m5TdGFoKBDYlgj7w5gosJQMzf4zOh38CPn7j3TpuIeqXTkowAo0f0tRQq3-zGJRUs0VfsYYq_82V5VV4Z2uLhEQptWuB-BY2Kr4vJ6cYf8WvqafTVgv8FrmcTvmoW6HbiFco0vhBz1tMMYTkKayPyPVsKH',
            'rating' => 4.8,
            'price' => 5200,
            'description' => 'The Pink City, a royal legacy of magnificent forts and ornate palaces.',
        ],
        [
            'name' => 'Manali',
            'url' => '/manali',
            'img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBgWDoyvdBuv_8CoUUisFSVIoaVuZRK7u-45vDWptrfv3_aMQnv2qfFDIUax_XPHcZdS68dIEJBrwPotxzl7cKH8OylatOkHS09YiDaVg0gJ3Gq-AHCwZ6L-xlJylMlQINznVCG--fRiKmhPQVqVd5ghQAyosmjDVQ5LfE1t-VBNKvit7a8ZfM0yU4Ou9t2izIW03xYgLqwyjW0sslHJdO2E5DvDtBkAFMP-V5gywZTvhx9HzCRlP4VAwj6xuoCTdtgV69sHZ-Lhkoi',
            'rating' => 4.7,
            'price' => 4500,
            'description' => 'The High-Altitude Haven, a gateway for adventure and Himalayan serenity.',
        ],
        [
            'name' => 'Kerala',
            'url' => '/kerala',
            'img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAIrbUAAS8BMmFPOmhrhiNo0dCxWSom7HyBXVbFYhW6N6x_-mpmoloqctpnbRpe9AxJ-8gG6S89RQtTYgLyHjyyja-6H3mRfdaXe0WwvCOKNHVeZBSQ0awAQED8De3HC6sL8WJWPeEFG50x8b0qEXmjNHLFSuACrt0qa_ImDLv4JR54ui2lfw0DY8XyR25L50B4cxRfXh79EdZaB0xJMrpd1NIUPfgIJpXKe66_xQsuoVYGJY0vErpZUuWOT8_8O_B1dfeIxfMKhAGA',
            'rating' => 4.9,
            'price' => 6800,
            'description' => "God's Own Country, defined by tranquil backwaters and lush emerald landscapes.",
        ],
        [
            'name' => 'Udaipur',
            'url' => '/all-destinations',
            'img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCVlaZoGKWHT9FY6fCeDu5n4g0rx0dtN4VZSt3v46dkF89_OdF4qEoRhFazTpAAXo9a15552sBgWoli7UGVl7qkDa5YZTrq01xXG28zdKNgMuAgZlYEJDJ6rnCKIGYRHS5OtFth7lN4X13snt2DBlmZi_SGFmC28t8nMnaro9LzM6P8WOJx02_i3SBWD5DjIjsacuUzaXFi7zlgjEDpt676USVHsXz6JCl7d9Zsc8bq8JPUGSzJ_swixYyMJh-I_oAxwdmI5bhzSReY',
            'rating' => 4.9,
            'price' => 7500,
            'description' => "'The City of Lakes', featuring Lake Pichola and breathtaking royal architecture.",
        ],
        [
            'name' => 'Rishikesh',
            'url' => '/all-destinations',
            'img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB9AXBqyoBaScmOil_7DRoCAgGGZQHaNeRzOiA84aRYDkzFMgqasI43EwolUW_-j38M8BbeXfFPWcDr_awjdke_6q7vyPywP4DTpriwFUU5IsHCqKm_5_hHpOVQjqimRE6rHzmhM0sbzZPsazCQgdAXdoTnG163uvU5lUGfMM79GHy8M6xgz8WwirpMdEb-9oppAYWwY-C7yfvyRGwxs1CUryFslgedEyimOLpnha3Qwd4Rx3Z3hiAqtxvbI9OlNMhsiBg1vy9mhgvj',
            'rating' => 4.8,
            'price' => 4200,
            'description' => "'The Yoga Capital', a perfect spiritual retreat and mountain adventure hub.",
        ],
        [
            'name' => 'Hampi',
            'url' => '/all-destinations',
            'img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB63Qxm4202ue8a0HZUfcT-5WwQePMYwdoOA2ypc0dree4Q58TtN3hERZxqONduvrU4wpU6B50PyzXa-QaCrJezzRaCAjINKkmZNlcM-WtppvXK0lethYO4fBfGaBwCTBvQyGTE9j7BPNA_38j3QLS5Wv1MdSDDqWmVtOERIv0K85R8LLpRH6Of7y74bq7zT8oTDlST9IJZN7Rj2CMsfO-m1crlrENVWFT_Ch4GM-Jo3kmCsPEwYecy8u3_gPYO7S7F_t4qhXLY1kiC',
            'rating' => 4.7,
            'price' => 5800,
            'description' => 'UNESCO World Heritage site featuring ancient ruins and bouldering landscapes.',
        ],
        [
            'name' => 'Munnar',
            'url' => '/all-destinations',
            'img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuA2ZFALaZggtBlWUIKpiC4zAWkLvlb_lPxSpwZ9LZD6t5_xOyFRDktm2lk3e4lVMnGvQYhG55sKiDuZxhSt_zMFTguxQKSYksU8ZDCszzqRCq6bRWNX4B950wBHmB0IJ9s94fkJ23dSjTav93_MoSUlb41ufHFCduQqf8Oxb6k1yK495l03iazWp5iVOVq07xdMjvYASy75bOLiV9fDW7rm7gyWGY2lLpgtBO7M7lwOxuspHJt3moR7-k-LfisGS80XKXInn0dLYhjo',
            'rating' => 4.8,
            'price' => 6200,
            'description' => 'Rolling tea plantations and misty hills of the Western Ghats.',
        ],
        [
            'name' => 'Leh-Ladakh',
            'url' => '/all-destinations',
            'img' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD0Uxv9RNZ-xiAUF640v6PdGQF_CfHKZ2jhT4ZBDDc3dtj6qp7nNl5BJM1_QwaoZYhv69_cwymVDCyYR8Jd3nPqz4gNY-v04W5JxmpuMQlQ6ToJcT_CvGV1oBx9Xo6aS06rGcTfyzkfSKIByQUl1DpENC5KCWuAI0W3WA-e6C3mUv4e8662fQ81dHAgQt3njum4w1fGk_hNFa5QEVBIr5YZbHgxZnLqctpiEUFQRDa5sQ-DY07_1BG_01XiMBZVTwXQ-GxqSWMMD2KE',
            'rating' => 4.9,
            'price' => 12000,
            'description' => 'Stark landscapes, high-altitude passes, and pristine blue lakes.',
        ],
    ];

    $filteredDestinations = $allDestinations;

    if (!empty($query)) {
        $filteredDestinations = array_filter($allDestinations, function ($destination) use ($query) {
            return stripos($destination['name'], $query) !== false || stripos($destination['description'], $query) !== false;
        });
    }

    return view('search-results', [
        'destinations' => $filteredDestinations,
        'query' => $query,
        'dates' => $dates,
        'guests' => $guests,
    ]);
});

Route::get('/profile', function () {
    if (!auth()->check()) {
        return redirect('/sign-in');
    }
    $bookings = auth()->user()->bookings()->orderBy('created_at', 'desc')->get();
    return view('user-profile', compact('bookings'));
});

Route::post('/profile/update', [AuthController::class, 'updateProfile']);

Route::get('/packages', function () {
    return view('travel-packages');
});

Route::get('/sign-up', function () {
    if (auth()->check()) {
        return redirect('/profile');
    }
    return view('sign-up');
})->name('register');

Route::post('/sign-up', [AuthController::class, 'register']);

Route::get('/sign-in', function () {
    if (auth()->check()) {
        return redirect('/profile');
    }
    return view('sign-in');
})->name('login');

Route::post('/sign-in', [AuthController::class, 'login']);
Route::post('/sign-out', [AuthController::class, 'logout'])->name('logout');
Route::get('/sign-out', [AuthController::class, 'logout']); // Also allow GET for convenience

Route::get('/about-us', function () {
    return view('about-us');
});

Route::get('/stays', function () {
    return view('stays');
});

Route::get('/checkout', function () {
    if (!auth()->check()) {
        session(['url.intended' => request()->fullUrl()]);
        return redirect()->route('login');
    }
    return view('checkout');
});

Route::post('/checkout', [BookingController::class, 'store']);

Route::get('/blog', function () {
    return view('blog');
});

Route::get('/careers', function () {
    return view('careers');
});

Route::get('/developer', function () {
    return view('developer');
});
