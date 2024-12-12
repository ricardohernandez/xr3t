<style type="text/css">
   .modal_archivo_turno{
      width:30%!important;
   }
   .modo_noche, .modo_dia{
      cursor:pointer;
   }

   .user-image{

      height: 32px!important;

      text-align: center!important;

      margin: 0 auto!important;

      width: 32px!important;

      border-radius: 50%!important;

   }

   .cont_img {
    display: flex;
    justify-content: center; /* Centrado horizontal */
    align-items: center; /* Centrado vertical */
    height: 200px; /* Tamaño del contenedor */
    width: 200px; /* Tamaño del contenedor */
    border: 1px solid black; /* Solo para visualización */
    overflow: hidden; /* Para ocultar cualquier parte de la imagen que se salga del contenedor */
   }

   .cont_img img {
      max-width: 100%; /* Para asegurar que la imagen no sea más grande que el contenedor */
      max-height: 100%; /* Para asegurar que la imagen no sea más grande que el contenedor */
      width: auto; /* Para hacer la imagen responsive */
      height: auto; /* Para hacer la imagen responsive */
      margin: auto; /* Para centrar la imagen dentro del contenedor */
   }

   @media (min-width: 1024px) {

      .modal_pass{

         width:45%!important;

      }

      .modal_user{

         width:45%!important;

      }
      .modal_buscador_jefatura{

         width:45%!important;

      }

   }



   @media (max-width: 1024px) {

      .modal_pass{

         width:95%!important;

      }

      .modal_user{

         width:95%!important;

      }
      .modal_buscador_jefatura{

         width:95%!important;

      }

   }

   /* 

   @media (max-width: 768px){

      .logo_pto {

         margin-top: 5px;

         width: 60px;

         margin-right:4px;

         margin-left:6px;

      }

      .logo_empresa{

         width: 70px;

      }

   }



   @media (min-width: 768px){

      .logo_pto {

         width: 60px;

         margin-right:20px;

         margin-top: -2px;

      }



     .logo_empresa{

         width: 70px;

      }

   } */



</style>
<script type="text/javascript">

   $(function(){

      const base = "<?php echo base_url() ?>";

      $(".btn_modal_pass").click(function(event) {
   	    $("#modal_pass").modal('toggle'); 
   	    $(".cont_mensajes").html();
   	    $("#c_actual").val(""); 
   	    $("#nueva_c").val(""); 
   	    $("#confirma_c").val(""); 
   	    $("#btn_cambia_pass").attr("disabled", false);
   	    $("#btn_cerrar_mod_pass").attr("disabled", false);
   	});

   	$(document).off('submit', '#formCambiarPass').on('submit', '#formCambiarPass',function(event) {
         var url="<?php echo base_url()?>";
         var formElement = document.querySelector("#formCambiarPass");
         var formData = new FormData(formElement);

         $.ajax({
           url: $('.formCambiarPass').attr('action')+"?"+$.now(),  
           type: 'POST',
           data: formData,
           cache: false,
           processData: false,
           dataType: "json",
           contentType : false,
           beforeSend:function(){
            $("#btn_cambia_pass").html('<i class="fas fa-cog fa-spin icono_btn"></i> Cargando...').prop("disabled",true);
            $("#btn_cerrar_mod_pass").attr("disabled", true);
           },

           success: function (data) {

             if(data.res == "error"){

                $("#btn_cambia_pass").html('<i class="fas fa-save icono_btn"></i> Actualizar').prop("disabled",false);

                $("#btn_cerrar_mod_pass").attr("disabled", false);

                $(".cont_mensajes").html('<div class="alert alert-danger alert-dismissible fade show">'+

                 ''+data.msg+''+

                 '<button type="button" class="close" data-dismiss="alert">&times;</button></div>');

   

             }else if(data.res == "ok"){

                $("#btn_cambia_pass").html('<i class="fas fa-save icono_btn"></i> Actualizar');

                $(".cont_mensajes").html('<div class="alert alert-success alert-dismissible fade show">'+

                 ''+data.msg+''+

                 '<button type="button" class="close" data-dismiss="alert">&times;</button></div>');

   

                setTimeout(function(){ 

                 $('#formCambiarPass')[0].reset();

                 $('#modal_pass').modal('toggle'); 

                 $("#btn_cambia_pass").attr("disabled", false);

                 $("#btn_cerrar_mod_pass").attr("disabled", false);

                } ,2000);  
             }
           }
          });
          return false;
      });

   })

</script>
<?php 
   $perfil = $this->session->userdata('id_perfil');
