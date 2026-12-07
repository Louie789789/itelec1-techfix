<?php

namespace App\Http\Controllers;

use App\Models\RepairTicket;
use Illuminate\Http\Request;

class RepairRequestController extends Controller
{
    // Shows the form
    public function create()
    {
        return 'The repair request form will go here';
    }

    // Receives the form, validates it and saves (the transaction goes here later)
    public function store(Request $request)
    {
        return 'The save will go here';
    }

    // Shows the status page for one ticket
    public function show($id)
    {
        $ticket = RepairTicket::findOrFail($id);

        return 'Ticket found: ' . $ticket->getKey();
    }
}