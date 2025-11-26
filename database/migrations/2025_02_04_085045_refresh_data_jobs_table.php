<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('refresh_data_requests', function (Blueprint $table) {
            $table->id();
            $table->string('status')->default('pending'); // pending, in_progress, completed, failed
            $table->timestamp('requested_at')->useCurrent(); // When the job was requested
            $table->timestamp('started_at')->nullable(); // When the job started
            $table->timestamp('ended_at')->nullable(); // When the job finished
            $table->unsignedBigInteger('requested_by'); // User who requested the job
            $table->unsignedBigInteger('requested_by')->nullable();
            $table->foreign('requested_by')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('job_requests');
    }
};
