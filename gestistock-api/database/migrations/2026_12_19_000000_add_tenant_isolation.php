<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('tenant_id')->nullable()->after('id');
        });

        $firstUserId = DB::table('users')->orderBy('id')->value('id');

        DB::table('users')
            ->whereNull('tenant_id')
            ->orderBy('id')
            ->get(['id'])
            ->each(function ($user) {
                DB::table('users')->where('id', $user->id)->update(['tenant_id' => $user->id]);
            });

        $tenantTables = [
            'categories',
            'suppliers',
            'warehouses',
            'products',
            'locations',
            'product_warehouse',
            'stock_movements',
            'purchase_orders',
            'purchase_order_items',
            'orders',
            'order_items',
            'transfers',
            'transfer_items',
        ];

        foreach ($tenantTables as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($firstUserId) {
                $table->unsignedBigInteger('tenant_id')->nullable();
                if ($firstUserId) {
                    $table->index('tenant_id');
                }
            });

            if ($firstUserId) {
                DB::table($tableName)->whereNull('tenant_id')->update(['tenant_id' => $firstUserId]);
            }
        }

        Schema::table('users', function (Blueprint $table) {
            $table->foreign('tenant_id')->references('id')->on('users')->nullOnDelete();
        });

        foreach ($tenantTables as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) {
                $table->foreign('tenant_id')->references('id')->on('users')->cascadeOnDelete();
            });
        }

        if (Schema::hasTable('warehouses')) {
            try {
                Schema::table('warehouses', fn (Blueprint $table) => $table->dropUnique(['code']));
            } catch (\Throwable $e) {
            }
            Schema::table('warehouses', function (Blueprint $table) {
                $table->unique(['tenant_id', 'code']);
            });
        }

        if (Schema::hasTable('products')) {
            try {
                Schema::table('products', fn (Blueprint $table) => $table->dropUnique(['reference']));
            } catch (\Throwable $e) {
            }
            Schema::table('products', function (Blueprint $table) {
                $table->unique(['tenant_id', 'reference']);
            });
        }

        if (Schema::hasTable('transfers')) {
            try {
                Schema::table('transfers', fn (Blueprint $table) => $table->dropUnique(['reference']));
            } catch (\Throwable $e) {
            }
            Schema::table('transfers', function (Blueprint $table) {
                $table->unique(['tenant_id', 'reference']);
            });
        }
    }

    public function down(): void
    {
        $tenantTables = [
            'categories', 'suppliers', 'warehouses', 'products', 'locations',
            'product_warehouse', 'stock_movements', 'purchase_orders',
            'purchase_order_items', 'orders', 'order_items', 'transfers', 'transfer_items',
        ];

        foreach ($tenantTables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'tenant_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropForeign(['tenant_id']);
                    $table->dropColumn('tenant_id');
                });
            }
        }

        if (Schema::hasColumn('users', 'tenant_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropForeign(['tenant_id']);
                $table->dropColumn('tenant_id');
            });
        }
    }
};
