<?php
require_once("../config/conexion.php");
require_once '../Models/Listas.php';
require_once '../Libraries/fpdf/fpdf.php';

class ListaController {
    private $modelo;

    public function __construct() {
        global $conexion;
        $this->modelo = new Listas($conexion);
    }

    public function generarPDF() {
        $fecha = $_GET['fecha'] ?? null;
        if (!$fecha) {
            $this->redirigirConMensaje("error", "Por favor selecciona una fecha válida.");
            return;
        }

        $citasPorServicio = $this->modelo->obtenerCitasPorFechaYServicio($fecha);
        if (empty($citasPorServicio)) {
            $fechaFormateada = $this->formatearFechaSimple($fecha);
            $this->redirigirConMensaje("warning", "No se encontraron citas para el día $fechaFormateada.");
            return;
        }

        $this->crearPDFLista($citasPorServicio, $fecha);
    }

    private function redirigirConMensaje($tipo, $mensaje) {
        $url = "../Views/listas.php?mensaje=" . urlencode($mensaje) . "&tipo=" . $tipo;
        header("Location: $url");
        exit();
    }

    private function crearPDFLista($citasPorServicio, $fecha) {
        $pdf = new FPDF('P', 'mm', 'A4');
        $pdf->SetAutoPageBreak(true, 20);

        foreach ($citasPorServicio as $servicio => $citas) {
            $pdf->AddPage();

            // Logos proporcionados
            $pdf->Image('../Assets/img/lg.png', 15, 10, 0, 20);
            $pdf->Image('../Assets/img/hola.jpg', 170, 10, 0, 20);

            $pdf->Ln(25);

            // Fecha y nombre
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(0, 10, $this->formatearFecha($fecha), 0, 1, 'C');
            $pdf->SetFont('Arial', 'B', 11);            
            // AGREGAR EL NOMBRE DEL SERVICIO
            $pdf->SetFont('Arial', 'B', 11);
            $pdf->Cell(0, 10, 'SERVICIO: ' . strtoupper($this->convertirAcentos($servicio)), 0, 1, 'C');
            $pdf->Ln(3);

            // Encabezado tabla - Ajustado exactamente a las proporciones de la imagen
            $pdf->SetFont('Arial', 'B', 7);
            $pdf->SetFillColor(220, 220, 220);
            
            // Anchos ajustados según la imagen - prioridad a OBSERVACIONES
            $anchoHora = 18;           // HORA - más pequeño
            $anchoExpediente = 22;     // NO. EXPEDIENTE - más pequeño
            $anchoNombre = 70;         // NOMBRE DEL PACIENTE
            $anchoEntregado = 20;      // ENTREGADO
            $anchoRecibido = 20;       // RECIBIDO
            $anchoObservaciones = 40;  // OBSERVACIONES - más grande
            
            $pdf->Cell($anchoHora, 10, 'HORA', 1, 0, 'C', true);
            $pdf->Cell($anchoExpediente, 10, 'NO. EXPEDIENTE', 1, 0, 'C', true);
            $pdf->Cell($anchoNombre, 10, 'NOMBRE DEL PACIENTE', 1, 0, 'C', true);
            $pdf->Cell($anchoEntregado, 10, 'ENTREGADO', 1, 0, 'C', true);
            $pdf->Cell($anchoRecibido, 10, 'RECIBIDO', 1, 0, 'C', true);
            $pdf->Cell($anchoObservaciones, 10, 'OBSERVACIONES', 1, 1, 'C', true);

            // Contenido de la tabla
            $pdf->SetFont('Arial', '', 8);
            foreach ($citas as $cita) {
                $nombreCompleto = strtoupper($this->convertirAcentos($cita['nombrecom']));
                $alturaCelda = 10;
                
                $pdf->Cell($anchoHora, $alturaCelda, date('H:i', strtotime($cita['hora_inicio'])), 1, 0, 'C');
                $pdf->Cell($anchoExpediente, $alturaCelda, $cita['numeroex'], 1, 0, 'C');
                $pdf->Cell($anchoNombre, $alturaCelda, $nombreCompleto, 1, 0, 'L');
                $pdf->Cell($anchoEntregado, $alturaCelda, '', 1, 0, 'C');
                $pdf->Cell($anchoRecibido, $alturaCelda, '', 1, 0, 'C');
                $pdf->Cell($anchoObservaciones, $alturaCelda, '', 1, 1, 'C');
            }

            $this->agregarSeccionFirmas($pdf);
        }

        $pdf->Output('D', 'Lista_Citas_' . date('Y-m-d', strtotime($fecha)) . '.pdf');
    }

