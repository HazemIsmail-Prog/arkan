<?php

namespace App\Services;

use setasign\Fpdi\Tcpdf\Fpdi;

/**
 * Shared FPDI/TCPDF driver: the imported template supplies all page furniture,
 * so TCPDF's header/footer and promotional link are suppressed.
 */
class SubmittalFpdi extends Fpdi
{
    public function __construct($orientation = 'P', $unit = 'mm', $format = 'A4', $unicode = true, $encoding = 'UTF-8', $diskcache = false, $pdfa = false)
    {
        parent::__construct($orientation, $unit, $format, $unicode, $encoding, $diskcache, $pdfa);

        $this->tcpdflink = false;
    }

    public function Header()
    {
        // The template provides all page furniture.
    }

    public function Footer()
    {
        // Suppress TCPDF's default footer.
    }
}
