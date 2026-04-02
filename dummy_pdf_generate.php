<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);
echo "<h2>Dummy PDF/Image Generation Script</h2>";
include "/html/var/www/html/mount_points_config.php";
require_once('/html/var/www/html/services/script/dummypdfgenerate/TCPDF-main/tcpdf.php'); // Manual TCPDF include

$pdfpath = "/html/var/www/html/upload/";
$customer_id = "0910070000016523";

// DB Connection
$newMysqli = MysqliConnection($customer_id);

// Simple mysqli query
$sql = "SELECT * FROM kl_documents WHERE customer_id = '".$customer_id."'";
$res = mysqli_query($newMysqli, $sql);

if (mysqli_num_rows($res) > 0) {

    while ($row = mysqli_fetch_assoc($res)) {

        $original_name  = $row['original_name'];
        $customdoc_name = $row['customdoc_name'];
        $phy_file_path  = $row['phy_file_path'];

        $full_dir_path = rtrim($pdfpath, '/') . '/' . ltrim($phy_file_path, '/');

        if (!is_dir($full_dir_path)) {
            mkdir($full_dir_path, 0777, true);
        }

        $full_file_path = $full_dir_path . '/' . $original_name;
        $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

        /* ================= PDF GENERATION ================= */

        if ($ext === 'pdf') {

            $pdf = new TCPDF();
            $pdf->SetCreator('System');
            $pdf->SetAuthor('Auto Generator');
            $pdf->SetTitle($customdoc_name);
            $pdf->AddPage();
            $pdf->SetFont('helvetica', '', 14);

            $pdf->Cell(0, 10, 'Dummy PDF Generated', 0, 1, 'C');
            $pdf->Ln(5);
            $pdf->Cell(0, 10, 'Document Name: '.$customdoc_name, 0, 1);
            $pdf->Cell(0, 10, 'Generated On: '.date('Y-m-d H:i:s'), 0, 1);

            $pdf->Output($full_file_path, 'F');

            echo "✅ PDF created at: $full_file_path<br>";
        }

        /* ================= IMAGE GENERATION ================= */

        elseif (in_array($ext, ['jpg','jpeg','png','jfif'])) {

            $width = 800;
            $height = 600;

            $image = imagecreatetruecolor($width, $height);

            $bgColor = imagecolorallocate($image, 255, 255, 255);
            $textColor = imagecolorallocate($image, 0, 0, 0);

            imagefilledrectangle($image, 0, 0, $width, $height, $bgColor);
            imagestring($image, 5, 200, 300, $customdoc_name, $textColor);

            if ($ext === 'png') {
                imagepng($image, $full_file_path);
            } else {
                imagejpeg($image, $full_file_path);
            }

            imagedestroy($image);

            echo "🖼️ Image created at: $full_file_path<br>";
        }

        else {
            echo "⚠️ Unsupported file type: $original_name<br>";
        }
        //exit;
    }

} else {
    echo "No documents found.";
}

?>