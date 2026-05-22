<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Equipment;
use App\Models\StockMovement;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Utilisateurs ─────────────────────────────────────────
        $admin = User::create([
            'name'     => 'Kouamé Diabaté',
            'email'    => 'admin@cidata.ci',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);
        $mag = User::create([
            'name'     => 'Ama Koné',
            'email'    => 'commercial@cidata.ci',
            'password' => Hash::make('password'),
            'role'     => 'commercial',
        ]);
        $sup = User::create([
            'name'     => 'Marc Touré',
            'email'    => 'superviseur@cidata.ci',
            'password' => Hash::make('password'),
            'role'     => 'superviseur',
        ]);

        // ── Catégories ───────────────────────────────────────────
        $cats = [
            ['name' => 'Infrastructure Réseau', 'icon' => '🌐', 'color' => '#185FA5', 'description' => 'Switches, routeurs, équipements cœur de réseau'],
            ['name' => 'Fibre Optique',         'icon' => '🧵', 'color' => '#1D9E75', 'description' => 'Câbles fibre, OLT, ONT et accessoires'],
            ['name' => 'Équipements Client',    'icon' => '📡', 'color' => '#7F77DD', 'description' => 'Routeurs WiFi, modems, équipements abonnés'],
            ['name' => 'Installation Terrain',  'icon' => '🛠️', 'color' => '#D85A30', 'description' => 'Outils et matériels pour techniciens'],
            ['name' => 'Énergie & Sécurité',    'icon' => '🔋', 'color' => '#BA7517', 'description' => 'Onduleurs, batteries et protection électrique'],
        ];
        $catModels = collect($cats)->map(fn($c) => Category::create($c));

        // ── Fournisseurs ─────────────────────────────────────────
        $suppliers = [
            ['name' => 'Huawei Technologies CI', 'contact_name' => 'Li Wei', 'phone' => '+225 07 00 00 01', 'email' => 'ci@huawei.com', 'address' => 'Marcory, Abidjan'],
            ['name' => 'ZTE Côte d’Ivoire',      'contact_name' => 'Zhang Min', 'phone' => '+225 07 00 00 02', 'email' => 'contact@zte.ci', 'address' => 'Plateau'],
            ['name' => 'Cisco Partner CI',       'contact_name' => 'Jean Kouassi', 'phone' => '+225 07 00 00 03', 'email' => 'sales@cisco.ci', 'address' => 'Zone 4'],
            ['name' => 'FiberTech Africa',       'contact_name' => 'Awa Traoré', 'phone' => '+225 07 00 00 04', 'email' => 'info@fibertech.ci', 'address' => 'Treichville'],
        ];
        $supModels = collect($suppliers)->map(fn($s) => Supplier::create($s));

        // ── Équipements ──────────────────────────────────────────
        $equipements = [
            // Infrastructure Réseau
            ['reference' => 'FAI-2025-0001', 'name' => 'Switch Cisco 48 ports Gigabit', 'category_id' => 1, 'supplier_id' => 3, 'purchase_price' => 250000, 'sale_price' => 300000, 'current_stock' => 5, 'alert_threshold' => 2, 'unit' => 'unité'],
            ['reference' => 'FAI-2025-0002', 'name' => 'Routeur MikroTik CCR1009', 'category_id' => 1, 'supplier_id' => 3, 'purchase_price' => 450000, 'sale_price' => 520000, 'current_stock' => 3, 'alert_threshold' => 1, 'unit' => 'unité'],

            // Fibre Optique
            ['reference' => 'FAI-2025-0003', 'name' => 'OLT Huawei MA5800', 'category_id' => 2, 'supplier_id' => 1, 'purchase_price' => 2500000, 'sale_price' => 3000000, 'current_stock' => 2, 'alert_threshold' => 1, 'unit' => 'unité'],
            ['reference' => 'FAI-2025-0004', 'name' => 'ONT Huawei HG8546M', 'category_id' => 2, 'supplier_id' => 1, 'purchase_price' => 25000, 'sale_price' => 35000, 'current_stock' => 50, 'alert_threshold' => 10, 'unit' => 'unité'],
            ['reference' => 'FAI-2025-0005', 'name' => 'Câble fibre optique 1km', 'category_id' => 2, 'supplier_id' => 4, 'purchase_price' => 120000, 'sale_price' => 150000, 'current_stock' => 20, 'alert_threshold' => 5, 'unit' => 'bobine'],

            // Équipements Client
            ['reference' => 'FAI-2025-0006', 'name' => 'Routeur WiFi TP-Link AX3000', 'category_id' => 3, 'supplier_id' => 4, 'purchase_price' => 45000, 'sale_price' => 60000, 'current_stock' => 25, 'alert_threshold' => 5, 'unit' => 'unité'],
            ['reference' => 'FAI-2025-0007', 'name' => 'Modem 4G LTE Huawei', 'category_id' => 3, 'supplier_id' => 1, 'purchase_price' => 30000, 'sale_price' => 40000, 'current_stock' => 15, 'alert_threshold' => 5, 'unit' => 'unité'],

            // Installation Terrain
            ['reference' => 'FAI-2025-0008', 'name' => 'Cliveuse fibre optique', 'category_id' => 4, 'supplier_id' => 4, 'purchase_price' => 800000, 'sale_price' => 950000, 'current_stock' => 2, 'alert_threshold' => 1, 'unit' => 'unité'],
            ['reference' => 'FAI-2025-0009', 'name' => 'Testeur fibre optique', 'category_id' => 4, 'supplier_id' => 4, 'purchase_price' => 150000, 'sale_price' => 200000, 'current_stock' => 4, 'alert_threshold' => 2, 'unit' => 'unité'],

            // Énergie
            ['reference' => 'FAI-2025-0010', 'name' => 'Onduleur APC 3000VA', 'category_id' => 5, 'supplier_id' => 3, 'purchase_price' => 350000, 'sale_price' => 420000, 'current_stock' => 6, 'alert_threshold' => 2, 'unit' => 'unité'],
            ['reference' => 'FAI-2025-0011', 'name' => 'Batterie 12V 200Ah', 'category_id' => 5, 'supplier_id' => 3, 'purchase_price' => 120000, 'sale_price' => 150000, 'current_stock' => 10, 'alert_threshold' => 3, 'unit' => 'unité'],
        ];

        foreach ($equipements as $eq) {
            $e = Equipment::create($eq);
            // Mouvement stock initial
            StockMovement::create([
                'equipment_id'  => $e->id,
                'user_id'       => $admin->id,
                'type'          => 'in',
                'quantity'      => $e->current_stock,
                'stock_before'  => 0,
                'stock_after'   => $e->current_stock,
                'reason'        => 'Stock initial — mise en service',
                'unit_price'    => $e->purchase_price,
            ]);
        }

        // ── Mouvements récents simulés ────────────────────────────
        $recentMovements = [
            ['equipment_id' => 1,  'user_id' => $mag->id,   'type' => 'out', 'quantity' => 2,  'reason' => 'Distribution service informatique',   'stock_before' => 14, 'stock_after' => 12],
            ['equipment_id' => 4,  'user_id' => $mag->id,   'type' => 'out', 'quantity' => 5,  'reason' => 'Distribution direction générale',      'stock_before' => 50, 'stock_after' => 45],
            ['equipment_id' => 3,  'user_id' => $mag->id,   'type' => 'out', 'quantity' => 8,  'reason' => 'Consommation services administratifs', 'stock_before' => 10, 'stock_after' => 2],
            ['equipment_id' => 8,  'user_id' => $admin->id, 'type' => 'in',  'quantity' => 10, 'reason' => 'Réapprovisionnement câblage',          'stock_before' => 25, 'stock_after' => 35],
            ['equipment_id' => 10, 'user_id' => $mag->id,   'type' => 'out', 'quantity' => 3,  'reason' => 'Remplacement équipement défectueux',   'stock_before' => 6,  'stock_after' => 3],
            ['equipment_id' => 11, 'user_id' => $admin->id, 'type' => 'in',  'quantity' => 6,  'reason' => 'Achat direct fournisseur',             'stock_before' => 5,  'stock_after' => 11],
            ['equipment_id' => 5,  'user_id' => $mag->id,   'type' => 'out', 'quantity' => 2,  'reason' => 'Déploiement terrain',                  'stock_before' => 5,  'stock_after' => 3],
            ['equipment_id' => 6,  'user_id' => $admin->id, 'type' => 'in',  'quantity' => 10, 'reason' => 'Commande mensuelle',                   'stock_before' => 8,  'stock_after' => 18],
        ];

        foreach ($recentMovements as $mv) {
            StockMovement::create(array_merge($mv, ['unit_price' => null, 'reference_doc' => null]));
        }
    }
}
