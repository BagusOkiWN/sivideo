<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // roles
        Schema::create('roles', function (Blueprint $table) {
            $table->bigIncrements('role_id');
            $table->string('name')->unique(); // admin, customer
            $table->timestamps();
        });

        // users
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('user_id');
            $table->unsignedBigInteger('role_id');

            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');

            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('role_id')
                    ->references('role_id')
                    ->on('roles')
                    ->cascadeOnDelete();
        });

        // videos
        Schema::create('videos', function (Blueprint $table) {
            $table->bigIncrements('video_id');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('video_path'); // path / url
            $table->timestamps();
        });

        // video requests
        Schema::create('video_requests', function (Blueprint $table) {
            $table->bigIncrements('video_request_id');

            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('video_id');

            $table->enum('status', ['pending', 'approved', 'rejected'])
                    ->default('pending');

            $table->timestamp('requested_at')->useCurrent();
            $table->timestamps();

            $table->foreign('user_id')
                    ->references('user_id')
                    ->on('users')
                    ->cascadeOnDelete();

            $table->foreign('video_id')
                    ->references('video_id')
                    ->on('videos')
                    ->cascadeOnDelete();
        });

        // video permissions
        Schema::create('video_permissions', function (Blueprint $table) {
            $table->bigIncrements('video_permission_id');
        
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('video_id');
        
            $table->timestamp('start_time');
            $table->timestamp('end_time')->nullable();
        
            $table->timestamps();
        
            $table->foreign('user_id')
                    ->references('user_id')
                    ->on('users')
                    ->cascadeOnDelete();
        
            $table->foreign('video_id')
                    ->references('video_id')
                    ->on('videos')
                    ->cascadeOnDelete();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('video_permissions');
        Schema::dropIfExists('video_requests');
        Schema::dropIfExists('videos');
        Schema::dropIfExists('users');
        Schema::dropIfExists('roles');
    }
};
