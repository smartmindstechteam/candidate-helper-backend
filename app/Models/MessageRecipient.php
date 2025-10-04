<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MessageRecipient extends Model
{
    use HasFactory;

    protected $fillable = [
        'message_id','supporter_id','phone','status','sent_at'
    ];

    public function supporter() {
        return $this->belongsTo(Supporter::class);
    }

    public function message() {
        return $this->belongsTo(Message::class);
    }
}
