<?php

namespace Database\Seeders;

use App\Models\{Agriculteur, Categorie, Client, Ferme, Produit};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    private function fiche(array $sections): string
    {
        $lignes = [];
        foreach ($sections as $titre => $texte) {
            $lignes[] = $titre . '::' . $texte;
        }
        return implode("\n", $lignes);
    }

    public function run(): void
    {
        Client::create([
            'nom' => 'Test', 'prenom' => 'Client', 'email' => 'test@bio.ma',
            'mot_de_passe' => Hash::make('password'),
            'telephone' => '0600000000', 'adresse' => '12 rue des Fleurs, Casablanca',
        ]);

        $a1 = Agriculteur::create(['nom' => 'Benali', 'prenom' => 'Youssef', 'telephone' => '0611111111', 'email' => 'youssef@ferme.ma', 'adresse' => 'Meknès']);
        $a2 = Agriculteur::create(['nom' => 'Alaoui', 'prenom' => 'Fatima', 'telephone' => '0622222222', 'email' => 'fatima@ferme.ma', 'adresse' => 'Agadir']);
        $a3 = Agriculteur::create(['nom' => 'Idrissi', 'prenom' => 'Omar', 'telephone' => '0633333333', 'email' => 'omar@ferme.ma', 'adresse' => 'Ifrane']);

        $f1 = Ferme::create(['nom_ferme' => 'Ferme du Soleil', 'localisation' => 'Meknès', 'superficie' => 12.5, 'certification_bio' => 'Ecocert', 'id_agriculteur' => $a1->id_agriculteur]);
        $f2 = Ferme::create(['nom_ferme' => "Les Jardins d'Agadir", 'localisation' => 'Agadir', 'superficie' => 8, 'certification_bio' => 'Ecocert', 'id_agriculteur' => $a2->id_agriculteur]);
        $f3 = Ferme::create(['nom_ferme' => 'Ferme des Cèdres', 'localisation' => 'Ifrane', 'superficie' => 20, 'certification_bio' => 'Bio Maroc', 'id_agriculteur' => $a3->id_agriculteur]);

        $legumes = Categorie::create(['nom_categorie' => 'Légumes', 'description' => 'Légumes frais de saison']);
        $fruits  = Categorie::create(['nom_categorie' => 'Fruits', 'description' => 'Fruits bio mûris au soleil']);
        $laitiers = Categorie::create(['nom_categorie' => 'Produits laitiers', 'description' => 'Lait, fromages et œufs fermiers']);
        $epicerie = Categorie::create(['nom_categorie' => 'Épicerie', 'description' => "Miel, huile d'olive, céréales"]);

        $liste = [
            ['Tomates bio', 'tomates', $this->fiche([
                'Présentation' => "Tomates rondes, juteuses et parfumées, récoltées à pleine maturité.",
                'Culture' => "Les graines sont semées en pépinière à la fin de l'hiver, puis les jeunes plants sont repiqués en pleine terre quand il ne gèle plus. Pas de pesticides de synthèse : le compost nourrit le sol, la paille garde l'humidité et les coccinelles mangent les pucerons. L'arrosage se fait goutte à goutte.",
                'Saison' => "De juin à octobre en plein champ.",
                'Conservation' => "À température ambiante, à l'abri du soleil, jusqu'à 5 jours. Évitez le réfrigérateur pour garder tout le goût.",
                'Bienfaits' => "Riches en vitamine C et en lycopène, un antioxydant naturel.",
            ]), 12.00, 'kg', 80, $f1, $legumes],

            ['Carottes bio', 'carottes', $this->fiche([
                'Présentation' => "Carottes croquantes et sucrées, cultivées dans une terre meuble.",
                'Culture' => "Les graines sont semées directement dans un sol léger, sans cailloux, pour que les racines poussent bien droites. Les jeunes plants sont éclaircis à la main, le désherbage est manuel et la récolte a lieu 3 à 4 mois après le semis.",
                'Saison' => "Presque toute l'année, avec un goût plus sucré de l'automne au printemps.",
                'Conservation' => "Environ 2 semaines au bac à légumes du réfrigérateur, sans les fanes.",
                'Bienfaits' => "Riches en bêta-carotène (vitamine A), bonnes pour la vue et la peau.",
            ]), 8.00, 'kg', 100, $f1, $legumes],

            ['Courgettes bio', 'courgettes', $this->fiche([
                'Présentation' => "Courgettes tendres, à la chair fine et peu amère.",
                'Culture' => "Semées au printemps quand la terre est chaude, elles sont plantées en buttes enrichies de compost. On les arrose au pied, sans mouiller les feuilles, pour éviter les maladies. On cueille à 15 ou 20 cm, ce qui encourage la plante à produire davantage.",
                'Saison' => "D'avril à octobre.",
                'Conservation' => "5 à 7 jours au réfrigérateur.",
                'Bienfaits' => "Légères (environ 17 kcal pour 100 g), riches en eau, en potassium et en fibres.",
            ]), 10.00, 'kg', 60, $f2, $legumes],

            ['Pommes de terre bio', 'pommes-de-terre', $this->fiche([
                'Présentation' => "Pommes de terre à la chair ferme, idéales pour les frites maison, les gratins et les purées.",
                'Culture' => "Des tubercules sont plantés en rangs, puis la terre est ramenée au pied des plantes (le buttage) pour que les pommes de terre ne verdissent pas à la lumière. Les cultures changent de parcelle chaque année pour éviter les maladies. La récolte se fait quand le feuillage jaunit et sèche.",
                'Saison' => "Récolte au printemps et en automne, disponibles toute l'année grâce à leur bonne conservation.",
                'Conservation' => "Au frais, au sec et à l'obscurité, plusieurs semaines. Ne mangez pas celles qui ont verdi.",
                'Bienfaits' => "Source d'énergie (glucides), de potassium et de vitamine C.",
            ]), 7.00, 'kg', 150, $f3, $legumes],

            ['Oranges bio', 'oranges', $this->fiche([
                'Présentation' => "Oranges sucrées et très juteuses, parfaites pour le jus frais.",
                'Culture' => "Les orangers poussent en vergers. Le sol est nourri avec du compost et des plantes qui l'enrichissent naturellement, l'arrosage se fait goutte à goutte et les insectes utiles combattent les parasites. Les fruits sont cueillis à la main quand ils sont mûrs.",
                'Saison' => "De novembre à avril.",
                'Conservation' => "1 semaine à température ambiante, jusqu'à 3 semaines au frais.",
                'Bienfaits' => "Riches en vitamine C et en fibres, elles aident à soutenir les défenses naturelles.",
            ]), 9.00, 'kg', 120, $f2, $fruits],

            ['Fraises bio', 'fraises', $this->fiche([
                'Présentation' => "Fraises parfumées, rouges jusqu'au cœur.",
                'Culture' => "Les plants sont installés sur de petites buttes couvertes de paille, ce qui garde les fruits propres et au sec. L'arrosage est limité et se fait goutte à goutte. Les fraises sont cueillies à la main tous les 2 ou 3 jours, uniquement quand elles sont bien rouges.",
                'Saison' => "De février à juin.",
                'Conservation' => "2 à 3 jours au réfrigérateur. Ne les lavez qu'au moment de les manger.",
                'Bienfaits' => "Très riches en vitamine C et en antioxydants, et peu caloriques.",
            ]), 25.00, 'kg', 40, $f2, $fruits],

            ['Pommes bio', 'pommes', $this->fiche([
                'Présentation' => "Pommes croquantes de montagne, à la peau fine.",
                'Culture' => "Les pommiers fleurissent au printemps et sont pollinisés par les abeilles. Sans pesticides de synthèse : des pièges naturels éloignent les insectes, de l'herbe pousse entre les rangs et les arbres sont taillés en hiver. La cueillette se fait à la main en automne.",
                'Saison' => "De septembre à décembre.",
                'Conservation' => "2 à 4 semaines dans un endroit frais.",
                'Bienfaits' => "Riches en fibres et en vitamine C. Comme elles sont bio, on peut les manger avec la peau.",
            ]), 15.00, 'kg', 90, $f3, $fruits],

            ['Lait frais bio', 'lait', $this->fiche([
                'Présentation' => "Lait entier de vaches nourries à l'herbe.",
                'Élevage' => "Les vaches vivent en plein air et mangent l'herbe des prairies, sans OGM. Elles sont traites chaque jour et le lait est refroidi tout de suite après la traite.",
                'Saison' => "Toute l'année, avec un lait plus riche au printemps quand l'herbe abonde.",
                'Conservation' => "3 jours au réfrigérateur. Faites-le bouillir avant de le boire.",
                'Bienfaits' => "Source de calcium, de protéines et de vitamines B.",
            ]), 8.50, 'litre', 50, $f3, $laitiers],

            ['Œufs fermiers bio', 'oeufs', $this->fiche([
                'Présentation' => "Boîte de 12 œufs frais de poules élevées en plein air.",
                'Élevage' => "Les poules ont accès à un grand parcours extérieur et mangent des céréales bio. Les œufs sont ramassés chaque jour.",
                'Saison' => "Toute l'année.",
                'Conservation' => "Jusqu'à 3 semaines au frais. Faites-les cuire à cœur.",
                'Bienfaits' => "Protéines complètes, vitamines A, D et B12.",
            ]), 30.00, 'boîte', 70, $f1, $laitiers],

            ['Fromage de chèvre', 'fromage-chevre', $this->fiche([
                'Présentation' => "Fromage de chèvre frais, crémeux et légèrement acidulé.",
                'Fabrication' => "Le lait de chèvres élevées en plein air est caillé avec de la présure, puis égoutté lentement dans des faisselles. Le fromage est salé à la main et vendu frais, sans conservateur.",
                'Saison' => "Toute l'année.",
                'Conservation' => "5 à 7 jours au réfrigérateur.",
                'Bienfaits' => "Riche en calcium et en protéines.",
            ]), 45.00, 'pièce', 30, $f3, $laitiers],

            ['Miel de thym bio', 'miel', $this->fiche([
                'Présentation' => "Miel de thym, pot de 500 g, au parfum intense.",
                'Récolte' => "Les abeilles butinent le thym sauvage au printemps. L'apiculteur récolte les cadres de miel mûr, puis extrait le miel à froid, sans le chauffer, pour garder tous ses arômes.",
                'Saison' => "Récolte annuelle, disponible toute l'année.",
                'Conservation' => "À l'abri de la lumière, à température ambiante, pendant des années. S'il cristallise, c'est naturel.",
                'Bienfaits' => "Énergie naturelle et douceur pour la gorge. Ne pas donner aux bébés de moins d'un an.",
            ]), 85.00, 'pot', 35, $f1, $epicerie],

            ['Huile d\'olive bio', 'huile-olive', $this->fiche([
                'Présentation' => "Huile d'olive vierge extra, première pression à froid, bouteille de 1 litre.",
                'Culture' => "Les oliviers sont cultivés sans pesticides de synthèse. Les olives sont cueillies à la main à maturité et pressées dans les 24 heures, à moins de 27 °C : c'est la pression à froid, qui garde les arômes et les antioxydants.",
                'Saison' => "Récolte des olives d'octobre à décembre.",
                'Conservation' => "À l'abri de la lumière et de la chaleur, bouteille bien fermée. Une fois ouverte, consommez-la en 2 à 3 mois.",
                'Bienfaits' => "Riche en acides gras mono-insaturés et en vitamine E.",
            ]), 95.00, 'bouteille', 45, $f1, $epicerie],
        ];

        foreach ($liste as [$nom, $image, $desc, $prix, $unite, $stock, $ferme, $cat]) {
            Produit::create([
                'nom_produit' => $nom, 'image' => $image, 'description' => $desc, 'prix' => $prix,
                'unite' => $unite, 'stock' => $stock,
                'id_ferme' => $ferme->id_ferme, 'id_categorie' => $cat->id_categorie,
            ]);
        }
    }
}