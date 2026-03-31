<?php
// database/migrations/xxxx_create_bookings_table.php
 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration
{
    public function up(): void
    {
        // ===== USERS TABLE-д is_admin нэмэх =====
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false)->after('email');
        });
 
        // ===== HALLS TABLE =====
        Schema::create('halls', function (Blueprint $table) {
            $table->id();
            $table->string('name');           // "Hall A"
            $table->integer('capacity');      // 50
            $table->string('sport');          // "Бөмбөгбөмбөг"
            $table->decimal('price', 8, 2);   // 30.00
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
 
        // ===== BOOKINGS TABLE =====
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('hall');                     // "Hall A"
            $table->date('date');                       // 2026-04-01
            $table->string('time_slot');                // "09:00 — 10:00"
            $table->integer('duration');                // 2 (цаг)
            $table->string('full_name');
            $table->string('email');
            $table->string('phone');
            $table->integer('participants');
            $table->text('purpose')->nullable();
            $table->decimal('total_price', 8, 2);       // 60.00
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');
            $table->timestamps();
        });
    }
 
    public function down(): void
    {
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('halls');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_admin');
        });
    }
};
 