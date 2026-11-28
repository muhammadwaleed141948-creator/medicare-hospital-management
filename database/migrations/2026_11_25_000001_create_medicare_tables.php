<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('phone')->nullable();
            $t->string('role')->default('staff');
        });

        Schema::create('patients', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->unsignedSmallInteger('age')->default(0);
            $t->string('gender')->nullable();
            $t->string('phone')->nullable();
            $t->string('condition')->nullable();
            $t->date('last_visit')->nullable();
            $t->string('blood_group')->nullable();
            $t->string('ward')->nullable();
            $t->timestamps();
        });

        Schema::create('doctors', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('specialty');
            $t->unsignedSmallInteger('experience')->default(0);
            $t->unsignedInteger('fee')->default(0);
            $t->string('phone')->nullable();
            $t->boolean('available')->default(true);
            $t->timestamps();
        });

        Schema::create('appointments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $t->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $t->dateTime('scheduled_at')->index();
            $t->string('room')->nullable();
            $t->text('notes')->nullable();
            $t->string('status')->default('scheduled');
            $t->timestamps();
        });

        Schema::create('invoices', function (Blueprint $t) {
            $t->id();
            $t->string('number')->unique();
            $t->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('amount');
            $t->string('status')->default('pending'); // paid | pending | overdue
            $t->date('invoice_date');
            $t->string('description')->nullable();
            $t->timestamps();
        });

        Schema::create('prescriptions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $t->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $t->date('prescribed_at');
            $t->json('medicines');
            $t->text('notes')->nullable();
            $t->timestamps();
        });

        Schema::create('alerts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->string('body');
            $t->boolean('read')->default(false);
            $t->timestamps();
        });

        Schema::create('activities', function (Blueprint $t) {
            $t->id();
            $t->string('type');
            $t->string('title');
            $t->string('subtitle')->nullable();
            $t->timestamps();
        });

        Schema::create('beds', function (Blueprint $t) {
            $t->id();
            $t->string('ward');
            $t->boolean('is_occupied')->default(false);
            $t->timestamps();
        });

        Schema::create('chat_messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->text('text');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['chat_messages', 'beds', 'activities', 'alerts', 'prescriptions', 'invoices', 'appointments', 'doctors', 'patients'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['phone', 'role']);
        });
    }
};
