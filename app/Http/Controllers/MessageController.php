<?php
namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\MessageRecipient;
use App\Models\Supporter;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        return Message::with('recipients')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'sender_id'=>'nullable|exists:users,id',
            'from_name'=>'required|string|max:100',
            'body'=>'required|string',
            'target_type'=>'required|in:all,group,selected',
            'group_name'=>'nullable|string|max:100',
            'status'=>'nullable|in:draft,sending,sent,failed'
        ]);

        $message = Message::create($data);

        // Example: attach recipients
        if ($message->target_type === 'all') {
            $supporters = Supporter::all();
        } elseif ($message->target_type === 'group' && $message->group_name) {
            $supporters = Supporter::where('district_id',$message->group_name)->get(); 
        } else {
            $supporters = collect(); // manual add later
        }

        foreach ($supporters as $s) {
            MessageRecipient::create([
                'message_id'=>$message->id,
                'supporter_id'=>$s->id,
                'phone'=>$s->phone ?? '',
                'status'=>'pending'
            ]);
        }

        return $message->load('recipients');
    }

    public function show(Message $message)
    {
        return $message->load('recipients');
    }

    public function update(Request $request, Message $message)
    {
        $data = $request->validate([
            'from_name'=>'sometimes|string|max:100',
            'body'=>'sometimes|string',
            'target_type'=>'sometimes|in:all,group,selected',
            'group_name'=>'nullable|string|max:100',
            'status'=>'nullable|in:draft,sending,sent,failed'
        ]);

        $message->update($data);
        return $message;
    }

    public function destroy(Message $message)
    {
        $message->delete();
        return response()->json(['message'=>'Message deleted']);
    }
}
