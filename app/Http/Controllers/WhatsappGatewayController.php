<?php

namespace App\Http\Controllers;

use App\Models\WhatsappGateway\WhatsappGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\WhatsappGateway\WhatsappNumber;
use App\Services\WhatsappMessageService;

class WhatsappGatewayController extends Controller
{
    private WhatsappMessageService $messageService;
    public function __construct()
    {
        $this->messageService = app(WhatsappMessageService::class);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $gateway = WhatsappGateway::where('slug', 'gateway')->first();

        //  return dd($gateway->whatsapp_number->number);
        return view('whatsapp_gateways.gateways.index', compact('gateway'));
    }

    public function edit_gateway(WhatsappGateway $whatsappgateway)
    {

        return view('whatsapp_gateways.gateways.edit_gateway', [
            'data' => $whatsappgateway
        ]);
    }

    public function edit_number(WhatsappGateway $whatsappgateway)
    {
        // $numbers =  WhatsappNumber::where('disabled', false)->get()->pluck('namenumber', 'id');
        $numbers =  WhatsappNumber::where('disabled', false)->get();
        return view('whatsapp_gateways.gateways.edit_number', [
            'data' => $whatsappgateway,
            'numbers' => $numbers
        ]);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update_number(Request $request, WhatsappGateway $whatsappgateway)
    {
        //return dd($request->gateway);
        if ($request->gateway == 'false') {

            $this->validate(
                $request,
                [
                    'country_code' => 'required|numeric',
                    'remaining_day'          => 'numeric|min:1|max:10',
                    'default_number' => 'required',
                ]
            );

            $gateway_status = false;
        } else {
            $gateway_status = true;
        }

        $whatsappgateway->disabled = $gateway_status;
        $whatsappgateway->country_code = strip_tags($request->input('country_code'));
        $whatsappgateway->remaining_day = $request->input('remaining_day');
        $whatsappgateway->schedule_time = $request->input('schedule_time');
        $whatsappgateway->whatsapp_number_id = $request->input('default_number');
        //$whatsappgateway->whatsapp_number_id = $request->input('default_number');
        $whatsappgateway->description = $request->input('description');
        $whatsappgateway->save();
        //  if ($request->input('default_number')) {
        //      $default_number = $whatsappgateway->whatsapp_number->name . ' - ' . $whatsappgateway->whatsapp_number->number;
        //  } else {
        //      $default_number = trans('whatsapp.status.not-set');
        //  }
        return redirect()->route('whatsappgateway.index')
            ->with('success', trans('whatsapp.gateway.notify.update-success'));
    }

    public function update_gateway(Request $request, WhatsappGateway $whatsappgateway)
    {
        $this->validate(
            $request,
            [
                'url_callback' => 'required|url',
                'api_key'          => 'required',
                'cert_file'          => 'required',
            ]
        );

        $whatsappgateway->url_callback = $request->input('url_callback');
        $whatsappgateway->api_key = $request->input('api_key');
        $whatsappgateway->cert_file = $request->input('cert_file');
        $whatsappgateway->save();
        return redirect()->route('whatsappgateway.index')
            ->with('success', trans('whatsapp.gateway.notify.update-success'));
    }

    public function test_gateway(Request $request, WhatsappGateway $whatsappgateway)
    {
        if (!$whatsappgateway->disabled) {
            $this->validate(
                $request,
                [
                    'test_number' => 'required|numeric',
                ]
            );
		    $receive_number = $request->input('test_number');
            if (substr($request->input('test_number'), 0, 1) == '0') {
                $receive_number = preg_replace('/^0?/', $whatsappgateway->country_code, $request->input('test_number'));
            }
            $this->messageService->test_gateway($receive_number, $whatsappgateway->whatsapp_number->number);

            return redirect()->route('whatsappgateway.index')
                ->with('success', trans('whatsapp.gateway.notify.test-success'));
        }
        // return dd($whatsappgateway->whatsapp_number->number);
        //return dd($request->input('test_number'));
        else {
            return redirect()->route('whatsappgateway.index')
                ->with('error', trans('whatsapp.gateway.notify.test-error'));
        }
    }
}
