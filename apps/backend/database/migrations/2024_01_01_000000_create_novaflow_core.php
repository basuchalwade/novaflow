<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Contacts
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('email')->index();
            $table->jsonb('custom_attributes')->nullable();
            $table->timestamps();
        });

        // AI Integrations
        Schema::create('ai_integrations', function (Blueprint $table) {
            $table->id();
            $table->string('provider');
            $table->text('api_key')->nullable();
            $table->timestamps();
        });
        
        // CRM Pipelines
        Schema::create('deals', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->decimal('value', 15, 2);
            $table->integer('stage_id');
            $table->timestamps();
        });
    }
};
