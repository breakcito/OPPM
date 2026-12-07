## Breve contexto
Este sistema esta hecho para una planta de compra y venta de mineral para la empresa OPPM, entre otros servicios como el acopio, arrumaje y chancado de mineral.

## Funcionamiento interno
El sistema funciona como de forma monolitica. Cada modulo/vista es un archivo /.php y en algunos casos tiene un archivo mas solo de javascript. Cada modulo usa jquery para controlar el front e interacturar con el backend. Se estila con bootstrap. En todos los modulos se importa un archivo llamado auxiliares.php el cual contiene el header y menu de navegacion en una variable, lo que permite que sea reutilizable esto en todos los modulos, esto provoca que el conteo de divs nunca encaje en cada modulo. En adición, todos los módulos del front (salvo uno que otro que lo quitó) se aplica un zoom del 80% lo que provoca que todo en la pagina se vea un poco más pequeño, esa decisión provoca algunos errores como los select desviados y que en la practica el tamaño de cualquier elemento se vea mas pequeño. El backend esta constituido por un solo archivo backend.php el cual tiene un unico endpoint por metodo POST el cual por regla siempre debe recibir el parametro "accion", este parametro entra en un switch-case y segun coincida ejecuta el proceso que se encuentra de ese case. La bd es mysql. Aunque el codigo es un caos, se debe procurar tener ordenado lo nuevo que se vaya a crear y antes de tocar algo se debe revisar como funciona y entender el proceso para que se tenga nocion de como proceder. 

Archivo backend: \apis\backend.php

## Reglas para IA
- TODO CAMBIO QUE HAGAS EN LA BD, como añadir campos a una tabla o tablas nuevas, crear un script de cambios.sql con el script en sql claro y practico a ejecutar en la base de datos de produccion para poder actualizara despues tambien.

- NO HAGAS CAMBIOS EN GIT QUE AFECTEN AL ESTADO DEL REPOSITORIO O RAMA, como stash, commits, push, revert, etc.

==================================================

Modulo: Resumen de Balanza
    C:\wamp64\www\oppmerp\resumen_balanza_prev.php

Para aquellos lotes que son del segundo tramo/despachados/vendidos, es decir, aquellos que vienen de la tabla "despachos_segundotramo_distribucion_lotes", permite editar el tipo de carga de ese lote. Al hacerlo, si elige la opcion de "Big bag" debera indicar la cantida de bigbags, ademas del motivo del cambio. Si hubo alguna modificacion de tipo de carga, mostrar ese indicador como relojito y al hacer click mostrar los cambios que hubieron para ese campo. Considera que esta informacion actualizada debe verse reflejada en el ticket de balanza de ese lote C:\wamp64\www\oppmerp\print_ticketbalanza_segundotramo.php , para ello considera que ya hay un ejemplo de como podrias proceder a la hora de la edicion, pero este ejemplo es para fechas de pesaje , ello se encuentra en el case de "grabar_EditFechaPesoinicial", el cual a su vez llama a la funcion de "cerrar_lote_desde_segundo_tramo" para actualizar estos datos, pero asegurate de corroborar que esto si se esta actualizando correctamente. Por cierto, al listar los lotes con tipo de carga Big bag, muestra algo asi  "Big Bag | 5" para que asi sepan el numero de bigbags que indicaron. Recuerda que la tabla de despachos_segundotramo_distribucion_lotes tiene el campo de num_bigbag y tambien la de cambios_log.


Cases relevantes:
- get_ListaResumenBalanza
- grabar_EditFechaPesoinicial
- 
- 
- 
- 
- 
- 
- 
- 
- 
- 
- 
- 
- 
- 
- 
- 
- 