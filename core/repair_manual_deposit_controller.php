<?php
/**
 * Repair the admin manual-deposit-method controller and routes.
 *
 * Run from:
 *   /home/veltrio1/domains/veltrioncapital.co.za/public_html/core
 *
 * This script:
 *  - backs up every file it changes;
 *  - disables the ManualDeposit module status (if modules_statuses.json exists);
 *  - creates/replaces the plain PHP controller;
 *  - adds the controller import and routes without replacing other routes.
 */

$root = __DIR__;
chdir($root);

function backupFile(string $path): void
{
    if (is_file($path)) {
        $backup = $path . '.bak-' . date('Ymd-His');
        if (!copy($path, $backup)) {
            throw new RuntimeException("Could not create backup: {$backup}");
        }
        echo "Backup created: {$backup}\n";
    }
}

function writeAtomically(string $path, string $contents): void
{
    $directory = dirname($path);
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        throw new RuntimeException("Could not create directory: {$directory}");
    }

    $temporary = $path . '.tmp-' . getmypid();
    if (file_put_contents($temporary, $contents, LOCK_EX) === false) {
        throw new RuntimeException("Could not write temporary file: {$temporary}");
    }

    if (!rename($temporary, $path)) {
        @unlink($temporary);
        throw new RuntimeException("Could not replace file: {$path}");
    }
}

