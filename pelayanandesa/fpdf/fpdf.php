<?php
// FPDF library loader stub
// Untuk produksi, download FPDF asli dari http://www.fpdf.org dan letakkan di folder ini
class FPDF {
    public function __construct($o=null,$u=null,$f=null) {}
    public function AddPage() {}
    public function SetFont($a,$b=null,$c=null) {}
    public function Cell($a,$b=null,$c=null,$d=null,$e=null,$f=null) {}
    public function Ln($a=null) {}
    public function MultiCell($a,$b,$c) {}
    public function Output($a=null,$b=null) { echo 'PDF output (stub)'; }
}
?>