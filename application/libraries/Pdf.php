<?php

defined('BASEPATH') OR exit('No direct script access allowed');

require_once('./dompdf/dompdf/autoload.inc.php');

/* Esse trecho de código é preciso quando for hospedar */

use Dompdf\Adapter\CPDF;
use Dompdf\Dompdf;
use Dompdf\Exception;
use Dompdf\Options;

class Pdf {

    function createPDF($html, $filename = '', $download = TRUE, $paper = 'A4', $orientation = 'portrait') {
//        $dompdf = new dompdf\DOMPDF(); //Para localhost
        $dompdf = new Dompdf(['enable_remote'=> true]); //Para hospedado
        $dompdf->loadHtml($html);
        $dompdf->setPaper($paper, $orientation);
        $dompdf->render();
        if ($download)
            $dompdf->stream($filename . '.pdf', array('Attachment' => true));
        else
            $dompdf->stream($filename . '.pdf', array('Attachment' => false));
        
         exit();    
            
            
    }
    
    

    function createPDFCupom($html, $filename = '', $download = TRUE, $orientation = 'landscape') {
//        $dompdf = new dompdf\DOMPDF(); //Para localhost
        $dompdf = new Dompdf(['enable_remote'=> true]); //Para hospedado
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper([0, 0, 500.0, 300.0], $orientation);
        $dompdf->render();
        if ($download)
            $dompdf->stream($filename . '.pdf', array('Attachment' => true));
        else
            $dompdf->stream($filename . '.pdf', array('Attachment' => false));
            
        exit();     
    }
    
     function etqPrecos($html, $filename = '', $download = TRUE, $orientation = 'portrait') {
//        $dompdf = new dompdf\DOMPDF(); //Para localhost

        
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', true);

        $dompdf = new Dompdf($options); //Para hospedado
       
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper([0, 0, 500.0, 364.0], $orientation);
       
        $dompdf->render();
        if ($download)
            $dompdf->stream($filename . '.pdf', array('Attachment' => true));
        else
            $dompdf->stream($filename . '.pdf', array('Attachment' => false));
            
        exit();    
    }

    function carneLSouza($html, $filename = '', $download = TRUE, $orientation = 'portrait') {
//        $dompdf = new dompdf\DOMPDF(); //Para localhost
        $dompdf = new Dompdf(['enable_remote'=> true]); //Para hospedado
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper([0, 0, 595.28, 841.89], $orientation);
        $dompdf->render();
        if ($download)
            $dompdf->stream($filename . '.pdf', array('Attachment' => true));
        else
            $dompdf->stream($filename . '.pdf', array('Attachment' => false));
            
        exit();    
    }

}

?>
