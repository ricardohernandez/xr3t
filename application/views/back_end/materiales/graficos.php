<style>
  .body{
    display: none;
  }
  .no_data_found{
    font-size:1.4rem;
    margin:250px auto;
    text-align:center;
  }

  #graficoXComuna {
    overflow-x: scroll;
    overflow-y: hidden;
    width: 100%;
  }

 </style>
<script>
  const base_url = "<?php echo base_url() ?>"
 
  cargarGrafico()

  $.post("<?php echo base_url()?>"+'dataSelectoresMateriales'+"?"+$.now(),function(data) {
   
    $("#tecnico_g").select2({
      placeholder: 'Técnicos',
      data: data.usuarios,
      width: 'resolve',
      allowClear:true,
      multiple: true

    });

    $("#supervisor_g").select2({
      placeholder: 'Supervisores',
      data: data.supervisores,
      width: 'resolve',
      allowClear:true,
      multiple: true

    });

    $("#material_g").select2({
      placeholder: 'Materiales',
      data: data.materiales,
      width: 'resolve',
      allowClear:true,
      multiple: true

    });
 
  },"json");


  function cargarGrafico () {
    const tipo = $("#tipo_g").val()
    const material = $("#material_g").val()
    const supervisor = $("#supervisor_g").val()
    const tecnico = $("#tecnico_g").val()
    
    $.ajax({
        url: base_url+'graficoMateriales',
        type: 'POST',
        data: { 
          'tipo': tipo,
          'material': material,
          'tecnico': tecnico,
          'supervisor': supervisor
        },
        dataType: "json",
        beforeSend:function(){
          $("#load").show()
          $(".body").hide()  
        }, 
        success: function (response) {
          $("#load").hide()
          $(".body").fadeIn(500)

          if(response.res=="error"){
              $.notify(response.msg, {
                  className:response.res,
                  globalPosition: 'top center',
                  autoHideDelay: 20000,
              });
              $("#graficoXComuna").html('<p class="no_data_found">Sin datos encontrados</p>')

          }else{
             crearGrafico('graficoXComuna', response.data, 'column', 'Recuento de series');
          }
        
        },
        error: function (error) {
            console.log(error);
        }
    });
  }
 
  function crearGrafico(divId, data, tipoGrafico,title) {
    let size = Object.keys(data).length

    switch (true) {
      case size < 10:
        cant = 0;
        break;
      case size >= 11 && size <= 40:
        cant = 500;
        break;
      case size >= 41 && size <= 80:
        cant = 1000;
        break;
      case size >= 81 && size <= 120:
        cant = 2000;
        break;
      default:
        cant = 3500;
    }

    if(size==1){
      $("#graficoXComuna").html('<p class="no_data_found">Sin datos encontrados</p>')
      return
    }
     
    const cont = document.getElementById('contenedor_graficos')
    const ancho = cont.offsetWidth+cant

    var data = google.visualization.arrayToDataTable(data)

    const options = { 
      fontName: 'ubuntu',
      fontColor: '#32477C',
      backgroundColor: { fill: 'transparent' },
      bar: { groupWidth: '90%' },
      colors: ['#0D259F', '#E76B36','#70007D',"#E446AB"],
      chartArea: {
        left: 70,
        right: 40,
        bottom: 170,
        top: 40,
      },
      width: ancho,
      height: 650,
      hAxis: {
        title: '',
        minValue: 0, 
        slantedText: true, 
        slantedTextAngle: 90 ,
        textStyle: {
          fontSize: 13,
          bold: false,
          color: '#808080'
        },
        gridlines: {
          color: '',
          count: 0
        }
      },
      vAxis: {
        title: title,
        titleTextStyle:{
          fontSize: 13,
          bold: false,
          color: '#808080'
        },
        textStyle: {
          fontSize: 13,
          bold: false,
          color: '#808080'
        },
        gridlines: {
          color: '',
          count: 0
        },

      },
      annotations: {
        alwaysOutside: false,
        textStyle: {
          fontSize: 13,
          color: '#808080',
          auraColor: 'none'
     }
      },
      avoidOverlappingGridLines: true,
      legend: {
        position: 'top',
        alignment: 'start',
        textStyle: {
          fontSize: 14,
          bold: true,
          color: '#808080'
        }
      },
      tooltip: {
        textStyle: {
          color: '#ffffff96',
          fontSize: 13
        }
      },

      vAxes : {
       0: 
        {
          textStyle:{color: '#808080',bold:false,fontSize: 12},
          //gridlines: {color:'#ccc', count:5},
          viewWindowMode:'explicit',
          viewWindow: {
            min: 0,
            max: 60,
           
          },
        },
       },

    };

    var chart = new google.visualization.ColumnChart(document.getElementById("graficoXComuna"));
    chart.draw(data, options);
  }

  $(document).off('change', '#tecnico_g,#tipo_g, #material_g,#supervisor_g').on('change', '#tecnico_g,#tipo_g, #material_g,#supervisor_g', function (event) {
    cargarGrafico();
  });

</script>

<!-- FILTROS -->
  
<div class="form-row" id="contenedor_filtros_c">
 
  <div class="col-12 col-lg-3">
    <div class="form-group">
    <select id="tecnico_g" name="tecnico_g" style="width:100%;">
     </select> 
    </div>
  </div>

  <div class="col-12 col-lg-4">
    <div class="form-group">
    <select id="material_g" name="material_g" class="custom-select custom-select-sm">
     </select>
    </div>
  </div>

  <div class="col-12 col-lg-3">
    <div class="form-group">
    <select id="supervisor_g" name="supervisor_g" class="custom-select custom-select-sm">
     </select>
    </div>
  </div>

  <div class="col-12 col-lg-2">
    <div class="form-group">
    <select id="tipo_g" name="tipo_g" class="custom-select custom-select-sm">
      <option value="" selected>Seleccione tipo</option>
      <option value="operativo"> Operativo</option>
      <option value="fallo" >Fallo</option>
      <option value="retiro"> Retiro</option>
    </select>
    </div>
  </div>

</div>   

<div style="text-align: center;;">
  <i id="load" class="fa-solid fa-circle-notch fa-spin fa-8x" style="color: #1A56DB; opacity: .4;margin-top:250px"></i>
</div>

<div class="body">
  <div class="form-row contenedor_graficos" id="contenedor_graficos" style="margin-top:70px;">
    <div class="col-12">
      <div class="card">
        <div class="col-12">
            <p class="titulo_grafico"> Recuento de series por técnico y estado</p>
              <div id="graficoXComuna"></div>
          </div>
        </div>
    </div>
 
  </div>
</div>