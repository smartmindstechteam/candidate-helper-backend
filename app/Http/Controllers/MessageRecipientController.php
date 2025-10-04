<?php
namespace App\Http\Controllers;

use App\Models\MessageRecipient;
use Illuminate\Http\Request;

class MessageRecipientController extends Controller
{
    public function index() { return MessageRecipient::with(['supporter','message'])->get(); }

    public function update(Request $request, MessageRecipient $messageRecipient)
    {
        $data = $request->validate([
            'status'=>'nullable|in:pending,sent,failed',
            'sent_at'=>'nullable|date'
        ]);

        $messageRecipient->update($data);
        return $messageRecipient;
    }
}
