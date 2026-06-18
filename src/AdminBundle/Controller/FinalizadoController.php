<?php

namespace AdminBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;
// Session se coloca para sacar el mensaje flash de guardado correctamente
use Symfony\Component\HttpFoundation\Session\Session;

/**
 * Finalizado controller.
 *
 */
class FinalizadoController extends Controller
{
  // variable privada par mostrar el flash Session
    // private $session;
  // función privada par mostrar el flash Session
    // public function __construct () {
    //   $this->session=new Session();
    // }

    /**
     * Lists all Finalizado entities.
     *
     */

     public function indexAction()
    {
// $em = $this->getDoctrine()->getManager();

//               $Solicitudes = $em->getRepository('AdminBundle:Solicitud')->findAll();

//         return $this->render('AdminBundle:finalizado:index.html.twig',
        //   array(
        //     'Solicitudes' => $Solicitudes
        // ));
        // return $this->render('AdminBundle:Solicitud:phps.html.php');

        // Creador: Ysrael Mauricio Lopez Rossel
        $servername = "db";
        $username = "juanquimon";
        $password = "123456";
        $dbname = "bd_service";
        
        // Create connection
        $conn = mysqli_connect($servername, $username, $password, $dbname);
        // Check connection
        if (!$conn) {
          die("Connection failed: " . mysqli_connect_error());
        }
        
        $sql = "
        SELECT seguimiento.id_solicitud, CONCAT(usuario.nombre, ' ', usuario.paterno, ' ', usuario.materno) AS 'Solicitante', solicitud.fecha AS 'Fecha de Inicio', tramite.nombre AS 'Tramite Elegido', solicitud.descripcion AS 'Motivo de Solicitud', (
          SELECT seguimiento.fecha
          FROM seguimiento x
          WHERE x.id=seguimiento.id
          ORDER BY x.id DESC
          LIMIT 1) AS 'Fecha de Final'
          FROM seguimiento
          JOIN tramite ON seguimiento.id_tramite=tramite.id
          JOIN usuario ON seguimiento.id_usuario=usuario.id
          JOIN solicitud ON seguimiento.id_solicitud=solicitud.id
          WHERE seguimiento.estado='FINALIZADO'
          GROUP BY seguimiento.id_solicitud;

        ";
 
        // echo $sql;
        // exit;

          $result=mysqli_query($conn, $sql);
          $table='

          <table id="myTable" class="table table-striped dataTable no-footer" role="grid" aria-describedby="myTable_info">
          <thead>
            <tr role="row">
              <th class="sorting" tabindex="0" aria-controls="myTable" rowspan="1" colspan="1" aria-label="Solicitante: Activar para ordenar la columna de manera ascendente" style="width: 166px;">Solicitante</th>
              <th class="sorting" tabindex="0" aria-controls="myTable" rowspan="1" colspan="1" aria-label="FechaInicio: Activar para ordenar la columna de manera ascendente" style="width: 74px;">Fecha <br>Inicio </th>
              <th class="sorting" tabindex="0" aria-controls="myTable" rowspan="1" colspan="1" aria-sort="descending" aria-label="Motivo de Solicitud: Activar para ordenar la columna de manera ascendente" style="width: 218px;">Motivo de Solicitud</th>
              <th class="sorting" tabindex="0" aria-controls="myTable" rowspan="1" colspan="1" aria-label="Tramite Elegido: Activar para ordenar la columna de manera ascendente" style="width: 238px;">Tramite Elegido</th>
              <th class="sorting" tabindex="0" aria-controls="myTable" rowspan="1" colspan="1" aria-label="FechaInicio: Activar para ordenar la columna de manera ascendente" style="width: 74px;">Fecha <br>final </th>
            </tr>
          </thead>
          <tbody>
            <tr role="row" class="odd">';
            while($row = mysqli_fetch_assoc($result)) {
              $table.='
              <td>'. $row["Solicitante"].'</td>
              <td>'. $row["Fecha de Inicio"].'</td>
              <td>'. $row["Tramite Elegido"].'</td>
              <td>'. $row["Motivo de Solicitud"].'</td>
              <td>'. $row["Fecha de Final"].'</td><tr>';
            }

            $table.='
          </tbody>
        </table>'
          
          ;
        // if (mysqli_query($conn, $sql)) {
        // //   echo "Record updated successfully";
        // } else {
        // //   echo "Error updating record: " . mysqli_error($conn);
        // }
        
        mysqli_close($conn);

        return $this->render('AdminBundle:finalizado:index.html.twig',
        array(
          'table' => $table
      ));

    }
}
