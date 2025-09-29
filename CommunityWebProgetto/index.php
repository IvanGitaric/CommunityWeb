<?php
// Funzione per parsare il CSV
function parseCsv($csvFile) {
    if (!file_exists($csvFile)) {
        return "<p style='color: red;'>Errore: File CSV non trovato!</p>";
    }
    
    $lines = file($csvFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (empty($lines)) {
        return "<p style='color: red;'>Errore: File CSV vuoto o non leggibile!</p>";
    }
    
    $table = '<table border="1">';
    
    foreach ($lines as $index => $line) {
        $cells = array_map('trim', str_getcsv($line));
        $table .= '<tr>';
        
        foreach ($cells as $cellData) {
            $cellType = ($index === 0) ? 'th' : 'td';
            $table .= "<{$cellType}>" . htmlspecialchars($cellData) . "</{$cellType}>";
        }
        
        $table .= '</tr>';
    }
    
    $table .= '</table>';
    return $table;
}

// Gestione del caricamento CSV
$csvContent = '';
$showTable = false;

if (isset($_POST['caricaCsv'])) {
    $csvContent = parseCsv('TabellaTennisCommunity.csv');
    $showTable = true;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>TennisCommunity</title>
  <link rel="stylesheet" href="Style.css">
</head>
<body>
  <?php
    echo "<h1>Tennis</h1>";
    echo "<p>Benvenuto nella community di tennis più affascinante al mondo</p>";
    echo "<p>Oggi è " . date("d/m/Y") . "</p>";
  ?>

  <!-- Form per il caricamento del file CSV -->
  <form method="POST">
    <button type="submit" name="caricaCsv">Carica Tabella CSV</button>
  </form>
  
  <!-- Contenitore per la tabella CSV -->
  <div id="csvContainer">
    <?php 
    if ($showTable) {
        echo $csvContent;
    }
    ?>
  </div>

</body>
</html>