<?php
namespace App\Http\Controllers;

use App\Models\MessageTemplate;
use Illuminate\Http\Request;

class MessageTemplateController extends Controller
{
    public function index() { return MessageTemplate::all(); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'=>'required|string|max:100',
            'body'=>'required|string',
            'created_by'=>'required|exists:users,id'
        ]);

        return MessageTemplate::create($data);
    }

    public function show(MessageTemplate $messageTemplate)
    {
        return $messageTemplate;
    }

    public function update(Request $request, MessageTemplate $messageTemplate)
    {
        $data = $request->validate([
            'title'=>'sometimes|string|max:100',
            'body'=>'sometimes|string',
        ]);

        $messageTemplate->update($data);
        return $messageTemplate;
    }

    public function destroy(MessageTemplate $messageTemplate)
    {
        $messageTemplate->delete();
        return response()->json(['message'=>'Template deleted']);
    }
}