    private function agregarSeccionFirmas($pdf) {
        $pdf->Ln(25); // Espacio después de la tabla
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetDrawColor(0, 0, 0);
        $pdf->SetLineWidth(0.3);

        $firmas = [
            'FIRMA DE PERSONAL DE ARCHIVO QUE ENTREGA EXPEDIENTES',
            'FIRMA DEL TITULAR DEL SERVICIO QUE RECIBE EXPEDIENTES',
            'FIRMA DEL TITULAR DEL SERVICIO QUE ENTREGA EXPEDIENTES',
            'FIRMA DE PERSONAL DE ARCHIVO QUE RECIBE EXPEDIENTES'
        ];

        $ancho = 130;
        $altoFirma = 18;
        $yEspacioTexto = 5;
        $x = (210 - $ancho) / 2; // Centrado

        foreach ($firmas as $texto) {
            $pdf->SetX($x);
            $pdf->Cell($ancho, $altoFirma, '', 1, 1, 'C'); // Caja vacía para firma

            $pdf->SetX($x);
            $pdf->MultiCell($ancho, $yEspacioTexto, $texto, 0, 'C'); // Texto debajo
            $pdf->Ln(3);
        }
    }

    private function formatearFecha($fecha) {
        $dias = [
            'Monday' => 'LUNES',
            'Tuesday' => 'MARTES',
            'Wednesday' => 'MIERCOLES',
            'Thursday' => 'JUEVES',
            'Friday' => 'VIERNES',
            'Saturday' => 'SABADO',
            'Sunday' => 'DOMINGO'
        ];
        
        $meses = [
            'January' => 'ENERO',
            'February' => 'FEBRERO',
            'March' => 'MARZO',
            'April' => 'ABRIL',
            'May' => 'MAYO',
            'June' => 'JUNIO',
            'July' => 'JULIO',
            'August' => 'AGOSTO',
            'September' => 'SEPTIEMBRE',
            'October' => 'OCTUBRE',
            'November' => 'NOVIEMBRE',
            'December' => 'DICIEMBRE'
        ];
        
        $fechaObj = new DateTime($fecha);
        return $dias[$fechaObj->format('l')] . ' ' . $fechaObj->format('j') . ' DE ' . $meses[$fechaObj->format('F')] . ' DE ' . $fechaObj->format('Y');
    }

    private function formatearFechaSimple($fecha) {
        $meses = [
            '01' => 'enero', '02' => 'febrero', '03' => 'marzo', '04' => 'abril',
            '05' => 'mayo', '06' => 'junio', '07' => 'julio', '08' => 'agosto',
            '09' => 'septiembre', '10' => 'octubre', '11' => 'noviembre', '12' => 'diciembre'
        ];
        
        $fechaObj = new DateTime($fecha);
        return $fechaObj->format('j') . ' de ' . $meses[$fechaObj->format('m')] . ' de ' . $fechaObj->format('Y');
    }

    private function convertirAcentos($texto) {
        $acentos = [
            'á' => 'a', 'Á' => 'A',
            'é' => 'e', 'É' => 'E',
            'í' => 'i', 'Í' => 'I',
            'ó' => 'o', 'Ó' => 'O',
            'ú' => 'u', 'Ú' => 'U',
            'ñ' => 'n', 'Ñ' => 'N',
            'ü' => 'u', 'Ü' => 'U'
        ];
        return str_replace(array_keys($acentos), array_values($acentos), $texto);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['fecha'])) {
    $controller = new ListaController();
    $controller->generarPDF();
}
?>