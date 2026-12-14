<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Project;
use App\Models\QuoteRequest;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Données de démonstration (à remplacer par le vrai catalogue ATL). Mot de passe des comptes : password
 */
class DatabaseSeeder extends Seeder
{
    public function run(OrderService $orders): void
    {
        $admin = User::create(['name' => 'Gérant ATL', 'email' => 'admin@atl.test', 'phone' => '0700000000', 'password' => 'password']);
        $admin->forceFill(['is_admin' => true])->save();
        $client = User::create(['name' => 'Fatou Diabaté', 'email' => 'client@atl.test', 'phone' => '0701020304', 'password' => 'password']);
        $client2 = User::create(['name' => 'Jean-Marc N\'Dri', 'email' => 'jm@atl.test', 'phone' => '0505060708', 'password' => 'password']);

        $cats = collect(['Informatique', 'Réseau & télécom', 'Énergie solaire', 'Électricité', 'Sécurité & vidéosurveillance', 'Outillage'])
            ->mapWithKeys(fn ($name, $i) => [$name => Category::create(['name' => $name, 'slug' => Str::slug($name), 'position' => $i + 1])]);

        // [catégorie, nom, marque, réf., prix, ancien prix, stock, phare, garantie, description, caractéristiques]
        $items = [
            ['Informatique', 'Ordinateur portable 15,6" Core i5', 'HP', 'HP-250-G10', 425000, 465000, 8, true, '12 mois', 'Portable polyvalent pour le bureau et la gestion.', "Processeur : Intel Core i5 13e gén.\nMémoire : 8 Go\nStockage : SSD 512 Go\nÉcran : 15,6\" Full HD"],
            ['Informatique', 'Imprimante multifonction laser', 'Canon', 'MF3010', 145000, null, 5, false, '12 mois', 'Impression, copie et numérisation en noir et blanc.', "Vitesse : 18 pages/min\nConnexion : USB"],
            ['Informatique', 'Onduleur 1500 VA', 'APC', 'BX1500MI', 98000, null, 12, false, '24 mois', 'Protège vos équipements des coupures et surtensions.', "Puissance : 1500 VA / 900 W\nPrises : 4"],
            ['Réseau & télécom', 'Switch 24 ports Gigabit', 'TP-Link', 'TL-SG1024', 78000, null, 10, false, '36 mois', 'Switch rackable pour réseaux de bureaux.', "Ports : 24 × 10/100/1000\nFormat : rack 19\""],
            ['Réseau & télécom', 'Point d\'accès Wi-Fi 6 plafonnier', 'Ubiquiti', 'U6-Lite', 89000, null, 14, true, '12 mois', 'Couverture Wi-Fi professionnelle pour bureaux et hôtels.', "Norme : Wi-Fi 6\nAlimentation : PoE"],
            ['Réseau & télécom', 'Câble réseau Cat6 (bobine 305 m)', 'Legrand', 'CAT6-305', 115000, null, 6, false, null, 'Câble UTP pour câblage structuré.', "Catégorie : 6\nLongueur : 305 m"],
            ['Énergie solaire', 'Panneau solaire 450 W monocristallin', 'Jinko', 'JKM450M', 115000, 125000, 30, true, '10 ans', 'Panneau haut rendement pour installations résidentielles et professionnelles.', "Puissance : 450 Wc\nRendement : 20,8 %"],
            ['Énergie solaire', 'Onduleur hybride 5 kW', 'Growatt', 'SPF-5000ES', 650000, null, 4, true, '24 mois', 'Gère panneaux, batteries et réseau électrique.', "Puissance : 5 kW\nTension batterie : 48 V"],
            ['Énergie solaire', 'Batterie lithium 48 V 100 Ah', 'Pylontech', 'US5000', 1150000, null, 2, false, '5 ans', 'Stockage d\'énergie longue durée.', "Capacité : 4,8 kWh\nCycles : 6000"],
            ['Électricité', 'Coffret électrique 12 modules', 'Schneider', 'MIP12112', 18500, null, 25, false, null, 'Coffret apparent pour tableaux divisionnaires.', "Modules : 12\nIndice : IP40"],
            ['Électricité', 'Disjoncteur différentiel 40 A 30 mA', 'Legrand', 'DX3-40', 32000, null, 0, false, '12 mois', 'Protection des personnes contre les défauts.', "Calibre : 40 A\nSensibilité : 30 mA"],
            ['Sécurité & vidéosurveillance', 'Kit vidéosurveillance 4 caméras', 'Hikvision', 'KIT-4CH', 285000, 320000, 7, true, '12 mois', 'Kit complet avec enregistreur et disque dur.', "Caméras : 4 × 2 MP\nEnregistreur : 4 voies\nDisque : 1 To"],
            ['Sécurité & vidéosurveillance', 'Caméra IP dôme 4 MP', 'Dahua', 'IPC-HDW1431', 45000, null, 20, false, '12 mois', 'Caméra intérieure/extérieure avec vision de nuit.', "Résolution : 4 MP\nVision nocturne : 30 m"],
            ['Outillage', 'Perforateur SDS-Plus 800 W', 'Bosch', 'GBH 2-26', 95000, null, 6, false, '12 mois', 'Perçage et burinage pour le béton.', "Puissance : 800 W\nÉnergie de frappe : 2,7 J"],
            ['Outillage', 'Multimètre numérique', 'Fluke', '117', 135000, null, 3, false, '36 mois', 'Mesures électriques fiables pour électriciens.', "Tension : 600 V\nTrue RMS : oui"],
        ];

        foreach ($items as $i => [$cat, $title, $brand, $sku, $price, $old, $stock, $featured, $warranty, $desc, $specs]) {
            $p = Product::create([
                'category_id' => $cats[$cat]->id, 'title' => $title, 'slug' => Str::slug($title), 'brand' => $brand, 'sku' => $sku,
                'description' => $desc, 'specs' => $specs, 'warranty' => $warranty, 'price' => $price, 'old_price' => $old,
                'stock' => $stock, 'is_featured' => $featured, 'is_published' => true,
            ]);
            $p->forceFill(['created_at' => now()->subDays(count($items) - $i)])->save();
        }

        $projects = [
            ['Centrale solaire de 20 kWc pour une clinique', 'Énergie solaire', 'Clinique privée', 'Yamoussoukro', '2026-10-15', true, 'Autonomie électrique de jour et réduction de 60 % de la facture d\'électricité.', "Étude de consommation, dimensionnement, fourniture de 44 panneaux de 450 W, 4 onduleurs hybrides et 30 kWh de batteries, puis installation et mise en service.\n\nUn contrat de maintenance annuel accompagne l'installation."],
            ['Câblage réseau et Wi-Fi d\'un immeuble de bureaux', 'Réseau & télécom', 'Groupe immobilier', 'Abidjan, Plateau', '2026-08-30', true, '120 prises réseau et une couverture Wi-Fi complète sur 4 étages.', "Câblage structuré Cat6, baie de brassage, switches administrables et 16 points d'accès Wi-Fi 6.\n\nTests et certification de chaque lien."],
            ['Vidéosurveillance d\'un entrepôt logistique', 'Sécurité', 'Société de distribution', 'Abidjan, Yopougon', '2026-06-12', false, '32 caméras HD avec consultation à distance sur smartphone.', "Audit des zones sensibles, pose de 32 caméras IP, enregistreur 32 voies avec 30 jours d'archives et formation des agents."],
            ['Équipement informatique d\'une école', 'Informatique', 'Groupe scolaire', 'Bouaké', '2026-04-20', false, 'Une salle informatique de 25 postes prête pour la rentrée.', "Fourniture de 25 ordinateurs, onduleurs, réseau local, imprimante et installation des logiciels pédagogiques."],
        ];
        foreach ($projects as [$title, $sector, $pclient, $loc, $date, $feat, $summary, $desc]) {
            Project::create(['title' => $title, 'slug' => Str::slug($title), 'sector' => $sector, 'client' => $pclient, 'location' => $loc,
                'completed_on' => $date, 'is_featured' => $feat, 'is_published' => true, 'summary' => $summary, 'description' => $desc]);
        }

        // Photos de démonstration libres de droits (Unsplash), affichées par URL.
        $photos = [
            'Ordinateur portable 15,6" Core i5' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800&q=80&auto=format&fit=crop',
            'Imprimante multifonction laser' => 'https://images.unsplash.com/photo-1612815154858-60aa4c59eaa6?w=800&q=80&auto=format&fit=crop',
            'Onduleur 1500 VA' => 'https://images.unsplash.com/photo-1716062890647-60feae0609d0?w=800&q=80&auto=format&fit=crop',
            'Switch 24 ports Gigabit' => 'https://images.unsplash.com/photo-1691435828932-911a7801adfb?w=800&q=80&auto=format&fit=crop',
            "Point d'accès Wi-Fi 6 plafonnier" => 'https://images.unsplash.com/photo-1606904825846-647eb07f5be2?w=800&q=80&auto=format&fit=crop',
            'Câble réseau Cat6 (bobine 305 m)' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=800&q=80&auto=format&fit=crop',
            'Panneau solaire 450 W monocristallin' => 'https://images.unsplash.com/photo-1558449028-b53a39d100fc?w=800&q=80&auto=format&fit=crop',
            'Onduleur hybride 5 kW' => 'https://images.unsplash.com/photo-1780445392417-68b9dccc45f2?w=800&q=80&auto=format&fit=crop',
            'Batterie lithium 48 V 100 Ah' => 'https://images.unsplash.com/photo-1592318348310-f31b61a931c8?w=800&q=80&auto=format&fit=crop',
            'Coffret électrique 12 modules' => 'https://images.unsplash.com/photo-1544724569-5f546fd6f2b5?w=800&q=80&auto=format&fit=crop',
            'Disjoncteur différentiel 40 A 30 mA' => 'https://images.unsplash.com/photo-1566417110090-6b15a06ec800?w=800&q=80&auto=format&fit=crop',
            'Kit vidéosurveillance 4 caméras' => 'https://images.unsplash.com/photo-1496368077930-c1e31b4e5b44?w=800&q=80&auto=format&fit=crop',
            'Caméra IP dôme 4 MP' => 'https://images.unsplash.com/photo-1528312635006-8ea0bc49ec63?w=800&q=80&auto=format&fit=crop',
            'Perforateur SDS-Plus 800 W' => 'https://images.unsplash.com/photo-1770763233593-74dfd0da7bf0?w=800&q=80&auto=format&fit=crop',
            'Multimètre numérique' => 'https://images.unsplash.com/photo-1619345371662-fccc15cc4814?w=800&q=80&auto=format&fit=crop',
        ];
        foreach ($photos as $title => $url) {
            Product::where('title', $title)->update(['image_url' => $url]);
        }
        $projectPhotos = [
            'energie' => 'https://images.unsplash.com/photo-1509391366360-2e959784a276?w=800&q=80&auto=format&fit=crop',
            'reseau' => 'https://images.unsplash.com/photo-1698668975271-2ba9a323be6b?w=800&q=80&auto=format&fit=crop',
            'securite' => 'https://images.unsplash.com/photo-1618482914248-29272d021005?w=800&q=80&auto=format&fit=crop',
            'informatique' => 'https://images.unsplash.com/photo-1569653402334-2e98fbaa80ee?w=800&q=80&auto=format&fit=crop',
        ];
        foreach (Project::all() as $project) {
            foreach ($projectPhotos as $key => $url) {
                if (str_contains(Str::slug($project->sector ?? ''), $key)) {
                    $project->update(['image_url' => $url]);
                }
            }
        }

        $p = Product::pluck('id', 'slug');
        $o1 = $orders->place($client, [$p['ordinateur-portable-156-core-i5'] => 1, $p['onduleur-1500-va'] => 1], ['delivery_method' => 'livraison', 'customer_name' => $client->name, 'phone' => $client->phone, 'address' => 'Riviera 2, près de la pharmacie', 'city' => 'Cocody']);
        $orders->changeStatus($o1, 'livree');
        $o2 = $orders->place($client2, [$p['camera-ip-dome-4-mp'] => 4], ['delivery_method' => 'retrait', 'customer_name' => $client2->name, 'phone' => $client2->phone]);
        $orders->changeStatus($o2, 'confirmee');
        $orders->place($client, [$p['point-dacces-wi-fi-6-plafonnier'] => 2], ['delivery_method' => 'livraison', 'customer_name' => $client->name, 'phone' => $client->phone, 'address' => 'Riviera 2, près de la pharmacie', 'city' => 'Cocody', 'notes' => 'Appeler avant de passer.']);

        QuoteRequest::create(['number' => QuoteRequest::nextNumber(), 'name' => 'Koffi Yao', 'company' => 'Hôtel Les Palmiers', 'phone' => '0707080910', 'email' => 'direction@palmiers.example', 'city' => 'Assinie',
            'subject' => 'Installation solaire pour un hôtel de 30 chambres', 'message' => "Nous souhaitons réduire notre facture d'électricité. Coupures fréquentes. Merci de prévoir une visite.", 'status' => 'nouveau',
            'project_id' => Project::where('sector', 'Énergie solaire')->value('id')]);
        QuoteRequest::create(['number' => QuoteRequest::nextNumber(), 'user_id' => $client2->id, 'name' => $client2->name, 'phone' => $client2->phone, 'city' => 'Cocody',
            'subject' => 'Devis : Kit vidéosurveillance 4 caméras', 'message' => 'Besoin de 2 kits avec installation dans deux boutiques.', 'status' => 'en_cours',
            'product_id' => $p['kit-videosurveillance-4-cameras']]);
    }
}
