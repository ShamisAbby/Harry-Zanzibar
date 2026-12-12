<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The contact form only captured name / e-mail / subject / message, so Harry had
 * to ask every enquirer the same questions by return mail before he could quote:
 * which hotel, which date, how many people, which tour. Capturing them up front
 * shortens the reply to a single message and is what makes the form usable as a
 * Google Ads conversion.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');          // phone or WhatsApp
            $table->string('pickup_location')->nullable()->after('phone'); // Hotel / Abholort
            $table->date('travel_date')->nullable()->after('pickup_location');
            $table->unsignedSmallInteger('adults')->nullable()->after('travel_date');
            $table->unsignedSmallInteger('children')->nullable()->after('adults');
            $table->string('desired_tour')->nullable()->after('children');
        });
    }

    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropColumn([
                'phone', 'pickup_location', 'travel_date', 'adults', 'children', 'desired_tour',
            ]);
        });
    }
};
