 <style>
  .file_cs{
    display:none;
  }
 
  .body{
    display: none;
  }

  .canvas {
    width: 100%;
    height: 100%; 
    display: block;
  }

  
 </style>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script> -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>

<script>
  
  const base_url = "<?php echo base_url() ?>"
  const mes_inicio_eps = "<?php echo $mes_inicio ?>"
  $("#mes_inicio_eps").val(mes_inicio_eps) 
  const mes_termino_eps = "<?php echo $mes_termino ?>"
  $("#mes_termino_eps").val(mes_termino_eps) 

 
  function cargarGraficoEps () {
  var mes_inicio_eps = $("#mes_inicio_eps").val();
  var mes_termino_eps = $("#mes_termino_eps").val();
  var tecnologia = $("#tecnologia_prod_eps").val();
  var zona = $("#zona_prod_eps").val();

  $.ajax({
      url: base_url+'graficosProductividadEps',
      type: 'POST',
      data: {
          'mes_inicio_eps': mes_inicio_eps,
          'mes_termino_eps': mes_termino_eps,
          'tecnologia': tecnologia,
          'zona': zona
      },
      dataType: "json",
      beforeSend:function(){
        $("#load").show()
        $(".body").hide()  
      }, 
      success: function (response) {
        $("#load").hide()
        $(".body").fadeIn(500)

        crearGraficoEps('productividadnacional', response.productividadnacional, 'line');
        crearGraficoEps('productividadHFC', response.productividadHFC, 'line');
        crearGraficoEps('productividadFTTH', response.productividadFTTH, 'line');
        crearGraficoEps('calidadnacional', response.calidadnacional, 'bar');
        crearGraficoEps('calidadHFC', response.calidadHFC, 'bar');
        crearGraficoEps('calidadFTTH', response.calidadFTTH, 'bar');

        crearGraficoEps('productividadnor', response.productividadnor, 'line');
        crearGraficoEps('productividadHFCnor', response.productividadHFCnor, 'line');
        crearGraficoEps('productividadFTTHnor', response.productividadFTTHnor, 'line');
        crearGraficoEps('calidadnor', response.calidadnor, 'bar');
        crearGraficoEps('calidadHFCnor', response.calidadHFCnor, 'bar');
        crearGraficoEps('calidadFTTHnor', response.calidadFTTHnor, 'bar');

        crearGraficoEps('productividadsur', response.productividadsur, 'line');
        crearGraficoEps('productividadHFCsur', response.productividadHFCsur, 'line');
        crearGraficoEps('productividadFTTHsur', response.productividadFTTHsur, 'line');
        
        crearGraficoEps('calidadsur', response.calidadsur, 'bar');
        crearGraficoEps('calidadHFCsur', response.calidadHFCsur, 'bar');
        crearGraficoEps('calidadFTTHsur', response.calidadFTTHsur, 'bar');

        crearGraficoEps('productividad_suraustral_emetel', response.productividad_suraustral_emetel, 'line');
        crearGraficoEps('calidad_suraustral_emetel', response.calidad_suraustral_emetel, 'bar');

        crearGraficoEps('productividad_suraustralhfc_emetel', response.productividad_suraustralhfc_emetel, 'bar');
        crearGraficoEps('calidad_suraustralhfc_emetel', response.calidad_suraustralhfc_emetel, 'bar');

        crearGraficoEps('productividad_suraustralftth_emetel', response.productividad_suraustralftth_emetel, 'bar');
        crearGraficoEps('calidad_suraustralftth_emetel', response.calidad_suraustralftth_emetel, 'bar');

        crearGraficoEps('productividad_surcentralemetel', response.productividad_surcentralemetel, 'bar');
        crearGraficoEps('calidad_surcentralemetel', response.calidad_surcentralemetel, 'bar');

        crearGraficoEps('productividad_surcentralhfcemetel', response.productividad_surcentralhfcemetel, 'bar');
        crearGraficoEps('calidad_surcentralhfcemetel', response.calidad_surcentralhfcemetel, 'bar');

        crearGraficoEps('productividad_surcentralftthemetel', response.productividad_surcentralftthemetel, 'bar');
        crearGraficoEps('calidad_surcentralftthemetel', response.calidad_surcentralftthemetel, 'bar');
   
      },
      error: function (error) {
          console.log(error);
      }
  });
  }

  function crearGraficoEps(divId, datos, tipoGrafico, altura = 180) { // 'altura' es un parámetro opcional
    var ctx = document.getElementById(divId);

    // Establecer la altura del canvas
    ctx.height = altura;

    largo = datos[1].length;
    tipo = datos[1][largo-1];

    const existingChart = Chart.getChart(ctx);
    if (existingChart) {
        existingChart.destroy();
    }
    const labels = datos.slice(1).map(row => row[0]);
    const datasets = [];

    for (let i = 1; i < datos[0].length; i++) {
        const datasetLabel = datos[0][i];
        const datasetData = datos.slice(1).map(row => row[i]);
        if (tipo == "prod") {
            datasets.push({
                label: datasetLabel,
                data: datasetData.map(parseFloat),
                borderWidth: 1,
                type: 'line',
            });
        } else {
            if (datasetLabel != "Meta") {
                datasets.push({
                    label: datasetLabel,
                    data: datasetData.map(parseFloat),
                    borderWidth: 1,
                    type: 'bar',
                });
            } else {
                datasets.push({
                    label: datasetLabel,
                    data: datasetData.map(parseFloat),
                    borderWidth: 1,
                    type: 'line',
                });
            }
        }
    }

    // Determinar valores dinámicos para min y max basados en el tipo de gráfico
    const min = tipoGrafico === "line" ? 2 : 0;
    const max = tipoGrafico === "line" ? 6 : 10;

    new Chart(ctx, {
        type: tipoGrafico,
        data: {
            labels: labels,
            datasets: datasets,
        },
        options: {
            animation: false, // Desactivar la animación

            scales: {
                y: {
                    min: min,
                    max: max,
                    grid: {
                        display: false
                    },
                },
                x: {
                    grid: {
                        display: false
                    },
                },
            },
            plugins: {
                datalabels: {
                    display: true,
                    color: '#808080',
                    anchor: 'end',
                    align: 'top',
                    font: {
                        weight: 'bold'
                    }
                }
            }
        },
        plugins: [ChartDataLabels]
    });
}

  
  function filtrarGraficos() {
      // Obtén los valores seleccionados en los filtros
      var zonaSeleccionada = $('#zona_prod_eps').val();
      var tecnologiaSeleccionada = $('#tecnologia_prod_eps').val();
      var mostrarNacionalSolo = !zonaSeleccionada && !tecnologiaSeleccionada; // Verifica si ambos filtros están vacíos

      // Itera sobre cada contenedor de gráfico
      $('.contenedor_graficos .graff').each(function () {
          var titulo = $(this).find('.titulo_grafico').text().toLowerCase();
          var mostrar = true;

          // Si ambos filtros están vacíos, solo mostrar gráficos con "nacional" en el título
          if (mostrarNacionalSolo) {
              mostrar = titulo.includes('nacional');
          } else {
              // Verifica si el gráfico coincide con la zona seleccionada
              if (zonaSeleccionada && !titulo.includes(zonaSeleccionada.toLowerCase())) {
                  mostrar = false;
              }

              // Verifica si el gráfico coincide con la tecnología seleccionada
              if (tecnologiaSeleccionada && !titulo.includes(tecnologiaSeleccionada.toLowerCase())) {
                  mostrar = false;
              }
          }

          // Muestra u oculta el contenedor y el gráfico según corresponda
          if (mostrar) {
              $(this).show().css('display', 'flex'); // Asegúrate de que el contenedor se muestre como flex
          } else {
              $(this).hide();
          }
      });

      cargarGraficoEps()
    }

    // Asigna la función a los eventos de cambio de los selectores
    $('#zona_prod_eps, #tecnologia_prod_eps').on('change', filtrarGraficos);

    // Ejecuta la función al cargar la página para aplicar el filtro inicial
    filtrarGraficos();
    cargarGraficoEps()

