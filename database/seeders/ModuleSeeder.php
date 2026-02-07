<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Semestre;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    public function run(): void
    {
       // Informatique
$gi_s1  = Semestre::where('filiere','GI')   ->where('nom','S1')->first()->id;
$gi_s2  = Semestre::where('filiere','GI')   ->where('nom','S2')->first()->id;
$gi_s3  = Semestre::where('filiere','GI')   ->where('nom','S3')->first()->id;
$gi_s4  = Semestre::where('filiere','GI')   ->where('nom','S4')->first()->id;
$isitw_s5 = Semestre::where('filiere','ISITW')->where('nom','S5')->first()->id;
$cstc_s5  = Semestre::where('filiere','CSTC')->where('nom','S5')->first()->id;

// Agronomie
$ga_s1  = Semestre::where('filiere','GA')   ->where('nom','S1')->first()->id;
$ga_s2  = Semestre::where('filiere','GA')   ->where('nom','S2')->first()->id;
$ga_s3  = Semestre::where('filiere','GA')   ->where('nom','S3')->first()->id;
$ga_s4  = Semestre::where('filiere','GA')   ->where('nom','S4')->first()->id;
$ge_s1  = Semestre::where('filiere','GE')   ->where('nom','S1')->first()->id;
$ge_s2  = Semestre::where('filiere','GE')   ->where('nom','S2')->first()->id;
$ge_s3  = Semestre::where('filiere','GE')   ->where('nom','S3')->first()->id;
$ge_s4  = Semestre::where('filiere','GE')   ->where('nom','S4')->first()->id;
$etde_s1= Semestre::where('filiere','ETDE') ->where('nom','S1')->first()->id;
$bdapa_s5=Semestre::where('filiere','BDAPA')->where('nom','S5')->first()->id;

// Gestion
$tm_s1    = Semestre::where('filiere','TM')     ->where('nom','S1')->first()->id;
$tm_s2    = Semestre::where('filiere','TM')     ->where('nom','S2')->first()->id;
$tm_s3    = Semestre::where('filiere','TM')     ->where('nom','S3')->first()->id;
$tm_s4    = Semestre::where('filiere','TM')     ->where('nom','S4')->first()->id;
$cca_s5   = Semestre::where('filiere','CCA&CGF')->where('nom','S5')->first()->id;
        $modules = [
            // ===================== GI S1 =====================
            ['intitule' => 'Analyse1',                          'semestre_id' => $gi_s1, 'prof' => 'Bahraoui Zouhair',        'volume_horaire' => 40],
            ['intitule' => 'Algèbre',                            'semestre_id' => $gi_s1, 'prof' => 'El Ghoubari Zineb',      'volume_horaire' => 35],
            ['intitule' => 'Langage C',                          'semestre_id' => $gi_s1, 'prof' => 'Cherkaoui Badreddine',   'volume_horaire' => 30],
            ['intitule' => 'Compétences numériques',             'semestre_id' => $gi_s1, 'prof' => 'El Ogri Omar',           'volume_horaire' => 25],
            ['intitule' => 'Architecture et électronique',       'semestre_id' => $gi_s1, 'prof' => 'El Aroussi Mehdi',       'volume_horaire' => 35],
            ['intitule' => 'Anglais',                            'semestre_id' => $gi_s1, 'prof' => 'Boutabia Amina',         'volume_horaire' => 20],
            ['intitule' => 'Algorithmique',                      'semestre_id' => $gi_s1, 'prof' => 'Saidi Abdelali',         'volume_horaire' => 30],

            // ===================== GI S2 =====================
            ['intitule' => 'Analyse2',                          'semestre_id' => $gi_s2, 'prof' => 'Bahraoui Zouhair',        'volume_horaire' => 40],
            ['intitule' => 'Probabilités et Statistiques',      'semestre_id' => $gi_s2, 'prof' => 'El Ghoubari Zineb',      'volume_horaire' => 35],
            ['intitule' => 'Intelligence artificielle',         'semestre_id' => $gi_s2, 'prof' => 'Cherkaoui Badreddine',   'volume_horaire' => 30],
            ['intitule' => 'Langues étrangères',                'semestre_id' => $gi_s2, 'prof' => 'Boutabia Amina',         'volume_horaire' => 20],
            ['intitule' => 'Réseau informatique',               'semestre_id' => $gi_s2, 'prof' => 'Mabrouk Abdelfattah',           'volume_horaire' => 35],
            ['intitule' => 'Base de données relationnelles',   'semestre_id' => $gi_s2, 'prof' => 'El Aroussi Mehdi',         'volume_horaire' => 40],
            ['intitule' => 'Structure de Données',             'semestre_id' => $gi_s2, 'prof' => 'El Ogri Omar',       'volume_horaire' => 35],

            // ===================== GI S3 =====================
            ['intitule' => 'Système d\'exploitation',           'semestre_id' => $gi_s3, 'prof' => 'Saidi Abdelali',           'volume_horaire' => 35],
            ['intitule' => 'POO en JAVA',                        'semestre_id' => $gi_s3, 'prof' => 'Baddi Youssef',   'volume_horaire' => 40],
            ['intitule' => 'Développement Web 1',               'semestre_id' => $gi_s3, 'prof' => 'Toumi Hicham',         'volume_horaire' => 35],
            ['intitule' => 'Développement Web 2',               'semestre_id' => $gi_s3, 'prof' => 'Toumi Hicham',       'volume_horaire' => 35],
            ['intitule' => 'Génie Logiciel et UML',             'semestre_id' => $gi_s3, 'prof' => 'El Aroussi Mehdi',         'volume_horaire' => 30],
            ['intitule' => 'Communication Professionnelle',     'semestre_id' => $gi_s3, 'prof' => 'Ouhassou Youssef',                 'volume_horaire' => 20],
            ['intitule' => 'Bases de Données Avancées-Oracle',  'semestre_id' => $gi_s3, 'prof' => 'Mabrouk Abdelfattah',      'volume_horaire' => 40],

            // ===================== GI S4 =====================
            ['intitule' => 'Python et initiation IA',          'semestre_id' => $gi_s4, 'prof' => 'Baddi Youssef',   'volume_horaire' => 40],
            ['intitule' => 'IHM et Programmation Mobile',      'semestre_id' => $gi_s4, 'prof' => 'Toumi Hicham',       'volume_horaire' => 35],
            ['intitule' => 'Gestion de projet et Entreprenariat','semestre_id'=> $gi_s4, 'prof' => 'El Aroussi Mehdi',         'volume_horaire' => 30],
            ['intitule' => 'Francais',         'semestre_id' => $gi_s4, 'prof' => 'Zaiker Younes',       'volume_horaire' => 35],
            ['intitule' => 'Anglais',                          'semestre_id' => $gi_s4, 'prof' => 'Boutabia Amina',      'volume_horaire' => 20],
            
            // ===================== ISITW S5 ==================
            ['intitule' => 'Virtualisation et Cloud computing','semestre_id' => $isitw_s5, 'prof' => 'El Aroussi Mehdi',        'volume_horaire' => 40],
            ['intitule' => 'Langues étrangères',               'semestre_id' => $isitw_s5, 'prof' => 'Zaiker Mehdi',      'volume_horaire' => 20],
            ['intitule' => 'Conception et Méthodes Agiles',   'semestre_id' => $isitw_s5, 'prof' => 'El Aroussi Mehdi','volume_horaire' => 35],
            ['intitule' => 'Administration des systèmes et Réseaux','semestre_id'=> $isitw_s5, 'prof'=>'Cherkaoui Badreddine','volume_horaire'=>35],
            ['intitule' => 'Administration des bases de données','semestre_id'=>$isitw_s5, 'prof'=>'Mabrouk Abdelfattah','volume_horaire'=>35],
            ['intitule' => 'Anglais',                          'semestre_id' => $isitw_s5, 'prof' => 'Boutabia Amina',      'volume_horaire' => 20],
            ['intitule' => 'POO Java Spring',                 'semestre_id' => $isitw_s5, 'prof' => 'Zouani Younes','volume_horaire' => 40],
            ['intitule' => 'Développement Web FrontEnd',      'semestre_id' => $isitw_s5, 'prof' => 'Toumi Hicham',    'volume_horaire' => 35],

            // ===================== CSTC S5 ===================
            ['intitule' => 'Virtualisation et Cloud computing','semestre_id' => $cstc_s5, 'prof' => 'Saidi Abdelali',        'volume_horaire' => 40],
            ['intitule' => 'Entrepreneuriat',                  'semestre_id' => $cstc_s5, 'prof' => 'Gharrafi Mehdi',      'volume_horaire' => 30],
            ['intitule' => 'Les bases de la sécurité et la cryptographie','semestre_id'=>$cstc_s5,'prof'=>'El Ogri Omar','volume_horaire'=>35],
            ['intitule' => 'Scripting et Programmation POO',   'semestre_id' => $cstc_s5, 'prof' => 'El Ogri Omar',      'volume_horaire' => 35],
            ['intitule' => 'Administration avancée des systèmes','semestre_id'=>$cstc_s5,'prof'=>'Cherkaoui Badreddine','volume_horaire'=>35],
            ['intitule' => 'Anglais',                          'semestre_id' => $cstc_s5, 'prof' => 'Boutabia Amina',      'volume_horaire' => 20],
            ['intitule' => 'Français',                         'semestre_id' => $cstc_s5, 'prof' => 'Ouhassou Youssef',              'volume_horaire' => 20],
            ['intitule' => 'DevOps et DevSecOps',              'semestre_id' => $cstc_s5, 'prof' => 'Baddi Youssef',        'volume_horaire' => 40],
             // ===================== TM S1 =====================
            ['intitule' => 'Mathématiques Appliquées',        'semestre_id' => $tm_s1, 'prof' => 'El Ghoubari Zineb',     'volume_horaire' => 45],
            ['intitule' => 'Comptabilité Générale 1',        'semestre_id' => $tm_s1, 'prof' => 'Elktiri Lahoussine',      'volume_horaire' => 40],
            ['intitule' => 'Management',                     'semestre_id' => $tm_s1, 'prof' => 'Melliani Hamza',         'volume_horaire' => 35],
            ['intitule' => 'Économie Générale',              'semestre_id' => $tm_s1, 'prof' => 'El Mejdoub Mehdi',       'volume_horaire' => 35],
            ['intitule' => 'Introduction à l’étude du Droit','semestre_id'=>$tm_s1,'prof'=>'Daoui Marouane','volume_horaire'=>30],
            ['intitule' => 'Soft Skills (Méthodologie)',     'semestre_id' => $tm_s1, 'prof' => 'Armou Sara',             'volume_horaire' => 20],
            ['intitule' => 'Langues étrangères',             'semestre_id' => $tm_s1, 'prof' => 'Zaiker Younes',      'volume_horaire' => 20],
            // ===================== TM S2 =====================
           ['intitule' => 'Statistique Descriptive',        'semestre_id' => $tm_s2, 'prof' => 'El Rhoubari Zineb',      'volume_horaire' => 40],
           ['intitule' => 'Mathématiques Financières',      'semestre_id' => $tm_s2, 'prof' => 'Bahraoui Zouhair',     'volume_horaire' => 35],
           ['intitule' => 'Gestion des Ressources Humaines','semestre_id'=>$tm_s2,'prof'=>'Gharrafi Mehdi','volume_horaire'=>35],
           ['intitule' => 'Comptabilité Générale 2',        'semestre_id' => $tm_s2, 'prof' => 'Boualam Abdelaziz',      'volume_horaire' => 40],
           ['intitule' => 'Droit d’Entreprise',             'semestre_id' => $tm_s2, 'prof' => 'Daoui Marouane',         'volume_horaire' => 30],
           ['intitule' => 'Digital Skills',                 'semestre_id' => $tm_s2, 'prof' => 'El Ogri Omar',         'volume_horaire' => 25],
           ['intitule' => 'Langues étrangères',              'semestre_id' => $tm_s2, 'prof' => 'Boutabia Amina',      'volume_horaire' => 20],

            // ===================== TM S3 =====================
            ['intitule' => 'Marketing',                      'semestre_id' => $tm_s3, 'prof' => 'Daoui Marouane',             'volume_horaire' => 40],
            ['intitule' => 'Probabilités et Statistique Inférentielle','semestre_id'=>$tm_s3,'prof'=>'El Rhoubari Zineb','volume_horaire'=>40],
            ['intitule' => 'Comptabilité Analytique',        'semestre_id' => $tm_s3, 'prof' => 'Zaim Mehdi',      'volume_horaire' => 40],
            ['intitule' => 'Fiscalité d’Entreprise',          'semestre_id' => $tm_s3, 'prof' => 'El Hakkioui Mohammed ',       'volume_horaire' => 35],
            ['intitule' => 'Informatique de Gestion',        'semestre_id' => $tm_s3, 'prof' => 'El Aroussi Mehdi',         'volume_horaire' => 30],
            ['intitule' => 'Analyse Financière',           'semestre_id' => $tm_s3, 'prof' => 'Boualam Abdelaziz',             'volume_horaire' => 15],
            ['intitule' => 'Anglais Professionnel',              'semestre_id' => $tm_s3, 'prof' => 'Boutabia Amina',      'volume_horaire' => 20],

            // ===================== TM S4 =====================
            ['intitule' => 'Analyse Financière',              'semestre_id' => $tm_s4, 'prof' => 'Boualam Abdelaziz',      'volume_horaire' => 40],
            ['intitule' => 'Contrôle de Gestion',             'semestre_id' => $tm_s4, 'prof' => 'Gharrafi Mehdi',         'volume_horaire' => 40],
            ['intitule' => 'Entrepreneuriat et Management Stratégique','semestre_id'=>$tm_s4,'prof'=>'El Mejdoub Mehdi','volume_horaire'=>35],
            ['intitule' => 'Soft Skills (Communication)',     'semestre_id' => $tm_s4, 'prof' => 'Armou Sara',             'volume_horaire' => 20],
            ['intitule' => 'Communication professionnelle',              'semestre_id' => $tm_s4, 'prof' => 'Ouhassou Youssef',      'volume_horaire' => 20],

            // ===================== CCA & CGF S5 ==================
           ['intitule' => 'Comptabilité Approfondie',        'semestre_id' => $cca_s5, 'prof' => 'Boualam Abdelaziz',      'volume_horaire' => 45],
           ['intitule' => 'Comptabilité des Sociétés',      'semestre_id' => $cca_s5, 'prof' => 'Gharrafi Mehdi',      'volume_horaire' => 45],
           ['intitule' => 'Droit des Affaires',              'semestre_id' => $cca_s5, 'prof' => 'El Mejdoub Mehdi',         'volume_horaire' => 35],
           ['intitule' => 'Anglais des Affaires',            'semestre_id' => $cca_s5, 'prof' => 'Boutabia Amina',      'volume_horaire' => 20],
           ['intitule' => 'Finance d’Entreprise',            'semestre_id' => $cca_s5, 'prof' => 'Daoui Marouane',       'volume_horaire' => 40],
           ['intitule' => 'Comptabilité Internationale (IAS/IFRS)','semestre_id'=>$cca_s5,'prof'=>'Zaim Mehdi','volume_horaire'=>40],
           ['intitule' => 'Contrôle de Gestion',             'semestre_id' => $cca_s5, 'prof' => 'Hakkioui Mohammed',         'volume_horaire' => 40],
            // ===================== GA S1 =====================
           ['intitule' => 'Mathématique, Statistiques appliquées et Logiciels Statistiques',           'semestre_id' => $ga_s1, 'prof' => 'Bahraoui Zouhair',     'volume_horaire' => 45],
           ['intitule' => 'Physique',                 'semestre_id' => $ga_s1, 'prof' => 'Zouitine Asmae',         'volume_horaire' => 40],
           ['intitule' => 'Chimie',                   'semestre_id' => $ga_s1, 'prof' => 'Bessbousse Saad',         'volume_horaire' => 40],
           ['intitule' => 'Biologie cellulaire',                 'semestre_id' => $ga_s1, 'prof' => 'Zhouri Latifa',      'volume_horaire' => 45],
           ['intitule' => 'Microbiologie et Parasitologie',             'semestre_id' => $ga_s1, 'prof' => 'Benmessaoud Safaa',         'volume_horaire' => 25],
           ['intitule' => 'Techniques d\'expression et de communication 1',       'semestre_id' => $ga_s1, 'prof' => 'Ouhassou Youssef',             'volume_horaire' => 20],
           ['intitule' => 'Francais',                'semestre_id' => $ga_s1, 'prof' => 'Zaiker Younes',      'volume_horaire' => 20],
            // ===================== GA S2 =====================
           ['intitule' => 'Mathématiques appliquées',          'semestre_id' => $ga_s2, 'prof' => 'Elktiri Lahoussine',     'volume_horaire' => 45],
           ['intitule' => 'Physique appliquée',                'semestre_id' => $ga_s2, 'prof' => 'Daoui Marouane',         'volume_horaire' => 40],
           ['intitule' => 'Chimie organique',                  'semestre_id' => $ga_s2, 'prof' => 'Melliani Hamza',         'volume_horaire' => 40],
           ['intitule' => 'Biologie cellulaire et moléculaire','semestre_id' => $ga_s2, 'prof' => 'Hakkioui Mohammed',      'volume_horaire' => 45],
           ['intitule' => 'Algorithmique et programmation',    'semestre_id' => $ga_s2, 'prof' => 'Melliani Hamza',         'volume_horaire' => 25],
           ['intitule' => 'Communication scientifique',        'semestre_id' => $ga_s2, 'prof' => 'Armou Sara',             'volume_horaire' => 20],
           ['intitule' => 'Langues étrangères',                'semestre_id' => $ga_s2, 'prof' => 'Benmessaoud Safaa',      'volume_horaire' => 20],
            // ===================== GA S3 =====================
            ['intitule' => 'Irrigation,Amendements agricoles et Fertilité des sols',            'semestre_id' => $ga_s3, 'prof' => 'Zaakour Fatna',      'volume_horaire' => 40],
            ['intitule' => 'Sciences du sol',                 'semestre_id' => $ga_s3, 'prof' => 'Zaakour Fatna',         'volume_horaire' => 35],
            ['intitule' => 'Biologie des organismes végétaux',          'semestre_id' => $ga_s3, 'prof' => 'Zhouri Latifa',     'volume_horaire' => 30],
            ['intitule' => 'Physiologie végétale',                 'semestre_id' => $ga_s3, 'prof' => 'El Omari Redouane',         'volume_horaire' => 35],
            ['intitule' => 'Protection des cultures',                  'semestre_id' => $ga_s3, 'prof' => 'El Omari Redouane',         'volume_horaire' => 25],
            ['intitule' => 'Production végétale et grandes cultures',       'semestre_id' => $ga_s3, 'prof' => 'Aylaj Mina',             'volume_horaire' => 20],
            ['intitule' => 'Horticulture:Cultures Maraichères,Ornementales et Arboriculture Fruitière',                'semestre_id' => $ga_s3, 'prof' => 'Aylaj Mina',      'volume_horaire' => 20],
            // ===================== GA S4 =====================
            ['intitule' => 'Génétique générale',                 'semestre_id' => $ga_s4, 'prof' => 'Hakkioui Mohammed',      'volume_horaire' => 40],
            ['intitule' => 'Chimie physique',                    'semestre_id' => $ga_s4, 'prof' => 'Melliani Hamza',         'volume_horaire' => 35],
            ['intitule' => 'Recherche opérationnelle',          'semestre_id' => $ga_s4, 'prof' => 'Elktiri Lahoussine',     'volume_horaire' => 30],
            ['intitule' => 'Écologie appliquée',                'semestre_id' => $ga_s4, 'prof' => 'Daoui Marouane',         'volume_horaire' => 35],
            ['intitule' => 'Programmation avancée',             'semestre_id' => $ga_s4, 'prof' => 'Melliani Hamza',         'volume_horaire' => 25],
            ['intitule' => 'Projet de communication',           'semestre_id' => $ga_s4, 'prof' => 'Armou Sara',             'volume_horaire' => 20],
            ['intitule' => 'Langues étrangères',                'semestre_id' => $ga_s4, 'prof' => 'Benmessaoud Safaa',      'volume_horaire' => 20],
            // ===================== GE S1 =====================
            ['intitule' => 'Physique',    'semestre_id' => $ge_s1, 'prof' => 'Zouitine Asmae',      'volume_horaire' => 40],
            ['intitule' => 'Mathématique, Statistiques appliquées et Logiciels Statistiques',           'semestre_id' => $ge_s1, 'prof' => 'Bahraoui Zouhair',     'volume_horaire' => 45],
            ['intitule' => 'Chimie ',                   'semestre_id' => $ge_s1, 'prof' => 'Bessbousse Saad',         'volume_horaire' => 35],
            ['intitule' => 'Microbiologie et Parasitologie',           'semestre_id' => $ge_s1, 'prof' => 'Benmessaoud Safaa',     'volume_horaire' => 30],
            ['intitule' => 'Compétences numériques',                 'semestre_id' => $ge_s1, 'prof' => 'El Ogri Omar',         'volume_horaire' => 35],
            ['intitule' => 'Biologie cellulaire',             'semestre_id' => $ge_s1, 'prof' => 'Zhouri Latifa',         'volume_horaire' => 25],
            ['intitule' => 'Communication et expression',       'semestre_id' => $ge_s1, 'prof' => 'Ouhassou Youssef',             'volume_horaire' => 20],
            ['intitule' => 'Francais',                'semestre_id' => $ge_s1, 'prof' => 'Zaiker Younes',      'volume_horaire' => 20],
            // ===================== GE S2 =====================
            ['intitule' => 'Physiologie végétale',              'semestre_id' => $ge_s2, 'prof' => 'Hakkioui Mohammed',      'volume_horaire' => 40],
            ['intitule' => 'Chimie organique',                  'semestre_id' => $ge_s2, 'prof' => 'Melliani Hamza',         'volume_horaire' => 35],
            ['intitule' => 'Mathématiques appliquées',          'semestre_id' => $ge_s2, 'prof' => 'Elktiri Lahoussine',     'volume_horaire' => 30],
            ['intitule' => 'Physique appliquée',                'semestre_id' => $ge_s2, 'prof' => 'Daoui Marouane',         'volume_horaire' => 35],
            ['intitule' => 'Algorithmique et programmation',    'semestre_id' => $ge_s2, 'prof' => 'Melliani Hamza',         'volume_horaire' => 25],
            ['intitule' => 'Communication scientifique',        'semestre_id' => $ge_s2, 'prof' => 'Armou Sara',             'volume_horaire' => 20],
            ['intitule' => 'Langues étrangères',                'semestre_id' => $ge_s2, 'prof' => 'Benmessaoud Safaa',      'volume_horaire' => 20],
            // ===================== GE S3 =====================
            ['intitule' => 'Maréchal ferrant des équidés et discipline équestres',            'semestre_id' => $ge_s3, 'prof' => 'Belhaj Kamal',      'volume_horaire' => 40],
            ['intitule' => 'Zootechnie équine et anatomie du cheval',          'semestre_id' => $ge_s3, 'prof' => 'Taaifi Yassine',     'volume_horaire' => 30],
            ['intitule' => 'Physiologie du cheval',                 'semestre_id' => $ge_s3, 'prof' => 'Taaifi Yassine',         'volume_horaire' => 35],
            ['intitule' => 'Alimentation des équidés',                  'semestre_id' => $ge_s3, 'prof' => 'El Bakkali Nezha',         'volume_horaire' => 25],
            ['intitule' => 'Pathologie des équidés et pharmacologie',       'semestre_id' => $ge_s3, 'prof' => 'Taaifi Yassine',             'volume_horaire' => 20],
            ['intitule' => 'Langues étrangères',                'semestre_id' => $ge_s3, 'prof' => 'Boutabia Amina',      'volume_horaire' => 20],
            // ===================== GE S4 =====================
            ['intitule' => 'Génétique générale',                 'semestre_id' => $ge_s4, 'prof' => 'Hakkioui Mohammed',      'volume_horaire' => 40],
            ['intitule' => 'Chimie physique',                    'semestre_id' => $ge_s4, 'prof' => 'Melliani Hamza',         'volume_horaire' => 35],
            ['intitule' => 'Recherche opérationnelle',          'semestre_id' => $ge_s4, 'prof' => 'Elktiri Lahoussine',     'volume_horaire' => 30],
            ['intitule' => 'Écologie appliquée',                'semestre_id' => $ge_s4, 'prof' => 'Daoui Marouane',         'volume_horaire' => 35],
            ['intitule' => 'Programmation avancée',             'semestre_id' => $ge_s4, 'prof' => 'Melliani Hamza',         'volume_horaire' => 25],
            ['intitule' => 'Projet de communication',           'semestre_id' => $ge_s4, 'prof' => 'Armou Sara',             'volume_horaire' => 20],
            ['intitule' => 'Langues étrangères',                'semestre_id' => $ge_s4, 'prof' => 'Benmessaoud Safaa',      'volume_horaire' => 20],
            // ===================== ETDE S1 =====================
            ['intitule' => 'Mathématique, Statistiques appliquées et Logiciels Statistiques',           'semestre_id' => $etde_s1, 'prof' => 'Bahraoui Zouhair',     'volume_horaire' => 45],
            ['intitule' => 'Electricité et Electronique',           'semestre_id' => $etde_s1, 'prof' => 'Hekss Zineb',     'volume_horaire' => 35],
            ['intitule' => 'Mécanique des Fluides et Hydraulique',           'semestre_id' => $etde_s1, 'prof' => 'Armou Sara',     'volume_horaire' => 45],
            ['intitule' => 'Compétences numériques',           'semestre_id' => $etde_s1, 'prof' => 'El Ogri Omar',     'volume_horaire' => 35],
            ['intitule' => 'Chimie ',     'semestre_id' => $etde_s1, 'prof' => 'Bessbousse Saad',         'volume_horaire' => 30],
            ['intitule' => 'Ecologie aquatique',    'semestre_id' => $etde_s1, 'prof' => 'Benmessaoud Safaa',      'volume_horaire' => 35],
            ['intitule' => 'Communication et expression',       'semestre_id' => $etde_s1, 'prof' => 'Ouhassou Youssef',             'volume_horaire' => 20],
            ['intitule' => 'Francais',        'semestre_id' => $etde_s1, 'prof' => 'Zaiker Younes',      'volume_horaire' => 20],
            // ===================== BDAPA S5 =====================
            ['intitule' => 'Production animale',                     'semestre_id' => $bdapa_s5, 'prof' => 'Taaifi Yassine',      'volume_horaire' => 45],
            ['intitule' => 'Biotechnologie, physiologie et nutrition animale','semestre_id'=>$bdapa_s5,'prof'=>'Belhaj Kamal','volume_horaire'=>45],
            ['intitule' => 'Interaction plantes/microorganismes/sol','semestre_id'=>$bdapa_s5,'prof'=>'Benmessaoud Safaa','volume_horaire'=>45],
            ['intitule' => 'Agriculture de précision & digitalisation','semestre_id'=>$bdapa_s5,'prof'=>'Bessbousse Saad','volume_horaire'=>40],
            ['intitule' => 'Biotechnologie et physiologie végétale', 'semestre_id'=>$bdapa_s5,'prof'=>'El Omari Redouane','volume_horaire'=>45],
            ['intitule' => 'Production végétale',      'semestre_id' => $bdapa_s5, 'prof' => 'Aylaj Mina',         'volume_horaire' => 40],
            ['intitule' => 'Anglais',    'semestre_id' => $bdapa_s5, 'prof' => 'Boutabia Amina',      'volume_horaire' => 20],
            ['intitule' => 'Techniques d’expression et communication','semestre_id'=>$bdapa_s5,'prof'=>'Ouhassou Youssef','volume_horaire'=>20],
            ];

        foreach ($modules as $m) {
            Module::create($m);
        }
    }
}