?>
<header class="sidenav" id="sidenav">

   <!-- CLOSE -->
      <div class="sidenav__close">
         <button class="sidenav__close-button" id="sidenav__close-button" aria-label="close sidenav">
         <i class="ui-close sidenav__close-icon"></i>
         </button>
      </div>

   <!-- SIDENAV -->
      <nav class="sidenav__menu-container">
         <ul class="sidenav__menu" role="menubar">

            <li>
               <a href="#" class="sidenav__menu-url">KPI</a>
               <button class="sidenav__menu-toggle" aria-haspopup="true" aria-label="Open dropdown"><i class="ui-arrow-down"></i></button>
               <ul class="sidenav__menu-dropdown">
                  <li><a  class="sidenav__menu-url " href="<?php echo base_url() ?>igt"> IGT - Indicadores de gestión del técnico</a></li>
               </ul>
            </li>
           
           <!--  <li>
               <a href="#" class="sidenav__menu-url">Logistica y flota</a>
               <button class="sidenav__menu-toggle" aria-haspopup="true" aria-label="Open dropdown"><i class="ui-arrow-down"></i></button>
               <ul class="sidenav__menu-dropdown">
                  <li class="">
                     <a class="sidenav__menu-url" href="#!">Logistica</a>
                     <button class="sidenav__menu-toggle" aria-haspopup="true" aria-label="Open dropdown"><i class="ui-arrow-down"></i></button>
                     <ul class="sidenav__menu-dropdown">
                        <li><a  class="sidenav__menu-url" href="<?php echo base_url() ?>materiales"> RMS - Registro materiales seriados </a></li>
                     </ul>
                  </li>
               </ul>
            </li> -->

            <li class="">
               <a href="#" class="sidenav__menu-url modo_noche"><i class="fas fa-moon p-3" title="Modo oscuro" style="font-size:1rem;"></i></a>
               <a href="#" class="sidenav__menu-url modo_dia"><i class="fas fa-sun p-3" title="Modo claro"  style="font-size:1rem;"></i></a>
            </li>

            <li>
               <a href="#" class="sidenav__menu-url"><?php echo $this->session->userdata("nombre_completo")?></a>
               <button class="sidenav__menu-toggle" aria-haspopup="true" aria-label="Open dropdown"><i class="ui-arrow-down"></i></button>
               <ul class="sidenav__menu-dropdown">
                  <li><a class="sidenav__menu-url btn_modal_pass" href="#!">Cambiar Contrase&ntilde;a</a></li>
                  <li><a class="sidenav__menu-url" href="<?php echo base_url()?>unlogin">Cerrar Sesi&oacute;n</a></li>
               </ul>
            </li>

         </ul>
      </nav>
   <!-- SIDENAV -->

</header>

<!-- MAIN -->  

