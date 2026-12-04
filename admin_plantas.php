<?php

	session_start();

	include('cnx/cnx.php');
	include('global/variables.php');
	include('global/auxiliares.php');

	if(!isset($_SESSION["Id"])){
    header('Location: index.php');
  }

?>

<!DOCTYPE html>
<html lang="es">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<!-- Meta, title, CSS, favicons, etc. -->
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="icon" href="<?php echo $favicon; ?>" type="image/png"/>

		<!-- Bootstrap -->
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-gH2yIJqKdNHPEq0n4Mqa/HGKIhSkIHeL5AyhkYV8i59U5AR6csBvApHHNl/vI1Bx" crossorigin="anonymous">

		<!-- Íconos -->
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">

		<!-- Select2 -->
		<link href="libs/select2/dist/css/select2.min.css" rel="stylesheet">

		<title><?php echo $nom_app; ?> | Administración de Plantas</title>
    <style>
      #modal_addplanta .planta-switch {
        width: 34px;
        height: 18px;
        margin-top: 0;
        cursor: pointer;
        border-color: #8595a7;
      }
      #modal_addplanta .planta-switch:checked {
        background-color: #1266ae;
        border-color: #1266ae;
      }
      #modal_addplanta .planta-sellos {
        margin: 8px 5px 0;
        border: 1px solid #d9e2ed;
        border-radius: 6px;
        overflow: hidden;
      }
      #modal_addplanta .planta-sellos-titulo {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        background: linear-gradient(110deg, #07508e, #1977b8);
        color: #fff;
        font-size: 13px;
        font-weight: 600;
      }
      #modal_addplanta .planta-sellos-titulo i { font-size: 13px; }
      #modal_addplanta .planta-sellos-cuerpo { padding: 8px 10px; }
      #modal_addplanta .planta-sellos-opcion {
        display: flex;
        align-items: center;
        gap: 9px;
        min-height: 22px;
        padding-left: 0;
      }
      #modal_addplanta .planta-sellos-opcion .planta-switch { float: none; margin-left: 0; }
      #modal_addplanta .planta-sellos-opcion label { font-size: 13px; white-space: nowrap; cursor: pointer; }
      #modal_addplanta #planta_sello_panel {
        margin-top: 7px;
        padding-top: 7px;
        border-top: 1px solid #e1e7ee;
        font-size: 12px;
      }
      #modal_addplanta #planta_sello_recepcion { font-size: 12px; }
    </style>

		<script type="text/javascript">

		</script>
	</head>

	<body class="bg-light" onload="f_SetDimension(); f_Init();" style="zoom: 80%;">
		<div class="container-fluid">
			<div class="row">
				<!-- Llamando a Navbar -->
				<?php echo $navbar_maintop; ?>

				<!-- Menús principales -->
				<div id="div_menu1" class="col-md-1 col-sm-1 col-xs-1" style="border: solid; border-width: 1px; border-color: #E6E9ED; border-radius: 7px; text-align: center; background-color: #DEDEDE;">
					
				</div>

				<div class="col-md-11 col-sm-11 col-xs-11" style="border: solid; border-width: 1px; border-color: #E6E9ED; border-radius: 7px; padding-top: 10px; padding-left: 35px;">
					<div class="d-flex row">
						<div class="row" style="border: solid; border-width: 1px; border-color: #E6E9ED; border-radius: 7px; background-color: #ffffff; margin-bottom: 5px; width: 70%;">
							<div class="row" style="padding-top: 10px; padding-left : 20px; padding-right: 20px;">
								<h5>Filtros</h5>
							</div>

							<div style="padding-left: 20px; padding-right: 20px; margin-top: -15px;">
								<hr style="border-color: #D9D9D9;"/>
							</div>

							<div class="row" style="padding-left: 30px; margin-top: -5px; margin-bottom: 10px; font-size: 13px;">
								<div class="col-md-3 col-sm-3 col-xs-12" style="padding: 2px;">
									<div style="border: solid; border-width: 1px; border-color: #E6E9ED; border-radius: 7px; padding: 10px;">
										<div class="row" style="padding-left: 10px; padding-right: 10px;">
											<h6 style="font-size: 14px;">Por RUC</h6>
										</div>

										<div class="row" style="margin-top: 1px; padding-left: 20px; padding-right: 20px;">
											<hr style="border-color: #D9D9D9;"/>
										</div>

										<div class="d-flex" style="margin-top: -5px; padding-left: 10px; padding-right: 10px;">
											<input id="filtro_ruc" type="text" class="form-control" style="font-size: 14px; text-transform: uppercase;" onblur="f_LoadResultados();">
										</div>
									</div>
								</div>

								<div class="col-md-4 col-sm-4 col-xs-12" style="padding: 2px;">
									<div style="border: solid; border-width: 1px; border-color: #E6E9ED; border-radius: 7px; padding: 10px;">
										<div class="row" style="padding-left: 10px; padding-right: 10px;">
											<h6 style="font-size: 14px;">Por Descripción</h6>
										</div>

										<div class="row" style="margin-top: 1px; padding-left: 20px; padding-right: 20px;">
											<hr style="border-color: #D9D9D9;"/>
										</div>

										<div class="d-flex" style="margin-top: -5px; padding-left: 10px; padding-right: 10px;">
											<input id="filtro_descripcion" type="text" class="form-control" style="font-size: 14px;" onblur="f_LoadResultados();">
										</div>
									</div>
								</div>
							</div>
						</div>

						<div class="row" style="border: solid; border-width: 1px; border-color: #E6E9ED; border-radius: 7px; background-color: #ffffff; width: 70%;">
							<div class="row" style="padding: 20px;">
								<div class="col-md-10 col-sm-10 col-xs-10">
									<div class="d-flex">
										<h5>Resumen de Plantas</h5>

										<div id="wt_resumen" class="" style="font-size: 12px; text-align: center; display: none; padding-top: 5px;">
											<img src="<?php echo $img_waiting ?>" style="width: 20px;">
											<label style="font-style: italic;"> Cargando datos...</label>
										</div>
									</div>
								</div>

								<div class="col-md-2 col-sm-2 col-xs-2" style="margin-top: -5px;">
									<button class="btn btn-primary" type="button" onclick="f_AdminPlantas('x');" style="color: #ffffff; width: 100%; font-size: 14px;">
			              <b> + Nueva Planta</b>
			            </button>
								</div>

								
							</div>

							<div style="padding-left: 20px; padding-right: 20px; margin-top: -20px;">
								<hr style="border-color: #D9D9D9;"/>
							</div>

							<div class="col-md-12 col-sm-12 col-xs-12" style="padding: 20px; margin-top: -15px; overflow-x: scroll; width: 100%;">
								<table class="table table-bordered table-striped table-hover">
				        	<thead>
				        		<tr style="font-size: 14px;">
				        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; border-top-left-radius: 15px;">
				        				N°
				        			</th>

				        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle;">
				        				RUC
				        			</th>

				        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle;">
				        				Descripción
				        			</th>

				        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle;">
				        				Planta de ingreso
				        			</th>

				        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle;">
				        				Estado
				        			</th>

				        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 100px; border-top-right-radius: 15px;">
				        				Acción
				        			</th>
				        		</tr>
				        	</thead>

				        	<tbody id="tbl_detalle">

				        	</tbody>
				        </table>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Menú flotante -->
			<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel" style="background-color: #DEDEDE; width: 20%;">
			  <div class="offcanvas-header" style="background-color: #ffffff;">
			    <h5 id="sb1_titulo" class="offcanvas-title" id="offcanvasExampleLabel"></h5>
			    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
			  </div>

			  <div id="div_submenu1" class="offcanvas-body" style="color: #212529;">

			  </div>
			</div>
		</div>

		<!-- Ventanas modales -->
		<div class="modal fade" id="modal_addplanta" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal_addplantaLabel" aria-hidden="true">
		  <div class="modal-dialog">
		    <div class="modal-content">
		      <div class="modal-header">
		        <h1 class="modal-title fs-6" id="modal_addplantaLabel">Nueva Planta</h1>
		        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		      </div>
		      <div class="modal-body">
						<div class="row" style="padding: 5px;">
							<div class="col-md-4 col-sm-4 col-xs-4" style="padding: 5px;">
								RUC:
							</div>

							<div class="col-md-8 col-sm-8 col-xs-8">
								<input id="planta_ruc" type="number" class="form-control col-md-12 col-xs-12" style="text-align: center;" onkeyup="f_GetInfoCliente()">
							</div>
						</div>

		        <div class="row" style="padding: 5px;">
							<div class="col-md-4 col-sm-4 col-xs-4" style="padding: 5px;">
								Descripción: <img id="wt_razonsocial" src="<?php echo $img_waiting ?>" style="width: 35px; display: none;">
							</div>

							<div class="col-md-8 col-sm-8 col-xs-8">
								<textarea id="planta_descripcion" type="text" class="form-control col-md-12 col-xs-12" rows="2"></textarea>
							</div>
						</div>
		        <div class="row align-items-center" style="padding: 5px;">
		          <div class="col-md-4 col-sm-4 col-xs-4" style="padding: 5px;">
		            <label for="planta_is_plantaingreso">Planta de ingreso:</label>
		          </div>
		          <div class="col-md-8 col-sm-8 col-xs-8">
		            <div class="form-check form-switch mb-0">
		              <input id="planta_is_plantaingreso" type="checkbox" class="form-check-input planta-switch" role="switch" value="1">
		            </div>
		          </div>
		        </div>
          <section class="planta-sellos" aria-labelledby="planta_sellos_titulo">
            <div id="planta_sellos_titulo" class="planta-sellos-titulo">
              <i class="bi bi-patch-check" aria-hidden="true"></i>
              <span>Sellos de balanza</span>
            </div>
            <div class="planta-sellos-cuerpo">
              <div class="form-check form-switch planta-sellos-opcion mb-0">
                <input id="planta_is_sello_balanza_primertramo" type="checkbox" class="form-check-input planta-switch" role="switch" value="1" onchange="f_MostrarPanelSelloPlanta();">
                <label class="form-check-label" for="planta_is_sello_balanza_primertramo">Balanza - 1er Tramo</label>
              </div>
              <div id="planta_sello_panel" style="display: none;">
                <label for="planta_sello_recepcion" class="mb-1">Sello de recepci&oacute;n:</label>
                <input id="planta_sello_recepcion" type="file" class="form-control form-control-sm" accept="image/png,image/jpeg,.png,.jpg,.jpeg" onchange="f_CambiarSelloPlanta();">
                <small class="text-muted" style="font-size: 11px;">PNG o JPG, m&aacute;ximo 2 MB.</small>
                <div class="mt-2">
                  <img id="planta_sello_preview" alt="Sello de recepci&oacute;n" class="img-thumbnail" style="display: none; max-width: 150px; max-height: 82px; object-fit: contain;">
                  <div id="planta_quitar_sello_wrap" class="form-check mt-1" style="display: none;">
                    <input id="planta_quitar_sello" type="checkbox" class="form-check-input" onchange="f_QuitarSelloPlanta();">
                    <label class="form-check-label" for="planta_quitar_sello" style="font-size: 12px;">Quitar sello actual</label>
                  </div>
                </div>
              </div>
            </div>
          </section>
		      </div>

		      <input id="hd_idplanta" type="hidden">
		      <input id="hd_modograbar" type="hidden">

		      <div class="modal-footer">
		        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
		        <button id="btn_grabarplanta" type="button" class="btn btn-primary" onclick="f_GrabarPlanta();">Grabar</button>
		      </div>
		    </div>
		  </div>
		</div>

		<!-- Modal: Campanas (solo para Solandra) -->
		<div class="modal fade" id="modal_campanas" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal_campanasLabel" aria-hidden="true">
		  <div class="modal-dialog modal-lg">
		    <div class="modal-content">
		      <div class="modal-header">
		        <h1 class="modal-title fs-6" id="modal_campanasLabel">Campa&ntilde;as de la Planta</h1>
		        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		      </div>
		      <div class="modal-body">
						<div class="row" style="padding: 5px;">
							<div class="col-md-4 col-sm-4 col-xs-4" style="padding: 5px;">
								Planta:
							</div>
							<div class="col-md-8 col-sm-8 col-xs-8">
								<strong id="lbl_camp_planta"></strong>
							</div>
						</div>

						<div class="row" style="padding: 5px;">
							<div class="col-md-4 col-sm-4 col-xs-4" style="padding: 5px;">
								Campa&ntilde;a activa:
							</div>
							<div class="col-md-5 col-sm-5 col-xs-5">
								<strong id="lbl_camp_activa" style="color: #007bff;"></strong>
							</div>
							<div class="col-md-3 col-sm-3 col-xs-3" style="text-align: right;">
								<button type="button" class="btn btn-primary btn-sm" onclick="f_NuevaCampana();">
									<i class="bi bi-plus-circle"></i> Nueva Campa&ntilde;a
								</button>
							</div>
						</div>

						<hr>

						<h6>Historial de Campañas</h6>
						<table class="table table-bordered table-striped table-hover" style="font-size: 14px;">
							<thead>
								<tr style="background-color: #37393c; color: #ffffff;">
									<th style="text-align: center;">Código</th>
									<th style="text-align: center;">Fecha Inicio</th>
									<th style="text-align: center;">Fecha Fin</th>
									<th style="text-align: center;">Estado</th>
								</tr>
							</thead>
							<tbody id="tbl_camp_detalle"></tbody>
						</table>
		      </div>

		      <input id="hd_camp_idplanta" type="hidden">

		      <div class="modal-footer">
		        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
		      </div>
		    </div>
		  </div>
		</div>

		<!-- Modal: Nueva Campana -->
		<div class="modal fade" id="modal_nueva_campana" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal_nueva_campanaLabel" aria-hidden="true">
		  <div class="modal-dialog">
		    <div class="modal-content">
		      <div class="modal-header">
		        <h1 class="modal-title fs-6" id="modal_nueva_campanaLabel">Nueva Campa&ntilde;a</h1>
		        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		      </div>
		      <div class="modal-body">
						<div class="row" style="padding: 5px;">
							<div class="col-md-4 col-sm-4 col-xs-4" style="padding: 5px;">
								Campa&ntilde;a actual:
							</div>
							<div class="col-md-8 col-sm-8 col-xs-8">
								<strong id="lbl_camp_actual_new"></strong>
							</div>
						</div>

						<div class="row" style="padding: 5px;">
							<div class="col-md-4 col-sm-4 col-xs-4" style="padding: 5px;">
								Nuevo código:
							</div>
							<div class="col-md-8 col-sm-8 col-xs-8">
								<input id="camp_codigo" type="text" class="form-control" style="text-align: center; text-transform: uppercase;" maxlength="20" placeholder="Ej. CP31, CPM33">
								<small class="text-muted">La campa&ntilde;a anterior ser&aacute; finalizada autom&aacute;ticamente.</small>
							</div>
						</div>
		      </div>

		      <div class="modal-footer">
		        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
		        <button type="button" class="btn btn-primary" onclick="f_GrabarCampana();">Grabar</button>
		      </div>
		    </div>
		  </div>
		</div>

		<!-- Referenciando a JQuery -->
		<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous"></script>

		<!-- Select2 -->
		<script src="libs/select2/dist/js/select2.full.min.js"></script>

		<!-- ECharts -->
		<script src="https://cdn.jsdelivr.net/npm/echarts@5.3.3/dist/echarts.min.js"></script>

		<!-- Referenciando auxiliares -->
		<?php include('global/auxiliares_js.php'); ?>

		<!-- Funciones de Inicio -->
		<script type="text/javascript">
			function f_Init(){
				// Genera menús
					f_GetMenuPrincipal();

				// Titulo de Pantalla
					$("#nv_titulo").html('| Administración de Plantas');

				// Cargando listas generales

				// Carga el detalle de información
					f_LoadResultados();
			}
		</script>

		<!-- Funciones Principales -->
		<script type="text/javascript">
      var plantasEdicion = {};
      var plantaSelloActual = '';
      var plantaSelloPreviewUrl = null;

			function f_LoadResultados(){
        var _html = '';
        var d = 1;

        var filtro_descripcion = f_CleanInjection($("#filtro_descripcion").val());
        var filtro_ruc = f_CleanInjection($("#filtro_ruc").val());

        var bk_color = '';
        var estado = '';
        var href_estado = '';
        var href_color = '';
        var href_icon = '';

        var arr_creditos = '';
        var arr_descuentos = '';
        var c = 0;

        plantasEdicion = {};
        $("#tbl_detalle").html('');

        f_LoadingResumen(1);

        $.post( "apis/backend.php", { accion: "get_listaplantas", filtro_descripcion: filtro_descripcion, filtro_ruc: filtro_ruc }, 
          function( data ) {
            if(data.estado == 1){
              $.each( data.res, function( key, val ) {
                plantasEdicion[parseInt(val.Id, 10)] = val;
                _html += '<tr style="cursor: pointer; font-size: 14px;">';

                _html += '  <td style="border: solid; border-width: 1px; border-color: #D9D9D9; vertical-align: middle; text-align: right">' + d;
                _html += '  </td>';

                _html += '  <td style="border: solid; border-width: 1px; border-color: #D9D9D9; vertical-align: middle; text-align: center;">';
                _html += '      ' + val.ruc;
                _html += '  </td>';

                _html += '  <td style="border: solid; border-width: 1px; border-color: #D9D9D9; vertical-align: middle; text-align: center;">';
                _html += '      ' + val.descripcion;
                _html += '  </td>';

                _html += '  <td style="border: solid; border-width: 1px; border-color: #D9D9D9; vertical-align: middle; text-align: center;">';
                _html += '    <span class="badge ' + ((parseInt(val.is_plantaingreso, 10) === 1) ? 'bg-primary' : 'bg-secondary') + '" style="font-size: 11px; font-weight: normal;">' + ((parseInt(val.is_plantaingreso, 10) === 1) ? 'S&iacute;' : 'No') + '</span>';
                _html += '  </td>';

                // Setea el Estado del registro
                  if (val.estado == 'I'){
                    bk_color = '#E6A50D';
                    estado = 'Inactivo';
                    href_estado = 'Activar';
                    href_color = '#44803F';
                    href_icon = 'bi bi-node-plus';
                  }
                  else{
                    bk_color = '#44803F';
                    estado = 'Activo';
                    href_estado = 'Inactivar';
                    href_color = '#E6A50D';
                    href_icon = 'bi bi-node-minus';
                  }

                  _html += '  <td style="border: solid; border-width: 1px; border-color: #D9D9D9; vertical-align: middle; text-align: center; background-color:' + ((val.estado == 'I') ? '#E6A50D' : '#44803F') + '; color: #ffffff;">';
                  _html += '      ' + ((val.estado == 'A') ? 'Activo' : 'Inactivo');
                  _html += '  </td>';

                // Agregando acciones
                  _html += '  <td style="border: solid; border-width: 1px; border-color: #D9D9D9; vertical-align: middle; text-align: left;">';

                  _html += '      <a class="success" href="javascript: f_EditarPlanta(' + parseInt(val.Id, 10) + ')"><i class="bi bi-pencil-square"></i>';
                  _html += '          <font style="color: #337ab7;"> Editar</font>';
                  _html += '      </a>';

                  _html += '<br>';

                  _html += '      <a class="success" href="javascript: f_CambiarEstado(' + "'" + href_estado.substring(0, 1) + "', " + val.Id + ')"><i class="' + href_icon + '"></i>';
                  _html += '          <font style="color: ' + href_color + ';"> ' + href_estado + '</font>';
                  _html += '      </a>';

                  _html += '<br>';

                  _html += '      <a class="success" href="javascript: f_EliminarRegistro(' + val.Id + ')"><i class="bi bi-file-x"></i>';
                  _html += '          <font style="color: #F20505;"> Eliminar</font>';
                  _html += '      </a>';

                  // Solo para Solandra (id=5) mostrar opcion de Campanas
                  if (val.Id == 5) {
                    _html += '<br>';
                    _html += '      <a class="success" href="javascript: f_AdminCampanas(' + val.Id + ', \'' + val.descripcion + '\');"><i class="bi bi-calendar-event"></i>';
                    _html += '          <font style="color: #6f42c1;"> Campa&ntilde;as</font>';
                    _html += '      </a>';
                  }

                  _html += '  </td>';

                _html += '</tr>';

                d += 1;
              });
            }
            else{
              // alert("No se encontraron resultados.");
            }

            $("#tbl_detalle").html(_html);

            f_LoadingResumen(0);

          }, "json");
    	};

    	function f_EditarPlanta(_id_planta){
        var planta = plantasEdicion[_id_planta];
        if (!planta) return;
        f_AdminPlantas(1, planta.Id, planta.descripcion, planta.ruc, planta.is_plantaingreso, planta.imagen_sello_recepcion, planta.is_sello_balanza_primertramo);
      }

      function f_AdminPlantas(_item, _id_planta, _descripcion, _ruc, _is_plantaingreso, _imagen_sello_recepcion, _is_sello_balanza_primertramo){
    		// Definiendo título de ventana e Inicilizando controles de tipo texto
          if (_item != 'x'){
            tipo = "E";
            titulo = 'Editar Planta: "' + _descripcion + '"';
	        }
	        else{
            tipo = "N";
            titulo = "Nueva Planta";
	        }

		    // Colocando el título a la pantalla
	        $("#modal_addplantaLabel").text(titulo);

		    // Identificando el tipo de grabación
	        $("#hd_modograbar").val(tipo);

		    // Cargando datos
	        f_InicializarSelloPlanta((tipo === 'N') ? '' : _imagen_sello_recepcion);
	        f_OpenModal('modal_addplanta');

	        if (tipo != 'N'){
            $("#hd_idplanta").val(_id_planta);
            $("#planta_descripcion").val(f_CleanInjection(_descripcion));
		        $("#planta_ruc").val(f_CleanInjection(_ruc));
		        $("#planta_is_plantaingreso").prop('checked', parseInt(_is_plantaingreso, 10) === 1);
            $("#planta_is_sello_balanza_primertramo").prop('checked', parseInt(_is_sello_balanza_primertramo, 10) === 1);
			    }
			    else{
			    	$("#hd_idplanta").val(0);
		        $("#planta_descripcion").val('');
		        $("#planta_ruc").val('');
		        $("#planta_is_plantaingreso").prop('checked', false);
            $("#planta_is_sello_balanza_primertramo").prop('checked', false);
		   		}
          f_MostrarPanelSelloPlanta();
    	}
		</script>

		<!-- Funciones Secundarias -->
		<script type="text/javascript">
      function f_MostrarPanelSelloPlanta(){
        $("#planta_sello_panel").toggle($("#planta_is_sello_balanza_primertramo").is(':checked'));
      }

      function f_LiberarSelloPreview(){
        if (plantaSelloPreviewUrl) {
          URL.revokeObjectURL(plantaSelloPreviewUrl);
          plantaSelloPreviewUrl = null;
        }
      }

      function f_MostrarSelloPlanta(_ruta){
        var preview = $("#planta_sello_preview");
        if (_ruta) {
          preview.attr('src', _ruta).show();
        } else {
          preview.removeAttr('src').hide();
        }
      }

      function f_InicializarSelloPlanta(_ruta){
        f_LiberarSelloPreview();
        plantaSelloActual = (typeof _ruta === 'string' && /^images\/sellos\/[^/?#]+\.(png|jpe?g)$/i.test(_ruta) && _ruta.indexOf('..') === -1) ? _ruta : '';
        $("#planta_sello_recepcion").val('');
        $("#planta_quitar_sello").prop('checked', false);
        $("#planta_quitar_sello_wrap").toggle(!!plantaSelloActual);
        f_MostrarSelloPlanta(plantaSelloActual);
      }

      function f_ValidarSelloPlanta(_archivo){
        if (!_archivo) return '';
        if (!/\.(png|jpe?g)$/i.test(_archivo.name) || (_archivo.type && _archivo.type !== 'image/png' && _archivo.type !== 'image/jpeg')) {
          return 'El sello debe ser una imagen PNG o JPG.';
        }
        if (_archivo.size <= 0 || _archivo.size > 2 * 1024 * 1024) {
          return 'El sello debe tener un tamaño mayor a cero y no superar los 2 MB.';
        }
        return '';
      }

      function f_CambiarSelloPlanta(){
        var archivo = $("#planta_sello_recepcion")[0].files[0];
        var error = f_ValidarSelloPlanta(archivo);
        f_LiberarSelloPreview();
        if (error) {
          $("#planta_sello_recepcion").val('');
          alert(error);
          archivo = null;
        }
        if (archivo) {
          $("#planta_quitar_sello").prop('checked', false);
          plantaSelloPreviewUrl = URL.createObjectURL(archivo);
          f_MostrarSelloPlanta(plantaSelloPreviewUrl);
        } else {
          f_MostrarSelloPlanta($("#planta_quitar_sello").is(':checked') ? '' : plantaSelloActual);
        }
      }

      function f_QuitarSelloPlanta(){
        if ($("#planta_quitar_sello").is(':checked')) {
          $("#planta_sello_recepcion").val('');
          f_LiberarSelloPreview();
          f_MostrarSelloPlanta('');
        } else {
          f_MostrarSelloPlanta(plantaSelloPreviewUrl || plantaSelloActual);
        }
      }

      $('#modal_addplanta').on('hidden.bs.modal', function(){
        f_InicializarSelloPlanta('');
      });

			function f_GetInfoCliente(){
				var documento = $("#planta_ruc").val();
				var arr_response = '';

				// Limpiando objetos
					$("#planta_descripcion").val('');
					$("#wt_razonsocial").hide();

				// Obteniendo información
					if (documento.length == 8 || documento.length == 11){
						$("#wt_razonsocial").show();

						if (documento.length == 8){
							is_ruc = 0;
						}
						else{
							is_ruc = 1;
						}

						$.post( "apis/backend.php", { accion: "get_infocliente", is_ruc: is_ruc, documento: documento },
	            function( data ) {
	            	if (data.estado == 1){
	            		arr_response = data.res.replace(/"/g, '').replace(/{/g, '').replace(/}/g, '').split(',');

	            		if (is_ruc == 1){
		            		$("#planta_descripcion").val(arr_response[0].split(':')[1].trim());
		            	}
		            	else{
		            		$("#planta_descripcion").val(arr_response[0].split(':')[1].trim());
		            	}
	            	}
	            	else{
	            		$("#planta_descripcion").val('NO ENCONTRADO');
	            	}

	            	$("#wt_razonsocial").hide();

	            }, "json");
					}
			}

			function f_LoadingResumen(_is_show){
				if (_is_show == 1){
					$("#wt_resumen").show();
				}
				else{
					$("#wt_resumen").hide();
				}
			}

		// ============================================================
		// GESTION DE CAMPAnAS (solo Solandra)
		// ============================================================
			function f_AdminCampanas(_id_planta, _descripcion) {
				$("#hd_camp_idplanta").val(_id_planta);
				$("#lbl_camp_planta").html(_descripcion);
				$("#lbl_camp_activa").html('<em style="color: #999;">Cargando...</em>');
				$("#tbl_camp_detalle").html('');

				f_LoadCampanas(_id_planta);

				$("#modal_campanas").modal('show');
			}

			function f_LoadCampanas(_id_planta) {
				$.post("apis/backend.php", { accion: "get_ListadoCampanasPlanta", id_planta: _id_planta },
					function(data) {
						var html = '';
						if (data.estado == 1) {
							$.each(data.res, function(key, val) {
								var estado_label = (val.estado == 'A')
									? '<span style="background-color: #28a745; color: #fff; padding: 2px 8px; border-radius: 8px; font-size: 14px;">Activa</span>'
									: '<span style="background-color: #6c757d; color: #fff; padding: 2px 8px; border-radius: 8px; font-size: 14px;">Inactiva</span>';

								html += '<tr>';
								html += '  <td style="text-align: center; font-weight: bold;">' + val.codigo_campana + '</td>';
								html += '  <td style="text-align: center;">' + val.fecha_inicio + '</td>';
								html += '  <td style="text-align: center;">' + ((val.fecha_fin == null || val.fecha_fin == '') ? '<em style="color: #999;">---</em>' : val.fecha_fin) + '</td>';
								html += '  <td style="text-align: center;">' + estado_label + '</td>';
								html += '</tr>';
							});
						} else {
							html = '<tr><td colspan="4" style="text-align: center; padding: 15px;"><em style="color: #999;">No hay campanas registradas.</em></td></tr>';
						}
						$("#tbl_camp_detalle").html(html);
					}, "json");

				$.post("apis/backend.php", { accion: "get_CampanaActivaPlanta", id_planta: _id_planta },
					function(data) {
						if (data.estado == 1) {
							$("#lbl_camp_activa").html(data.codigo_campana);
						} else {
							$("#lbl_camp_activa").html('<em style="color: #dc3545;">Sin campana activa</em>');
						}
					}, "json");
			}

			function f_NuevaCampana() {
				var id_planta = $("#hd_camp_idplanta").val();

				$.post("apis/backend.php", { accion: "get_CampanaActivaPlanta", id_planta: id_planta },
					function(data) {
						if (data.estado == 1) {
							$("#lbl_camp_actual_new").html(data.codigo_campana);
						} else {
							$("#lbl_camp_actual_new").html('<em style="color: #999;">Ninguna</em>');
						}
					}, "json");

				$("#camp_codigo").val('');
				$("#modal_nueva_campana").modal('show');

				setTimeout(function() { $("#camp_codigo").focus(); }, 500);
			}

			function f_GrabarCampana() {
				var id_planta = $("#hd_camp_idplanta").val();
				var codigo = $("#camp_codigo").val().trim();

				if (codigo.length == 0) {
					alert("Debe ingresar un codigo para la campana.");
					return;
				}

				$.post("apis/backend.php", { accion: "grabar_CampanaPlanta", id_planta: id_planta, codigo_campana: codigo },
					function(data) {
						if (data.estado == 1) {
							alert("Campana registrada correctamente.");
							$("#modal_nueva_campana").modal('hide');
							f_LoadCampanas(id_planta);
						} else {
							var mensaje = (typeof data.mensaje !== 'undefined' && data.mensaje.length > 0)
								? data.mensaje
								: "Ocurrio un error. Codigo: " + data.estado;
							alert(mensaje);
						}
					}, "json");
			}
		</script>

		<!-- Funciones de Grabación -->
		<script type="text/javascript">
			// Graba información temporal (onblur).
				function f_GrabarPlanta(){
					// Recupera variables
						var id_planta = $("#hd_idplanta").val();
						var modo_grabar = $("#hd_modograbar").val();

            var planta_ruc = f_CleanInjection($("#planta_ruc").val());
            var planta_descripcion = f_CleanInjection($("#planta_descripcion").val());
            var is_plantaingreso = $("#planta_is_plantaingreso").is(':checked') ? 1 : 0;
            var is_sello_balanza_primertramo = $("#planta_is_sello_balanza_primertramo").is(':checked') ? 1 : 0;

          // Validando datos
            if (planta_ruc == null){
              alert("Debe ingresar el RUC de la planta.");

              return;
            }
            if (planta_ruc.length == 0){
              alert("Debe ingresar el RUC de la planta.");

              return;
            }

            if (planta_descripcion == null){
              alert("Debe ingresar la descripción de la planta.");

              return;
            }
            if (planta_descripcion.length == 0){
              alert("Debe ingresar la descripción de la planta.");

              return;
            }

          var archivo_sello = $("#planta_sello_recepcion")[0].files[0];
          var error_sello = f_ValidarSelloPlanta(archivo_sello);
          if (error_sello) {
            alert(error_sello);
            return;
          }

          if (is_sello_balanza_primertramo === 1 && !archivo_sello && (!plantaSelloActual || $("#planta_quitar_sello").is(':checked'))) {
            alert('Debe registrar el sello de recepción para Balanza - 1er Tramo.');
            $("#planta_sello_recepcion").focus();
            return;
          }

          var formulario = new FormData();
          formulario.append('accion', 'grabar_Planta');
          formulario.append('modo_grabar', modo_grabar);
          formulario.append('id_planta', id_planta);
          formulario.append('planta_ruc', planta_ruc);
          formulario.append('planta_descripcion', planta_descripcion);
          formulario.append('is_plantaingreso', is_plantaingreso);
          formulario.append('is_sello_balanza_primertramo', is_sello_balanza_primertramo);
          formulario.append('quitar_sello_recepcion', $("#planta_quitar_sello").is(':checked') ? 1 : 0);
          if (archivo_sello) formulario.append('planta_sello_recepcion', archivo_sello);

          $("#btn_grabarplanta").prop('disabled', true);
          $.ajax({
            url: 'apis/backend.php',
            type: 'POST',
            data: formulario,
            dataType: 'json',
            contentType: false,
            processData: false,
            success: function(data){
              if (data.estado == 1) {
                f_LoadResultados();
                f_cerrarModal('modal_addplanta');
              } else {
                alert(data.mensaje || ((data.estado == 2) ? 'El RUC ingresado ya fue registrado anteriormente. Por favor verificar.' : 'Ocurri\u00f3 un error al momento de grabar la Planta.'));
              }
            },
            error: function(xhr){
              var respuesta = xhr.responseJSON || {};
              alert(respuesta.mensaje || 'No se pudo guardar la planta. Vuelva a intentarlo.');
            },
            complete: function(){
              $("#btn_grabarplanta").prop('disabled', false);
            }
          });
				}

			// Cambiar estado de registros
        function f_CambiarEstado(_Estado, _id_registro){
          var estado = ((_Estado == 'I') ? 'Inactivar' : 'Activar');

          // Validando datos
            if (_Estado != 'A' && _Estado != 'I'){
              alert("Ocurrió un error al momento de cambiar el estado");

              return;
            }

          if(confirm("¿Está seguro de " + estado + " la Planta seleccionada?")){
            $.post( "apis/backend.php", { accion: "update_EstadoPlanta", id_registro: _id_registro, estado: _Estado }, 
              function( data ) {
                if(data.estado == 1){
                  f_LoadResultados();
                }
                else{
                  alert("Ocurrió un error al momento de cambiar el estado");
                }

              }, "json");
          }
        };

      // Eliminar registros
        function f_EliminarRegistro(_id_registro){
          if(confirm("¿Está seguro de eliminar la Planta seleccionada?\n\nSi continua perderá la información permanentemente. ¿Desea continuar?")){
            $.post( "apis/backend.php", { accion: "eliminar_Planta", id_registro: _id_registro },
              function( data ) {
                if(data.estado == 1){
                  f_LoadResultados();
                }
                else{
                  alert("Ocurrió un error al momento de eliminar la Planta.");
                }
              }, "json");
          }
        };
		</script>

		<!-- Funciones de Menús -->
		<script type="text/javascript">
			function f_SetDimension(){
				if (screen.width < 500){
					$("#offcanvasExample").css('width', '60%');
				}
			}

			$(document).ready(function() {
	  		$("#filtro_anho, #filtro_mes").select2();

	  		$("#select2-filtro_anho-container").css('background-color', '#0d2b68');
	  		$("#select2-filtro_anho-container").css('color', '#ffffff');

	  		$("#select2-filtro_mes-container").css('background-color', '#0d2b68');
	  		$("#select2-filtro_mes-container").css('color', '#ffffff');
	  	});

		</script>

		<!-- Funcion Default -->
		<script type="text/javascript">
			
		</script>

		<script type="text/javascript">
			// Funciones Principales
				function f_LoadAnhos(){
					// Carga filtros de Periodo
						$.post( "apis/backend.php", { accion: "get_Anhos" }, 
							function( data ) {
								if(data.estado == 1){
									$("#filtro_anho").html(data.html);

									f_LoadMeses();
								}
								else{
									$("#filtro_anho").val('');
									$("#filtro_mes").val('');
								}

							}, "json");
				}

				function f_LoadMeses(){
					var _anho = $("#filtro_anho").val();

					// Carga filtros de Periodo
						$.post( "apis/backend.php", { accion: "get_Meses", anho: _anho}, 
							function( data ) {
								if(data.estado == 1){
									$("#filtro_mes").html(data.html);

									f_LoadDashboard();
								}
								else{
									$("#filtro_mes").val('');
								}

							}, "json");
				}

				function f_LoadDashboard(){
					$("#lbl_anho").html('Año: <b>' + $("#filtro_anho").val() + '</b>');
					$("#lbl_mes").html('Mes: <b>' + $("#filtro_mes option:selected").text() + '</b>');

					// Obteniendo filtros
						var filtro_anho = $("#filtro_anho").val();
						var filtro_mes = $("#filtro_mes").val();

					// Cargando el Chart Principal
						$("#chart_main").load("charts/chart_mainnps.php?filtro_anho=" + filtro_anho + "&filtro_mes=" + filtro_mes);

					// Cargando Interacciones
						$.post( "apis/backend.php", { accion: "get_Interacciones", filtro_anho: filtro_anho, filtro_mes: filtro_mes }, 
							function( data ) {
								if(data.estado == 1){
									$("#int_1").html(data.totalitems_nps.split('|')[0]);
									$("#int_2").html(data.totalitems_nps.split('|')[1]);
									$("#int_3").html(data.totalitems_nps.split('|')[2]);
									$("#int_4").html(data.totalitems_nps.split('|')[3]);
									$("#int_5").html(data.totalitems_nps.split('|')[4]);
								}
								else{
									$("#int_1").val('');
									$("#int_2").val('');
									$("#int_3").val('');
									$("#int_4").val('');
									$("#int_5").val('');
								}

							}, "json");

						// Cargando Pies
							// Operaciones Ventanilla
								$("#chart_int1").load("charts/chart_interacciones.php?filtro_anho=" + filtro_anho + "&filtro_mes=" + filtro_mes + "&interaccion=" + 1);

							// Asesores de Negocio
								$("#chart_int2").load("charts/chart_interacciones.php?filtro_anho=" + filtro_anho + "&filtro_mes=" + filtro_mes + "&interaccion=" + 2);

							// Call Center
								$("#chart_int3").load("charts/chart_interacciones.php?filtro_anho=" + filtro_anho + "&filtro_mes=" + filtro_mes + "&interaccion=" + 3);

							// Agentes Corresponsales
								$("#chart_int4").load("charts/chart_interacciones.php?filtro_anho=" + filtro_anho + "&filtro_mes=" + filtro_mes + "&interaccion=" + 4);

							// App Móvil
								$("#chart_int5").load("charts/chart_interacciones.php?filtro_anho=" + filtro_anho + "&filtro_mes=" + filtro_mes + "&interaccion=" + 5);
				}
		</script>
	</body>
</html>