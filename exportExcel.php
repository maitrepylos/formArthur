<?php
require_once 'vendor/autoload.php';
require_once 'auth_check.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

// Configuration de la base de données
$dbPath = './db.sqlite';

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer tous les participants
    $stmt = $pdo->query("SELECT * FROM participants ORDER BY dossart desc,nom, prenom");
    $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($participants)) {
        // Rediriger avec message d'erreur
        header('Location: InsertExcel.php?error=no_data');
        exit;
    }

    // Créer le fichier Excel
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // En-têtes
    $headers = ['ID', 'Nom', 'Prénom', 'Sexe', 'Épreuve', 'Date de naissance', 'Nationalité', 'Club', 'Dossard','Acquité'];
    $sheet->fromArray($headers, null, 'A1');

    // Style des en-têtes
    $headerStyle = [
        'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '3498db']],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
    ];
    $sheet->getStyle('A1:J1')->applyFromArray($headerStyle);

    // Données
    $row = 2;
    foreach ($participants as $participant) {
        // Formater la date
        $dateFormatted = '';
        if ($participant['date_naissance']) {
            $date = DateTime::createFromFormat('Y-m-d', $participant['date_naissance']);
            if ($date) {
                $dateFormatted = $date->format('d-m-Y');
            }
        }

        $rowData = [
            $participant['id'],
            $participant['nom'],
            $participant['prenom'],
            $participant['sexe'],
            $participant['epreuve'],
            $dateFormatted,
            $participant['nationalite'],
            $participant['club'],
            $participant['dossart'] ?? '',
            $participant['acquite'] ?? ''
        ];

        $sheet->fromArray($rowData, null, 'A' . $row);
        $row++;
    }

    // Auto-ajuster la largeur des colonnes
    foreach (range('A', 'J') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    // Style des données
    $dataRange = 'A2:J' . ($row - 1);
    $dataStyle = [
        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT]
    ];
    $sheet->getStyle($dataRange)->applyFromArray($dataStyle);

    // Nom du fichier avec date
    $filename = 'participants_export_' . date('Y-m-d_H-i-s') . '.xlsx';

    // Headers pour le téléchargement
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    // Écrire le fichier
    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');

    // Nettoyer la mémoire
    $spreadsheet->disconnectWorksheets();
    unset($spreadsheet);

} catch (Exception $e) {
    // Rediriger avec message d'erreur
    header('Location: InsertExcel.php?error=' . urlencode($e->getMessage()));
}

exit;
