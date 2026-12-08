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
            'device_type'          => 'required|in:Cellphone / Smartphone,Tablet / iPad,Laptop,Desktop,All-in-One,Tech Gear / Accessory',
            'brand_model'          => 'required|string|max:100',
            'serial_number'        => 'required|string|max:100',
            'accessories_included' => 'nullable|string|max:255',
            'issue_description'    => 'required|string|min:10|max:1000',
        ], [
            'contact_number.regex' => 'Enter a valid contact number (digits, spaces, + or -).',
            'issue_description.min' => 'Please describe the problem in at least 10 characters.',
        ]);

        // Split "Brand Model" (e.g., "Infinix Note 30 5G" -> brand: "Infinix", model: "Note 30 5G")
        $parts = preg_split('/\s+/', trim($data['brand_model']), 2);
        $brand = $parts[0];
        $model = $parts[1] ?? $parts[0];

        $issueText = $data['issue_description'];
        if (!empty($data['accessories_included'])) {
            $issueText .= "\n[Accessories Included: " . $data['accessories_included'] . ']';
        }

        // If ANY step inside this function fails, all of it is rolled back.
        $ticket = DB::transaction(function () use ($data, $brand, $model, $issueText) {
            $customer = Customer::create([
                'full_name' => $data['name'],
                'phone'     => $data['contact_number'],
                'email'     => $data['email'] ?? null,
            ]);

            $device = Device::create([
                'customer_id'   => $customer->getKey(),
                'device_type'   => $data['device_type'],
                'brand'         => $brand,
                'model'         => $model,
                'serial_number' => $data['serial_number'],
            ]);

            $nextNumber = str_pad((string) (RepairTicket::max('id') + 1), 3, '0', STR_PAD_LEFT);

            return RepairTicket::create([
                'ticket_number'     => 'TF-' . now()->year . '-' . $nextNumber,
                'device_id'         => $device->getKey(),
                'issue_description' => $issueText,
                'status'            => 'Pending',
                'estimated_cost'    => 0,
                'received_date'     => now()->toDateString(),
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
            ->with('success', 'Your repair request was saved. Your ticket number is ' . $ticket->ticket_number . '.');
    }

    // GET /status/{id} : show the saved ticket with its related data
    public function show($id)
    {
        $ticket = RepairTicket::with('device.customer')->findOrFail($id);

        return view('request.status', compact('ticket'));
    }
}
