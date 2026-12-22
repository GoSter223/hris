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
        Schema::create('sppd_approval', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sppd_id')->constrained('sppd')->onDelete('cascade');

            // Siapa yang approve / role nya apa
            $table->enum('approver_role', ['MANAGER_UNIT', 'SDM', 'VALIDATOR_BIAYA', 'KEUANGAN']);

            // Status approval
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');

            // Kapan diapprove
            $table->timestamp('tanggal_aksi')->nullable();

            $table->foreignId('user_id')->nullable()->constrained('users'); // Opsional: siapa user yg approve
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sppd_approvals');
    }
};
