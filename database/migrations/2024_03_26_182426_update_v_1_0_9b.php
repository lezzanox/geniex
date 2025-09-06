<?php

use App\Models\AutoIsolir;
use App\Models\Customer;
use App\Models\Mikrotik;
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
        Schema::table('customers', function (Blueprint $table) {
            if (!Schema::hasColumn('customers', 'simpleque_id')) {
                $table->string('simpleque_id')->nullable();
            }
            if (!Schema::hasColumn('customers', 'simpleque_name')) {
                $table->string('simpleque_name')->nullable();
            }
            if (!Schema::hasColumn('customers', 'ip_static')) {
                $table->string('ip_static')->nullable();
            }
            if (!Schema::hasColumn('customers', 'mac_address')) {
                $table->string('mac_address')->nullable();
            }
            if (!Schema::hasColumn('customers', 'interface')) {
                $table->string('interface')->nullable();
            }
            if (!Schema::hasColumn('customers', 'arp_id')) {
                $table->string('arp_id')->nullable();
            }
            if (!Schema::hasColumn('customers', 'internet_service')) {
                $table->string('internet_service')->nullable()->after('mikrotik_id');
            }
            if (!Schema::hasColumn('customers', 'deleted_at')) {
                $table->softDeletes()->after('updated_at');
            }
            if (!Schema::hasColumn('customers', 'address_list_id')) {
                $table->string('address_list_id')->nullable();
            }
            $table->string('secret_id')->nullable()->change();
            $table->foreignId('ppp_type_id')->nullable()->change();
        });

        $customers = Customer::all();
        foreach ($customers as $customer) {
            $customer->update([
                'internet_service' => 'ppp'
            ]);
        }

        Schema::table('pakets', function (Blueprint $table) {
            if (!Schema::hasColumn('pakets', 'deleted_at')) {
                $table->softDeletes()->after('updated_at');
            }
        });

        // Schema::table('users', function (Blueprint $table) {
        //      if (!Schema::hasColumn('users', 'deleted_at')) {
        //          $table->softDeletes()->after('updated_at');
        //      }
        //   });
        Schema::table('auto_isolirs', function (Blueprint $table) {
            if (!Schema::hasColumn('auto_isolirs', 'deleted_at')) {
                $table->softDeletes()->after('updated_at');
            }
            if (!Schema::hasColumn('auto_isolirs', 'address_list_isolir')) {
                $table->string('address_list_isolir')->nullable();
            }
            if (!Schema::hasColumn('auto_isolirs', 'address_list_non_isolir')) {
                $table->string('address_list_non_isolir')->nullable();
            }
        });

        Schema::table('mikrotiks', function (Blueprint $table) {
            if (!Schema::hasColumn('mikrotiks', 'ros_version_id')) {
                $table->string('ros_version_id')->nullable();
            }
        });

        $mikrotiks = Mikrotik::all();
        foreach ($mikrotiks as $mikrotik) {
            $autoisolir = AutoIsolir::where('mikrotik_id', $mikrotik->id)->first();
            if ($autoisolir) {
                $mikrotik->update([
                    'ros_version_id' => $autoisolir->ros_version_id
                ]);
            }
        }
        Schema::table('auto_isolirs', function (Blueprint $table) {
            if (Schema::hasColumn('auto_isolirs', 'ros_version_id')) {
                $table->dropColumn('ros_version_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            //
        });
    }
};
