<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RepairTicket;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TicketStatusController extends Controller
{
    public const STATUSES = ['Pending', 'Diagnosing', 'In Progress', 'Completed', 'Released'];

    // R2 (job queue) + R3 (search by customer / ticket number / serial, filter by status)
    public function index(Request $request)
    {
        $query = RepairTicket::with(['device.customer', 'technician'])->orderBy('id', 'desc');

        $search = trim((string) $request->input('search', ''));
        if ($search !== '') {
            $query->where(function ($w) use ($search) {
                $w->where('ticket_number', 'like', "%{$search}%")
                  ->orWhereHas('device', function ($d) use ($search) {
                      $d->where('serial_number', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($c) use ($search) {
                            $c->where('full_name', 'like', "%{$search}%");
                        });
                  });
            });
        }

        $status = $request->input('status');
        if ($status && in_array($status, self::STATUSES, true)) {
            $query->where('status', $status);
        }

        return view('admin.tickets.index', [
            'tickets'  => $query->get(),
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(Request $request, RepairTicket $ticket)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
        ]);

        $ticket->status = $data['status'];
        if (in_array($data['status'], ['Completed', 'Released'], true)) {
            // first time the ticket is finished: record the date
            $ticket->completed_date = $ticket->completed_date ?: now()->toDateString();
        } else {
            // moved back to an open status: it is no longer completed
            $ticket->completed_date = null;
        }
        $ticket->save();

        return redirect()->route('admin.tickets.index')
            ->with('success', "Ticket {$ticket->ticket_number} is now {$ticket->status}.");
    }
}
