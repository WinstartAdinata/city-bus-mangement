<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentMethod\StorePaymentMethodRequest;
use App\Http\Requests\PaymentMethod\UpdatePaymentMethodRequest;
use App\Models\PaymentMethod;
use App\Services\PaymentMethod\CreatePaymentMethodService;
use App\Services\PaymentMethod\DeletePaymentMethodService;
use App\Services\PaymentMethod\GetPaymentMethodListService;
use App\Services\PaymentMethod\UpdatePaymentMethodService;

class PaymentMethodController extends Controller
{
    public function index(GetPaymentMethodListService $service)
    {
        $paymentMethods = $service->execute();

        return view('payment-methods.index', compact('paymentMethods'));
    }

    public function create()
    {
        return view('payment-methods.create');
    }

    public function store(
        StorePaymentMethodRequest $request,
        CreatePaymentMethodService $service
    ) {
        $service->execute($request->validated());

        return redirect()->route('payment-methods.index')
            ->with('success', __('messages.payment_method.created'));
    }

    public function edit(PaymentMethod $paymentMethod)
    {
        return view('payment-methods.edit', compact('paymentMethod'));
    }

    public function update(
        UpdatePaymentMethodRequest $request,
        PaymentMethod $paymentMethod,
        UpdatePaymentMethodService $service
    ) {
        $service->execute($paymentMethod, $request->validated());

        return redirect()->route('payment-methods.index')
            ->with('success', __('messages.payment_method.updated'));
    }

    public function destroy(
        PaymentMethod $paymentMethod,
        DeletePaymentMethodService $service
    ) {
        if (!$service->execute($paymentMethod)) {
            return redirect()->route('payment-methods.index')
                ->with('error', __('messages.payment_method.delete_failed'));
        }

        return redirect()->route('payment-methods.index')
            ->with('success', __('messages.payment_method.deleted'));
    }
}
