<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UpgradeController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\TiktokOrderVipController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Ghi đè route mặc định của Breeze
Route::get('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'show'])->name('register');
Route::post('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'perform']);

Route::get('/', [HomeController::class, 'index']);
Route::post('/submit', [HomeController::class, 'submit'])->name('submit'); // ✅ phải có .name('submit')

// nap tien
Route::middleware(['web'])->group(function () {
    Route::get('/upgrade', [UpgradeController::class, 'index'])->name('upgrade');
    Route::post('/upgrade', [UpgradeController::class, 'store'])
        ->middleware('auth') // nạp tiền cần đăng nhập
        ->name('upgrade.store');
    Route::get('/upgrade/history', [UpgradeController::class, 'history'])->name('upgrade.history');
});

Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])
    ->whereIn('provider', ['google','facebook'])
    ->name('social.redirect');

Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])
    ->whereIn('provider', ['google','facebook'])
    ->name('social.callback');

Route::middleware(['auth'])->group(function () {
    Route::get('/orders/vip/create', [TiktokOrderVipController::class, 'create'])->name('tiktok-orders-vip.create');
    Route::post('/orders/vip', [TiktokOrderVipController::class, 'store'])->name('tiktok-orders-vip.store');
});

Route::get('/orders/vip/history', [\App\Http\Controllers\TiktokOrderVipController::class, 'history'])
    ->name('tiktok-orders-vip.history')
    ->middleware('auth');





Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
});
Route::get('/faq', function () {
    return view('faq');
})->name('faq');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');
require __DIR__ . '/auth.php';




Route::get('/logs/mkt', function (Request $request) {
    $path = storage_path('logs/mkt.log');

    if (!File::exists($path)) {
        abort(404, 'Log file not found.');
    }

    // Xem cuối N dòng (mặc định 500, giới hạn tối đa 5000)
    $lines = (int) $request->query('lines', 500);
    $lines = max(1, min($lines, 5000));

    $content = tailFile($path, $lines);

    return response($content, 200, [
        'Content-Type'  => 'text/plain; charset=utf-8',
        'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
    ]);
});

/**
 * Đọc “đuôi” file log hiệu quả (không load toàn bộ file vào RAM).
 */
function tailFile(string $filepath, int $lines = 500): string
{
    $f = new SplFileObject($filepath, 'r');
    $f->seek(PHP_INT_MAX); // nhảy tới EOF

    $buffer = [];
    $lineCount = 0;

    // duyệt ngược từ cuối file
    for ($pos = $f->key(); $pos >= 0 && $lineCount < $lines; $pos--) {
        $f->seek($pos);
        $line = rtrim($f->current(), "\r\n");
        if ($line !== '' || $pos === 0) {
            array_unshift($buffer, $line);
            $lineCount++;
        }
    }

    // Nếu file có ít dòng hơn yêu cầu, đọc hết
    return implode(PHP_EOL, $buffer) . PHP_EOL;
}