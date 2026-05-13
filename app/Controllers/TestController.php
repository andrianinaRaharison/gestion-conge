<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use Config\Database;

class TestController extends ResourceController
{
    /**
     * Vérifie la connexion à SQLite et liste les tables
     * GET /test-db
     */
    public function index()
    {
        try {
            // 1. Tentative de connexion
            $db = Database::connect();
            
            // 2. Vérification si le fichier est accessible
            // SQLite crée un fichier vide s'il n'existe pas, donc on vérifie le contenu
            $tables = $db->listTables();

            if (empty($tables)) {
                return $this->respond([
                    'status'  => 'warning',
                    'message' => 'Connexion réussie, mais aucune table n\'a été trouvée. Vérifiez le chemin du fichier .db',
                    'database' => $db->getDatabase()
                ], 200);
            }

            // 3. Test de lecture sur la table employes
            $countEmployes = $db->table('employes')->countAll();

            return $this->respond([
                'status'   => 'success',
                'message'  => 'Connexion SQLite établie avec succès !',
                'details'  => [
                    'driver'    => $db->DBDriver,
                    'database'  => $db->getDatabase(), // Affiche le chemin du fichier
                    'tables'    => $tables,
                    'nb_employes' => $countEmployes
                ]
            ], 200);

        } catch (\Exception $e) {
            // En cas d'erreur (droits d'accès, chemin invalide, etc.)
            return $this->fail([
                'status'  => 'error',
                'message' => 'Impossible de se connecter à la base de données.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}