<?php
namespace Controllers;

use Models\Import;
use PDO;
use PDOException;

class ImportController extends BaseController
{
    private $importModel;

    public function __construct()
    {
        parent::__construct();
        $this->importModel = new Import();
    }

    // Affiche le formulaire d'importation
    public function showImportForm()
    {
        $this->render('admin/importData');
    }

    // Traite le fichier envoyé via POST
    public function processImport()
    {
        // Vérifie si la méthode de la requête n'est pas POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /admin/import');
            exit;
        }

        // Vérifie si le fichier a été envoyé correctement
        if (!isset($_FILES['data_file']) || $_FILES['data_file']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['error'] = "Erreur lors de l'envoi du fichier.";
            header('Location: /admin/import');
            exit;
        }

        $contents = file_get_contents($_FILES['data_file']['tmp_name']);
        $data = json_decode($contents, true);
        // Vérifie si le fichier JSON est lisible
        if (!$data) {
            $_SESSION['error'] = "Erreur de lecture du fichier JSON.";
            header('Location: /admin/import');
            exit;
        }

        // Initialise les données de résumé
        $summary = [
            'users' => [
                'success' => [],
                'failed' => []
            ],
            'trades' => [
                'success' => [],
                'failed' => []
            ],
            'timestamp' => time()
        ];

        // Traite les utilisateurs et les transactions via les méthodes du modèle
        if (isset($data['users']) && is_array($data['users'])) {
            $summary = $this->importModel->importUsers($data['users'], $summary);
        }
        
        if (isset($data['trades']) && is_array($data['trades'])) {
            $summary = $this->importModel->importTrades($data['trades'], $summary);
        }

        // Stocke le résumé dans la session
        $_SESSION['import_summary'] = $summary;

        // Redirige vers la page de résumé
        header('Location: /admin/import/summary');
        exit;
    }

    // Affiche le résumé d'importation
    public function showImportSummary()
    {
        // Vérifie si le résumé d'importation existe dans la session
        if (!isset($_SESSION['import_summary'])) {
            header('Location: /admin/import');
            exit;
        }
        
        $summary = $_SESSION['import_summary'];
        
        // Calcule les statistiques
        $stats = [
            'users_total' => count($summary['users']['success']) + count($summary['users']['failed']),
            'users_success' => count($summary['users']['success']),
            'users_failed' => count($summary['users']['failed']),
            'trades_total' => count($summary['trades']['success']) + count($summary['trades']['failed']),
            'trades_success' => count($summary['trades']['success']),
            'trades_failed' => count($summary['trades']['failed']),
            'total_items' => count($summary['users']['success']) + count($summary['users']['failed']) + 
                            count($summary['trades']['success']) + count($summary['trades']['failed']),
            'total_success' => count($summary['users']['success']) + count($summary['trades']['success']),
            'total_failed' => count($summary['users']['failed']) + count($summary['trades']['failed']),
            'timestamp' => $summary['timestamp']
        ];
        
        $this->render('admin/importSummary', [
            'summary' => $summary,
            'stats' => $stats
        ]);
        
        // Supprime le résumé de la session après l'avoir affiché
        unset($_SESSION['import_summary']);
    }
}