<main class="main oh" id="main">
<header class="nav">
   <div class="nav__holder" style="width:100%;">
      <div class="container-fluid relative">
         <div class="flex-parent">

            <!-- BOTON MENU  -->
               <button class="nav-icon-toggle" id="nav-icon-toggle" aria-label="Open side menu">
                  <span class="nav-icon-toggle__box">
                  <span class="nav-icon-toggle__inner"></span>
                  </span>
               </button> 

            <!-- LOGO -->
               <a href="" class="logo">
                  <img class="logo_empresa logo_claro" src="<?php echo base_url();?>assets3/imagenes/logo_claro.png" alt="logo">
                  <img class="logo_empresa logo_oscuro " src="<?php echo base_url();?>assets3/imagenes/logo_blanco.png" alt="logo">
               </a>

            <!-- MENU IZQUIERDA -->
            <nav class="flex-child nav__wrap d-none d-lg-block">
               <ul class="nav__menu">
                  <li class="nav__dropdown ">
                     <a href="#">KPI</a>
                     <ul class="nav__dropdown-menu">
                        <li><a  class="menu_list" href="<?php echo base_url() ?>igt"> IGT - Indicadores de gestión del técnico</a></li>
                     </ul>
                  </li>
               </ul>

               <!-- <ul class="nav__menu">
                  <li class="nav__dropdown ">
                     <a href="#">Logistica y flota </a>
                     <ul class="nav__dropdown-menu">
                         
                        <li class="nav__dropdown">
                           <a class="menu_list" href="#!">Logistica </a>
                           <ul class="nav__dropdown-menu">
                              <li><a  class="menu_list" href="<?php echo base_url() ?>materiales"> RMS - Registro materiales seriados </a></li>
                           </ul>
                        </li>  
                     </ul>
                  </li>
               </ul> -->

            </nav>

            <!-- MENU DERECHA -->

            <div class="nav__right">
               <div class="nav__right-item nav__search">
                  <ul class="nav__menu menu_derecho">
                     <?php  
                     if($this->session->userdata('rut')=="169868220" || $this->session->userdata('rut')=="119752949"){
                     ?>

                     <li class="">
                        <select id="sp"  style="margin-bottom: 0px!important;" class="custom-select custom-select-sm">
                           <?php  
                              foreach($perfiles as $p){
                              if($perfil==$p["id"]){
                              ?>
                           <option  selected value="<?php echo $p["id"] ?>"><?php echo $p["perfil"] ?> </option>
                           <?php
                              }else{
                              ?>
                           <option  value="<?php echo $p["id"] ?>"><?php echo $p["perfil"] ?> </option>
                           <?php
                              }
                              ?>
                           <?php
                              }
                              ?>
                        </select>
                     </li>

                     <?php
                        }
                     ?>

                     <li class="mt-3">
                        <i class="fas fa-moon mx-2 mt-3 p-3 modo_noche" title="Modo oscuro"></i>
                        <i class="fas fa-sun mx-2 mt-3 p-3 modo_dia" title="Modo claro"  ></i>
                     </li>

                  </ul>
                  <ul class="nav__menu menu_derecho">
                     <li class="nav__dropdown">
                        <a href="#"> 
                           <?php  
                              if($this->session->userdata('foto')!=""){
                              ?>
                                 <img style="width: 39px!important; height: 39px; margin: -8px 5px 0px 5px;border-radius: 50%;" class="" src="<?php echo base_url() ?>fotos_usuarios/<?php echo $this->session->userdata('foto')?>" alt="Foto">
                              <?php
                              }
                           ?>
                           <?php echo $this->session->userdata("nombre_completo")?>
                        </a>

                        <ul class="nav__dropdown-menu">
                           <li class="nav__dropdown">
                              <a class="menu_list btn_modal_pass" href="#!">Cambiar Contrase&ntilde;a</a>
                              <a class="menu_list" href="<?php echo base_url()?>unlogin">Cerrar Sesi&oacute;n</a>
                           </li>
                        </ul>
                     </li>
                  </ul>
               </div>
            </div>
         </div>
      </div>
   </div>
</header>

<!-- MODAL PASS-->
   <div class="modal fade" id="modal_pass" tabindex="-1"  data-backdrop="static" data-keyboard="false" role="dialog" aria-labelledby="" aria-hidden="true">

      <div class="modal-dialog modal_pass" role="document">

         <div class="modal-content">

            <div class="modal-header">

               <p class="title_section">Cambiar contrase&ntilde;a</p>

               <button type="button" class="close" data-dismiss="modal" aria-label="Close">

               <span aria-hidden="true">&times;</span>

               </button>

            </div>

            <?php echo form_open_multipart('cambiarPass', array('id'=>'formCambiarPass','class'=>'formCambiarPass')); ?>

            <div class="modal-body">

               <div class="row">

                  <div class="col">

                     <input type="hidden" value="" name="hash" id="hash">

                     <div class="cont_mensajes"></div>

                     <div class="form-row">

                        <div class="form-group col-md-12">

                           <label for="">Contrase&ntilde;a actual</label>

                           <input  id="c_actual" name="c_actual" size="20" maxlength="20" type="text" class="form-control form-control-sm" placeholder=""> 

                        </div>

                        <div class="form-group col-md-12">

                           <label for="">Nueva contrase&ntilde;a </label>

                           <input  id="nueva_c" name="nueva_c" size="20" maxlength="20" type="text" class="form-control form-control-sm" placeholder=""> 

                        </div>

                        <div class="form-group col-md-12">

                           <label for="">Confirme Contrase&ntilde;a</label>

                           <input  id="confirma_c" name="confirma_c" size="20" maxlength="20" type="text" class="form-control form-control-sm" placeholder=""> 

                        </div>

                     </div>

                  </div>

               </div>

               <div class="modal-footer">

                  <button type="submit" class="btn btn-primary" id="btn_cambia_pass"><i class="fa fa-save icono_btn"></i> Actualizar</button>

                  <button type="button" class="btn btn-secondary" data-dismiss="modal" id="btn_cerrar_mod_pass"><i class="fa fa-window-close icono_btn"></i> Cerrar</button>

               </div>

               <?php echo form_close();?>  

            </div>

         </div>

      </div>

   </div>
