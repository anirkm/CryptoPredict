<?php

$config = include __DIR__ . '/../../config/database.php';
$host     = $config['host'];
$port     = $config['port'];
$dbname   = $config['database'];
$user     = $config['username'];
$password = $config['password'];

$api_base_url = 'https://data-api.coindesk.com/spot/v1';
$market       = 'kraken';

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Récup liste instruments actifs
$ticker_url  = "$api_base_url/markets/instruments?market=$market&instrument_status=ACTIVE";
$ticker_data = file_get_contents($ticker_url);
if (!$ticker_data) {
    die("Erreur : Impossible de récupérer les tickers");
}
$tickers = json_decode($ticker_data, true)['Data'][$market]['instruments'] ?? [];

$filtered_tickers = array_filter($tickers, function($details) {
    return stripos($details['MAPPED_INSTRUMENT'], '-USDT') !== false;
});

// Extraire symboles pour API metadata
$assetSymbols = [];
foreach ($filtered_tickers as $ticker => $details) {
    $instrument = $details['MAPPED_INSTRUMENT'];
    $parts      = explode('-', $instrument);
    $default    = strtoupper(trim($parts[0]));
    $symbol     = isset($details['INSTRUMENT_MAPPING']['BASE']) 
                  ? strtoupper(trim($details['INSTRUMENT_MAPPING']['BASE'])) 
                  : $default;
    $assetSymbols[$symbol] = $symbol;
}
$assets_param = implode(',', $assetSymbols);

// API metadata pour infos cryptos
$metadata_url   = "https://data-api.coindesk.com/asset/v2/metadata?assets=$assets_param&asset_lookup_priority=SYMBOL&groups=ID,BASIC,SUPPLY,PRICE,MKT_CAP,VOLUME,CHANGE,TOPLIST_RANK";
$metadata_json  = file_get_contents($metadata_url);
$metadata       = $metadata_json ? json_decode($metadata_json, true) : [];
$metadata_lookup = $metadata['Data'] ?? [];

// Requête insertion
$insert_sql  = "INSERT INTO crypto (mapped_instrument, base_quote, image_url) VALUES (:mapped_instrument, :base_quote, :image_url)";
$insertStmt  = $pdo->prepare($insert_sql);

// Traiter chaque instrument
foreach ($filtered_tickers as $ticker => $details) {
    $instrument = $details['MAPPED_INSTRUMENT'];
    $base_quote = $details['INSTRUMENT_MAPPING']['QUOTE'] ?? null;
    
    // Vérifier si existe déjà
    $checkStmt = $pdo->prepare("SELECT id FROM crypto WHERE mapped_instrument = :mapped_instrument");
    $checkStmt->execute([':mapped_instrument' => $instrument]);
    if ($checkStmt->fetch(PDO::FETCH_ASSOC)) {
        continue; // Déjà présent
    }
    
    // Extraire nom par défaut
    $parts        = explode('-', $instrument);
    $default_name = strtolower(trim($parts[0]));
    
    // Nom complet
    $coin_name = isset($details['INSTRUMENT_MAPPING']['NAME']) 
                 ? strtolower(trim($details['INSTRUMENT_MAPPING']['NAME'])) 
                 : $default_name;
    
    // Définir abréviation
    $abbr = isset($details['INSTRUMENT_MAPPING']['BASE']) 
            ? strtolower(trim($details['INSTRUMENT_MAPPING']['BASE'])) 
            : $default_name;
            
    // Symbole pour metadata_lookup
    $symbol = isset($details['INSTRUMENT_MAPPING']['BASE']) 
              ? strtoupper(trim($details['INSTRUMENT_MAPPING']['BASE'])) 
              : strtoupper($default_name);
    
    if (isset($metadata_lookup[$symbol]) && !empty($metadata_lookup[$symbol]['LOGO_URL'])) {
        $image_url = $metadata_lookup[$symbol]['LOGO_URL'];
    } else {
        $image_url = "https://cryptologos.cc/logos/{$coin_name}-{$abbr}-logo.png";
    }
    
    try {
        $insertStmt->execute([
            ':mapped_instrument' => $instrument,
            ':base_quote'        => $base_quote,
            ':image_url'         => $image_url,
        ]);
        echo "Ajout de $instrument dans crypto.\n";
    } catch (PDOException $e) {
        echo "Erreur insertion $instrument: " . $e->getMessage() . "\n";
    }
}