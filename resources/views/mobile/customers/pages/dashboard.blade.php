<x-layouts.customers.mobile.app-layout title="Customers">

    <div class="card-header py-3 font-weight-bold text-primary">
        {{ __('customer.page.header.index') }}{{ auth()->guard('customer')->user()->name }}
    </div>
    <div class="card-body col-lg-8">
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>{{ __('customer.label.paket') }}</strong>
                {{ $customer->paket->name ?? 'No Data' }}
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>{{ __('customer.label.bill') }}</strong>
                <strong>@moneyIDR($customer->paket->price)</strong> / bulan
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12 mb-3">
            <div class="form-group">
                <strong>{{ __('customer.page.label.due-date') }}</strong>
                {{ $customer->activation_date ?? 'No Data' }}
            </div>
        </div>


        <strong>{{ __('customer.page.label.bill-not-payed') }}</strong>{{ $billings->count() }} {{ __(' tagihan') }}

        <table cellspacing="0" class="table">
            <tr>
                <th>{{ __('customer.table.no') }}</th>
                <th>{{ __('billing.table.periode') }}</th>
                <th>{{ __('billing.table.paket-name') }}</th>
                <th>{{ __('billing.table.paket-price') }}</th>
                <th width="180px">{{ __('billing.table.action') }}</th>
            </tr>
            @foreach ($billings as $billing)
            <tr>
                <td></td>
                <td>{{ $billing->billing_periode->name }}</td>
                <td>{{ $billing->paket_name }}</td>
                <td>@moneyIDR($billing->paket_price)</td>
                <td class="d-flex items-center justify-content">
                    <a href="{{ route('customer.payment.show', $billing->id) }}" class="btn btn-success">
                        Lihat
                    </a>
                </td>
            </tr>
            @endforeach
            <tr>
                <td></td>
                <td></td>
                <td><strong>Total</strong></td>
                <td><strong>@moneyIDR($billings->sum('paket_price'))</strong></td>
            </tr>
        </table>
    </div>

</x-layouts.customers.mobile.app-layout>