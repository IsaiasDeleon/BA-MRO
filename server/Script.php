<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ini_set('date.timezone',"Etc/GMT-6");
// Horario local
date_default_timezone_set('Etc/GMT-6');
Locale::setDefault('es-MX');
setlocale(LC_TIME, 'es_MX.UTF-8');
require('fpdf/fpdf.php');

class PDF extends FPDF{
    function footer(){
         $this->SetFont('Arial', 'B', 10);
        $this->SetY(-15);
         $this->Cell(190,5,"Badger Automation",0,1,'C',0);
         $this->Cell(190,5,"Calzada Robledo Industrial 460, Col. Huertas del Colorado, Mexicali, BC 21384, MX",0,0,'C',0);
    }
}

$Cantidades = explode(",", $_GET["cantidades"]);
//Get conection
 require_once "./Conection.php";
$query2 = mysqli_query(conecta(),"SELECT estado, municipio FROM datosgenerales where idusuario =".$_GET["IU"]);
$row2 = mysqli_fetch_array($query2);
if($row2['estado'] == null || $row2['municipio'] == null){
    $sql = "SELECT articulos.img, articulos.descripcion,articulos.monto, articulos.Oferta, articulos.montoOferta,articulos.numParte, usuarios.Nombre, usuarios.Correo, datosgenerales.telefono, datosgenerales.Direccion, datosgenerales.CP FROM articulos, usuarios, datosgenerales where articulos.id in (".$_GET["IP"].") and usuarios.id = ".$_GET["IU"]." and datosgenerales.idusuario =".$_GET["IU"];
    $query = mysqli_query(conecta(),$sql);
}else{
    $query = mysqli_query(conecta(),"SELECT  articulos.img, articulos.descripcion,articulos.monto, articulos.Oferta, articulos.montoOferta, articulos.numParte, usuarios.Nombre, usuarios.Correo, datosgenerales.telefono, datosgenerales.estado, datosgenerales.municipio, estados.estado as nameEsta, municipios.municipio as nameMuni, datosgenerales.Direccion, datosgenerales.CP FROM articulos, usuarios, datosgenerales, estados, municipios where articulos.id in (".$_GET["IP"].") and usuarios.id = ".$_GET["IU"]." and datosgenerales.idusuario = ".$_GET["IU"]." and estados.id = datosgenerales.estado and municipios.id = datosgenerales.municipio");
}
 
 
 
  
$pdf = new PDF();
$pdf->AddPage();

// config document
$pdf->SetTitle(utf8_decode('Cotización carrito'));

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(95,30,$pdf->Image('https://badgerautomation.com/wp-content/uploads/2019/02/BAMRC.png', $pdf->GetX(), $pdf->GetY(),70),0,0,'L',0);
$pdf->Cell(95,30,date('d-m-Y'),0,1,'R',0);
 
$pdf->SetFont('Arial', 'B', 17);
$pdf->Cell(10,7,"",0,0,'l',0);
$pdf->Cell(80,7,"Proveedor",0,0,'l',0);
$pdf->Cell(15,7,"",0,0,'l',0);
$pdf->Cell(80,7,'Cliente',0,0,'l',0);
$pdf->Ln();
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(10,7,"",0,0,'l',0);
$pdf->Cell(80,7,"BAMRO.",0,0,'l',0);
$pdf->Cell(15,7,"",0,0,'l',0);


$Y= 108;
$SubtotalG = 0;
$i=0;
$rows = $query->num_rows;
 while($row = mysqli_fetch_array($query)){
if($i == 0){
        $pdf->SetTextColor(0,0,0);
        $pdf->Cell(80,7,utf8_decode($row['Nombre']),0,0,'l',0);
        $pdf->Ln();
        $pdf->SetFont('Arial', '', 11);
        $pdf->Cell(10,7,"",0,0,'l',0);
        $pdf->SetY(54);
        $pdf->Cell(10,7,"",0,0,'l',0);
        $pdf->MultiCell(80,5, utf8_decode('
Calzada Robledo Industrial 460, Col. Huertas del Colorado, Mexicali, BC 21384, MX
Tel: +52 444 459 9207.
E-mail: contact@badgerautomation.com
Página: badgerautomation.com'),0);
        $pdf->SetXY(115,59);   
         if($row['Direccion'] != ""){
     $pdf->MultiCell(80,5,utf8_decode($row['Direccion'].",".$row['nameMuni'].", ". $row['nameEsta']. ", México C.P.".$row['CP'] ."
Tel: +52".$row['telefono']."
E-mail:" .$row['Correo']),0);
 }else{
      $pdf->MultiCell(80,5,utf8_decode("E-mail: " .$row['Correo']),0);
 }
        
        
        $pdf->Cell(100,10,"",0,1,'l',0);
        $pdf->SetXY(10,99);
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->SetFillColor(34, 30, 29);
        $pdf->SetTextColor(255,255,255);
        $pdf->SetDrawColor(200,200,200);
        $pdf->Cell(47,9,"N. Parte",1,0,'l',1);
        $pdf->Cell(10,9,"Can.",1,0,'l',1);
        $pdf->Cell(28,9,"P.Unitario",1,0,'l',1);
        $pdf->Cell(72,9,"Concepto",1,0,'l',1);
        $pdf->Cell(35,9,"Subtotal",1,1,'l',1);
        
    }
    $pdf->SetFont('Arial', '', 11);
    $pdf->SetTextColor(0,0,0);
    $pdf->SetFillColor(255, 255, 255);

    $pdf->SetXY(95,$Y);
    $pdf->MultiCell(72,6,utf8_decode($row['descripcion']),1,1,"l",1);
    
    $H = $pdf->GetY();
    $height= $H-$Y;
    
    $pdf->SetXY(10,$Y);
    
   
    
    $pdf->Cell(47,$height,$row['numParte'],1,0,'c',0);
   
   
    $pdf->SetXY(57,$Y);
    $pdf->Cell(10,$height,$Cantidades[$i],1,0,'l',1);
    $pdf->SetXY(67,$Y);
    $mon = $row['monto'];
    if($row['Oferta'] == 1){
        $mon = $row2[$i]['montoOferta'];
    }
    $subtotalU = $mon * $Cantidades[$i];
    $SubtotalG = $SubtotalG + $subtotalU;
    $pdf->Cell(28,$height,"$".$mon. " MXN",1,0,'C',1); 
    $pdf->SetXY(167,$Y);
    $pdf->Cell(35,$height, "$".$subtotalU. " MXN",1,1,'C',1);
    
  if($i == $rows-1){
    $pdf->Cell(157,10,"Subtotal: ",1,0,'R',1);
    $pdf->Cell(35,10,"$".$SubtotalG. " MXN",1,1,'R',0); 
    $iva = ($SubtotalG * 16)/100; 
    $total = $iva + $SubtotalG; 
    $pdf->Cell(157,10,"IVA: ",1,0,'R',1);
    $pdf->Cell(35,10,"$".$iva. " MXN",1,1,'R',0); 
    $pdf->Cell(157,10,"Total: ",1,0,'R',1);
    $pdf->Cell(35,10,"$".$total. " MXN",1,1,'R',0); 
  }
    $i++;
    $Y=$H;
}

// output file
//$pdf->Output('', 'fpdf-complete.pdf');
$pdf->Output("Cotizacion.pdf", "D");
?>