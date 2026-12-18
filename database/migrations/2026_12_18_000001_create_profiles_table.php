<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('handle')->default('willy.dev');
            $table->string('role');
            $table->string('graduation_label')->nullable();
            $table->string('avatar')->nullable();
            $table->text('summary')->nullable();
            $table->string('city')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('domain')->nullable();
            $table->string('whatsapp_url')->nullable();
            $table->string('availability_status')->default('Open to work');
            $table->boolean('is_available')->default(true);
            $table->boolean('verified')->default(true);
            $table->string('resume_pdf')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
