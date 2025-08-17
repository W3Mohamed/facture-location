<?php
// src/Service/PdfGeneratorService.php
namespace App\Service;

use Dompdf\Dompdf;
use Dompdf\Options;
use Twig\Environment;

class PdfGeneratorService
{
    private $twig;

    public function __construct(Environment $twig)
    {
        $this->twig = $twig;
    }

    public function generateContratPdf(array $data): string
    {
        // Configure Dompdf
        $pdfOptions = new Options();
        $pdfOptions->set('defaultFont', 'Arial');
        $pdfOptions->set('isRemoteEnabled', true);
        $pdfOptions->set('isHtml5ParserEnabled', true); // Active le parseur HTML5
        $pdfOptions->set('isPhpEnabled', true); // Active l'exécution de PHP embarqué
        $pdfOptions->set('debugKeepTemp', true); // Garde les fichiers temporaires pour débogage
        $pdfOptions->set('chroot', __DIR__); // Définit le répertoire racine pour la sécurité
        
        $pdfOptions->set('chroot', [
            __DIR__.'/../../public', // Pour accéder aux assets
            __DIR__.'/../../templates' // Pour les includes Twig
        ]);
        
        $dompdf = new Dompdf($pdfOptions);
        
        // Generate HTML from Twig template
        $html = $this->twig->render('contrat/pdf_template.html.twig', $data);
        
        // Load HTML to Dompdf
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        // Output the generated PDF
        return $dompdf->output();
    }

    public function generateCataloguePdf(array $data): string
    {
        // Configure Dompdf
        $pdfOptions = new Options();
        $pdfOptions->set('defaultFont', 'Arial');
        $pdfOptions->set('isRemoteEnabled', true);
        $pdfOptions->set('isHtml5ParserEnabled', true); // Active le parseur HTML5
        $pdfOptions->set('isPhpEnabled', true); // Active l'exécution de PHP embarqué
        $pdfOptions->set('debugKeepTemp', true); // Garde les fichiers temporaires pour débogage
        $pdfOptions->set('chroot', __DIR__); // Définit le répertoire racine pour la sécurité
        
        $pdfOptions->set('chroot', [
            __DIR__.'/../../public', // Pour accéder aux assets
            __DIR__.'/../../templates' // Pour les includes Twig
        ]);
        
        $dompdf = new Dompdf($pdfOptions);
        
        // Generate HTML from Twig template
        $html = $this->twig->render('voiture/catalogue.html.twig', $data);
        
        // Load HTML to Dompdf
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        // Output the generated PDF
        return $dompdf->output();
    }
}