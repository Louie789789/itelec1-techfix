<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RepairTicket;
use App\Models\Technician;
use App\Models\TicketItem;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TicketManageController extends Controller
{
    // R4: technician diagnosis form
    public function edit(RepairTicket $ticket)
    {
        $ticket->load(['device.customer', 'technician']);

        return view('admin.tickets.edit', [
            'ticket'      => $ticket,
            'technicians' => Technician::orderBy('name')->get(),
            'statuses'    => TicketStatusController::STATUSES,
            'items'       => TicketItem::where('ticket_id', $ticket->id)->orderBy('id')->get(),
        ]);
    }

    public function update(Request $request, RepairTicket $ticket)
    {
        $data = $request->validate([
            'technician_id'   => ['nullable', 'exists:technicians,id'],
            'status'          => ['required', Rule::in(TicketStatusController::STATUSES)],
            'diagnosis_notes' => ['nullable', 'string', 'max:2000'],
            'estimated_cost'  => ['nullable', 'numeric', 'min:0', 'max:9999999'],
        ]);

        $hasItems = TicketItem::where('ticket_id', $ticket->id)->exists();

        $ticket->technician_id   = $data['technician_id'] ?: null;
        $ticket->status          = $data['status'];
        $ticket->diagnosis_notes = $data['diagnosis_notes'] ?? null;
        if (!$hasItems) {
            $ticket->estimated_cost = $data['estimated_cost'] ?? 0;
        }
        if (in_array($data['status'], ['Completed', 'Released'], true)) {
            // first time the ticket is finished: record the date
            $ticket->completed_date = $ticket->completed_date ?: now()->toDateString();
        } else {
            // moved back to an open status: it is no longer completed
            $ticket->completed_date = null;
        }
        $ticket->save();

        return redirect()->route('admin.tickets.edit', $ticket)
            ->with('success', "Ticket {$ticket->ticket_number} updated.");
    }

    // R6: confirmation page, then real DELETE
    public function confirmDelete(RepairTicket $ticket)
    {
        $ticket->load('device.customer');
        return view('admin.tickets.confirm-delete', compact('ticket'));
    }

    public function destroy(RepairTicket $ticket)
    {
        $number = $ticket->ticket_number;
        $ticket->delete(); // ticket_items are removed by the foreign key cascade

        return redirect()->route('admin.tickets.index')
            ->with('success', "Ticket {$number} was deleted.");
    }
}
