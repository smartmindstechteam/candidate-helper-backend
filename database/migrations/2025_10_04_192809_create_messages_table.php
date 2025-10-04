<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('from_name',100);
            $table->text('body');
            $table->enum('target_type',['all','group','selected'])->default('all');
            $table->string('group_name',100)->nullable();
            $table->enum('status',['draft','sending','sent','failed'])->default('draft');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('messages');
    }
};
