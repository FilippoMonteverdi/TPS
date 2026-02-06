<!DOCTYPE html>
<html>
    <head>
        <title>Conversione Metrico - Pollici</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    </head>
    <body>
        <div class="container mt-5">
            <h2 class="mb-4">Conversione cm ↔ Pollici</h2>
            <form method="POST" action="" class="form-inline mb-4">
                <div class="form-group mr-3">
                    <input type="number" name="misura" value="10" min="0" step="0.1" class="form-control mr-2" placeholder="Inserisci misura"/>
                </div>
                <div class="form-group mr-3">
                    <select name="direzione" class="form-control">
                        <option value="cm_to_in">cm → Pollici</option>
                        <option value="in_to_cm">Pollici → cm</option>
                    </select>
                </div>
                <input type="submit" value="Converti" class="btn btn-primary"/>
            </form>

<?php
$wsdl_url = "http://127.0.0.1/soap2/server/converter.wsdl";

if (isset($_POST['misura']) && !empty($_POST['misura']) && isset($_POST['direzione']) && !empty($_POST['direzione'])){ 
   try {
        $misura = floatval($_POST['misura']);
        $direzione = $_POST['direzione'];

        $client = new SoapClient($wsdl_url, ["location" => "http://127.0.0.1/soap2/server/"]);

        $risposta = $client->convertiMisura($misura, $direzione);

        $da = ($direzione == 'cm_to_in') ? 'cm' : 'pollici';
        $a = ($direzione == 'cm_to_in') ? 'pollici' : 'cm';
        
        echo "<div class='alert alert-success'><h4>Risultato:</h4>";
        echo "<h3>" . number_format($misura, 2) . " $da = " . number_format($risposta, 4) . " $a</h3>";
        echo "</div>";

    } catch (SoapFault $e){
        echo '<div class="alert alert-danger">Errore nel client SOAP: ' . $e->getMessage() . '</div>';
    } 
}
?>
        </div>
    </body>
</html>
