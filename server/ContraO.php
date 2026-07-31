<?php
$decodeIP = base64_decode($_GET["IP"]);
$decodeIU = base64_decode($_GET["IU"]);

?>
<!DOCTYPE html>
<html>
<head>
  <title>Página con Modal</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script>
    $(document).ready(function() {
      $('#modalContraOferta').modal({ backdrop: 'static', keyboard: false });
      $('#modalContraOferta').modal('show');
       $('#enviarButton').click(function() {
        var contraOferta = $('#inputContraOferta').val().trim();
        if (contraOferta === '') {
          alert('Por favor, ingrese una contraoferta válida.');
          return;
        }
    let dataOC = {
        "IP": <?php echo $decodeIP ?>,
        "IU": <?php echo $decodeIU ?>,
        "contraOferta": contraOferta
    }
        // Envío de la contraoferta mediante AJAX
        $.ajax({
          url: 'CO.php',
          type: 'POST',
          data: dataOC,
          success: function(response) {
             showToast(response);
             setTimeout(() => {
               window.close();
            }, "3000");
            
          },
          error: function(xhr, status, error) {
            // Manejar errores de AJAX aquí
            console.error(error);
          }
        });
      });
      function showToast(message) {
        var toast = $('<div class="toast" role="alert" aria-live="assertive" aria-atomic="true">' +
          '<div class="toast-body">' +
          message +
          '</div>' +
          '</div>');

        $('.toast-container').append(toast);
        toast.toast({ autohide: true, delay: 3000 });
        toast.toast('show');
      }
    });
  </script>
  
</head>
<body>
  <div class="container">
    
    <!-- Modal -->
    <div class="modal" id="modalContraOferta" tabindex="-1" role="dialog">
        <div class="toast-container position-fixed top-0 end-0 p-3">
</div>
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
           <h4>Market Place <b style="color:rgb(241, 196, 15)">B</b><b style="color:rgb(41, 128, 185)">A</b></h4>

            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
              <div class="alert alert-success" role="alert">
              Buen día proveedor, favor de no compartir este enlace con nadie ya que contiene datos encriptados importantes.
            </div>
            <label for="inputContraOferta">Contra Oferta:</label>
            <input type="number" class="form-control" id="inputContraOferta" placeholder="Ingrese la contra oferta">
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-primary" id="enviarButton">Contra ofertar</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          </div>
        </div>
      </div>
    </div>
  </div>
  
</body>
</html>
