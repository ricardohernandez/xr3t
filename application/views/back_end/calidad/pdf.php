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
        <!-- <td style="width: 50%; border-right: 0px solid #ddd; padding: 0; text-align: left;">
            <div class="header-logo" style="width: 100%; display: flex; align-items: center; justify-content: flex-start;">
                <img src="https://xr3t.cl/assets3/imagenes/logo_pdf.jpg" style="width: 110px; height: 46px; display: block;">
                <span style="font-size: 14px; margin-left: 10px; font-weight: bold; text-decoration: underline;"></span>
            </div>
        </td> -->

        <!-- Celda para el texto a la derecha -->
        <td style="width: 100%; text-align: center; padding:1px;">
            <div class="caja-derecha">
                <h2 style="padding:0px;"><?php echo $titulo ?></h2>
                <b style="padding:0px;font-size:13px;"><?php echo $mes ?></b><br>
                <b style="padding:0px;font-size:13px;"><?php echo $periodo ?></b><br>
            </div>
        </td>
    </tr>
</table>

    <!-- Contenedor del técnico -->
    <div style="font-family: Arial, sans-serif; font-size: 12px; line-height: 1.5;">
        <h4 style="margin-bottom: 5px; margin-top: 5px; text-align: center;">
            <?php echo htmlspecialchars($detalle['tecnico']['nombre']); ?>
        </h4>
        <hr>
        <table width="100%" border="0" cellpadding="4" cellspacing="0" style="border-collapse: collapse; margin-bottom: 10px;">
            <thead>
                <tr>
                    <td width="25%" style="text-align: center; background-color: #f2f2f2; font-size: 10px; font-weight: bold;">
                        <?php echo htmlspecialchars($detalle['tecnico']['cargo']); ?>
                    </td>
                    <td width="20%" style="text-align: center; background-color: #f2f2f2; font-size: 10px; font-weight: bold;">
                        <?php echo htmlspecialchars($detalle['tecnico']['rut']); ?>
                    </td>
                    <td width="20%" style="text-align: center; background-color: #f2f2f2; font-size: 10px; font-weight: bold;">
                        Ingreso <?php echo htmlspecialchars($detalle['tecnico']['fecha_ingreso']); ?>
                    </td>
                    <td width="15%" style="text-align: center; background-color: #f2f2f2; font-size: 10px; font-weight: bold;">
                        Zona <?php echo htmlspecialchars($detalle['tecnico']['plaza']); ?>
                    </td>
                    <td width="15%" style="text-align: center; background-color: #f2f2f2; font-size: 10px; font-weight: bold;">
                        Proyecto <?php echo htmlspecialchars($detalle['tecnico']['proyecto']); ?>
                    </td>
                </tr>
            </thead>
        </table>
   
        <!-- Tabla de detalles -->
        <table width="100%" border="1" cellpadding="4" cellspacing="0" style="border-collapse: collapse; margin-bottom: 10px;">
            <thead>
                <tr style="background-color: #eaeaea;">
                    <th width="15%" style="text-align: center; font-size: 11px;">Fecha</th>
                    <th width="25%" style="text-align: center; font-size: 11px;">Tipo red</th>
                    <th width="30%" style="text-align: center; font-size: 11px;">Descripción</th>
                    <th width="15%" style="text-align: center; font-size: 11px;">Comuna</th>
                    <th width="15%" style="text-align: center; font-size: 11px;">OT</th>
                    <th width="15%" style="text-align: center; font-size: 11px;">Falla</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (!empty($detalle["detalles"])) {
                    foreach ($detalle["detalles"] as $detalle) {
                ?>
                    <tr>
                        <td style="text-align: center; font-size: 10px;"><?php echo date("d-m-Y", strtotime($detalle["fecha"])); ?></td>
                        <td style="text-align: center; font-size: 10px;">
                            <?php echo htmlspecialchars(mb_strtolower($detalle["tipo_red"], 'UTF-8')); ?>
                        </td>
                        <td style="text-align: center; font-size: 10px;">
                            <?php echo htmlspecialchars(mb_strtolower($detalle["descripcion"], 'UTF-8')); ?>
                        </td>
                        <td style="text-align: center; font-size: 10px;">
                            <?php echo htmlspecialchars(mb_strtolower($detalle["comuna"], 'UTF-8')); ?>
                        </td>
                        <td style="text-align: center; font-size: 10px;">
                            <?php echo htmlspecialchars($detalle["ot"]); ?>
                        </td>
                        <td style="text-align: center; font-size: 10px;">               
                            <?php echo htmlspecialchars($detalle["falla"]); ?>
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
 

</body>
</html>