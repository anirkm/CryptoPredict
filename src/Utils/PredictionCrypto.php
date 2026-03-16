<?php
function predictCoinPrice(string $ticker, int $daysAhead): ?float
{
    // Charger la configuration de la base de données
    $config = include __DIR__ . '/../../config/database.php';
    $host = $config['host'];
    $port = $config['port'];
    $dbname = $config['database'];
    $user = $config['username'];
    $password = $config['password'];

    try {
        $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
    } catch (PDOException $e) {
        error_log("Erreur de connexion : " . $e->getMessage());
        return null;
    }

    // 1. Récupérer les 200 derniers jours de données
    $query = "SELECT cp.timestamp, cp.close, cp.volume 
              FROM crypto_prices cp 
              JOIN crypto c ON cp.crypto_id = c.id 
              WHERE c.mapped_instrument = :ticker AND cp.close IS NOT NULL 
              ORDER BY cp.timestamp DESC 
              LIMIT 200";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['ticker' => $ticker]);
    $data = array_reverse($stmt->fetchAll(PDO::FETCH_ASSOC));

    if (count($data) < 20) {
        error_log("Pas assez de données pour prédire pour $ticker.");
        return null;
    }

    // 2. Calcul de l'EMA sur 14 jours
    $periodEMA = 14;
    $multiplier = 2 / ($periodEMA + 1);
    $ema = (float) $data[0]['close'];
    for ($i = 1; $i < count($data); $i++) {
        $ema = ($data[$i]['close'] - $ema) * $multiplier + $ema;
    }

    // 3. Calcul des Bandes de Bollinger sur 20 jours
    $periodBB = 20;
    $sum = 0;
    $squaredSum = 0;
    for ($i = count($data) - $periodBB; $i < count($data); $i++) {
        $sum += $data[$i]['close'];
        $squaredSum += pow($data[$i]['close'], 2);
    }
    $mean = $sum / $periodBB;
    $variance = $squaredSum / $periodBB - pow($mean, 2);
    $stdDev = sqrt($variance);
    $upperBand = $mean + 2 * $stdDev;
    $lowerBand = $mean - 2 * $stdDev;

    // 4. Calcul du ROC sur 10 jours
    $rocPeriod = 10;
    $prevCloseIndex = count($data) - $rocPeriod - 1;
    if ($prevCloseIndex < 0 || $data[$prevCloseIndex]['close'] == 0) {
        error_log("Impossible de calculer le ROC pour $ticker.");
        return null;
    }
    $roc = (($data[count($data) - 1]['close'] - $data[$prevCloseIndex]['close'])
        / $data[$prevCloseIndex]['close']) * 100;

    // 5. Calcul du RSI sur 14 jours
    $periodRSI = 14;
    $gains = $losses = 0;
    for ($i = count($data) - $periodRSI; $i < count($data) - 1; $i++) {
        $change = $data[$i + 1]['close'] - $data[$i]['close'];
        if ($change > 0) {
            $gains += $change;
        } else {
            $losses += abs($change);
        }
    }
    $avgGain = $gains / $periodRSI;
    $avgLoss = $losses / $periodRSI;
    $rs = $avgLoss == 0 ? INF : $avgGain / $avgLoss;
    $rsi = 100 - (100 / (1 + $rs));

    // 6. Calcul du volume moyen sur 20 jours
    $periodVolume = 20;
    $volumeSum = 0;
    for ($i = count($data) - $periodVolume; $i < count($data); $i++) {
        $volumeSum += $data[$i]['volume'];
    }
    $avgVolume = $volumeSum / $periodVolume;
    $volumeFactor = $data[count($data) - 1]['volume'] / $avgVolume;

    // 7. Prédiction avec régression simple
    $basePrice = $ema;
    $trendFactor = $roc * 0.02; // Poids du momentum
    $volatilityFactor = ($ema > $upperBand || $ema < $lowerBand) ? 0.5 : 1.0; // Réduction si hors bandes
    $rsiFactor = ($rsi > 70) ? 0.95 : (($rsi < 30) ? 1.05 : 1.0); // Ajustement surachat/survente
    $volumeAdjustment = $volumeFactor > 1.5 ? 1.1 : ($volumeFactor < 0.5 ? 0.9 : 1.0);

    $dailyChange = ($trendFactor * $volatilityFactor * $rsiFactor * $volumeAdjustment) / 100;
    $predictedPrice = $basePrice;
    for ($i = 0; $i < $daysAhead; $i++) {
        $predictedPrice *= 1 + $dailyChange;
    }

    return $predictedPrice;
}

// Adaptation de predictAllCoins pour plusieurs coins
function predictAllCoins(array $daysAheadList): array
{
    $config = include __DIR__ . '/../../config/database.php';
    $host = $config['host'];
    $port = $config['port'];
    $dbname = $config['database'];
    $user = $config['username'];
    $password = $config['password'];

    try {
        $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
    } catch (PDOException $e) {
        error_log("Erreur de connexion : " . $e->getMessage());
        return [];
    }

    $query = "SELECT mapped_instrument FROM crypto";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $tickers = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $predictions = [];
    foreach ($tickers as $ticker) {
        foreach ($daysAheadList as $days) {
            $predictedPrice = predictCoinPrice($ticker, $days);
            $predictions[$ticker][$days] = $predictedPrice;
        }
    }
    return $predictions;
}