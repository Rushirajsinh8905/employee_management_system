<?php
require_once __DIR__ . '/../vendor/tecnickcom/tcpdf/tcpdf.php';

// Extend TCPDF to create custom header and footer
class MYPDF extends TCPDF
{
    // Page header
    public function Header()
    {
        // Logo image
        $image_file = 'logo.png'; // Adjust path to your logo image
        $this->Image($image_file, 10, 10, 25, '', 'PNG', '', 'T', false, 300, '', false, false, 0, false, false, false);

        // Set font
        $this->SetFont('helvetica', 'B', 14);

        // Title (left-aligned)
        $this->Cell(0, 10, 'Invisible Fiction', 0, false, 'C', 0, '', 0, false, 'M', 'M');
    }

    // Page footer
    public function Footer()
    {
        // Set line color to yellow
        $this->SetDrawColor(255, 255, 0); // Yellow color

        // Draw a horizontal line across the page
        $this->SetLineWidth(0.5); // Set line width
        $this->Line(10, $this->getPageHeight() - 15, $this->getPageWidth() - 10, $this->getPageHeight() - 15);

        // Reset line color (optional, if you want to reset to default after drawing the line)
        $this->SetDrawColor(0, 0, 0); // Reset to black color

        // Position for footer content
        $this->SetY(-15);

        // Set font for regular text
        $this->SetFont('helvetica', 'I', 8);

        // Add regular text with line breaks
        $regularText = 'Office:- F-27/28/29, Pooja Estate, Opp. Savera Hotel, Near Charotar CNG Gas Station, V.U.Nagar – 388121.<br>' .
                       '<font color="blue"><u>www.invisiblefiction.com</u></font> | <font color="blue"><u>admin@invisiblefiction.com</u></font><br>' .
                       '(M): +91 9737509210';

        // Output HTML content with center alignment
        $this->writeHTML($regularText, true, false, true, false, 'C');

        // Reset font for page number
        $this->SetFont('helvetica', 'I', 8);

        // Page number
        $pageNumText = 'Page ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages();
        $this->Cell(0, 10, $pageNumText, 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }
}

// Create new PDF document
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Author Name');
$pdf->SetTitle('Header and Footer Example');
$pdf->SetSubject('TCPDF Tutorial');
$pdf->SetKeywords('TCPDF, PDF, example, header, footer');

// Add a page
$pdf->AddPage();

// Set some content
$pdf->SetFont('helvetica', '', 12);
$pdf->Write(10, 'This is an example of PDF generation with header and footer using TCPDF.');

// Output the PDF
$pdf->Output('example.pdf', 'I');
?>