</script>

<!-- FILTROS -->
  
<div class="form-row">

  <div class="col-12 col-lg-3">
    <div class="form-group">
      <div class="input-group">
        <div class="input-group-prepend">
          <span class="input-group-text" id=""><i class="fa fa-calendar-alt"></i> <span style="font-size:12px;margin-left:5px;"> Meses<span></span> 
        </div>
        <input type="month" placeholder="Desde" class=" form-control form-control-sm"  name="mes_inicio_eps" id="mes_inicio_eps">
        <input type="month" placeholder="Hasta" class=" form-control form-control-sm"  name="mes_termino_eps" id="mes_termino_eps">
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-2">
    <div class="form-group">
    <select id="zona_prod_eps" name="zona_prod_eps" class="custom-select custom-select-sm">
      <option value="">Zona grafico | Nacional</option>
      <option value="norte" >Norte</option>
      <option value="sur" >Sur</option>
    </select>
    </div>
  </div>

  <div class="col-12 col-lg-2">
    <div class="form-group">
    <select id="tecnologia_prod_eps" name="tecnologia_prod_eps" class="custom-select custom-select-sm">
      <option value="">Tecnología | Ambas</option>
      <option value="hfc">HFC</option>
      <option value="ftth">FTTH</option>
    </select>
    </div>
  </div>

  <div class="col-3 col-lg-3">
    <div class="form-group">
      <div class="input-group">
        <div class="input-group-prepend">
          <span class="input-group-text" id=""><i class="fa fa-calendar-alt"></i> <span style="font-size:12px;margin-left:5px;"> Última carga<span></span> 
        </div>  
        <input value="<?php echo $ultima_actualizacion?>" type="text" disabled placeholder="Desde" class=" form-control form-control-sm"  name="ultima_actualizacion" id="ultima_actualizacion">
      </div>
    </div>
  </div>
   
