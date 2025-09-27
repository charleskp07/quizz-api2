<?php

namespace Database\Seeders;

use App\Models\Phase;
use App\Models\Question;
use App\Models\Theme;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       $phase1 = Phase::create([
            'name' => 'Débutant - Algorithmique',
            'description' => 'Concepts de base de l\'algorithmique',
            'points_per_question' => 5,
            'order' => 1
        ]);

        $phase2 = Phase::create([
            'name' => 'Intermédiaire - Programmation procédurale',
            'description' => 'Programmation procédurale et structures de données',
            'points_per_question' => 10,
            'order' => 2
        ]);

        $phase3 = Phase::create([
            'name' => 'Avancé - POO',
            'description' => 'Programmation Orientée Objet',
            'points_per_question' => 15,
            'order' => 3
        ]);

        // Créer les thèmes pour la Phase 1
        $theme1 = Theme::create([
            'phase_id' => $phase1->id,
            'name' => 'Les systèmes de numération',
            'description' => 'Binaire, décimal, hexadécimal'
        ]);

        $theme2 = Theme::create([
            'phase_id' => $phase1->id,
            'name' => 'Les boucles',
            'description' => 'For, While, Do-While'
        ]);

        $theme3 = Theme::create([
            'phase_id' => $phase1->id,
            'name' => 'Les conditions',
            'description' => 'If, Else, Switch'
        ]);

        // Créer les thèmes pour la Phase 2
        $theme4 = Theme::create([
            'phase_id' => $phase2->id,
            'name' => 'Fonctions et procédures',
            'description' => 'Création et utilisation de fonctions'
        ]);

        $theme5 = Theme::create([
            'phase_id' => $phase2->id,
            'name' => 'Tableaux et structures',
            'description' => 'Manipulation des données structurées'
        ]);

        // Créer les thèmes pour la Phase 3
        $theme6 = Theme::create([
            'phase_id' => $phase3->id,
            'name' => 'Classes et objets',
            'description' => 'Concepts de base de la POO'
        ]);

        $theme7 = Theme::create([
            'phase_id' => $phase3->id,
            'name' => 'Héritage et polymorphisme',
            'description' => 'Concepts avancés de la POO'
        ]);

        // Questions pour "Les systèmes de numération"
        Question::create([
            'theme_id' => $theme1->id,
            'question' => 'Combien vaut 1010 en binaire en décimal ?',
            'options' => ['8', '10', '12', '16'],
            'correct_answer' => 1
        ]);

        Question::create([
            'theme_id' => $theme1->id,
            'question' => 'Quelle est la base du système hexadécimal ?',
            'options' => ['8', '10', '16', '32'],
            'correct_answer' => 2
        ]);

        // Questions pour "Les boucles"
        Question::create([
            'theme_id' => $theme2->id,
            'question' => 'Quelle boucle s\'exécute au moins une fois ?',
            'options' => ['for', 'while', 'do-while', 'foreach'],
            'correct_answer' => 2
        ]);

        Question::create([
            'theme_id' => $theme2->id,
            'question' => 'Quel mot-clé permet de sortir d\'une boucle ?',
            'options' => ['exit', 'break', 'stop', 'end'],
            'correct_answer' => 1
        ]);

        // Questions pour "Les conditions"
        Question::create([
            'theme_id' => $theme3->id,
            'question' => 'Quelle structure permet de tester plusieurs valeurs d\'une variable ?',
            'options' => ['if', 'if-else', 'switch', 'while'],
            'correct_answer' => 2
        ]);

        Question::create([
            'theme_id' => $theme3->id,
            'question' => 'Quel opérateur logique représente "ET" ?',
            'options' => ['||', '&&', '!', '=='],
            'correct_answer' => 1
        ]);

        // Questions pour "Fonctions et procédures"
        Question::create([
            'theme_id' => $theme4->id,
            'question' => 'Quelle est la différence entre une fonction et une procédure ?',
            'options' => [
                'Aucune différence',
                'Une fonction retourne une valeur, pas une procédure',
                'Une procédure est plus rapide',
                'Une fonction ne peut pas avoir de paramètres'
            ],
            'correct_answer' => 1
        ]);

        // Questions pour "Tableaux et structures"
        Question::create([
            'theme_id' => $theme5->id,
            'question' => 'Quel est l\'index du premier élément d\'un tableau ?',
            'options' => ['-1', '0', '1', '2'],
            'correct_answer' => 1
        ]);

        // Questions pour "Classes et objets"
        Question::create([
            'theme_id' => $theme6->id,
            'question' => 'Qu\'est-ce qu\'une instance de classe ?',
            'options' => [
                'Une méthode',
                'Un attribut',
                'Un objet',
                'Une variable'
            ],
            'correct_answer' => 2
        ]);

        Question::create([
            'theme_id' => $theme6->id,
            'question' => 'Quel mot-clé permet de créer une nouvelle instance ?',
            'options' => ['create', 'new', 'make', 'instance'],
            'correct_answer' => 1
        ]);

        // Questions pour "Héritage et polymorphisme"
        Question::create([
            'theme_id' => $theme7->id,
            'question' => 'Qu\'est-ce que l\'héritage en POO ?',
            'options' => [
                'La capacité d\'une classe à utiliser les propriétés d\'une autre',
                'La création d\'objets multiples',
                'La surcharge de méthodes',
                'L\'encapsulation des données'
            ],
            'correct_answer' => 0
        ]);

        echo "Base de données peuplée avec succès!\n";
    }
}
