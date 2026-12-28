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