</div>   

<!-- <div style="text-align: center;;">
  <i id="load" class="fa-solid fa-circle-notch fa-spin fa-8x" style="color: #1A56DB; opacity: .4;margin-top:250px"></i>
</div>
 -->
  <div class="mt-2 contenedor_graficos">

      <div class="contenedor_nacional 6 mt-2">
        <div class="row">
          <div class="col-6">
            <div class="card graff">
                  <div class="card-body">
                      <p class="titulo_grafico">Productividad nacional X EPS</p>
                      <canvas class="canvas" id="productividadnacional" style="width:100%!important;"></canvas>
                  </div>
              </div>
            </div>
            
            <div class="col-6">
              <div class="card graff">
                <div class="card-body">
                    <p class="titulo_grafico">Calidad nacional X EPS</p>
                    <canvas class="canvas" id="calidadnacional" style="width:100%!important;"></canvas>
                </div>
              </div>
            </div>
            
        </div>
      </div>

      <div class="contenedor_nacional 6 mt-2">
        <div class="row">
          <div class="col-6">
            <div class="card graff">
                  <div class="card-body">
                  <p class="titulo_grafico">Productividad HFC X EPS</p>
                  <canvas class="canvas" id="productividadHFC" style="width:100%!important;"></canvas>
                  </div>
              </div>
            </div>
            
            <div class="col-6">
              <div class="card graff">
                <div class="card-body">
                <p class="titulo_grafico">Calidad HFC X EPS</p>
                <canvas class="canvas" id="calidadHFC" style="width:100%!important;"></canvas>
                </div>
              </div>
            </div>
        </div>
      </div>


      <div class="contenedor_nacional 6 mt-2">
        <div class="row">
          <div class="col-6">
            <div class="card graff">
                  <div class="card-body">
                  <p class="titulo_grafico">Productividad FTTH X EPS</p>
                  <canvas class="canvas" id="productividadFTTH" style="width:100%!important;"></canvas>
                  </div>
              </div>
            </div>
            
            <div class="col-6">
            <div class="card graff">
                <div class="card-body">
                <p class="titulo_grafico">Calidad FTTH X EPS</p>
                <canvas class="canvas" id="calidadFTTH" style="width:100%!important;"></canvas>
                </div>
              </div>
            </div>
        </div>
      </div>

  
      <div class="contenedor_norte 6 mt-2">
        <div class="row">
          <div class="col-6">
            <div class="card graff">
                  <div class="card-body">
                  <p class="titulo_grafico">Productividad norte X EPS</p>
                  <canvas class="canvas" id="productividadnor" style="width:100%!important;"></canvas>
                  </div>
              </div>
            </div>
            
            <div class="col-6">
            <div class="card graff">
                <div class="card-body">
                <p class="titulo_grafico">Calidad norte X EPS</p>
                <canvas class="canvas" id="calidadnor" style="width:100%!important;"></canvas>
                </div>
              </div>
            </div>
        </div>
      </div>
      
      <div class="contenedor_norte 6 mt-2">
        <div class="row">
          <div class="col-6">
          <div class="card graff">
          <div class="card-body">
                  <p class="titulo_grafico">Productividad HFC norte X EPS</p>
                  <canvas class="canvas" id="productividadHFCnor" style="width:100%!important;"></canvas>
                  </div>
              </div>
            </div>
            
            <div class="col-6">
            <div class="card graff">
                <div class="card-body">
                <p class="titulo_grafico">Calidad HFC norte X EPS</p>
                <canvas class="canvas" id="calidadHFCnor" style="width:100%!important;"></canvas>
                </div>
              </div>
            </div>
        </div>
      </div>

      <div class="contenedor_norte 6 mt-2">
        <div class="row">
          <div class="col-6">
          <div class="card graff">
          <div class="card-body">
                  <p class="titulo_grafico">Productividad FTTH norte X EPS</p>
                  <canvas class="canvas" id="productividadFTTHnor" style="width:100%!important;"></canvas>
                  </div>
              </div>
            </div>
            
            <div class="col-6">
              <div class="card graff">
                <div class="card-body">
                <p class="titulo_grafico">Calidad FTTH norte X EPS</p>
                <canvas class="canvas" id="calidadFTTHnor" style="width:100%!important;"></canvas>
                </div>
              </div>
            </div>
        </div>
      </div>

      <div class="contenedor_sur 6 mt-2">
        <div class="row">
          <div class="col-6">
          <div class="card graff">
          <div class="card-body">
                  <p class="titulo_grafico">Productividad  sur X EPS</p>
                  <canvas class="canvas" id="productividadsur" style="width:100%!important;"></canvas>
                  </div>
              </div>
            </div>
            
            <div class="col-6">
            <div class="card graff">
                <div class="card-body">
                <p class="titulo_grafico">Calidad  sur X EPS</p>
                <canvas class="canvas" id="calidadsur" style="width:100%!important;"></canvas>
                </div>
              </div>
            </div>
        </div>
      </div>

      <div class="contenedor_sur 6 mt-2">
        <div class="row">
          <div class="col-6">
            <div class="card graff">
                  <div class="card-body">
                  <p class="titulo_grafico">Productividad HFC sur X EPS</p>
                  <canvas class="canvas" id="productividadHFCsur" style="width:100%!important;"></canvas>
                  </div>
              </div>
            </div>
            
            <div class="col-6">
            <div class="card graff">
                <div class="card-body">
                <p class="titulo_grafico">Calidad HFC sur X EPS</p>
                <canvas class="canvas" id="calidadHFCsur" style="width:100%!important;"></canvas>
                </div>
              </div>
            </div>
        </div>
      </div>
       
      <div class="contenedor_sur 6 mt-2">
        <div class="row">
          <div class="col-6">
          <div class="card graff">
          <div class="card-body">
                  <p class="titulo_grafico">Productividad FTTH sur X EPS</p>
                  <canvas class="canvas" id="productividadFTTHsur" style="width:100%!important;"></canvas>
                  </div>
              </div>
            </div>
            
            <div class="col-6">
            <div class="card graff">
                <div class="card-body">
                <p class="titulo_grafico">Calidad FTTH sur X EPS</p>
                <canvas class="canvas" id="calidadFTTHsur" style="width:100%!important;"></canvas>
                </div>
              </div>
            </div>
        </div>
      </div>

      <div class="contenedor_sur 6 mt-2">
        <div class="row">
          <div class="col-6">
          <div class="card graff">
          <div class="card-body">
                  <p class="titulo_grafico">Productividad sur austral EMETEL</p>
                  <canvas class="canvas" id="productividad_suraustral_emetel" style="width:100%!important;"></canvas>
                  </div>
              </div>
            </div>
            
            <div class="col-6">
            <div class="card graff">
                <div class="card-body">
                <p class="titulo_grafico">Calidad sur austral EMETEL</p>
                <canvas class="canvas" id="calidad_suraustral_emetel" style="width:100%!important;"></canvas>
                </div>
              </div>
            </div>
        </div>
      </div>

      <div class="contenedor_sur 6 mt-2">
        <div class="row">
          <div class="col-6">
          <div class="card graff">
          <div class="card-body">
                  <p class="titulo_grafico">Productividad sur austral HFC EMETEL</p>
                  <canvas class="canvas" id="productividad_suraustralhfc_emetel" style="width:100%!important;"></canvas>
                  </div>
              </div>
            </div>
            
            <div class="col-6">
            <div class="card graff">
                <div class="card-body">
                <p class="titulo_grafico">Calidad sur austral HFC EMETEL</p>
                <canvas class="canvas" id="calidad_suraustralhfc_emetel" style="width:100%!important;"></canvas>
                </div>
              </div>
            </div>
        </div>
      </div>

      <div class="contenedor_sur 6 mt-2">
        <div class="row">
          <div class="col-6">
          <div class="card graff">
          <div class="card-body">
                  <p class="titulo_grafico">Productividad sur austral FTTH EMETEL</p>
                  <canvas class="canvas" id="productividad_suraustralftth_emetel" style="width:100%!important;"></canvas>
                  </div>
              </div>
            </div>
            
            <div class="col-6">
            <div class="card graff">
                <div class="card-body">
                <p class="titulo_grafico">Calidad sur austral FTTH EMETEL</p>
                <canvas class="canvas" id="calidad_suraustralftth_emetel" style="width:100%!important;"></canvas>
                </div>
              </div>
            </div>
        </div>
      </div>

      <div class="contenedor_sur 6 mt-2">
        <div class="row">
          <div class="col-6">
          <div class="card graff">
          <div class="card-body">
                  <p class="titulo_grafico">Productividad sur central FTTH EMETEL</p>
                  <canvas class="canvas" id="productividad_surcentralemetel" style="width:100%!important;"></canvas>
                  </div>
              </div>
            </div>
            
            <div class="col-6">
            <div class="card graff">
                <div class="card-body">
                <p class="titulo_grafico">Calidad sur central  EMETEL</p>
                <canvas class="canvas" id="calidad_surcentralemetel" style="width:100%!important;"></canvas>
                </div>
              </div>
            </div>
        </div>
      </div>

      <div class="contenedor_sur 6 mt-2">
        <div class="row">
          <div class="col-6">
          <div class="card graff">
          <div class="card-body">
                  <p class="titulo_grafico">Productividad sur central HFC EMETEL</p>
                  <canvas class="canvas" id="productividad_surcentralhfcemetel" style="width:100%!important;"></canvas>
                  </div>
              </div>
            </div>
            
            <div class="col-6">
            <div class="card graff">
                <div class="card-body">
                <p class="titulo_grafico">Calidad sur central HFC EMETEL</p>
                <canvas class="canvas" id="calidad_surcentralhfcemetel" style="width:100%!important;"></canvas>
                </div>
              </div>
            </div>
        </div>
      </div>

      <div class="contenedor_sur 6 mt-2">
        <div class="row">
          <div class="col-6">
          <div class="card graff">
          <div class="card-body">
                  <p class="titulo_grafico">Productividad sur central FTTH EMETEL</p>
                  <canvas class="canvas" id="productividad_surcentralftthemetel" style="width:100%!important;"></canvas>
                  </div>
              </div>
            </div>
            
            <div class="col-6">
            <div class="card graff">
                <div class="card-body">
                <p class="titulo_grafico">Calidad sur central FTTH EMETEL</p>
                <canvas class="canvas" id="calidad_surcentralftthemetel" style="width:100%!important;"></canvas>
                </div>
              </div>
            </div>
        </div>
      </div>
     
  </div>
