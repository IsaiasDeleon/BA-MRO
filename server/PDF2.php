<?php
ini_set('date.timezone',"Etc/GMT-6");
// Horario local
date_default_timezone_set('Etc/GMT-6');
Locale::setDefault('es-MX');
setlocale(LC_TIME, 'es_MX.UTF-8');
require('fpdf/fpdf.php');
//Get conection
require_once ($_SERVER['DOCUMENT_ROOT']."/MarketPlace/Server/Conection.php");
 $query = mysqli_query(conecta(),"SELECT  articulos.img, articulos.descripcion,articulos.monto, articulos.Oferta, articulos.montoOferta, usuarios.Nombre, usuarios.Correo, datosgenerales.telefono, datosgenerales.estado, datosgenerales.municipio, estados.estado as nameEsta, municipios.municipio as nameMuni, datosgenerales.Direccion, datosgenerales.CP FROM articulos, usuarios, datosgenerales, estados, municipios where articulos.id in (".$_GET["IP"].") and usuarios.id = ".$_GET["IU"]." and datosgenerales.idusuario = 1 and estados.id = datosgenerales.estado and municipios.id = datosgenerales.municipio");
 $row2 = $query->fetch_all(MYSQLI_ASSOC);
 
$pdf = new FPDF();
$pdf->AddPage();

// config document
$pdf->SetTitle(utf8_decode('Cotización unitaria'));

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(95,30,$pdf->Image('https://badgerautomation.com/wp-content/uploads/2019/02/logo-retina-badger-1.png', $pdf->GetX(), $pdf->GetY(),70),0,0,'L',0);
$pdf->Cell(95,30,date('d-m-Y H:i:s'),0,1,'R',0);
 
$pdf->SetFont('Arial', 'B', 17);
$pdf->Cell(10,7,"",0,0,'l',0);
$pdf->Cell(80,7,"Proveedor",0,0,'l',0);
$pdf->Cell(15,7,"",0,0,'l',0);
$pdf->Cell(80,7,'Cliente',0,0,'l',0);
$pdf->Ln();
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(10,7,"",0,0,'l',0);
$pdf->Cell(80,7,"Badger Automation.",0,0,'l',0);
$pdf->Cell(15,7,"",0,0,'l',0);

$Inicio = 0;
$Y=104;
 for($i = 0; $i < count($row2); $i++){
     if($i == 0){
        $pdf->Cell(80,7,utf8_decode($row2[$i]['Nombre']),0,0,'l',0);
        $pdf->Ln();
        $pdf->SetFont('Arial', '', 11);
        $pdf->Cell(10,7,"",0,0,'l',0);
        $pdf->SetY(54);
        $pdf->Cell(10,7,"",0,0,'l',0);
        $pdf->MultiCell(80,5, utf8_decode('
        ARENAL #6, Int: 15, Industrial Mexicana, 78309 San Luis, S.L.P
        Tel: +52 444 459 9207.
        E-mail: contact@badgerautomation.com
        Página: badgerautomation.com'),0);
        $pdf->SetXY(115,59);   
        
        $pdf->MultiCell(80,5,utf8_decode(
        $row2[$i]['Direccion'].",".$row2[$i]['nameMuni'].", ". $row2[$i]['nameEsta']. ", México C.P.".$row2[$i]['CP'] ."
        Tel: +52".$row2[$i]['telefono']."
        E-mail:" .$row2[$i]['Correo']),0);
        
        $pdf->Cell(100,10,"",0,1,'l',0);
        $pdf->Cell(2,10,"",0,0,'l',0);
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->SetFillColor(34, 30, 29);
        $pdf->SetTextColor(255,255,255);
        $pdf->SetDrawColor(200,200,200);
        $pdf->Cell(25,10,"IMG",1,0,'l',1);
        $pdf->Cell(10,10,"Cant.",1,0,'l',1);
        $pdf->Cell(30,10,"P.Unitario",1,0,'l',1);
        $pdf->Cell(90,10,"Concepto",1,0,'l',1);
        $pdf->Cell(30,10,"Subtotal",1,1,'l',1);
        
    }else{
        $pdf->SetFont('Arial', '', 11);
        $pdf->SetTextColor(0,0,0);
        $pdf->SetFillColor(255, 255, 255);
        
        $pdf->SetXY(77,110);
        $pdf->MultiCell(90,7,utf8_decode($row2[$i]['descripcion']),1,1,"l",1);
        $H = $pdf->GetY();
        $height= $H-110;
        $pdf->SetXY(10,110);
        $pdf->Cell(2,$height,"",0,0,'l',0);
        $pdf->SetXY(12,110);
        $pdf->Cell(25,$height,$pdf->Image('https://badgerautomation.com/wp-content/uploads/2019/02/'.$row2[$i]['img'], $pdf->GetX(), $pdf->GetY(),25),1,0,'c',0);
        $pdf->SetXY(37,110);
        $pdf->Cell(10,$height,"1",1,0,'l',0);
        $pdf->SetXY(47,110);
        $mon = $row2[$i]['monto'];
        if($row2[$i]['Oferta'] == 1){
            $mon = $row2[$i]['montoOferta'];
        }
        $iva = ($mon * 16)/100; 
        $total = $iva + $mon; 
        $pdf->Cell(30,$height,"$".$mon. " MXN",1,0,'C',0); 
        $pdf->SetXY(167,110);
        $pdf->Cell(30,$height, "$".$mon. " MXN",1,1,'C',0);
    }
$Y=$H;

 }


// output file
$pdf->Output('', 'fpdf-complete.pdf');
?>