try {
    echo "Working directory: {$root}\n";

    // 1. Disable the ManualDeposit module, but preserve every other status.
    $statusFile = $root . '/modules_statuses.json';
    if (is_file($statusFile)) {
        $rawStatuses = file_get_contents($statusFile);
        $statuses = json_decode($rawStatuses, true);

        if (!is_array($statuses) || json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException(
                "modules_statuses.json contains invalid JSON. It was not changed. Error: " .
                json_last_error_msg()
            );
        }

        $statuses['ManualDeposit'] = false;
        $encodedStatuses = json_encode(
            $statuses,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
        );

        if ($encodedStatuses === false) {
            throw new RuntimeException('Could not encode modules_statuses.json.');
        }

        backupFile($statusFile);
        writeAtomically($statusFile, $encodedStatuses . PHP_EOL);
        echo "ManualDeposit disabled in modules_statuses.json\n";
    } else {
        echo "Notice: modules_statuses.json was not found; skipped module status change.\n";
    }

    // 2. Create the plain PHP controller.
    $controllerPath = $root . '/app/Http/Controllers/Admin/ManualDepositMethodController.php';

    $controllerCode = <<<'CONTROLLER'
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ManualDepositMethod;
use Illuminate\Http\Request;

class ManualDepositMethodController extends Controller
{
    private function getCurrencies()
    {
        if (class_exists(\App\Models\Currency::class)) {
            return \App\Models\Currency::all()->toArray();
        }

        return [
            ['currency_code' => 'USD', 'currency_name' => 'US Dollar'],
            ['currency_code' => 'EUR', 'currency_name' => 'Euro'],
            ['currency_code' => 'GBP', 'currency_name' => 'British Pound'],
            ['currency_code' => 'ZAR', 'currency_name' => 'South African Rand'],
            ['currency_code' => 'NGN', 'currency_name' => 'Nigerian Naira'],
            ['currency_code' => 'BTC', 'currency_name' => 'Bitcoin'],
            ['currency_code' => 'ETH', 'currency_name' => 'Ethereum'],
            ['currency_code' => 'USDT', 'currency_name' => 'Tether (USDT)'],
            ['currency_code' => 'USDC', 'currency_name' => 'USD Coin (USDC)'],
            ['currency_code' => 'BNB', 'currency_name' => 'BNB'],
            ['currency_code' => 'SOL', 'currency_name' => 'Solana'],
            ['currency_code' => 'TRX', 'currency_name' => 'TRON'],
        ];
    }

    public function index()
    {
        $page_title = 'Manual Deposit Methods';
        $methods = ManualDepositMethod::where('class', 'manual')
            ->orderBy('id', 'DESC')
            ->get();

        return view()->file(
            base_path('Modules/ManualDeposit/Resources/views/admin/deposit-methods/index.blade.php'),
            compact('page_title', 'methods')
        );
    }

    public function addNew()
    {
        $page_title = 'Add New Manual Deposit Method';
        $currencies = $this->getCurrencies();

        return view()->file(
            base_path('Modules/ManualDeposit/Resources/views/admin/deposit-methods/new.blade.php'),
            compact('page_title', 'currencies')
        );
    }

    public function addNewValidate(Request $request)
    {
        if (!session()->has('type')) {
            $request->validate([
                'type' => 'required|in:crypto,bank,others',
            ]);

            session()->put('type', $request->type);

            return redirect()->route('admin.deposit-method.new');
        }

        $type = session()->get('type');

        $rules = [
            'name' => 'required|string|max:255',
            'min_amount' => 'required|numeric|min:0',
            'max_amount' => 'required|numeric|gte:min_amount',
            'currency' => 'required|string|max:50',
            'charge' => 'required|numeric|min:0',
            'charge_type' => 'required|in:percent,fixed',
            'payment_instruction' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ];

        if ($type === 'crypto') {
            $rules['wallet_address'] = 'required|string|max:255';
            $rules['network_type'] = 'required|string|max:100';
        } elseif ($type === 'bank') {
            $rules['bank_name'] = 'required|string|max:255';
            $rules['account_name'] = 'required|string|max:255';
            $rules['account_no'] = 'required|string|max:100';
            $rules['bank_code'] = 'nullable|string|max:100';
            $rules['sort_code'] = 'nullable|string|max:100';
        }

        $request->validate($rules);

        $method = new ManualDepositMethod();
        $method->name = $request->name;
        $method->class = 'manual';
        $method->type = $type;
        $method->status = 'active';
        $method->min_amount = $request->min_amount;
        $method->max_amount = $request->max_amount;
        $method->charge = $request->charge;
        $method->charge_type = $request->charge_type;
        $method->currency = $request->currency;
        $method->payment_instruction = $request->payment_instruction;

        if ($type === 'crypto') {
            $method->wallet_address = $request->wallet_address;
            $method->network_type = $request->network_type;
        } elseif ($type === 'bank') {
            $method->bank_name = $request->bank_name;
            $method->account_name = $request->account_name;
            $method->account_no = $request->account_no;
            $method->bank_code = $request->bank_code;
            $method->sort_code = $request->sort_code;
        }

        if ($request->hasFile('logo')) {
            $method->logo = uploadImage($request->file('logo'), 'deposit-methods');
        } else {
            $method->logo = 'default.png';
        }

        $method->save();
        session()->forget('type');

        return redirect()
            ->route('admin.deposit-method.index')
            ->with('success', 'Manual deposit method added successfully');
    }

    public function cancel()
    {
        session()->forget('type');

        return redirect()->route('admin.deposit-method.new');
    }

    public function editMethod($id)
    {
        $method = ManualDepositMethod::findOrFail($id);
        $page_title = 'Edit ' . $method->name;
        $currencies = $this->getCurrencies();

        return view()->file(
            base_path('Modules/ManualDeposit/Resources/views/admin/deposit-methods/edit.blade.php'),
            compact('page_title', 'method', 'currencies')
        );
    }

    public function editMethodValidate(Request $request)
    {
        $method = ManualDepositMethod::findOrFail($request->id);
        $type = $method->type;

        $rules = [
            'id' => 'required|integer',
            'name' => 'required|string|max:255',
            'min_amount' => 'required|numeric|min:0',
            'max_amount' => 'required|numeric|gte:min_amount',
            'currency' => 'required|string|max:50',
            'charge' => 'required|numeric|min:0',
            'charge_type' => 'required|in:percent,fixed',
            'payment_instruction' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ];

        if ($type === 'crypto') {
            $rules['wallet_address'] = 'required|string|max:255';
            $rules['network_type'] = 'required|string|max:100';
        } elseif ($type === 'bank') {
            $rules['bank_name'] = 'required|string|max:255';
            $rules['account_name'] = 'required|string|max:255';
            $rules['account_no'] = 'required|string|max:100';
            $rules['bank_code'] = 'nullable|string|max:100';
            $rules['sort_code'] = 'nullable|string|max:100';
        }

        $request->validate($rules);

        $method->name = $request->name;
        $method->min_amount = $request->min_amount;
        $method->max_amount = $request->max_amount;
        $method->charge = $request->charge;
        $method->charge_type = $request->charge_type;
        $method->currency = $request->currency;
        $method->payment_instruction = $request->payment_instruction;
        $method->status = $request->status;

        if ($type === 'crypto') {
            $method->wallet_address = $request->wallet_address;
            $method->network_type = $request->network_type;
        } elseif ($type === 'bank') {
            $method->bank_name = $request->bank_name;
            $method->account_name = $request->account_name;
            $method->account_no = $request->account_no;
            $method->bank_code = $request->bank_code;
            $method->sort_code = $request->sort_code;
        }

        if ($request->hasFile('logo')) {
            $method->logo = uploadImage($request->file('logo'), 'deposit-methods');
        }

        $method->save();

        return redirect()
            ->route('admin.deposit-method.index')
            ->with('success', 'Deposit method updated successfully');
    }

    public function enable($id)
    {
        $method = ManualDepositMethod::findOrFail($id);
        $method->status = 'active';
        $method->save();

        return back()->with('success', 'Deposit method enabled successfully');
    }

    public function disable($id)
    {
        $method = ManualDepositMethod::findOrFail($id);
        $method->status = 'inactive';
        $method->save();

        return back()->with('success', 'Deposit method disabled successfully');
    }

    public function delete($id)
    {
        $method = ManualDepositMethod::findOrFail($id);
        $method->delete();

        return redirect()
            ->route('admin.deposit-method.index')
            ->with('success', 'Deposit method deleted successfully');
    }
}
CONTROLLER;

    backupFile($controllerPath);
    writeAtomically($controllerPath, $controllerCode . PHP_EOL);
    echo "Created/updated app/Http/Controllers/Admin/ManualDepositMethodController.php\n";

    // 3. Add the controller import and route group to routes/admin.php.
    $routesPath = $root . '/routes/admin.php';

    if (!is_file($routesPath)) {
        throw new RuntimeException('routes/admin.php was not found. No routes were changed.');
    }

    $routes = file_get_contents($routesPath);
    if ($routes === false) {
        throw new RuntimeException('Could not read routes/admin.php.');
    }

    // Add the import if it is not already present.
    if (strpos($routes, 'use App\\Http\\Controllers\\Admin\\ManualDepositMethodController;') === false) {
        $importAnchor = 'use Illuminate\\Support\\Facades\\Route;';
        if (strpos($routes, $importAnchor) === false) {
            throw new RuntimeException(
                'Could not find the Route facade import in routes/admin.php; routes were not changed.'
            );
        }

        $routes = str_replace(
            $importAnchor,
            $importAnchor . "\nuse App\\Http\\Controllers\\Admin\\ManualDepositMethodController;",
            $routes
        );
        echo "Added ManualDepositMethodController import\n";
    } else {
        echo "Controller import already exists\n";
    }

    // Add routes inside the existing authenticated admin group, immediately after dashboard.
    if (strpos($routes, "Route::prefix('deposit-method')") === false) {
        $routeGroup = <<<'ROUTES'

    // Manual Deposit Methods
    Route::prefix('deposit-method')->name('deposit-method.')->group(function () {
        Route::get('/', [ManualDepositMethodController::class, 'index'])->name('index');
        Route::get('/new', [ManualDepositMethodController::class, 'addNew'])->name('new');
        Route::post('/new/validate', [ManualDepositMethodController::class, 'addNewValidate'])->name('new.validate');
        Route::post('/cancel', [ManualDepositMethodController::class, 'cancel'])->name('cancel');
        Route::get('/edit/{id}', [ManualDepositMethodController::class, 'editMethod'])->name('edit-method');
        Route::post('/edit/validate', [ManualDepositMethodController::class, 'editMethodValidate'])->name('edit-method.validate');
        Route::post('/enable/{id}', [ManualDepositMethodController::class, 'enable'])->name('enable');
        Route::post('/disable/{id}', [ManualDepositMethodController::class, 'disable'])->name('disable');
        Route::post('/delete/{id}', [ManualDepositMethodController::class, 'delete'])->name('delete');
    });

ROUTES;

        $dashboardPattern = "/(Route::get\\(['\"]dashboard['\"],\\s*\\[AdminDashboardController::class,\\s*'dashboard'\\]\\)->name\\(['\"]dashboard['\"]\\);[^\\r\\n]*)/";
        $updatedRoutes = preg_replace_callback(
            $dashboardPattern,
            static function ($matches) use ($routeGroup) {
                return $matches[1] . "\n" . $routeGroup;
            },
            $routes,
            1,
            $replacementCount
        );

        if ($updatedRoutes === null || $replacementCount !== 1) {
            throw new RuntimeException(
                "Could not find the dashboard route to anchor the manual-deposit routes. routes/admin.php was not changed."
            );
        }

        $routes = $updatedRoutes;
        echo "Added admin.deposit-method.* routes inside the existing admin-authenticated route group\n";
    } else {
        echo "Manual deposit method route group already exists; no duplicate routes added\n";
    }

    backupFile($routesPath);
    writeAtomically($routesPath, $routes);
    echo "Updated routes/admin.php\n";

    echo "\nAll requested file changes completed.\n";
    echo "Next, run the syntax/cache checks shown in the instructions.\n";
} catch (Throwable $exception) {
    fwrite(STDERR, "\nERROR: " . $exception->getMessage() . "\n");
    exit(1);
}
