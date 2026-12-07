<?php

	session_start();
	$resumenBalanzaSoloLectura = (int) ($_SESSION["cod_rol"] ?? 0) === 24;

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
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

		<title><?php echo $nom_app; ?> | Resumen de Balanza - 1er Tramo</title>

		<script type="text/javascript">
			var is_mobile = 0;
		</script>
	</head>

	<body class="bg-light" onload="f_SetDimension(); f_Init();" style="zoom: 80%;">
		<div class="container-fluid">
			<div class="row">
				<!-- Llamando a Navbar -->
				<?php echo $navbar_maintop; ?>

				<div class="row">
					<!-- Menús principales -->
					<div id="div_menu1" class="col-md-1 col-sm-1 col-xs-12" style="border: solid; border-width: 1px; border-color: #E6E9ED; border-radius: 7px; text-align: center; background-color: #DEDEDE;">
						
					</div>

					<div class="col-md-11 col-sm-11 col-xs-12" style="border: solid; border-width: 1px; border-color: #E6E9ED; border-radius: 7px; padding-top: 10px; padding-left: 35px;">
						<div class="d-flex row">
							<div class="row" style="border: solid; border-width: 1px; border-color: #E6E9ED; border-radius: 7px; background-color: #ffffff; margin-bottom: 5px;">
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
												<h6 style="font-size: 14px;">Por Fechas</h6>
											</div>

											<div class="row" style="margin-top: 1px; padding-left: 20px; padding-right: 20px;">
												<hr style="border-color: #D9D9D9;"/>
											</div>

											<div class="d-flex" style="margin-top: -5px; padding-left: 10px; padding-right: 10px;">
												<input id="fecha_inicio" type="date" class="form-control" style="text-align: center; font-size: 14px;" value="<?php echo $g_date; ?>" onchange="f_LoadFiltros();">

												<input id="fecha_fin" type="date" class="form-control" style="text-align: center; margin-left: 5px; font-size: 14px;" value="<?php echo $g_date; ?>" onchange="f_LoadFiltros();">
											</div>
										</div>
									</div>

									<div class="col-md-2 col-sm-2 col-xs-12" style="padding: 2px;">
										<div style="border: solid; border-width: 1px; border-color: #E6E9ED; border-radius: 7px; padding: 10px;">
											<div class="row" style="padding-left: 10px; padding-right: 10px;">
												<h6 style="font-size: 14px;">Por Condición Ingreso:</h6>
											</div>

											<div class="row" style="margin-top: 1px; padding-left: 20px; padding-right: 20px;">
												<hr style="border-color: #D9D9D9;"/>
											</div>

											<div class="d-flex" style="margin-top: -5px; padding-left: 10px; padding-right: 10px;">
												<select id="filtro_condicioningreso" class="form-select obj_cab" style="text-align: left; font-size: 14px;" onchange="f_ShowFiltroPlanta();">
													<option selected value="99">Elija una opción...</option>

													<?php

													$html = '';

													$q_datos = "SELECT Id,
																						 descripcion
																				FROM tbconfig_tipoingresounidades
																			ORDER BY is_predeterminado DESC, descripcion";

														if ($res_datos = mysqli_query($enlace, $q_datos)){
															if (mysqli_num_rows($res_datos) > 0) {
																while($row_datos = mysqli_fetch_array($res_datos)){
																	?>
																	
																	<option value="<?php echo $row_datos["Id"] ?>"><?php echo $row_datos["descripcion"] ?></option>
																	<option value="999">Mineral Retirado</option>

																	<?php
																}
															}
														}

													?>
													
												</select>
											</div>
										</div>
									</div>

									<div class="col-md-2 col-sm-2 col-xs-2" style="padding: 2px;">
										<div style="border: solid; border-width: 1px; border-color: #E6E9ED; border-radius: 7px; padding: 10px;">
											<div class="row" style="padding-left: 10px; padding-right: 10px;">
												<h6 style="font-size: 14px;">Por Emp. de Transporte</h6>
											</div>

											<div class="row" style="margin-top: 1px; padding-left: 20px; padding-right: 20px;">
												<hr style="border-color: #D9D9D9;"/>
											</div>

											<div class="d-flex" style="margin-top: -5px; padding-left: 10px; padding-right: 10px;">
												<select id="filtro_transportista" class="form-select obj_cab" style="text-align: left; font-size: 14px;">
													
												</select>
											</div>
										</div>
									</div>

									<div id="div_filtroplanta" class="col-md-2 col-sm-2 col-xs-12" style="padding: 2px; display: none;">
										<div style="border: solid; border-width: 1px; border-color: #E6E9ED; border-radius: 7px; padding: 10px;">
											<div class="row" style="padding-left: 10px; padding-right: 10px;">
												<h6 style="font-size: 14px;">Por Planta - 2do Tramo</h6>
											</div>

											<div class="row" style="margin-top: 1px; padding-left: 20px; padding-right: 20px;">
												<hr style="border-color: #D9D9D9;"/>
											</div>

											<div class="d-flex" style="margin-top: -5px; padding-left: 10px; padding-right: 10px;">
												<select id="filtro_plantas" class="form-select obj_cab" style="text-align: left; font-size: 14px;">
													
												</select>
											</div>
										</div>
									</div>

									<div class="col-md-2 col-sm-2 col-xs-12" style="padding: 2px;">
										<div style="border: solid; border-width: 1px; border-color: #E6E9ED; border-radius: 7px; padding: 10px;">
											<div class="row" style="padding-left: 10px; padding-right: 10px;">
												<h6 style="font-size: 14px;">Por Placa</h6>
											</div>

											<div class="row" style="margin-top: 1px; padding-left: 20px; padding-right: 20px;">
												<hr style="border-color: #D9D9D9;"/>
											</div>

											<div class="d-flex" style="margin-top: -5px; padding-left: 10px; padding-right: 10px;">
												<input id="filtro_placa" type="text" class="form-control" style="font-size: 14px;">
											</div>
										</div>
									</div>
								</div>

								<div id="div_filtroempresitas" class="row" style="padding-left: 30px; margin-top: -10px; margin-bottom: 10px; font-size: 13px; display: none;">
									<div class="col-md-2 col-sm-2 col-xs-2" style="padding: 2px;">
										<div style="border: solid; border-width: 1px; border-color: #E6E9ED; border-radius: 7px; padding: 10px;">
											<div class="row" style="padding-left: 10px; padding-right: 10px;">
												<h6 style="font-size: 14px;">Por Empresa</h6>
											</div>

											<div class="row" style="margin-top: 1px; padding-left: 20px; padding-right: 20px;">
												<hr style="border-color: #D9D9D9;"/>
											</div>

											<div class="d-flex" style="margin-top: -5px; padding-left: 10px; padding-right: 10px;">
												<select id="filtro_empresitas" class="form-select obj_cab" style="text-align: left; font-size: 14px;" onchange="f_AplicarFiltroEmpresitas();">
													
												</select>
											</div>
										</div>
									</div>
								</div>

								<div class="row" style="padding-left: 30px; margin-top: -10px; margin-bottom: 10px; font-size: 13px;">
									<div class="col-md-12 col-sm-12 col-xs-12" style="padding: 2px;">
										<div style="border: solid; border-width: 1px; border-color: #E6E9ED; border-radius: 7px; padding: 10px;">
											<div class="d-flex" style="margin-top: -3px; padding-left: 10px; padding-right: 10px;">
												<!-- <input id="filtro_lote" type="text" class="form-control" style="font-size: 14px; margin-left: 5px;"> -->
												<h6 style="font-size: 14px; margin-top: 13px; margin-right: 15px;">Por Lotes: </h6>

												<div class="flex-fill" style="margin-top: 3px;">
													<select id="filtro_lote" class="form-control" multiple data-placeholder="Elija una o más opciones..." style="font-size: 14px; border: solid; border-width: 1px; border-color: #BFBFBF; border-radius: 7px; max-height: 40px;">
														<?php

														$q_lotes = "SELECT ccod_Lote
																					FROM catalogolotes
																				 WHERE (YEAR(dFechaIngreso) >= 2024
										 	 	 										OR ccod_Lote IN ('AUM-2587', 'AUM-3000', 'AUM-2337', 'AUM-2585', 'AUM-2907', 'AUM-2980'))
																				ORDER BY ccod_Lote DESC";

										        if ($res_lotes = mysqli_query($enlace, $q_lotes)){
										          if (mysqli_num_rows($res_lotes) > 0) {
										            while($row_lotes = mysqli_fetch_array($res_lotes)){
										              ?>

										              <option value="<?php echo $row_lotes["ccod_Lote"]; ?>"><?php echo $row_lotes["ccod_Lote"]; ?></option>

										              <?php
										            }
										          }
										        }

										        ?>
													</select>
												</div>
											</div>
										</div>
									</div>
								</div>

								<div class="row" style="padding-left: 30px; margin-top: 5px; margin-bottom: 10px; font-size: 13px;">
									<div class="col-md-10 col-sm-10 col-xs-12">
										<button class="btn btn-secondary" type="button" onclick="f_LoadResultados();" style="width: 100%; color: #ffffff; font-size: 14px; margin-top: -8px; background-color: #cfaa41; margin-bottom: 10px;">
				              <i class="bi bi-search"></i> <b>Ejecutar Búsqueda</b>
			            	</button>
			            </div>

			            <div class="col-md-2 col-sm-2 col-xs-12">
			            	<button class="btn btn-success" type="button" onclick="f_ExportToExcel();" style="width: 100%; color: #ffffff; font-size: 14px; margin-top: -8px; margin-bottom: 12px;">
				              <b>Exportar a Excel</b>
				            </button>
				          </div>
								</div>
							</div>

							<div class="row" style="border: solid; border-width: 1px; border-color: #E6E9ED; border-radius: 7px;">
								<div class="d-flex" style="padding: 20px;">
									<div class="col-md-10 col-sm-10 col-xs-12">
										<div class="d-flex">
											<h5>Resumen de Unidades</h5>

											<div id="wt_resumen" class="" style="font-size: 12px; text-align: center; display: none; padding-top: 5px;">
												<img src="<?php echo $img_waiting ?>" style="width: 20px;">
												<label style="font-style: italic;"> Cargando datos...</label>
											</div>
										</div>
									</div>

									<?php if (!$resumenBalanzaSoloLectura): ?>
									<div class="col-md-2 col-sm-2 col-xs-2" style="text-align: right;">
										<button type="button" class="btn btn-danger" style="font-size: 14px;" onclick="f_ConfirmarDescarga();">
											Confirmar Descarga
										</button>
									</div>
									<?php endif; ?>
								</div>

								<div style="padding-left: 20px; padding-right: 20px; margin-top: -30px;">
									<hr style="border-color: #D9D9D9;"/>
								</div>

								<div class="col-md-12 col-sm-12 col-xs-12" style="padding: 20px; margin-top: -15px; overflow-x: scroll; width: 100%;">
									<table class="table table-bordered table-hover">
					        	<thead>
					        		<tr style="font-size: 12px;">
					        			<th colspan="2" rowspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; border-top-left-radius: 15px;">
					        				N°
					        			</th>

					        			<th rowspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 150px;">
					        				Fecha Hora Creación Lote
					        			</th>

					        			<th rowspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 150px;">
					        				Fecha Hora Ingreso
					        			</th>

					        			<th rowspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 170px;">
					        				Condición
					        			</th>

					        			<th rowspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 100px;">
					        				N° Placa 1
					        			</th>

					        			<th rowspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 100px;">
					        				N° Placa 2 (Remolque)
					        			</th>

					        			<th rowspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 100px;">
					        				Planta<br>Ingreso
					        			</th>

					        			<th colspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 200px;">
					        				Emp. de Transporte
					        			</th>

					        			<th rowspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 140px;">
					        				Tipo Vehículo
					        			</th>

					        			<th colspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle;">
					        				Info. Conductor
					        			</th>

					        			<th rowspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 120px;">
					        				Tipo Carga
					        			</th>

					        			<th rowspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 100px;">
					        				Zona Origen
					        			</th>

					        			<th rowspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 200px;">
					        				Proveedor Minero
					        			</th>

					        			<th rowspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 200px;">
					        				Encargado Muestra
					        			</th>

					        			<th rowspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 200px;">
					        				Producto
					        			</th>

					        			<th rowspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 170px;">
					        				Tipo Mineral
					        			</th>

					        			<th rowspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 180px;">
					        				Observación
					        			</th>

					        			<th colspan="3" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; background-color: #FF5F5D;">
					        				Condirmación Descarga
					        			</th>

					        			<th rowspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 100px;">
					        				Lote
					        			</th>

					        			<th rowspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 100px;">
					        				Ticket
					        			</th>

					        			<th colspan="5" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle;">
					        				Información de Pesos (Kg)
					        			</th>

					        			<th rowspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 120px;">
					        				Operador<br>Balanza
					        			</th>

					        			<th rowspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; <?php echo (($_SESSION["registromanual_humedad"] == 1) ? '' : 'display: none') ?>; min-width: 100px;">
					        				% Humedad<br>(Registro Manual)
					        			</th>

					        			<th colspan="3" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 80px;">
					        				Información Humedad
					        			</th>

					        			<th rowspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 80px; border-top-right-radius: 15px;">
					        				Peso Seco<br>TMS
					        			</th>
					        		</tr>

					        		<tr style="font-size: 12px;">
					        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 120px;">
					        				DNI / RUC
					        			</th>

					        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 200px;">
					        				Razón Social
					        			</th>

					        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 100px;">
					        				Licencia
					        			</th>

					        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 160px;">
					        				Nombres
					        			</th>

					        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 40px; background-color: #FF5F5D;">
					        				Sel.<br>
													<?php if (!$resumenBalanzaSoloLectura): ?>
													<input id="th_ChkDescargado" class="form-check-input" type="checkbox" style="margin-top: 5px; transform: scale(1.5);" onchange="f_SelectChkCierre();">
													<?php endif; ?>
					        			</th>

					        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 100px; background-color: #FF5F5D;">
					        				Fecha Hora
					        			</th>

					        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 100px; background-color: #FF5F5D;">
					        				Usuario
					        			</th>

					        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 140px;">
					        				Inicial
					        			</th>

					        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 140px;">
					        				Final
					        			</th>

					        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 100px;">
					        				Bruto
					        			</th>

					        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 100px;">
					        				Tara
					        			</th>

					        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 100px;">
					        				Neto
					        			</th>

					        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 80px;">
					        				%<br>Humedad
					        			</th>

					        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 80px;">
					        				Informe
					        			</th>

					        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; min-width: 80px;">
					        				Evidencia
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
		<?php if (!$resumenBalanzaSoloLectura): ?>
		<div class="modal fade" id="modal_addrecepcion" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal_addrecepcionLabel" aria-hidden="true">
		  <div class="modal-dialog">
		    <div class="modal-content">
		      <div class="modal-header">
		        <h1 class="modal-title fs-5" id="modal_addrecepcionLabel">Nueva Recepción de Unidad</h1>
		        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		      </div>
		      <div class="modal-body">
		      	<div id="div_recepcion1">
			        <div class="row" style="padding: 5px; background-color: #f0efe8; border: solid; border-width: 1px; border-color: #E6E9ED; border-radius: 7px;">
								<div class="col-md-3 col-sm-3 col-xs-12" style="padding: 5px;">
									Condición:
								</div>

								<div class="col-md-9 col-sm-9 col-xs-12">
									<select id="registro_condicion" class="form-select" style="text-align: left;" onchange="f_LoadListaTipoCarga();">
										<option selected value="">Elija una opción...</option>
										<option value="x" style="font-size: 6px;" disabled></option>

										<?php

										$t = 1;

										$q_tipocarga = "SELECT Id,
	                        								 descripcion
					                            FROM tbconfig_tipoingresounidades
					                           WHERE estado = 'A'
					                          ORDER BY is_predeterminado DESC";

						        if ($res_tipocarga = mysqli_query($enlace, $q_tipocarga)){
						          if (mysqli_num_rows($res_tipocarga) > 0) {
						            while($row_tipocarga = mysqli_fetch_array($res_tipocarga)){
						              ?>

						              <option value="<?php echo $row_tipocarga["Id"]; ?>"><?php echo $row_tipocarga["descripcion"]; ?></option>

						              <option value="x" style="font-size: 6px;" disabled></option>

						              <?php

						              $t ++;
						            }
						          }
						        }

										?>

									</select>
								</div>
							</div>

							<div class="row" style="padding: 5px;">
								<div class="col-md-3 col-sm-3 col-xs-12" style="padding: 5px;">
									Placa 1:
								</div>

								<div class="col-md-6 col-sm-6 col-xs-6">
									<div class="d-flex">
										<div class="col-md-5 col-sm-5 col-xs-5">
											<input id="registro_placa1" type="text" class="form-control" style="text-align: center; text-transform: uppercase;" placeholder="ABC" onkeyup="f_KeyUpPlaca();">
										</div>

										<div class="col-md-1 col-sm-1 col-xs-1">
											<label style="font-weight: bold; margin-left: 5px; margin-top: 5px;">-</label>
										</div>

										<div class="col-md-6 col-sm-6 col-xs-6">
											<input id="registro_placa2" type="text" class="form-control" style="text-align: center; margin-left: 2px;" placeholder="111" onkeyup="f_KeyUpPlaca();">
										</div>
									</div>
								</div>
							</div>

							<div class="row" style="padding: 5px;">
								<div class="col-md-3 col-sm-3 col-xs-12" style="padding: 5px; margin-top: -10px;">
									Emp. Transporte:
								</div>

								<div class="col-md-9 col-sm-9 col-xs-12">
									<div class="d-flex">
										<div class="flex-fill" style="max-width: 90%">
											<select id="registro_transportista" class="form-select" data-placeholder="Elija una opción...">

											</select>
										</div>

										<div class="col-md-2 col-sm-2 col-xs-2">
											<button type="button" class="btn" onclick="f_AddTransportista();" style="padding: 0px; margin-left: 10px;">
												<img src="<?php echo $btn_add; ?>" style="width: 35px;">
											</button>
										</div>
									</div>
								</div>
							</div>

							<div class="row" style="padding: 5px;">
								<div class="col-md-3 col-sm-3 col-xs-12" style="padding: 5px;">
									Tipo Vehículo:
								</div>

								<div class="col-md-9 col-sm-9 col-xs-12">
									<select id="registro_tipovehiculo" class="form-select" data-placeholder="Elija una opción..." onchange="f_TieneCarreta();">
										<option selected value="">Elija una opción...</option>
										<option value="x" style="font-size: 6px;" disabled></option>

										<?php

										$t = 1;

										$q_tipovehiculo = "SELECT Id,
			                        								UPPER(descripcion) AS descripcion,
			                        								tiene_carreta
							                           FROM tbconfig_tipovehiculo
							                          WHERE estado = 'A'
							                         ORDER BY descripcion";

						        if ($res_tipovehiculo = mysqli_query($enlace, $q_tipovehiculo)){
						          if (mysqli_num_rows($res_tipovehiculo) > 0) {
						            while($row_tipovehiculo = mysqli_fetch_array($res_tipovehiculo)){
						              ?>

						              <option value="<?php echo $row_tipovehiculo["Id"].'|'.$row_tipovehiculo["tiene_carreta"]; ?>"><?php echo $row_tipovehiculo["descripcion"]; ?></option>

						              <option value="x" style="font-size: 6px;" disabled></option>

						              <?php

						              $t ++;
						            }
						          }
						        }

										?>

									</select>
								</div>
							</div>

							<div id="div_placa2" class="row" style="padding: 5px; display: none;">
								<div class="col-md-3 col-sm-3 col-xs-12" style="padding: 5px;">
									Placa 2:
								</div>

								<div class="col-md-6 col-sm-6 col-xs-6">
									<div class="d-flex">
										<div class="col-md-5 col-sm-5 col-xs-5">
											<input id="registro_placa1_2" type="text" class="form-control" style="text-align: center; text-transform: uppercase;" placeholder="ABC" onkeyup="f_KeyUpPlaca2();">
										</div>

										<div class="col-md-1 col-sm-1 col-xs-1">
											<label style="font-weight: bold; margin-left: 5px; margin-top: 5px;">-</label>
										</div>

										<div class="col-md-6 col-sm-6 col-xs-6">
											<input id="registro_placa2_2" type="text" class="form-control" style="text-align: center; margin-left: 2px;" placeholder="111">
										</div>

										<div class="col-md-5 col-sm-5 col-xs-5">
											<label style="margin-left: 5px; margin-top: 10px; font-size: 14px;"><i>(Remolque)</i></label>
										</div>
									</div>
								</div>
							</div>

							<div class="row" style="padding: 5px;">
								<div class="col-md-3 col-sm-3 col-xs-12" style="padding: 5px;">
									Conductor:
								</div>

								<div class="col-md-9 col-sm-9 col-xs-12">
									<div class="d-flex">
										<div class="flex-fill" style="max-width: 90%">
											<select id="registro_conductor" class="form-select" data-placeholder="Elija una opción...">

											</select>
										</div>

										<div class="col-md-2 col-sm-2 col-xs-2">
											<button type="button" class="btn" onclick="f_AddConductor();" style="padding: 0px; margin-left: 10px;">
												<img src="<?php echo $btn_add; ?>" style="width: 35px;">
											</button>
										</div>
									</div>
								</div>
							</div>

							<div class="row" style="padding: 5px;">
								<div class="col-md-3 col-sm-3 col-xs-12" style="padding: 5px;">
									Tipo Carga:
								</div>

								<div class="col-md-9 col-sm-9 col-xs-12">
									<select id="registro_tipocarga" class="form-select" data-placeholder="Elija una opción...">

									</select>
								</div>
							</div>

							<div id="div_zonaorigen" class="row" style="padding: 5px; display: none;">
								<div class="col-md-3 col-sm-3 col-xs-12" style="padding: 5px;">
									Zona Origen:
								</div>

								<div class="col-md-9 col-sm-9 col-xs-12">
									<div class="d-flex">
										<div class="flex-fill" style="max-width: 90%">
											<select id="registro_zonaorigen" class="form-select" data-placeholder="Elija una opción...">

											</select>
										</div>

										<div class="col-md-2 col-sm-2 col-xs-2">
											<button type="button" class="btn" onclick="f_AddZonaOrigen();" style="padding: 0px; margin-left: 10px;">
												<img src="<?php echo $btn_add; ?>" style="width: 35px;">
											</button>
										</div>
									</div>
								</div>
							</div>

							<div class="row" style="padding: 5px;">
								<div class="col-md-3 col-sm-3 col-xs-12" style="padding: 5px;">
									Observación:
								</div>

								<div class="col-md-9 col-sm-9 col-xs-12">
									<textarea id="registro_observacion" type="text" class="form-control col-md-12 col-xs-12" rows="2" style="text-transform: uppercase;"></textarea>
								</div>
							</div>
						</div>

						<div id="div_recepcion2" style="display: none;">
							<div class="row" style="padding: 5px; background-color: #f0efe8; border: solid; border-width: 1px; border-color: #E6E9ED; border-radius: 7px;">
								<label style="font-weight: bold; text-align: center;">
									Registro de Acompañantes
								</label>
							</div>

							<div class="row" style="padding: 5px;">
								<table class="table table-bordered table-hover">
				        	<thead>
				        		<tr style="font-size: 12px;">
				        			<th colspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; border-top-left-radius: 15px;">
				        				N°
				        			</th>

				        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle;">
				        				DNI
				        			</th>

				        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle;">
				        				Nombres
				        			</th>

				        			<th colspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; border-top-right-radius: 15px;">
				        				Foto Documento
				        			</th>
				        		</tr>
				        	</thead>

				        	<tbody id="tbl_acompanantes">

				        	</tbody>
				        </table>
							</div>
						</div>

						<div id="div_recepcion3" style="display: none;">
							<div class="row" style="padding: 5px; background-color: #f0efe8; border: solid; border-width: 1px; border-color: #E6E9ED; border-radius: 7px;">
								<div class="form-check">
								  <input id="chk_vehiculoparticular" class="form-check-input" type="checkbox">
								  <label class="form-check-label" for="chk_vehiculoparticular">
								    Ingresa con Vehículo Particular
								  </label>
								</div>
							</div>

							<div class="row" style="padding: 5px;">
								<table class="table table-bordered table-hover">
				        	<thead>
				        		<tr style="font-size: 12px;">
				        			<th colspan="3" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; border-top-left-radius: 15px; border-top-right-radius: 15px;">
				        				Imágenes Adicionales
				        			</th>
				        		</tr>

				        		<tr style="font-size: 12px;">
				        			<th colspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle;">
				        				N°
				        			</th>

				        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle;">
				        				Imagen
				        			</th>
				        		</tr>
				        	</thead>

				        	<tbody id="tbl_imagenes">

				        	</tbody>
				        </table>
							</div>
						</div>
		      </div>

		      <input id="hd_idregistro" type="hidden">
		      <input id="hd_modograbar" type="hidden">

		      <div class="modal-footer">
		      	<div id="wt_grabarregistro" class="" style="font-size: 12px; text-align: center; display: none; padding-top: 5px;">
							<img src="<?php echo $img_waiting ?>" style="width: 20px;">
							<label style="font-style: italic;"> Grabando datos...</label>
						</div>

		        <button type="button" class="btn btn-secondary wt_grabarregistro_button" data-bs-dismiss="modal" style="font-size: 14px;">Cerrar</button>
		        <button id="btn_Regresar_2" type="button" class="btn btn-dark wt_grabarregistro_button" style="display: none; font-size: 14px;" onclick="f_RegresarRecepcion(2);">Regresar</button>
		        <button id="btn_Regresar_3" type="button" class="btn btn-dark wt_grabarregistro_button" style="display: none; font-size: 14px;" onclick="f_RegresarRecepcion(3);">Regresar</button>
		        <button id="btn_Next_1" type="button" class="btn btn-warning wt_grabarregistro_button" style="font-size: 14px;" onclick="f_GrabarRecepcion_Next(1);">Continuar</button>
		        <button id="btn_Next_2" type="button" class="btn btn-warning wt_grabarregistro_button" style="display: none; font-size: 14px;" onclick="f_GrabarRecepcion_Next(2);">Continuar</button>
		        <button id="btn_ConfirmarAcompanantes" type="button" class="btn btn-danger wt_grabarregistro_button" style="display: none; font-size: 14px;" onclick="f_GrabarRecepcion_Confirmar();">Finalizar y Confirmar</button>
		      </div>
		    </div>
		  </div>
		</div>

		<div class="modal fade" id="modal_addcliente" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal_addclienteLabel" aria-hidden="true">
		  <div class="modal-dialog">
		    <div id="modal_addcliente_content" class="modal-content" style="margin-top: 250px;">
		      <div class="modal-header" style="background-color: #f8da62;">
		        <h1 class="modal-title fs-5" id="modal_addclienteLabel">Nuevo Cliente</h1>
		        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		      </div>
		      <div class="modal-body">
		        <div class="row" style="padding: 5px;">
							<div class="col-md-4 col-sm-4 col-xs-4" style="padding: 5px;">
								Tipo Cliente:
							</div>

							<div class="col-md-8 col-sm-8 col-xs-8">
								<select id="cliente_tipocliente" class="form-select" style="text-align: left;" onchange="f_GetListaTipoDocumento(0)">
									<option selected value="">Elija una opción...</option>

									<?php

									$q_tipocliente = "SELECT Id,
                          								 descripcion
					                            FROM tbconfig_tipocliente
					                           WHERE estado = 'A'";

					        if ($res_tipocliente = mysqli_query($enlace, $q_tipocliente)){
					          if (mysqli_num_rows($res_tipocliente) > 0) {
					            while($row_tipocliente = mysqli_fetch_array($res_tipocliente)){
					              ?>

					              <option value="<?php echo $row_tipocliente["Id"]; ?>"><?php echo $row_tipocliente["descripcion"]; ?></option>

					              <?php
					            }
					          }
					        }

									?>

								</select>
							</div>
						</div>

						<div class="row" style="padding: 5px;">
							<div class="col-md-4 col-sm-4 col-xs-4" style="padding: 5px;">
								Tipo Documento:
							</div>

							<div class="col-md-8 col-sm-8 col-xs-8">
								<select id="cliente_tipodocumento" class="form-select" style="text-align: left;">
									<option selected value="">Elija una opción...</option>

									<?php

									$q_tipodocumento = "SELECT Id,
                            								 descripcion
						                            FROM tbconfig_tipodocumento
						                           WHERE estado = 'A'";

					        if ($res_tipodocumento = mysqli_query($enlace, $q_tipodocumento)){
					          if (mysqli_num_rows($res_tipodocumento) > 0) {
					            while($row_tipodocumento = mysqli_fetch_array($res_tipodocumento)){
					              ?>

					              <option value="<?php echo $row_tipodocumento["Id"]; ?>"><?php echo $row_tipodocumento["descripcion"]; ?></option>

					              <?php
					            }
					          }
					        }

									?>

								</select>
							</div>
						</div>

						<div class="row" style="padding: 5px;">
							<div class="col-md-4 col-sm-4 col-xs-4" style="padding: 5px;">
								Documento:
							</div>

							<div class="col-md-8 col-sm-8 col-xs-8">
								<input id="cliente_documento" type="number" class="form-control col-md-12 col-xs-12" style="text-align: center;" onkeyup="f_GetInfoCliente(1);">
							</div>
						</div>

						<div class="row" style="padding: 5px;">
							<div class="col-md-4 col-sm-4 col-xs-4" style="padding: 5px;">
								Razón Social: <img id="wt_razonsocial2" src="<?php echo $img_waiting ?>" style="width: 35px; display: none;">
							</div>

							<div class="col-md-8 col-sm-8 col-xs-8">
								<textarea id="cliente_razonsocial" type="text" class="form-control col-md-12 col-xs-12" rows="2" style="text-transform: uppercase;"></textarea>
							</div>
						</div>

						<div class="row" style="padding: 5px;">
							<div class="col-md-4 col-sm-4 col-xs-4" style="padding: 5px;">
								Teléfonos:
							</div>

							<div class="col-md-4 col-sm-4 col-xs-4">
								<input id="cliente_telefono1" type="number" class="form-control col-md-12 col-xs-12" style="text-align: center;">
							</div>

							<div class="col-md-4 col-sm-4 col-xs-4">
								<input id="cliente_telefono2" type="number" class="form-control col-md-12 col-xs-12" style="text-align: center;">
							</div>
						</div>

						<div class="row" style="padding: 5px;">
							<div class="col-md-4 col-sm-4 col-xs-4" style="padding: 5px;">
								Correo:
							</div>

							<div class="col-md-8 col-sm-8 col-xs-8">
								<input id="cliente_correo" type="email" class="form-control col-md-12 col-xs-12">
							</div>
						</div>

						<div class="row" style="padding: 5px;">
							<div class="col-md-4 col-sm-4 col-xs-4" style="padding: 5px;">
								Dirección:
							</div>

							<div class="col-md-8 col-sm-8 col-xs-8">
								<textarea id="cliente_direccion" type="text" class="form-control col-md-12 col-xs-12" rows="2" style="text-transform: uppercase;"></textarea>
							</div>
						</div>
		      </div>

		      <input id="hd_idcliente" type="hidden">
		      <input id="hd_modograbar" type="hidden">

		      <div class="modal-footer">
		        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
		        <button type="button" class="btn btn-primary" onclick="f_GrabarCliente();">Grabar</button>
		      </div>
		    </div>
		  </div>
		</div>

		<div class="modal fade" id="modal_addconductor" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal_addconductorLabel" aria-hidden="true">
		  <div class="modal-dialog">
		    <div id="modal_addconductor_content" class="modal-content" style="margin-top: 346px;">
		      <div class="modal-header" style="background-color: #f8da62;">
		        <h1 class="modal-title fs-5" id="modal_addconductorLabel">Nuevo Conductor</h1>
		        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		      </div>
		      <div class="modal-body">
		        <div class="row" style="padding: 5px;">
							<div class="col-md-4 col-sm-4 col-xs-4" style="padding: 5px;">
								DNI / Licencia:
							</div>

							<div class="col-md-8 col-sm-8 col-xs-8">
								<input id="conductor_dni" type="text" class="form-control col-md-12 col-xs-12" style="text-align: center;" onkeyup="f_GetInfoCliente(2);">
							</div>
						</div>

						<div class="row" style="padding: 5px;">
							<div class="col-md-4 col-sm-4 col-xs-4" style="padding: 5px;">
								Nombres: <img id="wt_conductor" src="<?php echo $img_waiting ?>" style="width: 35px; display: none;">
							</div>

							<div class="col-md-8 col-sm-8 col-xs-8">
								<input id="conductor_nombres" type="text" class="form-control col-md-12 col-xs-12" style="text-align: center; text-transform: uppercase;">
							</div>
						</div>
		      </div>

		      <div class="modal-footer">
		        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
		        <button type="button" class="btn btn-primary" onclick="f_GrabarConductor();">Grabar</button>
		      </div>
		    </div>
		  </div>
		</div>

		<div class="modal fade" id="modal_addzonaorigen" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal_addzonaorigenLabel" aria-hidden="true">
		  <div class="modal-dialog">
		    <div id="modal_addzonaorigen_content" class="modal-content" style="margin-top: 394px;">
		      <div class="modal-header" style="background-color: #f8da62;">
		        <h1 class="modal-title fs-5" id="modal_addzonaorigenLabel">Nueva Zona de Origen</h1>
		        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		      </div>
		      <div class="modal-body">
		        <div class="row" style="padding: 5px;">
							<div class="col-md-4 col-sm-4 col-xs-4" style="padding: 5px;">
								Zona Origen:
							</div>

							<div class="col-md-8 col-sm-8 col-xs-8">
								<input id="zona_origen" type="text" class="form-control col-md-12 col-xs-12" style="text-align: center; text-transform: uppercase;">
							</div>
						</div>
		      </div>

		      <div class="modal-footer">
		        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
		        <button type="button" class="btn btn-primary" onclick="f_GrabarZonaOrigen();">Grabar</button>
		      </div>
		    </div>
		  </div>
		</div>

		<div class="modal fade" id="modal_addacompanante" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal_addacompananteLabel" aria-hidden="true">
		  <div class="modal-dialog">
		    <div id="modal_addacompanante_content" class="modal-content" style="margin-top: 225px;">
		      <div class="modal-header" style="background-color: #f8da62;">
		        <h1 class="modal-title fs-5" id="modal_addacompananteLabel">Nuevo Acompañante</h1>
		        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		      </div>
		      <div class="modal-body">
		        <div class="row" style="padding: 5px;">
							<div class="col-md-4 col-sm-4 col-xs-4" style="padding: 5px;">
								DNI:
							</div>

							<div class="col-md-8 col-sm-8 col-xs-8">
								<input id="acompanante_dni" type="text" class="form-control col-md-12 col-xs-12" style="text-align: center;" onkeyup="f_GetInfoCliente(3);">
							</div>
						</div>

						<div class="row" style="padding: 5px;">
							<div class="col-md-4 col-sm-4 col-xs-4" style="padding: 5px;">
								Nombres: <img id="wt_acompanante" src="<?php echo $img_waiting ?>" style="width: 35px; display: none;">
							</div>

							<div class="col-md-8 col-sm-8 col-xs-8">
								<input id="acompanante_nombres" type="text" class="form-control col-md-12 col-xs-12" style="text-align: center; text-transform: uppercase;">
							</div>
						</div>
		      </div>

		      <div class="modal-footer">
		        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
		        <button type="button" class="btn btn-primary" onclick="f_GrabarAcompanante();">Grabar</button>
		      </div>
		    </div>
		  </div>
		</div>
		<?php endif; ?>

		<div class="modal fade" id="modal_showinfo" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal_showinfoLabel" aria-hidden="true">
		  <div class="modal-dialog">
		    <div class="modal-content">
		      <div class="modal-header" style="background-color: #f8da62;">
		        <h1 class="modal-title fs-5">Información de: </h1>
		        <h1 class="modal-title fs-5" id="modal_showinfoLabel" style="margin-left: 10px;"></h1>

						<div id="wt_info" class="" style="font-size: 12px; text-align: center; display: none; padding-top: 5px;">
							<img src="<?php echo $img_waiting ?>" style="width: 20px;">
							<label style="font-style: italic;"> Cargando imagen...</label>
						</div>
		        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		      </div>
		      <div class="modal-body">
		      	<div>
		      		<div class="row" style="padding: 5px;">
								<div class="col-md-3 col-sm-3 col-xs-12" style="padding: 5px;">
									Ingreso Planta:
								</div>

								<div class="col-md-9 col-sm-9 col-xs-12">
									<input id="info_ingreso" type="text" class="form-control" style="font-size: 14px; text-transform: uppercase; font-weight: bold;" disabled>
								</div>
							</div>

			        <div class="row" style="padding: 5px;">
								<div class="col-md-3 col-sm-3 col-xs-12" style="padding: 5px;">
									Condición:
								</div>

								<div class="col-md-9 col-sm-9 col-xs-12">
									<input id="info_condicion" type="text" class="form-control" style="font-size: 14px; text-transform: uppercase; font-weight: bold;" disabled>
								</div>
							</div>

							<div class="row" style="padding: 5px;">
								<div class="col-md-3 col-sm-3 col-xs-12" style="padding: 5px;">
									Placa 1:
								</div>

								<div class="col-md-4 col-sm-4 col-xs-12">
									<input id="info_placa1" type="text" class="form-control" style="font-size: 14px; text-transform: uppercase; font-weight: bold;" disabled>
								</div>
							</div>

							<div class="row" style="padding: 5px;">
								<div class="col-md-3 col-sm-3 col-xs-12" style="padding: 5px;">
									Emp. Transporte:
								</div>

								<div class="col-md-9 col-sm-9 col-xs-12">
									<input id="info_transportista_documento" type="text" class="form-control" style="font-size: 14px; text-transform: uppercase; font-weight: bold;" disabled> <br>

									<textarea id="info_transportista" type="text" class="form-control col-md-12 col-xs-12" rows="2" style="font-size: 14px; text-transform: uppercase; font-weight: bold; margin-top: -20px;" disabled></textarea>
								</div>
							</div>

							<div class="row" style="padding: 5px;">
								<div class="col-md-3 col-sm-3 col-xs-12" style="padding: 5px;">
									Tipo Vehículo:
								</div>

								<div class="col-md-9 col-sm-9 col-xs-12">
									<input id="info_tipovehiculo" type="text" class="form-control" style="font-size: 14px; text-transform: uppercase; font-weight: bold;" disabled>
								</div>
							</div>

							<div id="div_placa2_info" class="row" style="padding: 5px; display: none;">
								<div class="col-md-3 col-sm-3 col-xs-12" style="padding: 5px;">
									Placa 2:
								</div>

								<div class="col-md-4 col-sm-4 col-xs-12">
									<input id="info_placa2" type="text" class="form-control" style="font-size: 14px; text-transform: uppercase; font-weight: bold;" disabled>
								</div>
							</div>

							<div class="row" style="padding: 5px;">
								<div class="col-md-3 col-sm-3 col-xs-12" style="padding: 5px;">
									Conductor:
								</div>

								<div class="col-md-9 col-sm-9 col-xs-12">
									<input id="info_conductor" type="text" class="form-control" style="font-size: 14px; text-transform: uppercase; font-weight: bold;" disabled>
								</div>
							</div>

							<div class="row" style="padding: 5px;">
								<div class="col-md-3 col-sm-3 col-xs-12" style="padding: 5px;">
									Tipo Carga:
								</div>

								<div class="col-md-9 col-sm-9 col-xs-12">
									<input id="info_tipocarga" type="text" class="form-control" style="font-size: 14px; text-transform: uppercase; font-weight: bold;" disabled>
								</div>
							</div>

							<div id="div_zonaorigen_info" class="row" style="padding: 5px; display: none;">
								<div class="col-md-3 col-sm-3 col-xs-12" style="padding: 5px;">
									Zona Origen:
								</div>

								<div class="col-md-9 col-sm-9 col-xs-12">
									<input id="info_zonaorigen" type="text" class="form-control" style="font-size: 14px; text-transform: uppercase; font-weight: bold;" disabled>
								</div>
							</div>

							<div class="row" style="padding: 5px;">
								<div class="col-md-3 col-sm-3 col-xs-12" style="padding: 5px;">
									Observación:
								</div>

								<div class="col-md-9 col-sm-9 col-xs-12">
									<textarea id="info_observacion" type="text" class="form-control col-md-12 col-xs-12" rows="2" style="font-size: 14px; text-transform: uppercase; font-weight: bold;" disabled></textarea>
								</div>
							</div>

							<div class="row" style="padding: 5px; display: none;">
								<div class="col-md-3 col-sm-3 col-xs-12" style="padding: 5px;">

								</div>

								<div class="col-md-9 col-sm-9 col-xs-12">
									<input id="chk_tienevehiculoparticular" class="form-check-input obj_cab" type="checkbox" disabled>
								  <label class="form-check-label" for="chk_tienevehiculoparticular">
								    Ingresó con Vehículo Particular
								  </label>
								</div>
							</div>

							<div class="row" style="padding: 5px; margin-top: 10px;">
								<div class="col-md-12 col-sm-12 col-xs-12">
									<table class="table table-bordered table-hover">
					        	<thead>
					        		<tr style="font-size: 12px;">
					        			<th colspan="4" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; border-top-left-radius: 15px; border-top-right-radius: 15px;">
					        				Información de Acompañantes
					        			</th>
					        		</tr>

					        		<tr style="font-size: 12px;">
					        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle;">
					        				DNI
					        			</th>

					        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle;">
					        				Nombres
					        			</th>

					        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle;">
					        				Imagen
					        			</th>

					        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle;">
					        				Fecha Hora Salida
					        			</th>
					        		</tr>
					        	</thead>

					        	<tbody id="tbl_infoacompanantes">

					        	</tbody>
					        </table>
					      </div>
							</div>

							<div class="row" style="padding: 5px;">
								<div class="col-md-12 col-sm-12 col-xs-12">
									<table class="table table-bordered table-hover">
					        	<thead>
					        		<tr style="font-size: 12px;">
					        			<th colspan="3" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; border-top-left-radius: 15px; border-top-right-radius: 15px;">
					        				Información de Salida de Unidad
					        			</th>
					        		</tr>

					        		<tr style="font-size: 12px;">
					        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle;">
					        				Fecha Hora
					        			</th>

					        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle;">
					        				Estado Unidad
					        			</th>

					        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle;">
					        				Observación
					        			</th>
					        		</tr>
					        	</thead>

					        	<tbody id="tbl_infosalidas">

					        	</tbody>
					        </table>
					      </div>
							</div>

							<div class="row" style="padding: 5px; display: none;">
								<table class="table table-bordered table-hover">
				        	<thead>
				        		<tr style="font-size: 12px;">
				        			<th colspan="2" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; border-top-left-radius: 15px; border-top-right-radius: 15px;">
				        				Imágenes Adicionales
				        			</th>
				        		</tr>

				        		<tr style="font-size: 12px;">
				        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; width: 60px;">
				        				N°
				        			</th>

				        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle;">
				        				Imagen
				        			</th>
				        		</tr>
				        	</thead>

				        	<tbody id="tbl_infoimagenes">

				        	</tbody>
				        </table>
							</div>
						</div>
		      </div>

		      <input id="hd_idregistro" type="hidden">
		      <input id="hd_modograbar" type="hidden">

		      <div class="modal-footer">
		      	<div id="wt_grabarregistro" class="" style="font-size: 12px; text-align: center; display: none; padding-top: 5px;">
							<img src="<?php echo $img_waiting ?>" style="width: 20px;">
							<label style="font-style: italic;"> Grabando datos...</label>
						</div>

		        <button type="button" class="btn btn-secondary wt_grabarregistro_button" data-bs-dismiss="modal" style="font-size: 14px;">Cerrar</button>
		      </div>
		    </div>
		  </div>
		</div>

		<?php if (!$resumenBalanzaSoloLectura): ?>
		<div class="modal fade" id="modal_registrosalida" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal_registrosalidaLabel" aria-hidden="true">
		  <div class="modal-dialog">
		    <div id="modal_registrosalida_content" class="modal-content" style="margin-top: 100px;">
		      <div class="modal-header" style="background-color: #dc3545;">
		        <h1 class="modal-title fs-5" style="color: #ffffff;">Registro de Salida: </h1>
		        <h1 class="modal-title fs-5" id="modal_registrosalidaLabel"></h1>
		        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		      </div>

		      <div class="modal-body">
		        <div class="row" style="padding: 5px;">
							<div class="col-md-4 col-sm-4 col-xs-4" style="padding: 5px;">
								Estado Unidad:
							</div>

							<div class="col-md-8 col-sm-8 col-xs-8">
								<select id="salida_estado" class="form-select" style="text-align: left;">
									<option selected value="">Elija una opción...</option>

									<?php

									$q_estadossalida = "SELECT Id,
	                          								 descripcion
						                            FROM tbconfig_estadosalidaunidades
						                           WHERE estado = 'A'";

					        if ($res_estadossalida = mysqli_query($enlace, $q_estadossalida)){
					          if (mysqli_num_rows($res_estadossalida) > 0) {
					            while($row_estadossalida = mysqli_fetch_array($res_estadossalida)){
					              ?>

					              <option value="<?php echo $row_estadossalida["Id"]; ?>"><?php echo $row_estadossalida["descripcion"]; ?></option>

					              <?php
					            }
					          }
					        }

									?>

								</select>
							</div>
						</div>

						<div class="row" style="padding: 5px;">
							<div class="col-md-4 col-sm-4 col-xs-4" style="padding: 5px;">
								Observación:
							</div>

							<div class="col-md-8 col-sm-8 col-xs-8">
								<textarea id="salida_observacion" type="text" class="form-control col-md-12 col-xs-12" rows="2" style="text-transform: uppercase;"></textarea>
							</div>
						</div>

						<div class="row" style="padding: 5px; margin-top: 5px;">
							<hr/>
						</div>

						<div class="row" style="padding: 5px; margin-top: -10px;">
							<div id="wt_loadingacompanantes" class="" style="font-size: 12px; text-align: center; display: none; padding-top: 5px; margin-top: -10px;">
								<img src="<?php echo $img_waiting ?>" style="width: 20px;">
								<label style="font-style: italic;"> Cargando datos...</label>
							</div>

							<table class="table table-bordered table-hover">
			        	<thead>
			        		<tr style="font-size: 12px;">
			        			<th colspan="5" style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle; border-top-left-radius: 15px; border-top-right-radius: 15px;">
			        				Acompañantes
			        			</th>
			        		</tr>

			        		<tr style="font-size: 12px;">
			        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle;">
			        				N°
			        			</th>

			        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle;">
			        				DNI
			        			</th>

			        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle;">
			        				Nombres
			        			</th>

			        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle;">
			        				Imágenes
			        			</th>

			        			<th style="text-align: center; border: solid; border-width: 1px; background-color: #37393c; border-color: #ffffff; color: #ffffff; vertical-align: middle;">
			        				Salida
			        			</th>
			        		</tr>
			        	</thead>

			        	<tbody id="tbl_acompanantes_salida">

			        	</tbody>
			        </table>
						</div>
		      </div>

		      <input id="hd_idregistrosalida" type="hidden">

		      <div class="modal-footer">
		      	<div id="wt_grabarsalida" class="" style="font-size: 12px; text-align: center; display: none; padding-top: 5px;">
							<img src="<?php echo $img_waiting ?>" style="width: 20px;">
							<label style="font-style: italic;"> Grabando datos...</label>
						</div>

		        <button type="button" class="btn btn-secondary wt_grabarsalida_button" data-bs-dismiss="modal">Cerrar</button>
		        <button type="button" class="btn btn-primary wt_grabarsalida_button" onclick="f_RegistroSalida_Confirmar();">Grabar</button>
		      </div>
		    </div>
		  </div>
		</div>
		<?php endif; ?>

		<div class="modal fade" id="modal_showdocumentoacompanante" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal_showdocumentoacompananteLabel" aria-hidden="true">
		  <div class="modal-dialog modal-lg">
		    <div id="modal_showdocumentoacompanante_content" class="modal-content">
		      <div class="modal-header" style="background-color: #f8da62;">
		        <h1 class="modal-title fs-5" id="modal_showdocumentoacompananteLabel"></h1>

		        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		      </div>
		      <div class="modal-body">
		        <div class="row" style="padding: 5px;">
							<img id="img_documentoacompanante" alt="">

							<div id="wt_documentoacompanante" class="" style="font-size: 12px; text-align: center; display: none; padding-top: 5px;">
								<img src="<?php echo $img_waiting ?>" style="width: 20px;">
								<label style="font-style: italic;"> Cargando imagen...</label>
							</div>
						</div>
					</div>

		      <div class="modal-footer">
		        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
		      </div>
		    </div>
		  </div>
		</div>

		<div class="modal fade" id="modal_showimagenes" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal_showimagenesLabel" aria-hidden="true">
		  <div class="modal-dialog modal-lg">
		    <div id="modal_showimagenes_content" class="modal-content">
		      <div class="modal-header" style="background-color: #f8da62;">
		        <h1 class="modal-title fs-5" id="modal_showimagenesLabel"></h1>
		        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		      </div>
		      <div class="modal-body">
		        <div class="row" style="padding: 5px;">
							<img id="img_imagenes" alt="">

							<div id="wt_imagenes" class="" style="font-size: 12px; text-align: center; display: none; padding-top: 5px;">
								<img src="<?php echo $img_waiting ?>" style="width: 20px;">
								<label style="font-style: italic;"> Cargando imagen...</label>
							</div>
						</div>
					</div>

		      <div class="modal-footer">
		        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
		      </div>
		    </div>
		  </div>
		</div>

		<?php if (!$resumenBalanzaSoloLectura): ?>
		<div class="modal fade" id="modal_editinfo" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal_editinfoLabel" aria-hidden="true">
		  <div class="modal-dialog">
		    <div id="modal_editinfo_content" class="modal-content" style="margin-top: 250px;">
		      <div class="modal-header" style="background-color: #f8da62;">
		        <h1 class="modal-title fs-5" id="modal_editinfoLabel"></h1>
		        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		      </div>
		      <div class="modal-body">
		        <div class="row" style="padding: 5px; margin-left: 40px; margin-right: 40px;">
							<div class="flex-fill justify-content-center">
								<div id="div_lista" style="padding: 0px;">
									<select id="edit_Lista" class="form-select select_datos" data-placeholder="Elija una opción...">
										
									</select>
								</div>

								<div id="div_EncargadosMuestra">
									<input id="txt_CodigoEncargadoMuestra" type="text" class="form-control" style="text-align: center; text-transform: uppercase;" onkeyup="f_ShowListaEncargadosMuestra();">

                  <div id="div_ListaEncargadosMuestra" style="position: absolute; z-index: 1000; background-color: #D9D9D9; width: 100%; height: 250px; overflow-y: scroll; border-bottom-left-radius: 15px; border-bottom-right-radius: 15px; display: none;">
                    <table id="tbl_EncargadosMuestra" class="table table-bordered table-hover" style="width: 100%;">

                    </table>
                  </div>
								</div>

								<input id="edit_InputText" type="text" class="form-control col-md-12 col-xs-12" style="text-align: center; text-transform: uppercase;">

								<input id="edit_InputNumber" type="number" class="form-control col-md-12 col-xs-12" style="text-align: center;">
							</div>
						</div>

						<div id="div_edit_motivo" class="row" style="padding: 5px; margin-left: 40px; margin-right: 40px; display: none;">
							<div class="flex-fill">
								<label style="font-weight: bold; margin-bottom: 5px;">Motivo de la modificación: <span style="color: #dc3545;">*</span></label>
								<textarea id="edit_motivo" class="form-control col-md-12 col-xs-12" rows="2" placeholder="Indique el motivo del cambio obligatoriamente..."></textarea>
							</div>
						</div>
		      </div>

		      <input id="hd_idbalanza" type="hidden">
		      <input id="hd_edititem" type="hidden">
		      <input id="hd_tipoobject" type="hidden">
		      <input id="hd_tipocondicion" type="hidden">

		      <div class="modal-footer">
		        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
		        <button type="button" class="btn btn-primary" onclick="f_GrabarEdit();">Grabar</button>
		      </div>
		    </div>
		  </div>
		</div>

		<!-- Modal: Editar Fecha/Hora de Pesaje -->
		<div class="modal fade" id="modal_editFechaBalanza" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal_editFechaBalanzaLabel" aria-hidden="true">
		  <div class="modal-dialog">
		    <div class="modal-content" style="margin-top: 150px;">
		      <div class="modal-header" style="background-color: #f8da62;">
		        <h1 class="modal-title fs-5" id="modal_editFechaBalanzaLabel"></h1>
		        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		      </div>
		      <div class="modal-body">
		        <div class="row" style="padding: 10px;">
		        	<label style="font-weight: bold; margin-bottom: 5px;">Fecha y Hora:</label>
		        	<input id="ef_fechahora" type="datetime-local" step="1" class="form-control">
		        </div>
		        <div class="row" style="padding: 10px;">
		        	<label style="font-weight: bold; margin-bottom: 5px;">Motivo de la modificación: <span style="color: #dc3545;">*</span></label>
		        	<textarea id="ef_motivo" class="form-control" rows="3" placeholder="Indique el motivo del cambio..."></textarea>
		        </div>
		      </div>

		      <input id="ef_id_registro" type="hidden">
		      <input id="ef_tipo_condicion" type="hidden">
		      <input id="ef_campo" type="hidden">

		      <div class="modal-footer">
		        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
		        <button type="button" class="btn btn-primary" onclick="f_GrabarFechaBalanza();">Grabar</button>
		      </div>
		    </div>
		  </div>
		</div>

		<!-- Modal: Editar Operador de Balanza -->
		<div class="modal fade" id="modal_editOperadorBalanza" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal_editOperadorBalanzaLabel" aria-hidden="true">
		  <div class="modal-dialog">
		    <div class="modal-content" style="margin-top: 180px;">
		      <div class="modal-header" style="background-color: #f8da62;">
		        <h1 class="modal-title fs-5" id="modal_editOperadorBalanzaLabel">Editar: <b>Operador de Balanza</b></h1>
		        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		      </div>
		      <div class="modal-body">
		        <div class="row" style="padding: 10px;">
		        	<label style="font-weight: bold; margin-bottom: 5px;">Operador:</label>
		        	<select id="eo_operador" class="form-select"></select>
		        </div>
		        <div class="row" style="padding: 10px;">
		        	<label style="font-weight: bold; margin-bottom: 5px;">Motivo de la modificación: <span style="color: #dc3545;">*</span></label>
		        	<textarea id="eo_motivo" class="form-control" rows="3" placeholder="Indique el motivo del cambio..."></textarea>
		        </div>
		      </div>

		      <input id="eo_id_registro" type="hidden">
		      <input id="eo_tipo_condicion" type="hidden">
		      <input id="eo_usuario_actual" type="hidden">

		      <div class="modal-footer">
		        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
		        <button type="button" class="btn btn-primary" onclick="f_GrabarOperadorBalanza();">Grabar</button>
		      </div>
		    </div>
		  </div>
		</div>
		<!-- Modal: Editar Tipo de Carga (Segundo Tramo / Despacho de Mineral) -->
		<div class="modal fade" id="modal_editTipoCargaSegundoTramo" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal_editTipoCargaSegundoTramoLabel" aria-hidden="true">
		  <div class="modal-dialog">
		    <div class="modal-content" style="margin-top: 120px;">
		      <div class="modal-header" style="background-color: #f8da62;">
		        <h1 class="modal-title fs-5" id="modal_editTipoCargaSegundoTramoLabel">Editar: <b>Tipo de Carga</b></h1>
		        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		      </div>
		      <div class="modal-body">
		        <div class="row" style="padding: 10px;">
		        	<label style="font-weight: bold; margin-bottom: 5px;">Lote:</label>
		        	<input id="tc_lote" type="text" class="form-control" style="font-weight: bold;" disabled>
		        </div>
		        <div class="row" style="padding: 10px;">
		        	<label style="font-weight: bold; margin-bottom: 5px;">Tipo de Carga: <span style="color: #dc3545;">*</span></label>
		        	<select id="tc_tipocarga" class="form-select" onchange="f_ShowCantidadBigbag();"></select>
		        </div>
		        <div id="tc_div_numbigbag" class="row" style="padding: 10px; display: none;">
		        	<label style="font-weight: bold; margin-bottom: 5px;">Cantidad de Bigbags: <span style="color: #dc3545;">*</span></label>
		        	<input id="tc_numbigbag" type="number" min="1" step="1" class="form-control" placeholder="Ej. 5">
		        </div>
		        <div class="row" style="padding: 10px;">
		        	<label style="font-weight: bold; margin-bottom: 5px;">Motivo de la modificación: <span style="color: #dc3545;">*</span></label>
		        	<textarea id="tc_motivo" class="form-control" rows="3" placeholder="Indique el motivo del cambio..."></textarea>
		        </div>
		      </div>

		      <input id="tc_id_registro" type="hidden">
		      <input id="tc_id_bigbag" type="hidden">

		      <div class="modal-footer">
		        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
		        <button type="button" class="btn btn-primary" onclick="f_GrabarTipoCargaSegundoTramo();">Grabar</button>
		      </div>
		    </div>
		  </div>
		</div>
		<?php endif; ?>

		<!-- Modal: Ver Historial de Cambios (Timeline) -->
		<div class="modal fade" id="modal_verLogCambios" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal_verLogCambiosLabel" aria-hidden="true">
		  <div class="modal-dialog modal-dialog-centered" style="max-width: 560px;">
		    <div class="modal-content" style="border-radius: 10px; border: none; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.18); overflow: hidden;">
		      <div class="modal-header py-2 px-3" style="background: linear-gradient(135deg, #f8da62, #f5c400); color: #212529; border: none;">
		        <h6 class="modal-title mb-0" id="modal_verLogCambiosLabel" style="font-weight: 700; font-size: 1.2rem;">
		          <i class="bi bi-clock-history"></i> Historial de Modificaciones
		          <span class="badge text-bg-warning ms-1" id="log_cambios_campo" style="font-size: 1rem; font-weight: 600; vertical-align: middle; display: none;"></span>
		          <span class="badge text-bg-dark ms-2" id="log_cambios_count" style="font-size: 1rem; font-weight: 600; vertical-align: middle;"></span>
		        </h6>
		        <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal" aria-label="Close" style="font-size: 1rem;"></button>
		      </div>
		      <div class="modal-body p-2 px-3" style="background-color: #fcfcfc; max-height: 62vh; overflow-y: auto;">
		        <!-- Contenedor del Timeline -->
		        <div id="timeline_container" style="position: relative; padding-left: 22px;">
		          <!-- Línea vertical del timeline -->
		          <div style="position: absolute; left: 6px; top: 10px; bottom: 10px; width: 2px; background-color: #e9ecef; border-radius: 2px;"></div>
		          
		          <div id="timeline_items_list">
		            <!-- Los elementos del timeline se cargarán dinámicamente aquí -->
		          </div>
		        </div>
		      </div>
		      <div class="modal-footer py-2 px-3" style="background-color: #f8f9fa; border-top: 1px solid #dee2e6;">
		        <button type="button" class="btn btn-sm btn-light px-3" data-bs-dismiss="modal" style="font-weight: 600; font-size: 1rem; border: 1px solid #dee2e6; border-radius: 6px;">Cerrar</button>
		      </div>
		    </div>
		  </div>
		</div>



		<div class="modal fade" id="modal_showimagenes" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modal_showimagenesLabel" aria-hidden="true">
		  <div class="modal-dialog modal-lg">
		    <div id="modal_showimagenes_content" class="modal-content">
		      <div class="modal-header" style="background-color: #f8da62;">
		        <h1 class="modal-title fs-5" id="modal_showimagenesLabel"></h1>
		        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		      </div>
		      <div class="modal-body">
		        <div class="row" style="padding: 5px;">
							<img id="img_imagenes" alt="">

							<div id="wt_imagenes" class="" style="font-size: 12px; text-align: center; display: none; padding-top: 5px;">
								<img src="<?php echo $img_waiting ?>" style="width: 20px;">
								<label style="font-style: italic;"> Cargando imagen...</label>
							</div>
						</div>
					</div>

		      <div class="modal-footer">
		        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
		      </div>
		    </div>
		  </div>
		</div>

		<!-- Referenciando a JQuery -->
		<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous"></script>

		<!-- Select2 -->
		<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

		<!-- ECharts -->
		<script src="https://cdn.jsdelivr.net/npm/echarts@5.3.3/dist/echarts.min.js"></script>

		<!-- SweetAlert2 -->
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.1/dist/sweetalert2.all.min.js"></script>

		<!-- Referenciando auxiliares -->
		<?php include('global/auxiliares_js.php'); ?>

		<!-- Funciones de Inicio -->
		<script type="text/javascript">
			function f_Init(){
				// Genera menús
					f_GetMenuPrincipal();

				// Titulo de Pantalla
					$("#nv_titulo").html('| Resumen de Balanza - 1er Tramo');

				// Carga Filtros
					f_LoadFiltros();

				<?php if (!$resumenBalanzaSoloLectura): ?>
					// Cargando listas generales
						f_LoadListaTransportistas(0);
						f_LoadListaConductores();
						f_LoadListaTipoCarga();
						f_LoadListaZonaOrigen();

					// Setea el campo de Placa 2 (Carreta)
						f_TieneCarreta();
				<?php endif; ?>

				// Inicializa visibilidad del filtro de Planta / Empresitas según Condición de Ingreso
					f_ShowFiltroPlanta();

				// Carga el detalle de información
					f_LoadResultados();
			}

		</script>

		<!-- Seteando objetos Select2 -->
		<script type="text/javascript">
			// Listas para edición
			  $('.select_datos').select2({
			    theme: "bootstrap-5",
			    width: $( this ).data( 'width' ) ? $( this ).data( 'width' ) : $( this ).hasClass( 'w-100' ) ? '100%' : 'style',
			    placeholder: $( this ).data( 'placeholder' ),
			    allowClear: true,
			    dropdownParent: $('#modal_editinfo')
				});

				$('#filtro_lote').select2({
			    theme: "bootstrap-5",
			    width: $( this ).data( 'width' ) ? $( this ).data( 'width' ) : $( this ).hasClass( 'w-100' ) ? '100%' : '100%',
			    placeholder: $( this ).data( 'placeholder' ),
			    allowClear: true,
			    minimumResultsForSearch: -1
				});
		</script>

		<!-- Funciones Principales -->
		<script type="text/javascript">
			function f_LoadListaTransportistas(_id_cliente){
				var _html = '<option></option>';
        _html += '<option value="x" style="font-size: 6px;" disabled></option>';

        $("#registro_transportista").html('');

        $.post( "apis/backend.php", { accion: "get_listaclientes", cod_condicion: 2 }, 
          function( data ) {
            if(data.estado == 1){
              $.each( data.res, function( key, val ) {
                _html += '<option value="' + val.Id + '" ' + ((_id_cliente > 0) ? ((_id_cliente == val.Id) ? 'selected' : '') : '') + '>' + val.razon_social.toUpperCase() + '</option>';
              });
            }
            else{
              // alert("No se encontraron resultados.");
            }

            $("#registro_transportista").html(_html);

          }, "json");
    	};

    	function f_LoadListaConductores(_id_conductor){
    		var _html = '<option></option>';
        _html += '<option value="x" style="font-size: 6px;" disabled></option>';

        $("#registro_conductor").html('');

        $.post( "apis/backend.php", { accion: "get_ListaConductores" }, 
          function( data ) {
            if(data.estado == 1){
              $.each( data.registros, function( key, val ) {
                _html += '<option value="' + val.Id + '" ' + ((_id_conductor > 0) ? ((_id_conductor == val.Id) ? 'selected' : '') : '') + '>' + val.nombres.toUpperCase() + '</option>';

                _html += '<option value="x" style="font-size: 6px;" disabled></option>';
              });
            }
            else{
              // alert("No se encontraron resultados.");
            }

            $("#registro_conductor").html(_html);

          }, "json");
    	};

    	function f_LoadListaTipoCarga(){
    		var _html = '<option></option>';
        _html += '<option value="x" style="font-size: 6px;" disabled></option>';

        var id_condicion = $("#registro_condicion").val();

        $("#registro_tipocarga").html('');

        $.post( "apis/backend.php", { accion: "get_ListaTipoCarga", id_condicion: id_condicion }, 
          function( data ) {
            if(data.estado == 1){
              $.each( data.registros, function( key, val ) {
                _html += '<option value="' + val.Id + '">' + val.descripcion + '</option>';

                _html += '<option value="x" style="font-size: 6px;" disabled></option>';
              });
            }
            else{
              // alert("No se encontraron resultados.");
            }

            $("#registro_tipocarga").html(_html);

          }, "json");

       	// Seteando la Zona de Origen
       		$("#registro_zonaorigen").val('');
       		$("#registro_zonaorigen").trigger('change');

       		// Max (10/07/2023): Miguel Ríos indicó que este dato no es necesario registrarlo aquí, se registrará en balanza.
       		// if (id_condicion == 1){
       		// 	$("#div_zonaorigen").show();
       		// }
       		// else{
       		// 	$("#div_zonaorigen").hide();
       		// }
    	}

    	function f_LoadListaZonaOrigen(_id_zonaorigen){
    		var _html = '<option></option>';
        _html += '<option value="x" style="font-size: 6px;" disabled></option>';

        $("#registro_zonaorigen").html('');

        $.post( "apis/backend.php", { accion: "get_ListaZonaOrigen" }, 
          function( data ) {
            if(data.estado == 1){
              $.each( data.registros, function( key, val ) {
                _html += '<option value="' + val.Id + '" ' + ((_id_zonaorigen > 0) ? ((_id_zonaorigen == val.Id) ? 'selected' : '') : '') + '>' + val.descripcion.toUpperCase() + '</option>';

                _html += '<option value="x" style="font-size: 6px;" disabled></option>';
              });
            }
            else{
              // alert("No se encontraron resultados.");
            }

            $("#registro_zonaorigen").html(_html);

          }, "json");
    	};

    	function f_GetListaTipoDocumento(_is_juridico){
				var _html = '<option selected value="">Elija una opción...</option>';
				_html += '<option value="x" style="font-size: 6px;" disabled></option>';

				if (_is_juridico == 0){
					if ($("#cliente_tipocliente").val() == 2){
						_is_juridico = 1;
					}
				}

				$.post( "apis/backend.php", { accion: "get_listatipodocumento" }, 
					function( data ) {
						if(data.estado == 1){
							$.each( data.res, function( key, val ) {
								_html += '<option value="' + val.Id + '" ' + ((_is_juridico == 1) ? ((val.Id == 2) ? 'selected' : '') : ((val.Id == 1) ? 'selected' : '')) + '>' + val.descripcion + '</option>';
								_html += '<option value="x" style="font-size: 6px;" disabled></option>';
							});

							$("#cliente_tipodocumento").html(_html);
						}
						else{
							$("#cliente_tipodocumento").html('');
						}

					}, "json");
			}

			function f_LoadResultados(){
				var _html = '';

        var fecha_inicio = $("#fecha_inicio").val();
        var fecha_fin = $("#fecha_fin").val();
        var filtro_condicioningreso = $("#filtro_condicioningreso").val();
        var filtro_transportista = $("#filtro_transportista").val();
        var filtro_placa = $("#filtro_placa").val();
        var filtro_lote = $("#filtro_lote").val();
        var filtro_planta = $("#filtro_plantas").val();

        f_LoadingResumen(1);

        $("#tbl_detalle").html('');

        $.post( "apis/backend.php", { accion: "get_ListaResumenBalanza", fecha_inicio: fecha_inicio, fecha_fin: fecha_fin, filtro_condicioningreso: filtro_condicioningreso, filtro_transportista: filtro_transportista, filtro_placa: filtro_placa, filtro_lote: filtro_lote, filtro_planta: filtro_planta },
          function( data ) {
            if(data.estado == 1){
              $("#tbl_detalle").html(data.html);

              // Carga el dropdown de Empresitas con la lista única devuelta por el backend
              if ($.isArray(data.arr_empresitas)){
                f_PopulateFiltroEmpresitas(data.arr_empresitas);
              }
              else{
                f_PopulateFiltroEmpresitas([]);
              }

              // Aplica el filtro de Empresitas si hay uno seleccionado previamente
              f_AplicarFiltroEmpresitas();
            }

            f_LoadingResumen(0);

          }, "json");
    	};

    	function f_EditFechaBalanza(id_registro, tipo_condicion, campo, valor_actual) {
			// campo: 'inicial' o 'final'
			$("#ef_id_registro").val(id_registro);
			$("#ef_tipo_condicion").val(tipo_condicion);
			$("#ef_campo").val(campo);
			$("#ef_motivo").val('');

			// Formato datetime-local: YYYY-MM-DDTHH:MM:SS
			var fechahora_formateada = '';
			if (valor_actual && valor_actual.trim().length > 0) {
				fechahora_formateada = valor_actual.trim().replace(' ', 'T');
			}
			$("#ef_fechahora").val(fechahora_formateada);

			var titulo = (campo === 'inicial') ? 'Editar Fecha/Hora Pesaje Inicial' : 'Editar Fecha/Hora Pesaje Final';
			$("#modal_editFechaBalanzaLabel").text(titulo);

			f_OpenModal('modal_editFechaBalanza');
		}

		function f_ActualizarBotonLogCambios(id_registro, cambios_log_str) {
			if (!cambios_log_str || cambios_log_str.length === 0) return;
			var $btn = $("#btn_logcambios_" + id_registro);
			if ($btn.length > 0) {
				$btn.attr("data-logs", cambios_log_str).show();
			} else {
				var $tdLote = $("#td_lote_" + id_registro);
				if ($tdLote.length > 0) {
					var $newBtn = $('<i id="btn_logcambios_' + id_registro + '" class="bi bi-clock-history text-dark bg-light rounded" style="padding: 4px; cursor: pointer; margin-left: 6px; -webkit-text-stroke: 0.5px currentColor; display: inline-flex; align-items: center; justify-content: center;" onclick="f_VerLogCambios(this)" title="Ver Historial de Cambios"></i>');
					$newBtn.attr("data-logs", cambios_log_str);
					$tdLote.append($newBtn);
				}
			}
		}

		// ---------------------------------------------------------------------------------------
		// Operador de Balanza
		//
		// Abre el modal para cambiar el operador de balanza de un lote de Recepcion o Despacho de
		// Mineral. La lista de operadores la carga el backend (get_ResumenBalanza_ListaOperadores) y
		// el motivo es obligatorio.
		// ---------------------------------------------------------------------------------------
		function f_EditOperadorBalanza(id_registro, tipo_condicion, usuario_actual){
			$("#eo_id_registro").val(id_registro);
			$("#eo_tipo_condicion").val(tipo_condicion);
			$("#eo_usuario_actual").val(usuario_actual || '');
			$("#eo_motivo").val('');
			$("#eo_operador").html('<option value="">Cargando...</option>');

			f_OpenModal('modal_editOperadorBalanza');

			$.post("apis/backend.php", { accion: "get_ResumenBalanza_ListaOperadores", usuario_actual: usuario_actual || '' }, function(data){
				if (data.estado == 1){
					$("#eo_operador").html(data.html);
				} else {
					$("#eo_operador").html('<option value="">No hay operadores disponibles</option>');
					alert("No se pudo cargar la lista de operadores de balanza.");
				}
			}, "json");
		}

		function f_GrabarOperadorBalanza(){
			var id_registro    = $("#eo_id_registro").val();
			var tipo_condicion = $("#eo_tipo_condicion").val();
			var operador       = $("#eo_operador").val();
			var motivo         = $("#eo_motivo").val().trim();

			if (!operador || operador.trim().length === 0){
				alert("Debe seleccionar el operador de balanza.");
				$("#eo_operador").focus();

				return;
			}

			if (motivo.length === 0){
				alert("Debe indicar el motivo de la modificación.");
				$("#eo_motivo").focus();

				return;
			}

			$.post("apis/backend.php", {
				accion: "grabar_EditOperadorBalanza",
				id_registro: id_registro,
				tipo_condicion: tipo_condicion,
				operador: operador,
				motivo: motivo
			}, function(data){
				if (data.estado == 1){
					f_cerrarModal('modal_editOperadorBalanza');

					// Actualiza el nombre del operador en la grilla
					if (data.operador_nombre && data.operador_nombre.length > 0){
						$("#lbl_operador_" + id_registro).text(data.operador_nombre);
					}

					// Actualiza el botón de Historial de Cambios con el log devuelto
					if (data.cambios_log && data.cambios_log.length > 0){
						f_ActualizarBotonLogCambios(id_registro, data.cambios_log);
					}

					if (data.mensaje && data.mensaje.length > 0){
						alert(data.mensaje);
					}
				} else {
					alert((typeof data.mensaje === 'string' && data.mensaje.length > 0) ? data.mensaje : "Ocurrió un error al guardar los datos.");
				}
			}, "json");
		}

		// ---------------------------------------------------------------------------------------
		// Tipo de Carga (Segundo Tramo / Despacho de Mineral)
		//
		// El tipo de carga de los lotes despachados (2do tramo) vive en
		// despachos_segundotramo_distribucion_lotes.id_tipocarga. La lista habilitada para este
		// tramo es la de tbconfig_tipocarga con despachos_distribucionlotes = 1 (Granel / Big bag).
		//
		// Cuando el tipo de carga es "Big bag" es obligatorio indicar la cantidad de bigbags y,
		// en todos los casos, el motivo del cambio.
		// ---------------------------------------------------------------------------------------
		function f_EditTipoCargaSegundoTramo(id_registro, id_tipocarga_actual, num_bigbag_actual){
			$("#tc_id_registro").val(id_registro);
			$("#tc_motivo").val('');
			$("#tc_numbigbag").val((num_bigbag_actual === null || num_bigbag_actual === undefined) ? '' : num_bigbag_actual);
			$("#tc_tipocarga").html('<option value="">Cargando...</option>');
			$("#tc_div_numbigbag").hide();

			f_OpenModal('modal_editTipoCargaSegundoTramo');

			$.post("apis/backend.php", { accion: "get_ResumenBalanza_ListaTipoCargaSegundoTramo" }, function(data){
				if (data.estado == 1){
					$("#tc_tipocarga").html(data.html);
					$("#tc_tipocarga").val(String(id_tipocarga_actual));
					$("#tc_id_bigbag").val(data.id_bigbag);
					$("#tc_lote").val($("#lbl_text_7_" + id_registro).text());

					f_ShowCantidadBigbag();
				} else {
					$("#tc_tipocarga").html('<option value="">No hay tipos de carga disponibles</option>');
					alert("No se pudo cargar la lista de tipos de carga.");
				}
			}, "json");
		}

		// Muestra / oculta el campo de cantidad de bigbags segun el tipo de carga elegido.
		function f_ShowCantidadBigbag(){
			var id_tipocarga = $("#tc_tipocarga").val();
			var id_bigbag    = $("#tc_id_bigbag").val();

			if ((id_bigbag !== undefined) && (id_bigbag !== null) && (String(id_bigbag).length > 0)
					&& (String(id_tipocarga) === String(id_bigbag))){
				$("#tc_div_numbigbag").show();
			} else {
				$("#tc_div_numbigbag").hide();
				$("#tc_numbigbag").val('');
			}
		}

		function f_GrabarTipoCargaSegundoTramo(){
			var id_registro  = $("#tc_id_registro").val();
			var id_tipocarga = $("#tc_tipocarga").val();
			var id_bigbag    = $("#tc_id_bigbag").val();
			var num_bigbag   = $("#tc_numbigbag").val();
			var motivo       = $("#tc_motivo").val().trim();

			if ((id_tipocarga === undefined) || (id_tipocarga === null) || (id_tipocarga.length === 0)){
				alert("Debe seleccionar el tipo de carga.");
				$("#tc_tipocarga").focus();

				return;
			}

			// La cantidad de bigbags solo se exige cuando el tipo de carga es "Big bag".
			if ((id_bigbag !== undefined) && (id_bigbag !== null) && (String(id_bigbag).length > 0)
					&& (String(id_tipocarga) === String(id_bigbag))){
				if ((num_bigbag === undefined) || (num_bigbag === null) || (String(num_bigbag).trim().length === 0)
						|| (parseInt(num_bigbag, 10) <= 0)){
					alert("Debe indicar la cantidad de bigbags del lote.");
					$("#tc_numbigbag").focus();

					return;
				}
			}

			if (motivo.length === 0){
				alert("Debe indicar el motivo de la modificación.");
				$("#tc_motivo").focus();

				return;
			}

			$.post("apis/backend.php", {
				accion: "grabar_EditTipoCargaSegundoTramo",
				id_registro: id_registro,
				id_tipocarga: id_tipocarga,
				num_bigbag: num_bigbag,
				motivo: motivo
			}, function(data){
				if (data.estado == 1){
					f_cerrarModal('modal_editTipoCargaSegundoTramo');

					// Actualiza el texto de la celda (incluye el "| N" cuando es Big bag).
					if (data.tipo_carga_texto && data.tipo_carga_texto.length > 0){
						$("#lbl_text_7_" + id_registro).text(data.tipo_carga_texto);
					}

					// Actualiza / crea el relojito con el historial de cambios DEL TIPO DE CARGA.
					if (data.cambios_log_tipocarga && data.cambios_log_tipocarga.length > 0){
						f_ActualizarBotonLogTipoCarga(id_registro, data.cambios_log_tipocarga);
					}

					if (data.mensaje && data.mensaje.length > 0){
						alert(data.mensaje);
					}
				} else {
					alert((typeof data.mensaje === 'string' && data.mensaje.length > 0) ? data.mensaje : "Ocurrió un error al momento de grabar los datos.");
				}
			}, "json");
		}

		// Crea o actualiza el relojito del historial de cambios del Tipo de Carga (celda Tipo Carga).
		function f_ActualizarBotonLogTipoCarga(id_registro, logs_json){
			var $btn = $("#btn_logtipocarga_" + id_registro);

			if ($btn.length > 0){
				$btn.attr("data-logs", logs_json);
			} else {
				var $newBtn = $('<i></i>');

				$newBtn.attr('id', 'btn_logtipocarga_' + id_registro);
				$newBtn.addClass('bi bi-clock-history text-dark bg-light rounded');
				$newBtn.attr('style', 'padding: 4px; cursor: pointer; margin-left: 6px; -webkit-text-stroke: 0.5px currentColor; display: inline-flex; align-items: center; justify-content: center;');
				$newBtn.attr('data-logs', logs_json);
				$newBtn.attr('data-campo', 'Tipo de Carga');
				$newBtn.attr('onclick', 'f_VerLogCambios(this)');
				$newBtn.attr('title', 'Ver Historial de Cambios del Tipo de Carga');

				$("#lbl_text_7_" + id_registro).after($newBtn);
			}
		}

		function f_GrabarFechaBalanza() {
			var id_registro    = $("#ef_id_registro").val();
			var tipo_condicion = $("#ef_tipo_condicion").val();
			var campo          = $("#ef_campo").val();
			var motivo         = $("#ef_motivo").val().trim();
			var fechahora      = $("#ef_fechahora").val();

			if (fechahora.trim().length === 0) {
				alert("Debe seleccionar una fecha y hora.");
				return;
			}

			if (motivo.length === 0) {
				alert("Debe indicar el motivo de la modificación.");
				return;
			}

			// Convertir de YYYY-MM-DDTHH:MM:SS a YYYY-MM-DD HH:MM:SS
			var valor = fechahora.replace('T', ' ');

			var accion = (campo === 'inicial') ? 'grabar_EditFechaPesoinicial' : 'grabar_EditFechaPesofinal';

			$.post("apis/backend.php", {
				accion: accion,
				id_registro: id_registro,
				tipo_condicion: tipo_condicion,
				valor: valor,
				motivo: motivo
			}, function(data) {
				if (data.estado == 1) {
					f_cerrarModal('modal_editFechaBalanza');

					var fechahora_mostrar = data.fechahora || valor;

					if (campo === 'inicial') {
						$("#lbl_fechainicial_" + id_registro).text(fechahora_mostrar).css("color", "");
						$("#btn_editfechainicial_" + id_registro).attr("onclick", "f_EditFechaBalanza(" + id_registro + ", " + tipo_condicion + ", 'inicial', '" + fechahora_mostrar + "')");
					} else {
						$("#lbl_fechafinal_" + id_registro).text(fechahora_mostrar).css("color", "");
						$("#btn_editfechafinal_" + id_registro).attr("onclick", "f_EditFechaBalanza(" + id_registro + ", " + tipo_condicion + ", 'final', '" + fechahora_mostrar + "')");
					}

					// Actualizar el botón de log de cambios si se devolvió
					if (data.cambios_log && data.cambios_log.length > 0) {
						f_ActualizarBotonLogCambios(id_registro, data.cambios_log);
					}

					// El backend avisa cuando la fecha y hora ingresada es igual a la que ya tenia el
					// lote: en ese caso no se registro nada en el historial de cambios.
					if (data.mensaje && data.mensaje.length > 0) {
						alert(data.mensaje);
					}
				} else {
					alert((typeof data.mensaje === 'string' && data.mensaje.length > 0) ? data.mensaje : "Ocurrió un error al guardar los datos.");
				}
			}, "json");
		}

		function f_EscapeHtml(_texto){
			if (_texto === null || typeof _texto === 'undefined'){
				return '';
			}

			return String(_texto).replace(/&/g, '&amp;')
							   .replace(/</g, '&lt;')
							   .replace(/>/g, '&gt;')
							   .replace(/"/g, '&quot;')
							   .replace(/'/g, '&#39;');
		}

		function f_VerLogCambios(elem) {
			var rawLogs = $(elem).attr('data-logs');
			if (!rawLogs) return;
			
			try {
				var logs = JSON.parse(rawLogs);
				if (!Array.isArray(logs) || logs.length === 0) return;
				
				var html = '';
				for (var i = logs.length - 1; i >= 0; i--) {
					var log = logs[i];
					
					// Los valores del cambios_log son texto libre tipeado por el usuario (p.ej. el motivo
					// de la limpieza de pesos o de la corrección de una fecha), por eso se escapan
					// antes de inyectarlos como HTML.
					var valAnterior = f_EscapeHtml(log.valor_anterior) || '(Vacío)';
					var valResultante = f_EscapeHtml(log.valor_resultante) || '(Vacío)';
					var usuario = f_EscapeHtml(log.usuario) || 'Desconocido';
					var motivo = f_EscapeHtml(log.motivo) || 'No especificado';
var descripcion = f_EscapeHtml(log.descripcion) || 'Modificación';
 					
					html += '<div style="position: relative;' + ((i === 0) ? '' : ' margin-bottom: 10px;') + '">';
					html += '  <span style="position: absolute; left: -20px; top: 11px; width: 9px; height: 9px; border-radius: 50%; background-color: #ffc107; border: 2px solid #fff; box-shadow: 0 0 0 2px #ffc107;"></span>';
					html += '  <div style="background-color: #fff; padding: 7px 10px; border-radius: 6px; border: 1px solid #eceff1; border-left: 3px solid #ffc107;">';
					html += '    <div class="d-flex justify-content-between align-items-center gap-2">';
					html += '      <span style="font-weight: 600; color: #495057; font-size: 16px; line-height: 1.2;">' + descripcion + '</span>';
					html += '      <span class="badge bg-light text-dark text-truncate" style="font-size: 11px; font-weight: 600; border: 1px solid #dee2e6; max-width: 140px;" title="' + usuario + '"><i class="bi bi-person-fill text-muted"></i> ' + usuario + '</span>';
					html += '    </div>';
					html += '    <div class="d-flex align-items-center gap-1 mt-1" style="font-size: 16px; background-color: #f8f9fa; border-radius: 4px; padding: 3px 6px;">';
					html += '      <span style="color: #868e96; text-decoration: line-through; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 38%;" title="' + valAnterior + '">' + valAnterior + '</span>';
					html += '      <i class="bi bi-arrow-right" style="font-size: 16px; color: #adb5bd; flex: 0 0 auto;"></i>';
					html += '      <span style="color: #198754; font-weight: 600; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 42%;" title="' + valResultante + '">' + valResultante + '</span>';
					html += '    </div>';
					html += '    <div class="mt-1" style="font-size: 16px; color: #6c757d; line-height: 1.3;">';
					html += '      <i class="bi bi-chat-left-text-fill text-muted" style="font-size: 16px;"></i> <span style="font-style: italic; white-space: pre-wrap; word-break: break-word;">' + motivo + '</span>';
					html += '    </div>';
					html += '  </div>';
					html += '</div>';
				}
			
				$("#log_cambios_count").text(logs.length + (logs.length == 1 ? ' cambio' : ' cambios'));

				// Si el relojito corresponde a un campo especifico (por ejemplo "Tipo de Carga"), se
				// muestra el nombre del campo en el encabezado del modal.
				var campo = $(elem).attr('data-campo');

				if (campo && campo.length > 0){
					$("#log_cambios_campo").text(campo).show();
				} else {
					$("#log_cambios_campo").hide().text('');
				}

				$("#timeline_items_list").html(html);
				f_OpenModal('modal_verLogCambios');
				
			} catch(e) {
				console.error(e);
				alert("Ocurrió un error al cargar el historial de cambios.");
			}
		}

    	function f_AdminRecepcion(){
        f_OpenModal('modal_addrecepcion');

        $("#hd_idregistro").val(0);
				$("#hd_modograbar").val('N');

	    	$("#registro_placa1").val('');
        $("#registro_placa2").val('');

        $("#registro_transportista").val('');
        $("#registro_transportista").trigger('change');

        $("#registro_tipovehiculo").val('');
        $("#registro_tipovehiculo").trigger('change');

        $("#registro_conductor").val('');
        $("#registro_conductor").trigger('change');

        $("#registro_tipocarga").val('');
        $("#registro_tipocarga").trigger('change');

        $("#registro_zonaorigen").val('');
        $("#registro_zonaorigen").trigger('change');

        $("#registro_observacion").val('');
        $("#chk_vehiculoparticular").prop('checked', false);

        $("#tbl_acompanantes").html('');
        $("#tbl_imagenes").html('');

        $("#div_recepcion1").css('display', 'block');
        $("#div_recepcion2").css('display', 'none');
				$("#div_recepcion3").css('display', 'none');

				$("#btn_Regresar_2").hide();
  			$("#btn_Regresar_3").hide();

  			$("#btn_Next_1").show();
  			$("#btn_Next_2").hide();
      	$("#btn_ConfirmarAcompanantes").hide();

        f_LoadingGrabarIngreso(0);
    	}

    	function f_AddTransportista(){
    		// Definiendo título de ventana e Inicilizando controles de tipo texto
          var tipo = "N";
          var titulo = "Nuevo Transportista";

		    // Colocando el título a la pantalla
	        $("#modal_addclienteLabel").html(titulo);

		    // Identificando el tipo de grabación
	        $("#hd_modograbar").val(tipo);

		    // Cargando datos
	        f_OpenModal('modal_addcliente');

		    	$("#hd_idcliente").val(0);
          $("#cliente_condicion").val(2);
	        $("#cliente_tipocliente").val('');
	        $("#cliente_tipodocumento").val('');
	        $("#cliente_documento").val('');
	        $("#cliente_razonsocial").val('');
	        $("#cliente_telefono1").val('');
	        $("#cliente_telefono2").val('');
	        $("#cliente_correo").val('');
	        $("#cliente_direccion").val('');
    	}

    	function f_GetInfoCliente(_id_modulo){
    		var is_ruc = 0;
				var documento = '';

    		if (_id_modulo == 1){
    			is_ruc = (($("#cliente_tipodocumento").val() == 2) ? 1 : 0);
					documento = $("#cliente_documento").val();
    		}
    		
    		if (_id_modulo == 2){
    			is_ruc = 0;
					documento = $("#conductor_dni").val();
    		}
    		
    		if (_id_modulo == 3){
    			is_ruc = 0;
					documento = $("#acompanante_dni").val();
    		}

				var arr_response = '';

				// Limpiando objetos
					if (_id_modulo == 1){
						$("#cliente_razonsocial").val('');
	        	$("#cliente_direccion").val('');
						$("#wt_razonsocial2").hide();
					}

					if (_id_modulo == 2){
						$("#conductor_nombres").val('');
						$("#wt_conductor").hide();
					}

    			if (_id_modulo == 3){
						$("#acompanante_nombres").val('');
						$("#wt_acompanante").hide();
					}

				// Obteniendo información
					if (documento.length == 8 || documento.length == 11){
						if (_id_modulo == 1){
							$("#wt_razonsocial2").show();
						}

						if (_id_modulo == 2){
							$("#wt_conductor").show();
						}

						if (_id_modulo == 3){
							$("#wt_acompanante").show();
						}

						$.post( "apis/backend.php", { accion: "get_infocliente", is_ruc: is_ruc, documento: documento },
	            function( data ) {
	            	if (data.estado == 1){
	            		arr_response = data.res.replace(/"/g, '').replace(/{/g, '').replace(/}/g, '').split(',');

	            		if (is_ruc == 1){
		            		$("#cliente_razonsocial").val(arr_response[0].split(':')[1].trim());
		              	$("#cliente_direccion").val(arr_response[4].split(':')[1].trim());
		            	}
		            	else{
		            		if (_id_modulo == 1){
			            		$("#cliente_razonsocial").val(arr_response[0].split(':')[1].trim());
			              	$("#cliente_direccion").val('');
			              }

			              if (_id_modulo == 2){
			              	$("#conductor_nombres").val(arr_response[0].split(':')[1].trim());
			              }

			              if (_id_modulo == 3){
			              	$("#acompanante_nombres").val(arr_response[0].split(':')[1].trim());
			              }
		            	}
	            	}
	            	else{
	            		if (_id_modulo == 1){
		            		$("#cliente_razonsocial").val('NO ENCONTRADO');
		              	$("#cliente_direccion").val('');
		              }

		              if (_id_modulo == 2){
		              	$("#conductor_nombres").val('NO ENCONTRADO');
		              }

		              if (_id_modulo == 3){
		              	$("#acompanante_nombres").val('NO ENCONTRADO');
		              }
	            	}

	            	if (_id_modulo == 1){
	            		$("#wt_razonsocial2").hide();
	            	}

	            	if (_id_modulo == 2){
	            		$("#wt_conductor").hide();
	            	}

	            	if (_id_modulo == 3){
	            		$("#wt_acompanante").hide();
	            	}

	            }, "json");
					}
			}

    	function f_AddConductor(){
    		// Definiendo título de ventana e Inicilizando controles de tipo texto
          var tipo = "N";
          var titulo = "Nuevo Conductor";

		    // Colocando el título a la pantalla
	        $("#modal_addconductorLabel").html(titulo);

		    // Identificando el tipo de grabación

		    // Cargando datos
	        f_OpenModal('modal_addconductor');

		    	$("#conductor_dni").val('');
          $("#conductor_nombres").val('');
    	}

    	function f_AddZonaOrigen(){
    		// Definiendo título de ventana e Inicilizando controles de tipo texto
          var tipo = "N";
          var titulo = "Nueva Zona de Origen";

		    // Colocando el título a la pantalla
	        $("#modal_addzonaorigenLabel").html(titulo);

		    // Identificando el tipo de grabación

		    // Cargando datos
	        f_OpenModal('modal_addzonaorigen');

		    	$("#zona_origen").val('');
    	}

    	function f_GrabarRecepcion_Next(_id_div){
    		if (_id_div == 1){
					// Recupera variables
						var registro_condicion = $("#registro_condicion").val();
						var registro_placa = f_CleanInjection($("#registro_placa1").val()) + '-' + f_CleanInjection($("#registro_placa2").val());
						var registro_transportista = $("#registro_transportista").val();
						var registro_tipovehiculo = $("#registro_tipovehiculo").val().split('|')[0];
						var tiene_carreta = $("#registro_tipovehiculo").val().split('|')[1];
						var registro_placa2 = f_CleanInjection($("#registro_placa1_2").val()) + '-' + f_CleanInjection($("#registro_placa2_2").val());
						var registro_conductor = $("#registro_conductor").val();
						var registro_tipocarga = $("#registro_tipocarga").val();
						var registro_zonaorigen = $("#registro_zonaorigen").val();
						var registro_observacion = f_CleanInjection($("#registro_observacion").val());

					// Validando datos
	          if (registro_condicion == null){
	            alert("Debe seleccionar la Condición de Ingreso.");

	            return;
	          }
	          if (registro_condicion.length == 0){
	            alert("Debe seleccionar la Condición de Ingreso.");

	            return;
	          }

						if ($("#registro_placa1").val() == null){
	            alert("La Placa 1 ingresada no es válida.");

	            return;
	          }
	          if ($("#registro_placa1").val().length == 0){
	            alert("La Placa 1 ingresada no es válida.");

	            return;
	          }
	          if ($("#registro_placa2").val() == null){
	            alert("La Placa 1 ingresada no es válida.");

	            return;
	          }
	          if ($("#registro_placa2").val().length == 0){
	            alert("La Placa 1 ingresada no es válida.");

	            return;
	          }

	          if (registro_transportista == null){
	            alert("Debe seleccionar el Transportista.");

	            return;
	          }
	          if (registro_transportista.length == 0){
	            alert("Debe seleccionar el Transportista.");

	            return;
	          }

	          if (registro_tipovehiculo == null){
	            alert("Debe seleccionar el Tipo de Vehículo.");

	            return;
	          }
	          if (registro_tipovehiculo.length == 0){
	            alert("Debe seleccionar el Tipo de Vehículo.");

	            return;
	          }

	          if (tiene_carreta == 1){
	          	if ($("#registro_placa1_2").val() == null){
		            alert("La Placa 2 ingresada no es válida.");

		            return;
		          }
		          if ($("#registro_placa1_2").val().length == 0){
		            alert("La Placa 2 ingresada no es válida.");

		            return;
		          }
		          if ($("#registro_placa2_2").val() == null){
		            alert("La Placa 2 ingresada no es válida.");

		            return;
		          }
		          if ($("#registro_placa2_2").val().length == 0){
		            alert("La Placa 2 ingresada no es válida.");

		            return;
		          }
	          }
	          else{
	          	registro_placa2 = '';
	          }

	          if (registro_conductor == null){
	            alert("Debe seleccionar el Conductor.");

	            return;
	          }
	          if (registro_conductor.length == 0){
	            alert("Debe seleccionar el Conductor.");

	            return;
	          }

	          if (registro_tipocarga == null){
	            alert("Debe seleccionar el Tipo de Carga.");

	            return;
	          }
	          if (registro_tipocarga.length == 0){
	            alert("Debe seleccionar el Tipo de Carga.");

	            return;
	          }

	        // Obtiene total de acompañantes
	          var table = document.getElementById('tbl_acompanantes');
  					var a = table.rows.length

	        // Setea tabla de Acompañantes
	          if (a == 0){
	          	var _html = $("#tbl_acompanantes").html();

		          _html += '<td colspan="6" style="border: solid; border-width: 1px; border-color: #D9D9D9; vertical-align: middle; text-align: center;">';
		          _html += '	<button class="btn btn-primary" type="button" style="color: #ffffff; font-size: 14px; margin-top: -5px;" onclick="f_AddAcompanante();">';
		          _html += '		<b>+ Agregar Acompañante</b>';
		          _html += '	</button>';
		          _html += '</td>';

		          document.getElementById('tbl_acompanantes').insertRow(-1).innerHTML = _html;
	          }

	        // Continuar al siguiente grupo de datos
	          $("#div_recepcion1").hide(500);
	        	$("#div_recepcion2").show(500);
	        	
	        	$("#btn_Regresar_2").show();
	        	$("#btn_Regresar_3").hide();

	        	$("#btn_Next_1").hide();
	        	// $("#btn_Next_2").show();
	        	// $("#btn_ConfirmarAcompanantes").hide();
	        	$("#btn_Next_2").hide();
	        	$("#btn_ConfirmarAcompanantes").show();
        }

        if (_id_div == 2){
        	// Continuar al siguiente grupo de datos
	          $("#div_recepcion2").hide(500);
	        	$("#div_recepcion3").show(500);
	        	
	        	$("#btn_Regresar_2").hide();
	        	$("#btn_Regresar_3").show();

	        	$("#btn_Next_2").hide();
	        	$("#btn_ConfirmarAcompanantes").show();

        	// Obtiene total de Imágenes
	          var table = document.getElementById('tbl_imagenes');
  					var a = table.rows.length

	        // Setea tabla de Acompañantes
	          if (a == 0){
	          	var _html = $("#tbl_imagenes").html();

		          _html += '<td colspan="3" style="border: solid; border-width: 1px; border-color: #D9D9D9; vertical-align: middle; text-align: center;">';
		          _html += '	<button class="btn btn-primary" type="button" style="color: #ffffff; font-size: 14px; margin-top: -5px;" onclick="f_AddImagenes();">';
		          _html += '		<b>+ Agregar Imagen</b>';
		          _html += '	</button>';
		          _html += '</td>';

		          document.getElementById('tbl_imagenes').insertRow(-1).innerHTML = _html;
	          }
        }
      }

    	function f_RegresarRecepcion(_id_div){
    		if (_id_div == 2){
          $("#div_recepcion1").show(500);
        	$("#div_recepcion2").hide(500);
    			
    			$("#btn_Regresar_2").hide();
    			$("#btn_Regresar_3").hide();

    			$("#btn_Next_1").show();
    			$("#btn_Next_2").hide();
        	$("#btn_ConfirmarAcompanantes").hide();
    		}

    		if (_id_div == 3){
          $("#div_recepcion2").show(500);
        	$("#div_recepcion3").hide(500);
    			
    			$("#btn_Regresar_2").show();
    			$("#btn_Regresar_3").hide();

    			$("#btn_Next_2").show();
        	$("#btn_ConfirmarAcompanantes").hide();
    		}
    	}

    	function f_AddAcompanante(){
		    // Cargando datos
	        f_OpenModal('modal_addacompanante');

		    	$("#acompanante_dni").val('');
          $("#acompanante_nombres").val('');
    	}

    	function f_GrabarAcompanante(){
    		// Recupera variables
          var acompanante_dni = f_CleanInjection($("#acompanante_dni").val().trim());
          var acompanante_nombres = f_CleanInjection($("#acompanante_nombres").val());

        // Validando datos
          if (acompanante_dni == null){
            alert("Debe ingresar el N° de DNI del Acompañante.");

            return;
          }
          if (acompanante_dni.length == 0){
            alert("Debe ingresar el N° de DNI del Acompañante.");

            return;
          }

          if (acompanante_nombres == null){
            alert("Debe ingresar los Nombres y Apellidos del Acompañante.");

            return;
          }
          if (acompanante_nombres.length == 0){
            alert("Debe ingresar los Nombres y Apellidos del Acompañante.");

            return;
          }

        // Eliminando la ultima fila (Botón de agregar acompañantes)
          var table = document.getElementById('tbl_acompanantes');
  				var a = table.rows.length

  				table.deleteRow(a - 1);

  			// Obteniendo Id temporal autogenerado
  				var _time = new Date();
	        _time = _time.getHours().toString().padStart(2, '0') + ":" + _time.getMinutes().toString().padStart(2, '0');

	        var tmp_Id = 'tmp-<?php echo $g_date ?>-' + _time;

  			// Agregar nuevo acompañante
	        var _html = '';

  				_html += '<td style="border: solid; border-width: 1px; border-color: #D9D9D9; vertical-align: middle; text-align: center; font-size: 12px;">';
  				_html += '	' + a;
  				_html += '	<input id="tmp_id_' + a + '" type="hidden" value="' + tmp_Id + '_' + a + '">';
  				_html += '</td>';

  				_html += '<td class="del_tr" style="border: solid; border-width: 1px; border-color: #D9D9D9; vertical-align: middle; text-align: center; font-size: 12px;">';
  				_html += '	<label style="border: solid; border-width: 1px; border-color: #D9D9D9; border-radius: 7px; padding-left: 6px; padding-right: 6px; padding-bottom: 1px; background-color: #FF5F5D; color: #ffffff; font-weight: bold; cursor: pointer;">X</label>';
  				_html += '</td>';

  				_html += '<td style="border: solid; border-width: 1px; border-color: #D9D9D9; vertical-align: middle; text-align: center; font-size: 12px;">';
  				_html += '	' + acompanante_dni;
  				_html += '</td>';

  				_html += '<td style="border: solid; border-width: 1px; border-color: #D9D9D9; vertical-align: middle; text-align: center; font-size: 12px;">';
  				_html += '	' + acompanante_nombres;
  				_html += '</td>';

  				_html += '<td style="border: solid; border-width: 1px; border-color: #D9D9D9; vertical-align: middle; text-align: center; font-size: 12px;">';
  				_html += '	<img class="imagen" src="" alt="" style="width: 80px; display: none;" id="img_acompanante_' + a + '" onclick="f_ShowDocumentoAcompanante(this.src, ' + "'" + acompanante_nombres + "', 1" + ');">';
  				_html += '</td>';

          _html += '<td style="border: solid; border-width: 1px; border-color: #D9D9D9; vertical-align: middle; text-align: center; font-size: 12px;">';
          _html += '	<img src="<?php echo $img_camara ?>" style="width: 30px; cursor: pointer;" onclick="f_AddAcompanante_Imagen(' + a + ');">';
          _html += '</td>';

          document.getElementById('tbl_acompanantes').insertRow(-1).innerHTML = _html;

        // Agregar fila para Nuevo Acompañante
          _html = '<td colspan="6" style="border: solid; border-width: 1px; border-color: #D9D9D9; vertical-align: middle; text-align: center;">';
          _html += '	<button class="btn btn-primary" type="button" style="color: #ffffff; font-size: 14px; margin-top: -5px;" onclick="f_AddAcompanante();">';
          _html += '		<b>+ Agregar Acompañante</b>';
          _html += '	</button>';
          _html += '</td>';

          document.getElementById('tbl_acompanantes').insertRow(-1).innerHTML = _html;

        // Cerrando Modal
          f_cerrarModal('modal_addacompanante');
      }

      $(document).on('click', '.del_tr', function (event) {
	      event.preventDefault();

	      $(this).closest('tr').remove();

	      // Obtiene total de Acompañantes
		      var table = document.getElementById('tbl_acompanantes');
	  			var _rows = table.rows.length - 1;

	      // Reinicia los contadores
	      	var x = 1;

	      	$("#tbl_acompanantes tr").each(function () {
	      		if (x <= _rows){
	          	$(this).find("td").eq(0).html(x);
	      		}

	          x ++;
	        });
	    });

      $(document).on('click', '.del_tr2', function (event) {
	      event.preventDefault();

	      $(this).closest('tr').remove();

	      // Obtiene total de Imágenes
		      var table = document.getElementById('tbl_imagenes');
	  			var _rows = table.rows.length - 1;

	      // Reinicia los contadores
	      	var x = 1;

	      	$("#tbl_imagenes tr").each(function () {
	      		if (x <= _rows){
	          	$(this).find("td").eq(0).html(x);
	          }

	          x ++;
	        });
	    });

	    function f_AddAcompanante_Imagen(_id_row){
			  var input = document.createElement('input');
			  input.type = 'file';
			  input.accept = 'image/*';
			  input.onchange = function(event) {
			    var file = event.target.files[0];
			    var reader = new FileReader();
			    reader.onload = function(e) {
			      var imagen = document.getElementById('img_acompanante_' + _id_row);
			      imagen.src = e.target.result;
			    };
			    reader.readAsDataURL(file);
			  };
			  input.click();

			  $("#img_acompanante_" + _id_row).show();
	    }

	    function f_ShowDocumentoAcompanante(_id_img, _nombres, _is_local){
		    // Colocando el título a la pantalla
	        $("#modal_showdocumentoacompananteLabel").html(_nombres);

	      // Limpiando objeto img
	        $("#img_documentoacompanante").attr('src', '');

	      // Obtiene el SRC si lo tuviera
	        if (_is_local == 1){
	        	// Cargando Imagen
			        var modalImg = document.getElementById('img_documentoacompanante');
			        modalImg.src = _id_img;
	        }
	        else{
	        	var _src = '';

		        f_LoadingDocumentoAcompanante(1);

		        $.post( "apis/backend.php", { accion: "get_ControlIngreso_AcompanantesSRC", id_img: _id_img }, 
		          function( data ) {
		            if(data.estado == 1){
		            	_src = data.src;
		            }

		            // Cargando Imagen
					        var modalImg = document.getElementById('img_documentoacompanante');
					        modalImg.src = _src;

					      f_LoadingDocumentoAcompanante(0);
		          });
	        }

	      // Abre modal
	      	f_OpenModal('modal_showdocumentoacompanante');
	    }

	    function f_AddImagenes(){
	    	// Eliminando la ultima fila (Botón de agregar imágenes)
          var table = document.getElementById('tbl_imagenes');
  				var a = table.rows.length

  				table.deleteRow(a - 1);

  			// Obteniendo Id temporal autogenerado
  				var _time = new Date();
	        _time = _time.getHours().toString().padStart(2, '0') + ":" + _time.getMinutes().toString().padStart(2, '0');

	        var tmp_Id = 'tmp_imagenes-<?php echo $g_date ?>-' + _time;

	    	// Agrega fila de imágenes
	        var _html = '';

					_html += '<td style="border: solid; border-width: 1px; border-color: #D9D9D9; vertical-align: middle; text-align: center; font-size: 12px; width: 30px;">';
					_html += '	' + a;
					_html += '	<input id="tmp_imagenes_id_' + a + '" type="hidden" value="' + tmp_Id + '_' + a + '">';
					_html += '</td>';

					_html += '<td class="del_tr2" style="border: solid; border-width: 1px; border-color: #D9D9D9; vertical-align: middle; text-align: center; font-size: 12px; width: 30px;">';
					_html += '	<label style="border: solid; border-width: 1px; border-color: #D9D9D9; border-radius: 7px; padding-left: 6px; padding-right: 6px; padding-bottom: 1px; background-color: #FF5F5D; color: #ffffff; font-weight: bold; cursor: pointer;">X</label>';
					_html += '</td>';

					_html += '<td style="border: solid; border-width: 1px; border-color: #D9D9D9; vertical-align: middle; text-align: center; font-size: 12px;">';
					_html += '	<img class="imagen" src="" alt="" style="width: 80px; display: none;" id="img_imagenes_' + a + '" onclick="f_ShowImagenes(this.src, 1);">';
					_html += '</td>';

	        document.getElementById('tbl_imagenes').insertRow(-1).innerHTML = _html;

	      // Agregar fila para Nuevo Acompañante
	        _html = '<td colspan="3" style="border: solid; border-width: 1px; border-color: #D9D9D9; vertical-align: middle; text-align: center;">';
	        _html += '	<button class="btn btn-primary" type="button" style="color: #ffffff; font-size: 14px; margin-top: -5px;" onclick="f_AddImagenes();">';
          _html += '		<b>+ Agregar Imagen</b>';
	        _html += '	</button>';
	        _html += '</td>';

	        document.getElementById('tbl_imagenes').insertRow(-1).innerHTML = _html;

        // Agrega la imagen a la tabla
				  var input = document.createElement('input');
				  input.type = 'file';
				  input.accept = 'image/*';
				  input.onchange = function(event) {
				    var file = event.target.files[0];
				    var reader = new FileReader();
				    reader.onload = function(e) {
				      var imagen = document.getElementById('img_imagenes_' + a);
				      imagen.src = e.target.result;
				    };
				    reader.readAsDataURL(file);
				  };
				  input.click();

				  $("#img_imagenes_" + a).show();
	    }

	    function f_ShowImagenes(_id_img, _is_local, _item){
	    	// Colocando el título a la pantalla
	        $("#modal_showimagenesLabel").html('Imagen: ' + _item);

	      // Limpiando objeto img
	        $("#img_imagenes").attr('src', '');

		    // Cargando datos
		    	if (_is_local == 1){
		        var modalImg = document.getElementById('img_imagenes');
		        modalImg.src = _id_img;
	        }
	        else{
	        	var _src = '';

	        	f_LoadingImagenes(1);

	        	$.post( "apis/backend.php", { accion: "get_ControlIngreso_ImagenesSRC", id_img: _id_img }, 
		          function( data ) {
		            if(data.estado == 1){
		            	_src = data.src;
		            }

		            // Cargando Imagen
					        var modalImg = document.getElementById('img_imagenes');
		        			modalImg.src = _src;

					      f_LoadingImagenes(0);
		          });
	        }

	      // Abre modal
	      	f_OpenModal('modal_showimagenes');
	    }

	    function f_RegistroSalida(_id_registro){
	    	$("#hd_idregistrosalida").val(_id_registro);

	    	$("#salida_estado").val('');
	    	$("#salida_observacion").val('');

	    	// Cargando datos de acompañantes
	    		f_LoadingSalidaAcompanantes(1);

	    		$("#tbl_acompanantes_salida").html('');

	    		$.post( "apis/backend.php", { accion: "get_ListaAcompanantes", id_registro: _id_registro }, 
	          function( data ) {
	            if(data.estado == 1){
	              $("#tbl_acompanantes_salida").html(data.html);
	            }

	            f_LoadingSalidaAcompanantes(0);

	          }, "json");

      	f_OpenModal('modal_registrosalida');
	    }

	    function f_TieneCarreta(){
	    	$("#registro_placa1_2").val('');
	    	$("#registro_placa2_2").val('');

	    	if ($("#registro_tipovehiculo").val().trim().length == 0){
	    		$("#div_placa2").hide();
	    	}
	    	else{
	    		var tiene_carreta = $("#registro_tipovehiculo").val().split('|')[1];

		    	if (tiene_carreta == 0){
		    		$("#div_placa2").hide();
		    	}
		    	else{
		    		$("#div_placa2").show();
		    	}
	    	}
	    }

    	function f_ShowInformacion(_id_registro){
        f_OpenModal('modal_showinfo');

        f_LoadingShowInfo(1);

        // Limpiando objetos
        	$("#info_ingreso").val('');
					$("#info_condicion").val('');
					$("#info_placa1").val('');
					$("#info_transportista_documento").val('');
					$("#info_transportista").val('');
					$("#info_tipovehiculo").val('');
					$("#info_placa2").val('');
					$("#info_conductor").val('');
					$("#info_tipocarga").val('');
					$("#info_zonaorigen").val('');
					$("#info_zonaorigen").val('');
					$("#info_observacion").val('');
					$("#chk_tienevehiculoparticular").prop('checked', false);

					$("#tbl_infosalidas").html('');
					$("#tbl_infoacompanantes").html('');
					$("#tbl_infoimagenes").html('');

        // Cargando datos
        	$.post( "apis/backend.php", { accion: "get_ListaIngresoUnidades_Info", id_registro: _id_registro }, 
	          function( data ) {
	            if(data.estado == 1){
	              $.each( data.res, function( key, val ) {
	              	// Título de Ventana
	              		$("#modal_showinfoLabel").html(val.placa);
	              	// Llenando los datos principales
	              		$("#info_ingreso").val(val.dFechaIngreso + ' ' + val.dhoraingresoPlanta);
	              		$("#info_condicion").val(val.CLIENTE_CONDICION);
	              		$("#info_placa1").val(val.placa);
	              		$("#info_transportista_documento").val(val.documento);
	              		$("#info_transportista").val(val.TRANSPORTISTA);
	              		$("#info_tipovehiculo").val(val.TIPO_VEHICULO);

	              		if (val.tiene_carreta == 1){
	              			$("#div_placa2_info").show();

	              			$("#info_placa2").val(val.placa2);
	              		}
	              		else{
	              			$("#div_placa2_info").hide();
	              		}

	              		$("#info_conductor").val(val.CONDUCTOR);
	              		$("#info_tipocarga").val(val.TIPO_CARGA);

	              		// if (val.id_tipoingresounidad == 1){
	              		// 	$("#div_zonaorigen_info").show();

	              		// 	$("#info_zonaorigen").val(val.ZONA_ORIGEN);
	              		// }
	              		// else{
	              		// 	$("#div_zonaorigen_info").hide();
	              		// }

	              		$("#info_observacion").val(val.cNotas);
	              		$("#chk_tienevehiculoparticular").prop('checked', ((val.tiene_vehiculoparticular == 1) ? true : false));
	              });

	              // Llenando la Salida
              		$("#tbl_infosalidas").html(data.html_salida);

              	// Llenando Acompañantes
              		$("#tbl_infoacompanantes").html(data.html_acompanantes);

              	// Llenando Imágenes
              		$("#tbl_infoimagenes").html(data.html_imagenes);
	            }

	            f_LoadingShowInfo(0);

	          }, "json");
    	}

    	function f_ExportToExcel(){
        // Obteniendo filtros
        	var fecha_inicio = $("#fecha_inicio").val();
	        var fecha_fin = $("#fecha_fin").val();
	        var filtro_condicioningreso = $("#filtro_condicioningreso").val();
	        var filtro_transportista = $("#filtro_transportista").val();
	        var filtro_placa = $("#filtro_placa").val();
	        var filtro_lote = $("#filtro_lote").val();

        window.location.href = "export_to_excel/resumen_balanza_prev.php?fecha_inicio="+fecha_inicio+"&fecha_fin="+fecha_fin+"&filtro_transportista="+filtro_transportista+"&filtro_condicioningreso="+filtro_condicioningreso+"&filtro_placa="+filtro_placa+"&filtro_lote="+filtro_lote;
    	}

    	function f_PrintTicketBakanza(_tipo_ingreso, _id_md5){
    		if (_tipo_ingreso == 1){
    			url = 'print_ticketbalanza.php?x=' + _id_md5;
    		}

    		if (_tipo_ingreso == 2){
    			url = 'print_ticketbalanza_segundotramo.php?x=' + _id_md5;
    		}
				
				window.open(url, '_blank');
    	}

    	function f_PrintCodigosBarra(_id_md5){
    		url = 'print_etiquetashumedad.php?x=' + _id_md5;
				
				window.open(url, '_blank');
    	}

    	function f_LoadFiltros(){
    		// Obteniendo filtros
        	var fecha_inicio = $("#fecha_inicio").val();
        	var fecha_fin = $("#fecha_fin").val();

        // Cargando clientes
        	$("#filtro_transportista").html('');

        	$.post( "apis/backend.php", { accion: "get_ClientesIngresoUnidadesxFechas", fecha_inicio: fecha_inicio, fecha_fin: fecha_fin }, 
          function( data ) {
            if(data.estado == 1){
            	$("#filtro_transportista").html(data.html);
            }

          }, "json");

        // Cargando Plantas del 2do Tramo
        	$("#filtro_plantas").html('');

        	$.post( "apis/backend.php", { accion: "get_ResumenBalanza_Plantas2doTramoxFechas", fecha_inicio: fecha_inicio, fecha_fin: fecha_fin }, 
          function( data ) {
            if(data.estado == 1){
            	$("#filtro_plantas").html(data.html);
            }

          }, "json");
    	}

    	function f_Edit(_id_registro, _item, _valor, _tipo_condicion){
    		var show_select = 0;
    		var show_inputtext = 0;
    		var show_inputnumber = 0;
    		var tipo_objeto = 0;
    		var _cliente_condicion = $("#id_clientecondicion_" + _id_registro).val();

    		var _etiqueta = '';

    		// setea Objetos
    			$("#div_lista").show();
    			$("#div_EncargadosMuestra").hide();

	    		if (_item == 1){
	    			_etiqueta = 'Condición';

	    			f_LoadLista_Condicion(_valor);

	    			show_select = 1;
	    			tipo_objeto = 1;
	    		}

	    		if (_item == 2){
	    			_etiqueta = 'N° Placa 1';

	    			show_inputtext = 1;
	    			tipo_objeto = 2;
	    		}

	    		if (_item == 3){
	    			_etiqueta = 'N° Placa 2 (Remolque)';

	    			show_inputtext = 1;
	    			tipo_objeto = 2;
	    		}

	    		if (_item == 4){
	    			_etiqueta = 'Emp. de Transporte';

	    			f_LoadLista_EmpresaTransporte(_valor);

	    			show_select = 1;
	    			tipo_objeto = 1;
	    		}

	    		if (_item == 5){
	    			_etiqueta = 'Tipo de Vehículo';

	    			f_LoadLista_TipoVehiculo(_valor);

	    			show_select = 1;
	    			tipo_objeto = 1;
	    		}

	    		if (_item == 6){
	    			_etiqueta = 'Licencia Conductor';

	    			f_LoadLista_ListaConductores(_valor);

	    			show_select = 1;
	    			tipo_objeto = 1;
	    		}

	    		if (_item == 7){
	    			_etiqueta = 'Tipo Carga';

	    			f_LoadLista_ListaTipoCarga(_valor, _cliente_condicion);

	    			show_select = 1;
	    			tipo_objeto = 1;
	    		}

	    		if (_item == 8){
	    			_etiqueta = 'Zona Origen';

	    			f_LoadLista_ListaZonaOrigen(_valor);

	    			show_select = 1;
	    			tipo_objeto = 1;
	    		}

	    		if (_item == 9){
	    			_etiqueta = 'Proveedor Minero';

	    			f_LoadLista_ListaProveedorMinero(_valor);

	    			show_select = 1;
	    			tipo_objeto = 1;
	    		}

	    		if (_item == 10){
	    			_etiqueta = 'Encargado Muestra';

	    			f_LoadLista_ListaEncargadoMuestra(_valor);

	    			show_select = 1;
	    			tipo_objeto = 1;
	    		}

	    		if (_item == 11){
	    			_etiqueta = 'Producto';

	    			f_LoadLista_ListaProducto(_valor);

	    			show_select = 1;
	    			tipo_objeto = 1;
	    		}

	    		if (_item == 12){
	    			_etiqueta = 'Tipo Mineral';

	    			f_LoadLista_ListaTipoMineral(_valor);

	    			show_select = 1;
	    			tipo_objeto = 1;
	    		}

	    		if (_item == 13){
	    			_etiqueta = 'Peso Bruto';

	    			show_inputnumber = 1;
	    			tipo_objeto = 3;
	    		}

	    		if (_item == 14){
	    			_etiqueta = 'Tara';

	    			show_inputnumber = 1;
	    			tipo_objeto = 3;
	    		}

	    		if (_item == 15){
	    			_etiqueta = 'Observación';

	    			show_inputtext = 1;
	    			tipo_objeto = 2;
	    		}

	    		if (_item == 16){
	    			_etiqueta = 'Peso Bruto';

	    			show_inputnumber = 1;
	    			tipo_objeto = 3;
	    		}

	    		if (_item == 17){
	    			_etiqueta = 'Tara';

	    			show_inputnumber = 1;
	    			tipo_objeto = 3;
	    		}

	    		if (_item == 18){
	    			_etiqueta = 'Planta de Ingreso';

	    			f_LoadLista_ListaPlantasIngreso(_valor);

	    			show_select = 1;
	    			tipo_objeto = 1;
	    		}

	    		if (_item == 19){
	    			_etiqueta = 'Peso Neto';

	    			show_inputnumber = 1;
	    			tipo_objeto = 3;
	    		}

    		// Setea variables ocultas
    			$("#hd_idbalanza").val(_id_registro);
    			$("#hd_edititem").val(_item);
    			$("#hd_tipoobject").val(tipo_objeto);
    			$("#hd_tipocondicion").val(_tipo_condicion);

    		// Setea pantalla
					$("#div_lista").hide();
					$("#edit_InputText").hide();
					$("#edit_InputNumber").hide();
					$("#edit_motivo").val('');
					$("#div_edit_motivo").hide();

					if (_item == 13 || _item == 14 || _item == 16 || _item == 17 || _item == 19){
						$("#div_edit_motivo").show();
					}

	    		if (show_select == 1){
	    			$("#div_lista").show();
	    		}

	    		if (show_inputtext == 1){
	    			$("#edit_InputText").show();

	    			$("#edit_InputText").val(_valor);
	    		}

	    		if (show_inputnumber == 1){
	    			$("#edit_InputNumber").show();

	    			$("#edit_InputNumber").val(parseFloat(_valor).toFixed(0));
	    		}

	    		$("#modal_editinfoLabel").html('Editar: <b>' + _etiqueta + '</b>');

	    		if (_item == 10){
	    			$("#div_lista").hide();
	    			$("#div_EncargadosMuestra").show();
	    		}

    		// Abrir pantalla
	    		f_OpenModal('modal_editinfo');
    	}

    	function f_LoadLista_Condicion(_id_registro){
    		$("#edit_Lista").html('');

        $.post( "apis/backend.php", { accion: "get_ResumenBalanza_ListaCondicion", id_registro: _id_registro }, 
          function( data ) {
            if(data.estado == 1){
              $("#edit_Lista").html(data.html);
            }

          }, "json");
    	}

    	function f_LoadLista_EmpresaTransporte(_id_registro){
    		$("#edit_Lista").html('');

        $.post( "apis/backend.php", { accion: "get_ResumenBalanza_EmpresaTransporte", id_registro: _id_registro }, 
          function( data ) {
            if(data.estado == 1){
              $("#edit_Lista").html(data.html);
            }

          }, "json");
    	}

    	function f_LoadLista_TipoVehiculo(_id_registro){
    		$("#edit_Lista").html('');

        $.post( "apis/backend.php", { accion: "get_ResumenBalanza_TipoVehiculo", id_registro: _id_registro }, 
          function( data ) {
            if(data.estado == 1){
              $("#edit_Lista").html(data.html);
            }

          }, "json");
    	}

    	function f_LoadLista_ListaConductores(_id_registro){
    		$("#edit_Lista").html('');

        $.post( "apis/backend.php", { accion: "get_ResumenBalanza_ListaConductores", id_registro: _id_registro }, 
          function( data ) {
            if(data.estado == 1){
              $("#edit_Lista").html(data.html);
            }

          }, "json");
    	}

    	function f_LoadLista_ListaTipoCarga(_id_registro, _cliente_condicion){
    		$("#edit_Lista").html('');

        $.post( "apis/backend.php", { accion: "get_ResumenBalanza_ListaTipoCarga", id_registro: _id_registro, cliente_condicion: _cliente_condicion }, 
          function( data ) {
            if(data.estado == 1){
              $("#edit_Lista").html(data.html);
            }

          }, "json");
    	}

    	function f_LoadLista_ListaZonaOrigen(_id_registro){
    		$("#edit_Lista").html('');

        $.post( "apis/backend.php", { accion: "get_ResumenBalanza_ListaZonaOrigen", id_registro: _id_registro }, 
          function( data ) {
            if(data.estado == 1){
              $("#edit_Lista").html(data.html);
            }

          }, "json");
    	}

    	function f_LoadLista_ListaProveedorMinero(_id_registro){
    		$("#edit_Lista").html('');

        $.post( "apis/backend.php", { accion: "get_ResumenBalanza_ListaProveedorMinero", id_registro: _id_registro }, 
          function( data ) {
            if(data.estado == 1){
              $("#edit_Lista").html(data.html);
            }

          }, "json");
    	}

    	function f_LoadLista_ListaEncargadoMuestra(_id_registro){
    		$("#edit_Lista").html('');

    		$("#txt_CodigoEncargadoMuestra").val('');
    		$("#div_ListaEncargadosMuestra").hide()

        $.post( "apis/backend.php", { accion: "get_ResumenBalanza_ListaEncargadoMuestra", id_registro: _id_registro }, 
          function( data ) {
            if(data.estado == 1){
              $("#edit_Lista").html(data.html);
              $("#tbl_EncargadosMuestra").html(data.html_tbl);
              $("#txt_CodigoEncargadoMuestra").val(data.codigo);
            }

          }, "json");
    	}

    	function f_LoadLista_ListaProducto(_id_registro){
    		$("#edit_Lista").html('');

        $.post( "apis/backend.php", { accion: "get_ResumenBalanza_ListaProducto", id_registro: _id_registro }, 
          function( data ) {
            if(data.estado == 1){
              $("#edit_Lista").html(data.html);
            }

          }, "json");
    	}

    	function f_LoadLista_ListaTipoMineral(_id_registro){
    		$("#edit_Lista").html('');

        $.post( "apis/backend.php", { accion: "get_ResumenBalanza_ListaTipoMineral", id_registro: _id_registro }, 
          function( data ) {
            if(data.estado == 1){
              $("#edit_Lista").html(data.html);
            }

          }, "json");
    	}

    	function f_LoadLista_ListaPlantasIngreso(_id_registro){
    		$("#edit_Lista").html('');

        $.post( "apis/backend.php", { accion: "get_ResumenBalanza_ListaPlantasIngreso", id_registro: _id_registro }, 
          function( data ) {
            if(data.estado == 1){
              $("#edit_Lista").html(data.html);
            }

          }, "json");
    	}

    	function f_PrintInformeCliente(_id_md5){
    		var url = 'print_ticket_humedad.php?x=' + _id_md5;

    		window.open(url,'_blank',"");
    	}

	    function f_ShowEvidencia(_id_cabecera){
	    	var _src = '';

	    	$("#img_imagenes").attr('src', '');

      	f_LoadingImagenes(1);

      	$.post( "apis/backend.php", { accion: "get_AnalisisHumedad_ReciboImagenSRC", id_cabecera: _id_cabecera }, 
          function( data ) {
            if (data.estado == 1){
            	_src = data.src;
            }

            // Cargando Imagen
			        var modalImg = document.getElementById('img_imagenes');
        			modalImg.src = _src;

			      f_LoadingImagenes(0);
          });

	      // Abre modal
	      	f_OpenModal('modal_showimagenes');
	    }

	    function f_ShowFiltroPlanta(){
	    	var filtro_condicioningreso = $("#filtro_condicioningreso").val();

	    	$("#div_filtroplanta").hide();
	    	$("#div_filtroempresitas").hide();

	    	if ($("#filtro_condicioningreso").val() == 2){
	    		$("#div_filtroplanta").show();
	    		$("#div_filtroempresitas").show();
	    	}
	    	else{
	    		$("#filtro_plantas").val('');
	    		$("#filtro_empresitas").val('');
	    	}
	    }

	    function f_PopulateFiltroEmpresitas(_arr_empresitas){
	    	var _html = '<option value="">Todas las Empresitas...</option>';

	    	$("#filtro_empresitas").html('');

	    	if ($.isArray(_arr_empresitas) && _arr_empresitas.length > 0){
	    		$.each(_arr_empresitas, function(key, val){
	    			_html += '<option value="' + val.id_empresita + '">' + val.empresita + '</option>';
	    		});
	    	}

	    	$("#filtro_empresitas").html(_html);
	    }

	    function f_AplicarFiltroEmpresitas(){
	    	var _id_emp = $("#filtro_empresitas").val();
	    	var _id_emp_int = parseInt(_id_emp, 10);

	    	// Mostrar todas las filas
	    	if (isNaN(_id_emp_int) || _id_emp_int <= 0){
	    		$("#tbl_detalle tr").show();
	    		f_OcultarFilasPesosLimpiados();
	    		return;
	    	}

	    	// Mostrar/ocultar filas según Empresita seleccionada (campo escalar data-empresita-id)
	    	$("#tbl_detalle tr").each(function(){
	    		var _row = $(this);
	    		var _data_id = _row.attr('data-empresita-id');

	    		// Si la fila no tiene el atributo (no es Despacho de Mineral), ocultar
	    		if (typeof _data_id === 'undefined' || _data_id === false){
	    			_row.hide();
	    			return;
	    		}

	    		if (parseInt(_data_id, 10) === _id_emp_int){
	    			_row.show();
	    		}
	    		else{
	    			_row.hide();
	    		}
	    	});

	    	// Los lotes cuyos pesos ya fueron limpiados deben seguir ocultos, aunque su
	    	// Empresita coincida con el filtro seleccionado.
	    	f_OcultarFilasPesosLimpiados();
	    }

	    // Mantiene ocultas las filas de los lotes a los que se les limpió los pesos.
	    function f_OcultarFilasPesosLimpiados(){
	    	$("#tbl_detalle tr[data-limpio_pesos='1']").hide();
	    }

      function f_SelectListaEncargadosMuestra(_id_encargadomuestra){
        $("#edit_Lista").val(_id_encargadomuestra);
        $("#edit_Lista").trigger('change');

        $("#txt_CodigoEncargadoMuestra").val($("#td_CodigoEncargadoMuestra_" + _id_encargadomuestra).html().trim());

        $("#div_ListaEncargadosMuestra").hide();
      }

      function f_ShowListaEncargadosMuestra(){
        var input = $("#txt_CodigoEncargadoMuestra").val().toLowerCase().trim();

        $("#div_ListaEncargadosMuestra").show();

        var rows = $('#tbl_EncargadosMuestra tr'); // Selecciona todas las filas de la tabla

        if (input.length >= 3) { // Solo buscar si hay 3 o más caracteres
          rows.each(function(index) {
            var secondColumnText = $(this).find('td:eq(1)').text().toLowerCase();

            if (secondColumnText.indexOf(input) > -1) {
                $(this).show(); // Muestra la fila si hay coincidencia
            } else {
                $(this).hide(); // Oculta la fila si no hay coincidencia
            }
          });
        }
        else{
          rows.show(); // Muestra todas las filas si hay menos de 3 caracteres
        }

        if (input.length == 0){
        	$("#div_ListaEncargadosMuestra").hide();

          $("#edit_Lista").val('');
          $("#edit_Lista").trigger('change');
        }
      }

			function f_SelectChkCierre() {
				// Asignando el valor del Check
					$(".chk_Descargado").prop('checked', false);

					if ($("#th_ChkDescargado").prop('checked')) {
						$(".chk_Descargado").prop('checked', true);
					}
			}
		</script>

		<!-- Funciones Secundarias -->
		<script type="text/javascript">
			function f_KeyUpPlaca(){
				var placa1 = $("#registro_placa1").val().trim();
				var placa2 = $("#registro_placa2").val().trim();

				if (placa1.length == 3){
					document.getElementById("registro_placa2").focus();
				}

				// Obtiene los datos de Placa
					if (placa1.length == 3 && placa2.length == 3){
						$.post( "apis/backend.php", { accion: "get_InfoUnidad", placa: placa1 + '-' + placa2 }, 
		          function( data ) {
		            if(data.estado == 1){
		              $("#registro_transportista").val(data.id_transportista);
		              $("#registro_transportista").trigger('change');

		              $("#registro_tipovehiculo").val(data.id_tipovehiculo);
		              $("#registro_tipovehiculo").trigger('change');

		              $("#registro_conductor").val(data.id_conductor);
		              $("#registro_conductor").trigger('change');
		            }
		          }, "json");
					}
			}

			function f_KeyUpPlaca2(){
				var placa2 = $("#registro_placa1_2").val();

				if (placa2.trim().length == 3){
					document.getElementById("registro_placa2_2").focus();
				}
			}

			$("#modal_addrecepcion").on('shown.bs.modal', function(){
      	$("#registro_placa1").focus();
    	});

			$("#modal_addcliente").on('shown.bs.modal', function(){
      	$("#cliente_tipocliente").focus();
    	});

			$("#modal_addconductor").on('shown.bs.modal', function(){
      	$("#conductor_dni").focus();
    	});

			$("#modal_addzonaorigen").on('shown.bs.modal', function(){
      	$("#zona_origen").focus();
    	});

			function f_LoadingGrabarIngreso(_is_show){
				if (_is_show == 1){
					$("#wt_grabarregistro").show();

					$(".wt_grabarregistro_button").prop('disabled', true);
				}
				else{
					$("#wt_grabarregistro").hide();

					$(".wt_grabarregistro_button").prop('disabled', false);
				}
			}

			function f_LoadingRegistroSalida(_is_show){
				if (_is_show == 1){
					$("#wt_grabarsalida").show();

					$(".wt_grabarsalida_button").prop('disabled', true);
				}
				else{
					$("#wt_grabarsalida").hide();

					$(".wt_grabarsalida_button").prop('disabled', false);
				}
			}

			function f_LoadingSalidaAcompanantes(_is_show){
				if (_is_show == 1){
					$("#wt_loadingacompanantes").show();
				}
				else{
					$("#wt_loadingacompanantes").hide();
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

			function f_LoadingDocumentoAcompanante(_is_show){
				if (_is_show == 1){
					$("#wt_documentoacompanante").show();
				}
				else{
					$("#wt_documentoacompanante").hide();
				}
			}

			function f_LoadingImagenes(_is_show){
				if (_is_show == 1){
					$("#wt_imagenes").show();
				}
				else{
					$("#wt_imagenes").hide();
				}
			}

			function f_LoadingShowInfo(_is_show){
				if (_is_show == 1){
					$("#wt_info").show();
				}
				else{
					$("#wt_info").hide();
				}
			}
		</script>

		<!-- Funciones de Grabación -->
		<script type="text/javascript">
			function f_GrabarRecepcion_Confirmar(){
				// Recupera variables
					var registro_condicion = $("#registro_condicion").val();

					var registro_placa = f_CleanInjection($("#registro_placa1").val().trim()) + '-' + f_CleanInjection($("#registro_placa2").val().trim());
					registro_placa = registro_placa.toUpperCase();

					var registro_transportista = $("#registro_transportista").val();
					var registro_tipovehiculo = $("#registro_tipovehiculo").val().split('|')[0];
					var tiene_carreta = $("#registro_tipovehiculo").val().split('|')[1];

					var registro_placa2 = f_CleanInjection($("#registro_placa1_2").val().trim()) + '-' + f_CleanInjection($("#registro_placa2_2").val().trim());
					registro_placa2 = registro_placa2.toUpperCase();

					var registro_conductor = $("#registro_conductor").val();
					var registro_tipocarga = $("#registro_tipocarga").val();
					var registro_zonaorigen = $("#registro_zonaorigen").val();
					var registro_observacion = f_CleanInjection($("#registro_observacion").val().trim().toUpperCase());
					var vehiculo_particular = (($("#chk_vehiculoparticular").prop('checked')) ? 1 : 0);

				f_LoadingGrabarIngreso(1);

				// Obtiene total de acompañantes
          var table = document.getElementById('tbl_acompanantes');
					var _rows_acompanantes = table.rows.length - 1;

        // Recorre la tabla de Acompañanates y obtiene los datos
          var a = 1;
          var arr_acompanantes = [];
          var arr_acompanantes_datos = [];

          $('#tbl_acompanantes tr').each(function () {
          	if (a <= _rows_acompanantes){
	            var _acompanante = {
	            	cod_auto: a,
					      dni: $(this).find("td").eq(2).html(),
					      nombres: $(this).find("td").eq(3).html(),
					      imagen: $(this).find('.imagen').attr('src')
					    };

					    var _acompanante_datos = {
	            	cod_auto: a,
					      dni: $(this).find("td").eq(2).html(),
					      nombres: $(this).find("td").eq(3).html(),
					      tiene_imagen: (($(this).find('.imagen').attr('src').length > 0) ? 1 : 0)
					    };

					    arr_acompanantes.push(_acompanante);
					    arr_acompanantes_datos.push(_acompanante_datos);
				    }

				    a ++;
          });

				// Obtiene total de Imágenes adicionales
          var table = document.getElementById('tbl_imagenes');
					var _rows_imagenes = table.rows.length - 1;

        // Recorre la tabla de Acompañanates y obtiene los datos
          var a = 1;
          var arr_imagenes = [];
          var arr_imagenes_datos = [];

          $('#tbl_imagenes tr').each(function () {
          	if (a <= _rows_imagenes){
	            var _imagen = {
	            	cod_auto: a,
					      imagen: $(this).find('.imagen').attr('src')
					    };

					    var _imagen_datos = {
	            	cod_auto: a
					    };

					    arr_imagenes.push(_imagen);
					    arr_imagenes_datos.push(_imagen_datos);
				    }

				    a ++;
          });

        // Grabando Datos
          $.post( "apis/backend.php", { accion: "grabar_recepcionunidades", registro_condicion: registro_condicion, registro_placa: registro_placa, registro_transportista: registro_transportista, registro_tipovehiculo: registro_tipovehiculo, tiene_carreta: tiene_carreta, registro_placa2: registro_placa2, registro_conductor: registro_conductor, registro_tipocarga: registro_tipocarga, registro_zonaorigen: registro_zonaorigen, registro_observacion: registro_observacion, tiene_vehiculoparticular: vehiculo_particular, arr_acompanantes_datos: JSON.stringify(arr_acompanantes_datos), arr_imagenes_datos: JSON.stringify(arr_imagenes_datos) },
            function( data ) {
            	if(data.estado == 1){
              	f_LoadResultados();

              	var id_registro = data.id_registro;

              	// Grabando Acompañantes
	              	if (arr_acompanantes.length > 0){
	              		$.post( "apis/backend.php", { accion: "grabar_recepcionunidades_acompanantes", id_registro: id_registro, arr_acompanantes: JSON.stringify(arr_acompanantes) },
					            function( data ) {
					            	if(data.estado == 0){
					            		alert("Ocurrió un error al momento de grabar los Acompañantes en Segundo Plano.");

					                return;
					            	}

				            	}, "json");
	              	}

              	// Grabando Imágenes
	              	if (arr_imagenes.length > 0){
	              		$.post( "apis/backend.php", { accion: "grabar_recepcionunidades_imagenes", id_registro: id_registro, arr_imagenes: JSON.stringify(arr_imagenes) },
					            function( data ) {
					            	if(data.estado == 0){
					            		alert("Ocurrió un error al momento de grabar las Imágenes en Segundo Plano.");

					                return;
					            	}

				            	}, "json");
	              	}
              }
              else{
                alert("Ocurrió un error al momento de grabar los datos de ingreso.");

                f_LoadingGrabarIngreso(0);

                return;
              }

              f_LoadingGrabarIngreso(0);

              f_cerrarModal('modal_addrecepcion');

            }, "json");
			}

			function f_GrabarCliente(){
				// Recupera variables
					var id_cliente = $("#hd_idcliente").val();
					var modo_grabar = $("#hd_modograbar").val();

          var cod_condicion = 2;
          var cod_tipocliente = f_CleanInjection($("#cliente_tipocliente").val());
          var cod_tipodocumento = f_CleanInjection($("#cliente_tipodocumento").val());
          var documento = f_CleanInjection($("#cliente_documento").val().trim());
          var razon_social = f_CleanInjection($("#cliente_razonsocial").val().trim());
          var telefono1 = f_CleanInjection($("#cliente_telefono1").val().trim());
          var telefono2 = f_CleanInjection($("#cliente_telefono2").val().trim());
          var correo = f_CleanInjection($("#cliente_correo").val().trim());
          var direccion = f_CleanInjection($("#cliente_direccion").val().trim());

        // Validando datos
          if (cod_tipocliente == null){
            alert("Debe seleccionar el Tipo de Cliente.");

            return;
          }
          if (cod_tipocliente.length == 0){
            alert("Debe seleccionar el Tipo de Cliente.");

            return;
          }

          if (cod_tipodocumento == null){
            alert("Debe seleccionar el Tipo de Documento.");

            return;
          }
          if (cod_tipodocumento.length == 0){
            alert("Debe seleccionar el Tipo de Documento.");

            return;
          }

          if (documento == null){
            alert("Debe ingresar el Documento.");

            return;
          }
          if (documento.length == 0){
            alert("Debe ingresar el Documento.");

            return;
          }

          if (razon_social == null){
            alert("Debe ingresar la Razón Social.");

            return;
          }
          if (razon_social.length == 0){
            alert("Debe ingresar la Razón Social.");

            return;
          }

          if (correo.trim().length > 0){
            if (!f_CheckEMail('cliente_correo')){
          		alert("El correo ingresado no tiene el formato correcto.");

            	return;
          	}
          }

          if (direccion == null){
              alert("Debe ingresar la Dirección.");

              return;
          }
          if (direccion.length == 0){
              alert("Debe ingresar la Dirección.");

              return;
          }

        // Grabando Datos
          $.post( "apis/backend.php", { accion: "grabar_cliente", modo_grabar: modo_grabar, id_cliente: id_cliente, cod_condicion: cod_condicion, cod_tipocliente: cod_tipocliente, cod_tipodocumento: cod_tipodocumento, documento: documento, razon_social: razon_social, telefono1: telefono1, telefono2: telefono2, correo: correo, direccion: direccion },
            function( data ) {
              if (data.estado == 2){
                alert("El documento ingresado ya fue registrado anteriormente.\n\nPor favor verificar");

                return;
              }
              else{
                if(data.estado == 1){
                	f_LoadListaTransportistas(data.id_cliente);

                	f_cerrarModal('modal_addcliente');
                }
                else{
                  alert("Ocurrió un error al momento de grabar el Cliente.");
                }
              }

            }, "json");
			}

			function f_GrabarConductor(){
				// Recupera variables
          var dni_licencia = f_CleanInjection($("#conductor_dni").val().trim());
          var conductor_nombres = f_CleanInjection($("#conductor_nombres").val());

        // Validando datos
          if (dni_licencia == null){
            alert("Debe ingresar el DNI o N° de Licencia.");

            return;
          }
          if (dni_licencia.length == 0){
            alert("Debe ingresar el DNI o N° de Licencia.");

            return;
          }

          if (conductor_nombres == null){
            alert("Debe ingresar los Nombres y Apellidos del Conductor.");

            return;
          }
          if (conductor_nombres.length == 0){
            alert("Debe ingresar los Nombres y Apellidos del Conductor.");

            return;
          }

        // Grabando Datos
          $.post( "apis/backend.php", { accion: "grabar_conductor", modo_grabar: 'N', id_conductor: 0, dni_licencia: dni_licencia, conductor_nombres: conductor_nombres },
            function( data ) {
              if (data.estado == 2){
                alert("El DNI o N° de Licencia ya fue registrado anteriormente.\n\nPor favor verificar");

                return;
              }
              else{
                if(data.estado == 1){
                	f_LoadListaConductores(data.id_conductor);

                	f_cerrarModal('modal_addconductor');
                }
                else{
                  alert("Ocurrió un error al momento de grabar el Conductor.");
                }
              }

            }, "json");
			}

			function f_GrabarZonaOrigen(){
				// Recupera variables
          var zona_origen = f_CleanInjection($("#zona_origen").val().trim());

        // Validando datos
          if (zona_origen == null){
            alert("Debe ingresar la Zona de Origen.");

            return;
          }
          if (zona_origen.length == 0){
            alert("Debe ingresar la Zona de Origen.");

            return;
          }

        // Grabando Datos
          $.post( "apis/backend.php", { accion: "grabar_zonaorigen", modo_grabar: 'N', id_zonaorigen: 0, zona_origen: zona_origen },
            function( data ) {
              if (data.estado == 2){
                alert("La Zona de Origen ingresada ya fue registrada anteriormente.\n\nPor favor verificar.");

                return;
              }
              else{
                if(data.estado == 1){
                	f_LoadListaZonaOrigen(data.id_zonaorigen);

                	f_cerrarModal('modal_addzonaorigen');
                }
                else{
                  alert("Ocurrió un error al momento de grabar la Zona de Origen.");
                }
              }

            }, "json");
			}

	    function f_RegistroSalida_Confirmar(){
	    	// Recupera variables
	    		var id_registro = $("#hd_idregistrosalida").val();
					var salida_estado = $("#salida_estado").val();
					var des_salidaestado = $("#salida_estado option:selected").text();
					var salida_observacion = f_CleanInjection($("#salida_observacion").val().trim());

				// Validando datos
          if (salida_estado == null){
            alert("Debe seleccionar el Estado de la Unidad.");

            return;
          }
          if (salida_estado.length == 0){
            alert("Debe seleccionar el Estado de la Unidad.");

            return;
          }

        // Obtiene la lista de Acompañantes seleccionados
          var a = 1;
          var arr_acompanantes = '';

          $("#tbl_acompanantes_salida tr").each(function () {
	      		if ($("#chk_acompanante_" + a).prop('checked')){
	      			arr_acompanantes += $("#id_acompanante_" + a).val() + '|';
	      		}

	          a ++;
	        });

	        if (arr_acompanantes.length > 0){
	        	arr_acompanantes = arr_acompanantes.substring(0, arr_acompanantes.length - 1);
	        }

				// Grabando Datos
          f_LoadingRegistroSalida(1);

          $.post( "apis/backend.php", { accion: "grabar_salidaunidades", id_registro: id_registro, salida_estado: salida_estado, salida_observacion: salida_observacion, arr_acompanantes: arr_acompanantes },
            function( data ) {
              if(data.estado == 1){
              	$("#td_salida_1_" + id_registro).html(data.fechahora_registro + '</br><i>' + data.usuario_registro + '</i>');
              	$("#td_salida_2_" + id_registro).html(des_salidaestado);
              	$("#td_salida_3_" + id_registro).html(salida_observacion.toUpperCase());

              	f_LoadResultados();
              }

              f_LoadingRegistroSalida(0);

              f_cerrarModal('modal_registrosalida');

            }, "json");
	    }

	    function f_RegistroSalida_Acompanantes(_id_acompanante, _nombres){
	    	if (!confirm("¿Está seguro de registrar la salida de:\n\n" + _nombres)){
	    		return;
	    	}

	    	// Grabando salida
	    		$.post( "apis/backend.php", { accion: "grabar_salidaacompanante", id_acompanante: _id_acompanante }, 
	          function( data ) {
	            if(data.estado == 1){
	              $("#td_salidaacompanante_" + _id_acompanante).html(data.fechahora_salida + '<br><i>' + data.usuario_registro + '</i>');
	            }

	          }, "json");
	    }

	    function f_GrabarEdit(){
	    	// Obteniendo variables
	    		var id_registro = $("#hd_idbalanza").val();
	    		var item = $("#hd_edititem").val();
	    		var tipo_objecto = $("#hd_tipoobject").val();
	    		var tipo_condicion = $("#hd_tipocondicion").val();
	    		var condicion_ingreso = $("#id_clientecondicion_" + id_registro).val();

	    		var _text = '';
	    		var _valor = '';

    		// Obteniendo el valor
	    		if (item == 1 || item == 4 || item == 5 || item == 6 || item == 7 || item == 8 || item == 9 || item == 10 || item == 11 || item == 12 || item == 18){
	    			_valor = $("#edit_Lista").val();

	    			if (_valor.trim().length > 0){
	    				_text = $("#edit_Lista option:selected").text();
	    			}
	    			else{
	    				_text = '';
	    			}
	    		}

	    		if (item == 2 || item == 3 || item == 15){
	    			_valor = $("#edit_InputText").val().trim();

	    			_text = _valor;
	    		}

	    		if (item == 13 || item == 14){
	    			_valor = $("#edit_InputNumber").val().trim();

	    			_text = _valor;
	    		}

	    		if (item == 16 || item == 17){
	    			_valor = $("#edit_InputNumber").val().trim();

	    			_text = _valor;
	    		}

	    		if (item == 19){
	    			_valor = $("#edit_InputNumber").val().trim();

	    			_text = _valor;
	    		}

    		// Validando datos
	    		if (tipo_objecto == 1){
		    		// if (_valor == null){
	          //   alert("Debe seleccionar un item de la lista.");

	          //   return;
	          // }
	          // if (_valor.length == 0){
	          //   alert("Debe seleccionar un item de la lista.");

	          //   return;
	          // }
	        }
	        else{
	        	// if (_valor == null){
	          //   alert("Debe ingresar un valor.");

	          //   return;
	          // }
	          // if (_valor.length == 0){
	          //   alert("Debe ingresar un valor.");

	          //   return;
	          // }
	        }

    		// Validar motivo obligatorio para campos de peso
    		var motivo = $("#edit_motivo").val().trim();
    		if (item == 13 || item == 14 || item == 16 || item == 17 || item == 19){
    			if (motivo.length === 0){
    				alert("Debe indicar el motivo de la modificación.");
    				$("#edit_motivo").focus();
    				return;
    			}
    		}

    		// Grabando datos
	    		$.post( "apis/backend.php", { accion: "grabar_EditBalanza", id_registro: id_registro, item: item, valor: _valor, condicion_ingreso: condicion_ingreso, tipo_condicion: tipo_condicion, motivo: motivo },
            function( data ) {
              if(data.estado == 1){
              	// Si es edición de campos de peso (13, 14, 16, 17, 19)
              	if (item == 13 || item == 14 || item == 16 || item == 17 || item == 19){
              		// 1. Actualizar Peso Bruto (lbl_text_13_ID)
              		if (data.peso_bruto !== undefined){
              			$("#lbl_text_13_" + id_registro).html(data.peso_bruto);
              		}

              		// 2. Actualizar Peso Tara (lbl_text_14_ID)
              		if (data.peso_tara !== undefined){
              			$("#lbl_text_14_" + id_registro).html(data.peso_tara);
              		}

              		// 3. Actualizar Peso Neto (lbl_text_neto_ID o td_neto_ID)
              		if (data.peso_neto !== undefined){
              			if ($("#lbl_text_neto_" + id_registro).length > 0){
              				$("#lbl_text_neto_" + id_registro).html(data.peso_neto);
              			} else {
              				$("#td_neto_" + id_registro).html('<span id="lbl_text_neto_' + id_registro + '">' + data.peso_neto + '</span>');
              			}
              		}

              		// 4. Actualizar Pesaje Inicial y Final según la condición
              		if (tipo_condicion == 1){
              			// Recepción: Inicial = Bruto, Final = Tara
              			if (data.peso_bruto !== undefined) $("#lbl_pesoinicial_" + id_registro).html(data.peso_bruto);
              			if (data.peso_tara !== undefined)  $("#lbl_pesofinal_" + id_registro).html(data.peso_tara);

              			// Actualizar eventos onclick
              			if (data.peso_bruto_raw !== undefined){
              				$("#event_click_13_" + id_registro).attr('onclick', 'f_Edit(' + id_registro + ', 13, \'' + data.peso_bruto_raw + '\', ' + tipo_condicion + ')');
              			}
              			if (data.peso_tara_raw !== undefined){
              				$("#event_click_14_" + id_registro).attr('onclick', 'f_Edit(' + id_registro + ', 14, \'' + data.peso_tara_raw + '\', ' + tipo_condicion + ')');
              			}
              		} else if (tipo_condicion == 2){
              			// Despacho: Inicial = Tara, Final = Bruto
              			if (data.peso_tara !== undefined)  $("#lbl_pesoinicial_" + id_registro).html(data.peso_tara);
              			if (data.peso_bruto !== undefined) $("#lbl_pesofinal_" + id_registro).html(data.peso_bruto);

              			// Actualizar eventos onclick
              			if (data.peso_bruto_raw !== undefined){
              				$("#event_click_16_" + id_registro).attr('onclick', 'f_Edit(' + id_registro + ', 16, \'' + data.peso_bruto_raw + '\', ' + tipo_condicion + ')');
              			}
              			if (data.peso_tara_raw !== undefined){
              				$("#event_click_17_" + id_registro).attr('onclick', 'f_Edit(' + id_registro + ', 17, \'' + data.peso_tara_raw + '\', ' + tipo_condicion + ')');
              			}
              		}

              		// 5. Actualizar onclick del Peso Neto (item 19)
              		if (data.peso_neto_raw !== undefined){
              			if ($("#event_click_19_" + id_registro).length > 0){
              				$("#event_click_19_" + id_registro).attr('onclick', 'f_Edit(' + id_registro + ', 19, \'' + data.peso_neto_raw + '\', ' + tipo_condicion + ')');
              			} else {
              				var $btn19 = $('<i id="event_click_19_' + id_registro + '" class="bi bi-pencil-square" style="cursor: pointer; margin-left: 4px;" title="Editar Peso Neto" onclick="f_Edit(' + id_registro + ', 19, \'' + data.peso_neto_raw + '\', ' + tipo_condicion + ')"></i>');
              				$("#td_neto_" + id_registro).append($btn19);
              			}
              		}

              		// 6. Actualizar botón de Historial de Cambios si vino en la respuesta
              		if (data.cambios_log && data.cambios_log.length > 0){
              			f_ActualizarBotonLogCambios(id_registro, data.cambios_log);
              		}

              		f_cerrarModal("modal_editinfo");

              		// El backend avisa cuando el valor ingresado es igual al que ya tenia el lote:
              		// en ese caso no se registro nada en el historial de cambios.
              		if (data.mensaje && data.mensaje.length > 0){
              			alert(data.mensaje);
              		}

              		return;
              	}

               	// Actualizando otros valores que no son pesos
            			$("#lbl_text_" + item + '_' + id_registro).html(_text);

          			// Actualizando el evento Click
            			$("#event_click_" + item + '_' + id_registro).attr('onclick', 'f_Edit(' + id_registro + ', ' + item + ", '" + _valor + "', " + tipo_condicion + ')');

          			// Actualizando datos adicionales
            			var dato_1 = '';
            			var dato_2 = '';

            			if (item == 4 || item == 6){
            				dato_1 = _text.split(' - ')[0];
            				dato_2 = _text.split(' - ')[1];

            				$("#lbl_text_" + item + '_' + id_registro).html(dato_1);
            				$("#td_text_" + item + '_' + id_registro).html(dato_2);
            			}

            			if (item == 15){
            				dato_1 = _text.toLocaleUpperCase() + ' ';
            				dato_1 += '	<i id="event_click_15_' + id_registro + '" class="bi bi-pencil-square" style="cursor: pointer;" onclick="f_Edit(' + id_registro + ', 15, ' + "'" + _text.toLocaleUpperCase() + "'" + ')"></i>';

            				$("#td_text_" + item + '_' + id_registro).html(dato_1);
            			}
              }
              else{
                alert((typeof data.mensaje === 'string' && data.mensaje.length > 0) ? data.mensaje : "Ocurrió un error al momento de grabar los datos.");
              }

              f_cerrarModal("modal_editinfo");

            }, "json");
	    }

			function f_ConfirmarDescarga() {
				// Verificar los checks seleccionados
					if ($("#tbl_detalle").find('tr').length == 0) {
						alert("Debe seleccionar al menos un lote.");

						return;
					}

				// Recorre la grilla buscando seleccionados
				var d = 1;
				var is_selected = 0;
				var arr_lotes = '';

				$("#tbl_detalle tr").each(function() {
					if ($("#chk_isdescargado_1_" + d).prop('checked')) {
						arr_lotes += "'" + $("#id_trlote_" + d).val() + "', ";

						is_selected = 1;
					}

					d++;
				});

				if (is_selected == 0) {
					alert("Debe seleccionar al menos un Lote.");

					return;
				}
				else {
					arr_lotes = arr_lotes.substring(0, arr_lotes.length - 2);
				}

				// Cerrando Lotes
					$.post("apis/backend.php", { accion: "cierre_ResumenBalanza_ConfirmacionDescarga", arr_lotes: arr_lotes },
						function(data) {
							if (data.estado == 1) {
								f_LoadResultados();
							}
							else {
								alert("Ocurrió un error al momento de Crear el Nuevo registro.");

								return;
							}

						}, "json");
			}

			function f_ReabrirDescargado(_item, _cod_lote){
				$.post( "apis/backend.php", { accion: "reabrir_ResumenBalanza_ConfirmacionDescarga", cod_lote: _cod_lote },
          function( data ) {
          	if (data.estado == 0){
          		alert("Ocurrió un error al momento de reabrir el registro.");

          		return;
          	}

          	if (data.estado == 1){
          		$("#td_isdescargado_1_" + _item).html('<input id="chk_isdescargado_1_' + _item + '" class="form-check-input chk_cierre" type="checkbox" style="transform: scale(1.5);">');
          		$("#td_isdescargado_2_" + _item).html('');
          		$("#td_isdescargado_3_" + _item).html('');
            }

          }, "json");
			}

			function f_LimpiarPesosLote(_elem, _id_registro){
				// _elem        - botón que dispara la acción, se usa para ubicar la fila del lote.
				// _id_registro - Id de despachos_segundotramo_distribucion_lotes
				//
				// El motivo es obligatorio: se muestra antes de confirmar y queda guardado en el
				// cambios_log del lote (descripción "Pesos del Lote"), junto con el usuario y la fecha.
				Swal.fire({
					title: '¿Está seguro de limpiar los pesos?',
					html: 'Se pondrán en vacío el peso de Tara y el peso Bruto del lote, junto con sus fechas de registro.<br><b>Esta acción no se puede deshacer.</b>',
					icon: 'warning',
					input: 'textarea',
					inputId: 'swal_limpiarpesos_motivo',
					inputPlaceholder: 'Indique el motivo por el que se limpian los pesos...',
					inputAttributes: {
						rows: 4
					},
					inputValidator: function (value) {
						if (!value || value.trim().length === 0) {
							return 'Debe indicar el motivo de la limpieza.';
						}

						return null;
					},
					showCancelButton: true,
					confirmButtonText: 'Confirmar',
					cancelButtonText: 'Cancelar',
					reverseButtons: true,
					focusConfirm: false,
					focusCancel: true
				}).then(function (result) {
					if (!result.isConfirmed) {
						return;
					}

					var _motivo = String(result.value == null ? '' : result.value).trim();

					$.post( "apis/backend.php", { accion: "grabar_LimpiarPesosLote", id_registro: _id_registro, motivo: _motivo },
					function( data ) {
						if (data.estado == 1){
							// Una vez limpiados los pesos, el lote sale del resumen de balanza porque
							// el backend lo filtra por la fecha de pesaje (peso_tara_fechahoraregistro).
							// Por eso la fila se oculta directamente, sin recargar toda la lista.
							//
							// NO se usa remove()/detach(): las filas de esta tabla se identifican con
							// ids posicionales (chk_isdescargado_1_<n>, id_trlote_<n>, etc.) que
							// f_ConfirmarDescarga recorre con un contador correlativo al orden de las
							// filas. Si se eliminara una fila del medio, ese contador dejaría de
							// coincidir con los ids y el último lote marcado no se cerraría.
							// La fila se marca con data-limpio_pesos para que siga oculta aunque se
							// vuelva a aplicar el filtro de Empresitas.
							$(_elem).closest('tr').attr('data-limpio_pesos', '1').hide();

							Swal.fire({
								title: 'Pesos limpiados',
								html: 'Motivo de la limpieza:<br><b>' + f_EscapeHtml(_motivo) + '</b><br><br>El motivo quedó registrado en el historial de cambios del lote.',
								icon: 'success',
								confirmButtonText: 'Entendido'
							});

							return;
						}

						Swal.fire({
							title: 'No se pudo limpiar los pesos',
							text: (typeof data.mensaje == 'undefined' || data.mensaje == '') ? "Ocurrió un error al momento de limpiar los pesos." : data.mensaje,
							icon: 'error',
							confirmButtonText: 'Entendido'
						});
					}, "json");
				});
			}

			function f_UpdateDatos(_item, _orden_campo) {
				// Obtiene Id
					var _cod_lote = $("#id_trlote_" + _item).val();

				// Obtiene Valor
					var _valor = $("#val_" + _orden_campo + '_' + _item).val();

				// Grabando Datos
					$.post("apis/backend.php", { accion: "update_RegistroManual_Humedad", cod_lote: _cod_lote, valor: _valor },
					function(data) {
						if (data.estado == 1) {
							var _html = '';

							if (_valor.length > 0){
								_html = '<img src="' + '<?php echo $img_IE ?>' + '" class="rounded" style="width: 30px; cursor: pointer;" onclick="f_PrintInformeCliente(' + "'" + data.md5_lote + "'" + ')">';
							}

							$("#td_PrintHumedad_" + _item).html(_html);
						}
						else {
							alert("Ocurrió un error al momento de grabar los datos de ingreso.");

							f_SavingDatos(0);

							return;
						}

					}, "json");
			}
		</script>

		<!-- Funciones de Menús -->
		<script type="text/javascript">
			function f_SetDimension(){
				if (screen.width < 500){
					$("#offcanvasExample").css('width', '60%');

					$("#modal_addcliente_content, #modal_addconductor_content, #modal_addzonaorigen_content, #modal_addacompanante_content").css('margin-top', '10px');
				}
			}

		</script>

		<!-- Funcion Default -->
		<script type="text/javascript">
			
		</script>
	</body>
</html>