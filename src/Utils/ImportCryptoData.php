<?php
$config = include __DIR__ . '/../../config/database.php';
$host = $config['host'];
$port = $config['port'];
$dbname = $config['database'];
$user = $config['username'];
$password = $config['password'];

$api_base_url = 'https://data-api.coindesk.com/spot/v1';
$market = 'kraken';

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Mise à jour des market caps via l'API de CoinDesk ---
echo "Mise à jour des market caps...\n";
// Récupérer la liste des cryptos depuis la DB
$cryptoStmt = $pdo->prepare("SELECT id, mapped_instrument FROM crypto");
$cryptoStmt->execute();
$cryptoList = $cryptoStmt->fetchAll(PDO::FETCH_ASSOC);

// Retirer le suffixe "-USDT"
$assetsArray = [];
foreach ($cryptoList as $crypto) {
    $symbol = strtoupper($crypto['mapped_instrument']);
    if (substr($symbol, -5) === '-USDT') {
        $symbol = substr($symbol, 0, -5);
    }
    if (!in_array($symbol, $assetsArray)) {
        $assetsArray[] = $symbol;
    }
}
$assetsList = implode(',', $assetsArray);

// URL de l'API avec la liste dynamique d'assets
$api_metadata_url = "https://data-api.coindesk.com/asset/v2/metadata?assets=" . urlencode($assetsList) . "&asset_lookup_priority=SYMBOL&groups=ID,BASIC,SUPPLY,PRICE,MKT_CAP,VOLUME,CHANGE,TOPLIST_RANK";
$api_response = file_get_contents($api_metadata_url);
if (!$api_response) {
    echo "Erreur : Impossible de récupérer les métadonnées de market cap.\n";
} else {
    $json = json_decode($api_response, true);
    if (isset($json['Data']) && !empty($json['Data'])) {
        // Préparer la mise à jour du market cap
        $updateStmt = $pdo->prepare("UPDATE crypto SET market_cap = :market_cap WHERE id = :id");
        foreach ($cryptoList as $crypto) {
            $id = $crypto['id'];
            $symbol = strtoupper($crypto['mapped_instrument']);
            if (substr($symbol, -5) === '-USDT') {
                $symbol = substr($symbol, 0, -5);
            }
            // Vérifier si l'API retourne des données pour ce symbole
            if (isset($json['Data'][$symbol]) && isset($json['Data'][$symbol]['TOTAL_MKT_CAP_USD'])) {
                $market_cap = $json['Data'][$symbol]['TOTAL_MKT_CAP_USD'];
                $updateStmt->execute([
                    ':market_cap' => $market_cap,
                    ':id' => $id,
                ]);
                echo "Market cap mis à jour pour $symbol : $market_cap\n";
            } else {
                echo "Aucune donnée de market cap pour $symbol\n";
            }
        }
    } else {
        echo "Erreur : La réponse de l'API ne contient pas de données attendues.\n";
    }
}
// --- Fin de la mise à jour du market cap ---

// Récupérer la liste des instruments de la table crypto (ceux qui sont en "-USDT")
$cryptoStmt = $pdo->prepare("SELECT id, mapped_instrument FROM crypto");
$cryptoStmt->execute();
$cryptoList = $cryptoStmt->fetchAll(PDO::FETCH_ASSOC);

$totalCryptos = count($cryptoList);

// Préparation de l'insertion dans crypto_prices
$insert_sql = "INSERT INTO crypto_prices (crypto_id, timestamp, open, high, low, close, total_trades, total_trades_buy, total_trades_sell, volume, volume_buy, volume_sell) 
               VALUES (:crypto_id, :timestamp, :open, :high, :low, :close, :total_trades, :total_trades_buy, :total_trades_sell, :volume, :volume_buy, :volume_sell)";
$stmt = $pdo->prepare($insert_sql);

// Récupérer pour chaque crypto le dernier timestamp (en secondes)
$check_sql = "SELECT crypto_id, MAX(EXTRACT(EPOCH FROM timestamp)) as max_ts FROM crypto_prices GROUP BY crypto_id";
$existing_data = [];
foreach ($pdo->query($check_sql) as $row) {
    $existing_data[(int)$row['crypto_id']] = (float) $row['max_ts'];
}

$total_entries_added = 0;
$errors = [];

$cryptosProcessed = 0;
echo "Importation des cours pour $totalCryptos cryptomonnaies\n";

foreach ($cryptoList as $crypto) {
    $cryptosProcessed++;
    $crypto_id = (int)$crypto['id'];
    $instrument = $crypto['mapped_instrument'];
    
    // Construire l'URL pour récupérer l'historique pour l'instrument
    $history_url = "$api_base_url/historical/days?market=$market&instrument=$instrument&apply_mapping=false&response_format=JSON&limit=5000";
    $history_data = file_get_contents($history_url);
    if (!$history_data) {
        $errors[] = "Erreur : Impossible de récupérer l'historique de $instrument";
        continue;
    }
    
    $history = json_decode($history_data, true)['Data'] ?? [];
    $entries_added = 0;
    $last_ts = isset($existing_data[$crypto_id]) ? $existing_data[$crypto_id] : 0;
    
    foreach ($history as $entry) {
        if ($entry['TIMESTAMP'] <= $last_ts) {
            continue;
        }
        
        try {
            $entry_time = date('Y-m-d H:i:s', $entry['TIMESTAMP']);
            $stmt->execute([
                ':crypto_id' => $crypto_id,
                ':timestamp' => $entry_time,
                ':open' => $entry['OPEN'],
                ':high' => $entry['HIGH'],
                ':low' => $entry['LOW'],
                ':close' => $entry['CLOSE'],
                ':total_trades' => $entry['TOTAL_TRADES'],
                ':total_trades_buy' => $entry['TOTAL_TRADES_BUY'],
                ':total_trades_sell' => $entry['TOTAL_TRADES_SELL'],
                ':volume' => $entry['VOLUME'],
                ':volume_buy' => $entry['VOLUME_BUY'],
                ':volume_sell' => $entry['VOLUME_SELL'],
            ]);
            $entries_added++;
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'duplicate key') === false) {
                $errors[] = "Erreur insertion pour $instrument: " . $e->getMessage();
            }
        }
    }
    
    $total_entries_added += $entries_added;
    echo "[$cryptosProcessed/$totalCryptos] $instrument: $entries_added nouvelles entrées\n";
}

echo "Importation terminée. Total de $total_entries_added nouvelles entrées ajoutées.\n";

if (!empty($errors)) {
    echo "\n===== RÉSUMÉ DES ERREURS =====\n";
    foreach ($errors as $index => $error) {
        echo ($index + 1) . ". $error\n";
    }
}