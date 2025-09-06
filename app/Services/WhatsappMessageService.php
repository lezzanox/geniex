<?php

namespace App\Services;

use App\Jobs\SendWhatsappJob;
use App\Models\Billing\AccountBank;
use Illuminate\Support\Carbon;

use App\Models\WhatsappGateway\WhatsappNumber;
use App\Models\WhatsappGateway\WhatsappGateway;
use App\Models\WhatsappGateway\WhatsappMessage;
use App\Helpers\ACSRequest;
use App\Models\Bank;
use App\Models\Customer;
use App\Models\Receipt;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class WhatsappMessageService
{
    /**
     * Chesk status wa gateway
     * return false = enable, return true = disable
     */
    public function getGateway()
    {
        $gateway = WhatsappGateway::where('slug', 'gateway')
            ->where('disabled', false)
            ->first();
        if ($gateway && $gateway->whatsapp_number->disabled == false) {
            return $gateway;
        }
    }

    public function getMessage($incoming_message)
    {
        $message = WhatsappMessage::where('incoming_message', $incoming_message)
            ->where('disabled', false)
            ->where('default', false)
            ->first();
        // ->first();
        return $message;
    }

    public function getAccountBank()
    {
        $account_banks_text = '';
        $account_banks = Bank::where('disabled', false)
            ->get();

        if (count($account_banks)) {
            $i = 0;
            foreach ($account_banks as $account_bank) {
                $i++;
                $account_banks_text .= $i . '. ' . $account_bank->bank . ' - ' . $account_bank->account_number . ' - ' . $account_bank->account_name . '%0a';
            }
        }
        return $account_banks_text;
    }

    public function getDefaultMessage($slug)
    {
        $message = WhatsappMessage::where('slug', $slug)
            ->where('disabled', false)
            ->where('default', true)
            ->value('reply_message');
        return $message;
    }
    public function getCustomer($customer_number)
    {
        return Customer::where('contact', $customer_number)
            ->first();
    }


    /**Payment Paket
     * Unpayment Paket
     * 
     */
    public function payment_paket($billing, $action)
    {
        $gateway = $this->getGateway();
        $customer_contact = $billing->customer->contact;
        if ($gateway && $customer_contact) {
            $full_name = $billing->customer->name;
            $replace = [
                '%name%' =>  $full_name,
                '%address%' => $billing->customer->address,
                '%customer_id%' => $billing->customer->customer_id,
                '%billing_number%' =>  $billing->billing_number,
            ];
            $billing_periode = Carbon::parse($billing->customer->activation_date)->format('d') . ' ' . $billing->billing_periode->name;

            if ($action == 'transfer' || $action == 'cash') {
                $message = $this->getDefaultMessage('payment');
                $receipt = Receipt::where('id', $billing->receipt_id)->first();
                if ($receipt) {
                    $replace['%paket%'] = $receipt->paket_name;
                    $replace['%periode%'] = $billing_periode . ' - ' . Carbon::parse($billing_periode)->subDay()->addMonthsNoOverflow(1)->format('d F Y');
                    $replace['%bill%'] = 'Rp.' . number_format($receipt->paket_price, 2);
                    $replace['%payment_time%'] = Carbon::parse($receipt->payment_time)->format('d F Y H:i:s');
                    $replace['%teller%'] =  $receipt->teller_name;
                    if ($action == 'transfer') {
                        $replace['%payment_methode%'] = $receipt->payment_methode . ' ' . $receipt->bank_name . ' - ' . $receipt->account_name . ' - ' . $receipt->account_number;
                    } else {
                        $replace['%payment_methode%'] = $receipt->payment_methode;
                    }
                }
            } else if ($action == 'paylater') {
                $message = $this->getDefaultMessage('paylater');
                $replace['%paket%'] = $billing->paket_name;
                $replace['%periode%'] = $billing_periode . ' - ' . Carbon::parse($billing_periode)->subDay()->addMonthsNoOverflow(1)->format('d F Y');
                $replace['%bill%'] = 'Rp.' . number_format($billing->paket_price, 2);
                $replace['%teller%'] =  $billing->teller_name;
                $replace['%payment_methode%'] = 'Pay Later';
                $replace['%paylater%'] = Carbon::parse($billing->pay_later)->format('d F Y');
            } else if ($action == 'unpayment') {
                $replace['%bill%'] = 'Rp.' . number_format($billing->paket_price, 2);
                $message = $this->getDefaultMessage('unpayment');
            }
            if ($message) {
                $host = $gateway->url_callback;
                $certfile = $gateway->cert_file;
                $client = new Client();

                define("read_timeout", \GuzzleHttp\RequestOptions::READ_TIMEOUT);
                try {
                    $client = new Client();
                    $client->request('GET', $host, ['verify' => $certfile]);
                    $message = str_replace(array_keys($replace), $replace, $message);
                    //dispatch(new SendWhatsappJob($customer_contact, $gateway->whatsapp_number->number, $message))->onQueue('default');
                    dispatch(new SendWhatsappJob($customer_contact, $gateway, $message))->onQueue('default');
                } catch (RequestException $e) {
                    //Access the message or other type of errors and react to them
                    return;
                }
            }
        }
    }


    //================================Manual send by admin=======================================
    public function broadcast_message($message)
    {
    }

    public function test_gateway($receive_number, $gateway_number)
    {

        $message =  'Congrulation!! Test message from Customer Management WA Gateway';
        dispatch(new SendWhatsappJob($receive_number, $gateway_number, $message))->onQueue('default');
    }
}
