-- Vérifier la table internaute
SELECT id, pseudo, nom, prenom, mail, permis 
FROM fredouil.internaute 
WHERE pseudo = 'Fourmi';

-- Vérifier les voyages de Fourmi
SELECT v.id, t.depart, t.arrivee, t.distance, v.heuredepart, v.nbplacedispo, v.tarif
FROM fredouil.voyage v
JOIN fredouil.trajet t ON v.trajet = t.id
JOIN fredouil.internaute i ON v.conducteur = i.id
WHERE i.pseudo = 'Fourmi'
ORDER BY v.id;

-- Vérifier les réservations de Fourmi
SELECT r.id, r.nbplaceresa, v.id as voyage_id
FROM fredouil.reservation r
JOIN fredouil.internaute i ON r.voyageur = i.id
JOIN fredouil.voyage v ON r.voyage = v.id
WHERE i.pseudo = 'Fourmi';

-- Voir toutes les tables disponibles dans le schéma fredouil
SELECT table_name 
FROM information_schema.tables 
WHERE table_schema = 'fredouil'
ORDER BY table_name;


-- Vérifier les contraintes pour tous les voyages de Fourmi
SELECT v.id, t.depart, t.arrivee, v.contraintes
FROM fredouil.voyage v
JOIN fredouil.trajet t ON v.trajet = t.id
JOIN fredouil.internaute i ON v.conducteur = i.id
WHERE i.pseudo = 'Fourmi'
ORDER BY v.id;






// 🎯 TRANSFORMATION AUTOMATIQUE YII :

// 📝 RÈGLE 1 : Controller → minuscule
TestController    → test
SiteController    → site  
UserController    → user
VoyageController  → voyage

// 📝 RÈGLE 2 : actionXXX → xxx
actionIndex    → index
actionTest     → test
actionCreate   → create
actionUpdate   → update

// 🔧 COMMENT ÇA MARCHE :
?r=test/index
     ↓   ↓
TestController::actionIndex()

?r=site/contact  
     ↓   ↓
SiteController::actionContact()

?r=voyage/create
     ↓     ↓
VoyageController::actionCreate()




public function getVoyagesProposes()
{
    return $this->hasMany(Voyage::class, ['conducteur' => 'id']);
    //         ↑              ↑              ↑           ↑
    //   "Cet internaute"  "a plusieurs"  "dans Voyage" "la colonne conducteur"
    //                     "Voyages"                   "correspond à id d'Internaute"
}

SELECT * FROM voyage WHERE conducteur = [id_de_cet_internaute];




public static function getVoyagesByTrajetId($trajetId)
{
    return self::findAll(['trajet' => $trajetId]);
    //      ↑         ↑              ↑
    //   la classe   "trouve tous"   "où trajet = $trajetId"
    //   Voyage      les voyages
}
SELECT * FROM voyage WHERE trajet = 5;  -- Si $trajetId = 5


public function getConducteurRelation()
{
    return $this->hasOne(Internaute::class, ['id' => 'conducteur']);
    //         ↑           ↑                ↑         ↑
    //   "Ce voyage"   "a un seul"      "dans Internaute" "la colonne id"  
    //                 "conducteur"                      "correspond à conducteur du voyage"
}
SELECT * FROM internaute WHERE id = [conducteur_du_voyage];


floor() = 🪜 Donne la partie entière (les heures complètes)

% = 🎁 Donne le reste (les minutes restantes)

// 🚗 Voyage très long : Départ 20h + 400 minutes
$departMinutes = 20 * 60;     // 1200 minutes
$arriveeMinutes = 1200 + 400; // 1600 minutes
$heures = floor(1600 / 60);   // 26 heures
$minutes = 1600 % 60;         // 40 minutes

// ⚠️ 26h ça n'existe pas en format 24h !
$heures = $heures % 24;       // 26 % 24 = 2 heures

// 🎯 RÉSULTAT : 2h40 (le lendemain)





$coutTotal = $voyage->tarif * $trajet->distance * $reservation->nbplaceresa;
//               ↑              ↑                  ↑
//           "1.2 €/km"     "250 km"          "2 places"

// 🧮 CALCUL : 1.2 × 250 × 2 = 600 €