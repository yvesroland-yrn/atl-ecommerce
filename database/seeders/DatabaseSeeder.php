<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Project;
use App\Models\QuoteRequest;
use App\Models\User;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Services\OrderService;
use App\Services\StockService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Données de démonstration (à remplacer par le vrai catalogue ATL). Mot de passe des comptes : password
 */
class DatabaseSeeder extends Seeder
{
    public function run(OrderService $orders, StockService $stockService): void
    {
        $admin = User::create(['name' => 'Gérant ATL', 'email' => 'admin@atl.test', 'phone' => '0700000000', 'password' => 'password']);
        $admin->forceFill(['is_admin' => true])->save();
        $client = User::create(['name' => 'Fatou Diabaté', 'email' => 'client@atl.test', 'phone' => '0701020304', 'password' => 'password']);
        User::create(['name' => 'Moussa Traoré', 'email' => 'grossiste@atl.test', 'phone' => '0102030405', 'password' => 'password',
            'account_type' => 'grossiste', 'company' => 'Traoré Distribution', 'wholesale_status' => 'valide']);
        User::create(['name' => 'Aïcha Bamba', 'email' => 'revendeur@atl.test', 'phone' => '0506070809', 'password' => 'password',
            'account_type' => 'grossiste', 'company' => 'Bamba Électro (Daloa)', 'wholesale_status' => 'en_attente']);
        $client2 = User::create(['name' => 'Jean-Marc N\'Dri', 'email' => 'jm@atl.test', 'phone' => '0505060708', 'password' => 'password']);

        $cats = collect(['Climatisation', 'TV & audio', 'Électroménager', 'Informatique', 'Énergie solaire', 'Sécurité & réseau'])
            ->mapWithKeys(fn ($name, $i) => [$name => Category::create(['name' => $name, 'slug' => Str::slug($name), 'position' => $i + 1])]);

        // [catégorie, nom, marque, réf., prix, ancien prix, stock, phare, garantie, description, caractéristiques]
        $items = [
            ['Climatisation', 'Climatiseur split 1 CV', 'ATL Electronics', 'ATL-AC09', 185000, 210000, 15, true, '24 mois', 'Climatiseur mural silencieux pour chambres et petits bureaux.', "Puissance : 9 000 BTU (1 CV)\nSurface : jusqu'à 15 m²\nGaz : R410A\nTélécommande : oui"],
            ['Climatisation', 'Climatiseur split 1,5 CV Inverter', 'ATL Electronics', 'ATL-AC12INV', 265000, 295000, 10, true, '24 mois', 'Technologie Inverter : jusqu\'à 40 % d\'économie d\'électricité.', "Puissance : 12 000 BTU (1,5 CV)\nSurface : jusqu'à 25 m²\nGaz : R32\nMode : froid / déshumidification"],
            ['Climatisation', 'Climatiseur split 3 CV Inverter', 'ATL Electronics', 'ATL-AC24INV', 465000, 520000, 4, false, '24 mois', 'Grande puissance Inverter pour grands salons, open spaces et boutiques.', "Puissance : 24 000 BTU (3 CV)\nSurface : jusqu'à 45 m²\nGaz : R32\nMode : froid / déshumidification"],
            ['Climatisation', 'Climatiseur split 2 CV', 'ATL Electronics', 'ATL-AC18', 345000, null, 6, false, '24 mois', 'Pour salons, salles de réunion et commerces.', "Puissance : 18 000 BTU (2 CV)\nSurface : jusqu'à 35 m²\nGaz : R410A"],
            ['TV & audio', 'Téléviseur LED 43" Full HD', 'ATL Electronics', 'ATL-TV43', 175000, 199000, 12, true, '12 mois', 'Image Full HD, tuner TNT intégré et ports HDMI/USB.', "Taille : 43 pouces\nRésolution : 1920 × 1080\nTNT : DVB-T2\nPorts : 2 HDMI, 2 USB"],
            ['TV & audio', 'Smart TV 55" 4K UHD', 'ATL Electronics', 'ATL-TV55S', 395000, null, 5, true, '12 mois', 'Applications, Wi-Fi intégré et image 4K HDR.', "Taille : 55 pouces\nRésolution : 3840 × 2160\nSystème : Android TV\nWi-Fi : oui"],
            ['TV & audio', 'Barre de son 2.1 Bluetooth', 'ATL Electronics', 'ATL-SB21', 85000, null, 9, false, '12 mois', 'Un son plus puissant pour vos films et matchs.', "Puissance : 120 W\nCaisson de basses : sans fil\nConnexions : Bluetooth, HDMI ARC, optique"],
            ['Électroménager', 'Réfrigérateur américain 500 L', 'ATL Electronics', 'ATL-RF500', 520000, 575000, 4, true, '24 mois', 'Grand volume, distributeur d\'eau et froid ventilé.', "Volume : 500 L\nClasse énergie : A+\nFroid : No Frost"],
            ['Électroménager', 'Congélateur coffre 300 L', 'ATL Electronics', 'ATL-CF300', 215000, null, 7, false, '24 mois', 'Idéal pour les commerces et les familles nombreuses.', "Volume : 300 L\nAutonomie en cas de coupure : 30 h"],
            ['Électroménager', 'Machine à laver 7 kg', 'ATL Electronics', 'ATL-WM7', 235000, null, 0, false, '24 mois', 'Lave-linge frontal, 15 programmes.', "Capacité : 7 kg\nEssorage : 1200 tr/min\nProgrammes : 15"],
            ['Électroménager', 'Ventilateur sur pied 16"', 'ATL Electronics', 'ATL-FN16', 22000, 25000, 40, false, '6 mois', 'Trois vitesses et oscillation automatique.', "Diamètre : 40 cm\nVitesses : 3\nPuissance : 45 W"],
            ['Informatique', 'Ordinateur portable 15,6" Core i5', 'HP', 'HP-250-G10', 425000, 465000, 8, false, '12 mois', 'Portable polyvalent pour le bureau et la gestion.', "Processeur : Intel Core i5 13e gén.\nMémoire : 8 Go\nStockage : SSD 512 Go\nÉcran : 15,6\" Full HD"],
            ['Informatique', 'Imprimante multifonction laser', 'Canon', 'MF3010', 145000, null, 5, false, '12 mois', 'Impression, copie et numérisation en noir et blanc.', "Vitesse : 18 pages/min\nConnexion : USB"],
            ['Informatique', 'Onduleur 1500 VA', 'APC', 'BX1500MI', 98000, null, 12, false, '24 mois', 'Protège vos équipements des coupures et surtensions.', "Puissance : 1500 VA / 900 W\nPrises : 4"],
            ['Énergie solaire', 'Panneau solaire 450 W monocristallin', 'Jinko', 'JKM450M', 115000, 125000, 30, false, '10 ans', 'Panneau haut rendement pour installations résidentielles et professionnelles.', "Puissance : 450 Wc\nRendement : 20,8 %"],
            ['Énergie solaire', 'Onduleur hybride 5 kW', 'Growatt', 'SPF-5000ES', 650000, null, 4, false, '24 mois', 'Gère panneaux, batteries et réseau électrique.', "Puissance : 5 kW\nTension batterie : 48 V"],
            ['Énergie solaire', 'Batterie lithium 48 V 100 Ah', 'Pylontech', 'US5000', 1150000, null, 2, false, '5 ans', 'Stockage d\'énergie longue durée.', "Capacité : 4,8 kWh\nCycles : 6000"],
            ['Sécurité & réseau', 'Kit vidéosurveillance 4 caméras', 'Hikvision', 'KIT-4CH', 285000, 320000, 7, false, '12 mois', 'Kit complet avec enregistreur et disque dur.', "Caméras : 4 × 2 MP\nEnregistreur : 4 voies\nDisque : 1 To"],
            ['Sécurité & réseau', 'Caméra IP dôme 4 MP', 'Dahua', 'IPC-HDW1431', 45000, null, 20, false, '12 mois', 'Caméra intérieure/extérieure avec vision de nuit.', "Résolution : 4 MP\nVision nocturne : 30 m"],
            ['Sécurité & réseau', 'Point d\'accès Wi-Fi 6 plafonnier', 'Ubiquiti', 'U6-Lite', 89000, null, 14, false, '12 mois', 'Couverture Wi-Fi professionnelle pour bureaux et hôtels.', "Norme : Wi-Fi 6\nAlimentation : PoE"],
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
            ['Climatisation d\'un immeuble de bureaux', 'Climatisation', 'Compagnie d\'assurances', 'Abidjan, Plateau', '2026-11-05', true, '48 climatiseurs Inverter installés sur 6 étages, sans interrompre l\'activité.', "Bilan thermique de chaque bureau, fourniture de 48 splits Inverter ATL Electronics, pose des liaisons frigorifiques et des évacuations, mise en service et formation du personnel.\n\nContrat d'entretien trimestriel inclus."],
            ['Centrale solaire de 20 kWc pour une clinique', 'Énergie solaire', 'Clinique privée', 'Yamoussoukro', '2026-10-15', true, 'Autonomie électrique de jour et réduction de 60 % de la facture d\'électricité.', "Étude de consommation, dimensionnement, fourniture de 44 panneaux de 450 W, 4 onduleurs hybrides et 30 kWh de batteries, puis installation et mise en service.\n\nUn contrat de maintenance annuel accompagne l'installation."],
            ['Vidéosurveillance d\'un entrepôt logistique', 'Sécurité & réseau', 'Société de distribution', 'Abidjan, Yopougon', '2026-06-12', true, '32 caméras HD avec consultation à distance sur smartphone.', "Audit des zones sensibles, pose de 32 caméras IP, enregistreur 32 voies avec 30 jours d'archives et formation des agents."],
            ['Équipement d\'un hôtel de 40 chambres', 'Électroménager', 'Hôtel', 'Grand-Bassam', '2026-04-20', false, 'Climatiseurs, téléviseurs et réfrigérateurs pour toutes les chambres.', "Fourniture et installation de 40 climatiseurs, 40 téléviseurs 43\" et 40 mini-réfrigérateurs, avec livraison et pose en 10 jours."],
        ];
        foreach ($projects as [$title, $sector, $pclient, $loc, $date, $feat, $summary, $desc]) {
            Project::create(['title' => $title, 'slug' => Str::slug($title), 'sector' => $sector, 'client' => $pclient, 'location' => $loc,
                'completed_on' => $date, 'is_featured' => $feat, 'is_published' => true, 'summary' => $summary, 'description' => $desc]);
        }

        // Photos de démonstration libres de droits (Unsplash), affichées par URL.
        $photos = [
            'Climatiseur split 1 CV' => 'https://images.unsplash.com/photo-1762341123870-d706f257a12e?w=800&q=80&auto=format&fit=crop',
            'Climatiseur split 1,5 CV Inverter' => 'https://images.unsplash.com/photo-1718203862467-c33159fdc504?w=800&q=80&auto=format&fit=crop',
            'Climatiseur split 2 CV' => 'https://images.unsplash.com/photo-1776860150250-757406c52438?w=800&q=80&auto=format&fit=crop',
            'Climatiseur split 3 CV Inverter' => 'https://images.unsplash.com/photo-1718203862467-c33159fdc504?w=800&q=80&auto=format&fit=crop',
            'Téléviseur LED 43" Full HD' => 'https://images.unsplash.com/photo-1567690187548-f07b1d7bf5a9?w=800&q=80&auto=format&fit=crop',
            'Smart TV 55" 4K UHD' => 'https://images.unsplash.com/photo-1646861039459-fd9e3aabf3fb?w=800&q=80&auto=format&fit=crop',
            'Barre de son 2.1 Bluetooth' => 'https://images.unsplash.com/photo-1604914416956-38b08c516877?w=800&q=80&auto=format&fit=crop',
            'Réfrigérateur américain 500 L' => 'https://images.unsplash.com/photo-1721613877687-c9099b698faa?w=800&q=80&auto=format&fit=crop',
            'Congélateur coffre 300 L' => 'https://images.unsplash.com/photo-1487560227971-981afbe1c020?w=800&q=80&auto=format&fit=crop',
            'Machine à laver 7 kg' => 'https://images.unsplash.com/photo-1626806819282-2c1dc01a5e0c?w=800&q=80&auto=format&fit=crop',
            'Ventilateur sur pied 16"' => 'https://images.unsplash.com/photo-1665298455913-dd43714f5ad1?w=800&q=80&auto=format&fit=crop',
            'Ordinateur portable 15,6" Core i5' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800&q=80&auto=format&fit=crop',
            'Imprimante multifonction laser' => 'https://images.unsplash.com/photo-1612815154858-60aa4c59eaa6?w=800&q=80&auto=format&fit=crop',
            'Onduleur 1500 VA' => 'https://images.unsplash.com/photo-1716062890647-60feae0609d0?w=800&q=80&auto=format&fit=crop',
            'Panneau solaire 450 W monocristallin' => 'https://images.unsplash.com/photo-1558449028-b53a39d100fc?w=800&q=80&auto=format&fit=crop',
            'Onduleur hybride 5 kW' => 'https://images.unsplash.com/photo-1780445392417-68b9dccc45f2?w=800&q=80&auto=format&fit=crop',
            'Batterie lithium 48 V 100 Ah' => 'https://images.unsplash.com/photo-1592318348310-f31b61a931c8?w=800&q=80&auto=format&fit=crop',
            'Kit vidéosurveillance 4 caméras' => 'https://images.unsplash.com/photo-1496368077930-c1e31b4e5b44?w=800&q=80&auto=format&fit=crop',
            'Caméra IP dôme 4 MP' => 'https://images.unsplash.com/photo-1528312635006-8ea0bc49ec63?w=800&q=80&auto=format&fit=crop',
            'Point d\'accès Wi-Fi 6 plafonnier' => 'https://images.unsplash.com/photo-1606904825846-647eb07f5be2?w=800&q=80&auto=format&fit=crop',
        ];
        foreach ($photos as $title => $url) {
            Product::where('title', $title)->update(['image_url' => $url]);
        }
        $projectPhotos = [
            'climatisation' => 'https://images.unsplash.com/photo-1667983453881-4992fe86ab1b?w=800&q=80&auto=format&fit=crop',
            'energie' => 'https://images.unsplash.com/photo-1509391366360-2e959784a276?w=800&q=80&auto=format&fit=crop',
            'securite' => 'https://images.unsplash.com/photo-1618482914248-29272d021005?w=800&q=80&auto=format&fit=crop',
            'electromenager' => 'https://images.unsplash.com/photo-1595935736128-db1f0a261263?w=800&q=80&auto=format&fit=crop',
        ];
        foreach (Project::all() as $project) {
            foreach ($projectPhotos as $key => $url) {
                if (str_contains(Str::slug($project->sector ?? ''), $key)) {
                    $project->update(['image_url' => $url]);
                }
            }
        }

        // Prix de gros : environ 12 % de moins que le prix public, dès 5 unités (3 pour les gros appareils).
        foreach (Product::all() as $product) {
            $min = $product->price >= 300000 ? 3 : 5;
            $product->update(['wholesale_price' => (int) (round($product->price * 0.88 / 500) * 500), 'wholesale_min_qty' => $min]);
        }

        // Gestion de stock : fournisseurs (fictifs, démo), prix d'achat, seuils, et stock initial tracé comme une livraison.
        $sup = [
            'asie' => Supplier::create(['name' => 'Asia Import Électronique (démo)', 'contact_name' => 'Service export', 'phone' => '+86 20 0000 0000', 'country' => 'Chine']),
            'solaire' => Supplier::create(['name' => 'Solaire Distribution CI (démo)', 'contact_name' => 'Kouassi A.', 'phone' => '0709090909', 'country' => 'Côte d\'Ivoire', 'address' => 'Zone 4, Abidjan']),
            'it' => Supplier::create(['name' => 'Informatique & Sécurité Pro (démo)', 'contact_name' => 'Diallo S.', 'phone' => '0505050505', 'country' => 'Côte d\'Ivoire', 'address' => 'Plateau, Abidjan']),
        ];
        $bySector = ['Énergie solaire' => 'solaire', 'Informatique' => 'it', 'Sécurité & réseau' => 'it'];
        foreach (Product::with('category')->get() as $product) {
            $initial = $product->stock;
            $supplier = $sup[$bySector[$product->category?->name] ?? 'asie'];
            $product->update([
                'stock' => 0, 'supplier_id' => $supplier->id,
                'purchase_price' => (int) (round($product->price * 0.72 / 500) * 500),
                'alert_threshold' => $product->price >= 300000 ? 3 : 5,
            ]);
            if ($initial > 0) {
                $stockService->entry($product, $initial, $admin, ['supplier_id' => $supplier->id, 'unit_price' => $product->purchase_price, 'reason' => 'Stock initial (bon BL-'.str_pad((string) $product->id, 4, '0', STR_PAD_LEFT).')']);
            }
        }
        StockMovement::query()->update(['created_at' => now()->subDays(3)]);

        $p = Product::pluck('id', 'slug');
        $o1 = $orders->place($client, [$p['climatiseur-split-15-cv-inverter'] => 2, $p['ventilateur-sur-pied-16'] => 1], ['delivery_method' => 'livraison', 'customer_name' => $client->name, 'phone' => $client->phone, 'address' => 'Riviera 2, près de la pharmacie', 'city' => 'Cocody']);
        $orders->changeStatus($o1, 'livree');
        $o2 = $orders->place($client2, [$p['televiseur-led-43-full-hd'] => 1], ['delivery_method' => 'retrait', 'customer_name' => $client2->name, 'phone' => $client2->phone]);
        $orders->changeStatus($o2, 'confirmee');
        $orders->place($client, [$p['refrigerateur-americain-500-l'] => 1], ['delivery_method' => 'livraison', 'customer_name' => $client->name, 'phone' => $client->phone, 'address' => 'Riviera 2, près de la pharmacie', 'city' => 'Cocody', 'notes' => 'Appeler avant de passer.']);

        // Ventes au comptoir (boutique) et une casse : même stock que le site.
        $stockService->sell([['product_id' => $p['ventilateur-sur-pied-16'], 'quantity' => 2], ['product_id' => $p['onduleur-1500-va'], 'quantity' => 1]], $admin, ['payment_method' => 'especes', 'amount_paid' => 150000, 'customer_name' => 'Client comptoir']);
        $stockService->sell([['product_id' => $p['climatiseur-split-1-cv'], 'quantity' => 1]], $admin, ['payment_method' => 'mobile_money']);
        $stockService->exit(Product::find($p['camera-ip-dome-4-mp']), 1, $admin, 'Casse – carton abîmé à la livraison');

        QuoteRequest::create(['number' => QuoteRequest::nextNumber(), 'name' => 'Koffi Yao', 'company' => 'Hôtel Les Palmiers', 'phone' => '0707080910', 'email' => 'direction@palmiers.example', 'city' => 'Assinie',
            'subject' => 'Climatisation de 30 chambres d\'hôtel', 'message' => "Nous souhaitons équiper 30 chambres de climatiseurs Inverter, avec installation. Merci de prévoir une visite.", 'status' => 'nouveau',
            'project_id' => Project::where('sector', 'Climatisation')->value('id')]);
        QuoteRequest::create(['number' => QuoteRequest::nextNumber(), 'user_id' => $client2->id, 'name' => $client2->name, 'phone' => $client2->phone, 'city' => 'Cocody',
            'subject' => 'Devis : Smart TV 55" 4K UHD', 'message' => 'Besoin de 6 téléviseurs pour une salle de réunion et un hall, avec fixation murale.', 'status' => 'en_cours',
            'product_id' => $p['smart-tv-55-4k-uhd']]);
    }
}
