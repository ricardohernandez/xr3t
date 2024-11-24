<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>PDF productividad técnicos</title>
<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css" integrity="sha384-zCbKRCUGaJDkqS1kPbPd7TveP5iyJE0EjAuZQTgFLD2ylzuqKfdKlfG/eSrtxUkn" crossorigin="anonymous"> -->
<style type="text/css">
    .page-break {
        page-break-before: always;
    }
  body{
 	 	font-family:"Helvetica Neue", Helvetica, Arial, sans-serif!important;
  }
  table{
  	 font-family:"Helvetica Neue", Helvetica, Arial, sans-serif!important;
  	 font-size: 11px!important;
  }
  table tr td{
  	padding :1px 3px!important;
  }
  .color_xr3{
    /*background-color: #172969;*/
    background-color: #E9ECEF;
  	color:#000;
    font-size: 11px!important;
  }
  .rojo{
    background-color: #DC3545;
    color: #fff;
    font-size: 11px!important;
  }
  .verde{
    font-size: 11px!important;
  }

	.table {
	  width: 100%;
	  max-width: 100%;
	  margin-bottom: 1rem;
	}

	.table th,
	.table td {
	  padding: 0.25rem;
	  vertical-align: top;
	  border-top: 1px solid #eceeef;
	}

	.table thead th {
	  vertical-align: bottom;
	  border-bottom: 2px solid #eceeef;
    font-size: 11px!important;
	}

	.table tbody + tbody {
	  border-top: 2px solid #eceeef;
	}

	.table .table {
	  background-color: #fff;
	}

	.table-sm th,
	.table-sm td {
	  padding: 0.1rem;
	}

	.table-bordered {
	  border: 1px solid #eceeef;
	}

	.table-bordered th,
	.table-bordered td {
	  border: 1px solid #eceeef;
	}

	.table-bordered thead th,
	.table-bordered thead td {
	  border-bottom-width: 2px;
    font-size: 11px!important;
	}

	.table-striped tbody tr:nth-of-type(odd) {
	  background-color: rgba(0, 0, 0, 0.05);
	}


	.table-active,
	.table-active > th,
	.table-active > td {
	  background-color: rgba(0, 0, 0, 0.075);
	}

	.table-hover .table-active:hover {
	  background-color: rgba(0, 0, 0, 0.075);
	}

	
	.text-center{
		text-align: center!important;
	}

</style>
</head>
<body> 
</head>
<body>
    
<table style="width: 100%; table-layout: fixed;">
    <tr>
        <!-- Celda para el logo -->
        <td style="width: 50%; border-right: 0px solid #ddd; padding: 0; text-align: left;">
            <div class="header-logo" style="width: 100%; display: flex; align-items: center; justify-content: flex-start;">
                <img src="https://xr3t.cl/assets3/imagenes/logo2.png" style="width: 110px; height: 46px; display: block;">
                <span style="font-size: 14px; margin-left: 10px; font-weight: bold; text-decoration: underline;"></span>
            </div>
        </td>

        <!-- Celda para el texto a la derecha -->
        <td style="width: 50%; text-align: center; padding:1px;">
            <div class="caja-derecha">
                <h2 style="padding:0px;"><?php echo $titulo ?></h2>
                <b style="padding:0px;font-size:13px;"><?php echo $mes ?></b><br>
                <b style="padding:0px;font-size:13px;"><?php echo $periodo ?></b><br>
            </div>
        </td>
    </tr>
</table>


<?php 
if ($detalle != FALSE) { 
    foreach ($detalle as $index => $info) {
        $nombre = $info['tecnico']['nombre'];
        $rut = $info['tecnico']['rut'];
        $detalles = $info['detalles'];
?>

    <!-- Contenedor del técnico -->
    <div id="content" style="page-break-after: always;">
        <h4 style="margin-bottom: 5px;margin-top: 5px;">
            <?php echo $info['tecnico']['nombre']; ?>
        </h4>
        <hr>
        <table class="table table-sm" border="0" cellpadding="0" cellspacing="0">
            <thead>
                <tr>
                    <td width="25%" class="text-center color_xr3" style="padding: 4px!important;font-size: 10px!important;">
                        <b><?php echo $info['tecnico']['cargo']; ?></b>
                    </td>
                    <td width="20%" class="text-center color_xr3" style="padding: 4px!important;font-size: 10px!important;">
                        <b><?php echo $info['tecnico']['rut']; ?></b>
                    </td>
                    <td width="20%" class="text-center color_xr3" style="padding: 4px!important;font-size: 10px!important;">
                        <b>Ingreso <?php echo $info['tecnico']['fecha_ingreso']; ?></b>
                    </td>
                    <td width="15%" class="text-center color_xr3" style="padding: 4px!important;font-size: 10px!important;">
                        <b>Zona <?php echo $info['tecnico']['plaza']; ?></b>
                    </td>
                    <td width="15%" class="text-center color_xr3" style="padding: 4px!important;font-size: 10px!important;">
                        <b>Proyecto <?php echo $info['tecnico']['proyecto']; ?></b>
                    </td>
                </tr>
            </thead>
        </table>
        
        <!-- Tabla de detalles -->
        <table class="table table-sm" border="0" cellpadding="0" cellspacing="0">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <th width="15%" style="text-align: center; font-size: 11px; padding: 4px;">Fecha</th>
                    <th width="25%" style="text-align: center; font-size: 11px; padding: 4px;">Dirección</th>
                    <th width="30%" style="text-align: center; font-size: 11px; padding: 4px;">Tipo</th>
                    <th width="15%" style="text-align: center; font-size: 11px; padding: 4px;">Comuna</th>
                    <th width="15%" style="text-align: center; font-size: 11px; padding: 4px;">OT</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                // Verificamos si hay detalles en el array
                if (!empty($detalles)) {
                    foreach ($detalles as $detalle) {
                ?>
                    <tr>
                        <td style="text-align: center; font-size: 10px; padding: 1px;"><?php echo date("d-m-Y", strtotime($detalle["fecha"])); ?></td>
                        <td style="text-align: center; font-size: 10px; padding: 1px;">
                        <?php echo mb_strtolower($detalle["direccion"], 'UTF-8'); ?>
                        </td>
                        <td style="text-align: center; font-size: 10px; padding: 1px;">
                            <?php echo mb_strtolower($detalle["tipo_actividad"], 'UTF-8'); ?>
                        </td>
                        <td style="text-align: center; font-size: 10px; padding: 1px;">
                            <?php echo mb_strtolower($detalle["comuna"], 'UTF-8'); ?>
                        </td>
                        <td style="text-align: center; font-size: 10px; padding: 1px;">
                            <?php echo $detalle["ot"]; ?>
                        </td>
                    </tr>
                <?php 
                    }
                } else { 
                ?>
                    <tr>
                        <td colspan="5" style="text-align: center; font-size: 10px; padding: 5px;">
                            Sin detalles disponibles.
                        </td>
                    </tr>
                <?php 
                } 
                ?>
            </tbody>
        </table>
    </div>

<?php 
    } 
} 
?>

</body>
</html>