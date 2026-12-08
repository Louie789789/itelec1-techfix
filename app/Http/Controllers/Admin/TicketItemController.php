<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RepairTicket;
use App\Models\TicketItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TicketItemController extends Controller
{
    // R5: add a service or part line item and recompute the ticket total
    public function store(Request $request, RepairTicket $ticket)
    {
        $data = $request->validate([
            'item_type'   => ['required', 'in:Service,Part'],
            'description' => ['required', 'string', 'max:150'],
            'quantity'    => ['required', 'integer', 'min:1', 'max:1000'],
            'unit_price'  => ['required', 'numeric', 'min:0', 'max:9999999'],
        ]);

        DB::transaction(function () use ($ticket, $data) {
            TicketItem::create($data + ['ticket_id' => $ticket->id]);
            $this->recalculate($ticket);
        });

        return redirect()->route('admin.tickets.edit', $ticket)
            ->with('success', 'Line item added. Total cost updated.');
    }

    public function destroy(RepairTicket $ticket, TicketItem $item)
    {
        abort_unless((int) $item->ticket_id === (int) $ticket->id, 404);

        DB::transaction(function () use ($ticket, $item) {
            $item->delete();
            $this->recalculate($ticket);
        });

        return redirect()->route('admin.tickets.edit', $ticket)
            ->with('success', 'Line item removed. Total cost updated.');
    }

    private function recalculate(RepairTicket $ticket): void
    {
        $total = TicketItem::where('ticket_id', $ticket->id)
            ->selectRaw('COALESCE(SUM(quantity * unit_price), 0) as total')
            ->value('total');

        $ticket->estimated_cost = $total;
        $ticket->save();
    }
}
