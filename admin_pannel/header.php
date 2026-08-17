<?php
require_once __DIR__ . '/../vendor/tecnickcom/tcpdf/tcpdf.php';

// Extend TCPDF to create custom header and footer
class MYPDF extends TCPDF
{
    // Page header
    public function Header()
    {
        // Logo image
        $image_file = 'iflogo.png'; // Adjust path to your logo image
        $imageWidth = 25; // Width of the image
        $this->Image($image_file, 10, 10, $imageWidth, '', 'PNG', '', 'T', false, 300, '', false, false, 0, false, false);

        // Set font
        $this->SetFont('helvetica', 'B', 14);

        // Title (left-aligned, after the image)
        $title = 'Invisible Fiction';
        $x = 10 + $imageWidth + 5; // 5 units offset from the image
        $this->SetXY($x, 15); // Adjust Y position as needed
        $this->Cell(0, 10, $title, 0, false, 'L', 0, '', 0, false, 'M', 'M');

        // Calculate the X position for the line (5px margin from the title)
        $titleWidth = $this->GetStringWidth($title);
        $lineX = $x + $titleWidth + 5; // X position for the line (5px margin from the title)

        // Calculate the Y position for the line slightly below the title
        $y = $this->GetY() + 5; // Adjust Y position as needed (5px below the title)

        $this->SetDrawColor(255, 165, 0); // Yellow color
        $this->SetLineWidth(0.5); // Set line width

        // Draw a line starting from the calculated X position to the right margin
        $this->Line($lineX, $y, $this->getPageWidth() - $this->rMargin, $y);
    }

    // Page footer
    public function Footer()
    {
        $this->SetDrawColor(255, 165, 0); // Yellow color
        $this->SetLineWidth(0.5); // Set line width
        $this->Line(10, $this->getPageHeight() - 15, $this->getPageWidth() - 15, $this->getPageHeight() - 15);

        // Reset line color (optional, if you want to reset to default after drawing the line)
        $this->SetDrawColor(0, 0, 0); // Reset to black color

        // Position for footer content
        $this->SetY(-14);
        // Set font for regular text
        $this->SetFont('helvetica', 'I', 8);

        // Add regular text with line breaks
        $regularText = 'Office:- F-27/28/29, Pooja Estate, Opp. Savera Hotel, Near Charotar CNG Gas Station, V.U.Nagar – 388121.<br>' .
            '<font color="blue"><u>www.invisiblefiction.com</u></font> | <font color="blue"><u>admin@invisiblefiction.com</u></font><br>' .
            '(M): +91 9737509210';

        // Output HTML content
        $this->writeHTML($regularText, true, false, true, false, 'C');

        // Set font for page number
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

// Set font for main content
$pdf->SetFont('helvetica', '', 12);

// Adjust Y position after header
$pdf->SetY(40); // Adjust as needed to place content below the header

// Write some content
$text = <<<EOD
This is a sample text that will appear between the header and footer in your PDF document. You can write paragraphs of text here.
EOD;

// Output the text
$pdf->MultiCell(0, 10, $text, 0, 'L', false);

// Output the PDF
$pdf->Output('example.pdf', 'I');
