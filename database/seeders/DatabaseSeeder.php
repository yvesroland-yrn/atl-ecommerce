<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Données de démonstration. Mot de passe des comptes : password
 */
class DatabaseSeeder extends Seeder
{
    public function run(OrderService $orders): void
    {
        $admin = User::create(['name' => 'Gérant ATL', 'email' => 'admin@atl.test', 'phone' => '0700000000', 'password' => 'password']);
        $admin->forceFill(['is_admin' => true])->save();
        $client = User::create(['name' => 'Fatou Diabaté', 'email' => 'client@atl.test', 'phone' => '0701020304', 'password' => 'password']);
        $client2 = User::create(['name' => 'Jean-Marc N\'Dri', 'email' => 'jm@atl.test', 'phone' => '0505060708', 'password' => 'password']);

        $cats = collect(['Romans africains', 'Scolaire', 'Jeunesse', 'Religion', 'Développement personnel', 'Papeterie'])
            ->mapWithKeys(fn ($name, $i) => [$name => Category::create(['name' => $name, 'slug' => Str::slug($name), 'position' => $i + 1])]);

        $items = [
            ['Romans africains', 'L\'Aventure ambiguë', 'Cheikh Hamidou Kane', 'Julliard', 5000, null, 12, true, 'Samba Diallo, jeune Diallobé, est envoyé à l\'école étrangère. Un classique sur la rencontre entre deux cultures.'],
            ['Romans africains', 'Une si longue lettre', 'Mariama Bâ', 'NEA', 4000, 4500, 15, true, 'Ramatoulaye écrit à son amie Aïssatou : un roman épistolaire majeur de la littérature africaine.'],
            ['Romans africains', 'Allah n\'est pas obligé', 'Ahmadou Kourouma', 'Seuil', 6500, null, 8, true, 'Le récit de Birahima, enfant-soldat, prix Renaudot 2000.'],
            ['Romans africains', 'Les Soleils des indépendances', 'Ahmadou Kourouma', 'Seuil', 6000, null, 3, false, 'Fama, dernier descendant des princes Doumbouya, face aux indépendances.'],
            ['Romans africains', 'Le Monde s\'effondre', 'Chinua Achebe', 'Présence Africaine', 5500, null, 10, false, 'Okonkwo et le village d\'Umuofia face à l\'arrivée des colons.'],
            ['Romans africains', 'L\'Enfant noir', 'Camara Laye', 'Plon', 4500, null, 0, false, 'Souvenirs d\'enfance en Haute-Guinée.'],
            ['Scolaire', 'Mathématiques CM2', 'Collectif', 'NEI-CEDA', 3900, null, 40, true, 'Manuel conforme au programme officiel.'],
            ['Scolaire', 'Français 6e', 'Collectif', 'NEI-CEDA', 4900, null, 25, false, 'Lecture, grammaire, conjugaison et expression écrite.'],
            ['Scolaire', 'Physique-Chimie Terminale D', 'Collectif', 'Hachette', 8500, 9500, 4, false, 'Cours, exercices corrigés et sujets type bac.'],
            ['Scolaire', 'Dictionnaire Le Robert Junior', 'Le Robert', 'Le Robert', 12500, null, 7, true, 'Le dictionnaire des 7–11 ans.'],
            ['Jeunesse', 'Aya de Yopougon – Tome 1', 'Marguerite Abouet', 'Gallimard', 9500, null, 9, true, 'La BD culte sur la vie à Yopougon dans les années 70.'],
            ['Jeunesse', 'Contes d\'Afrique', 'Collectif', 'Flammarion', 4500, null, 11, false, 'Un recueil de contes traditionnels illustrés.'],
            ['Jeunesse', 'Le Petit Prince', 'Antoine de Saint-Exupéry', 'Gallimard', 3800, null, 2, false, 'Le conte poétique et philosophique incontournable.'],
            ['Religion', 'La Bible – Louis Segond', null, 'Alliance biblique', 7000, null, 14, false, 'Édition de référence, couverture rigide.'],
            ['Religion', 'Le Saint Coran (arabe-français)', null, 'Al Bouraq', 8500, null, 10, false, 'Édition bilingue avec traduction du sens des versets.'],
            ['Développement personnel', 'Père riche, père pauvre', 'Robert Kiyosaki', 'Un monde différent', 9000, 10000, 6, true, 'Ce que les riches enseignent à leurs enfants à propos de l\'argent.'],
            ['Développement personnel', 'Les 7 habitudes', 'Stephen Covey', 'J\'ai lu', 6500, null, 5, false, 'Les habitudes de ceux qui réalisent tout ce qu\'ils entreprennent.'],
            ['Développement personnel', 'L\'Alchimiste', 'Paulo Coelho', 'J\'ai lu', 4500, null, 13, true, 'Le voyage initiatique de Santiago, berger andalou.'],
            ['Papeterie', 'Cahier 200 pages grands carreaux', null, 'Clairefontaine', 1000, null, 120, false, 'Format 17×22, papier 90 g.'],
            ['Papeterie', 'Stylo à bille bleu (boîte de 50)', null, 'Bic', 6000, null, 8, false, 'Pointe moyenne, encre bleue.'],
            ['Papeterie', 'Calculatrice scientifique fx-92', null, 'Casio', 13500, 15000, 4, false, 'Recommandée du collège au lycée.'],
            ['Papeterie', 'Ardoise + craies', null, 'Maped', 1200, null, 35, false, 'Ardoise double face avec boîte de craies.'],
        ];

        foreach ($items as $i => [$cat, $title, $author, $publisher, $price, $old, $stock, $featured, $desc]) {
            $p = Product::create([
                'category_id' => $cats[$cat]->id,
                'title' => $title,
                'slug' => Str::slug($title),
                'author' => $author,
                'publisher' => $publisher,
                'isbn' => $cat === 'Papeterie' ? null : '978'.str_pad((string) (2070000000 + $i * 7919), 10, '0', STR_PAD_LEFT),
                'description' => $desc,
                'price' => $price,
                'old_price' => $old,
                'stock' => $stock,
                'is_featured' => $featured,
                'is_published' => true,
            ]);
            $p->forceFill(['created_at' => now()->subDays(count($items) - $i)])->save();
        }

        // Commandes de démonstration
        $p = Product::pluck('id', 'slug');
        $o1 = $orders->place($client, [$p['une-si-longue-lettre'] => 1, $p['laventure-ambigue'] => 1], ['delivery_method' => 'livraison', 'customer_name' => $client->name, 'phone' => $client->phone, 'address' => 'Riviera 2, près de la pharmacie', 'city' => 'Cocody']);
        $orders->changeStatus($o1, 'livree');
        $o2 = $orders->place($client2, [$p['mathematiques-cm2'] => 2, $p['cahier-200-pages-grands-carreaux'] => 10], ['delivery_method' => 'retrait', 'customer_name' => $client2->name, 'phone' => $client2->phone]);
        $orders->changeStatus($o2, 'confirmee');
        $orders->place($client, [$p['aya-de-yopougon-tome-1'] => 1], ['delivery_method' => 'livraison', 'customer_name' => $client->name, 'phone' => $client->phone, 'address' => 'Riviera 2, près de la pharmacie', 'city' => 'Cocody', 'notes' => 'Appeler avant de passer.']);
    }
}
