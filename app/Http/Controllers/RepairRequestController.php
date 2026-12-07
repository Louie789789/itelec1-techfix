<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Device;
use App\Models\RepairTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RepairRequestController extends Controller
{
    // GET /request : show the form
    public function create()
    {
        return view('request.create');
    }

    // POST /request : validate, then save three tables in one transaction
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                 => 'required|string|max:100',
            'contact_number'       => ['required', 'regex:/^[0-9+\-\s]{7,15}$/'],
            'email'                => 'nullable|email|max:150',
            'device_type'          => 'required|in:Laptop,Desktop,All-in-One',
            'brand_model'          => 'required|string|max:100',
            'serial_number'        => 'required|string|max:100',
            'accessories_included' => 'nullable|string|max:255',
            'issue_description'    => 'required|string|min:10|max:1000',
        ], [
            'contact_number.regex' => 'Enter a valid contact number (digits, spaces, + or -).',
            'issue_description.min' => 'Please describe the problem in at least 10 characters.',
        ]);

        // If ANY step inside this function fails, all of it is rolled back.
        $ticket = DB::transaction(function () use ($data) {
            $customer = Customer::create([
                'name'           => $data['name'],
                'contact_number' => $data['contact_number'],
                'email'          => $data['email'] ?? null,
            ]);

            $device = Device::create([
                'customer_id'          => $customer->getKey(),
                'device_type'          => $data['device_type'],
                'brand_model'          => $data['brand_model'],
                'serial_number'        => $data['serial_number'],
                'accessories_included' => $data['accessories_included'] ?? null,
            ]);

            return RepairTicket::create([
                'device_id'         => $device->getKey(),
                'issue_description' => $data['issue_description'],
                'repair_status'     => 'Pending',
                'total_cost'        => 0,
                'date_received'     => now(),
            ]);
        });

        // Session use #2: remember the ticket and the visitor's name
        session([
            'last_ticket_id' => $ticket->getKey(),
            'visitor_name'   => $data['name'],
        ]);

        // Session use #1: flash message (shown once after the redirect)
        return redirect()
            ->route('request.status', $ticket->getKey())
            ->with('success', 'Your repair request was saved. Your ticket number is #' . $ticket->getKey() . '.');
    }

    // GET /status/{id} : show the saved ticket with its related data
    public function show($id)
    {
        $ticket = RepairTicket::with('device.customer')->findOrFail($id);

        return view('request.status', compact('ticket'));
    }
}