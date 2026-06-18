<?php

namespace AdminBundle\Controller;

use AdminBundle\Entity\Solicitud;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;
// Session se coloca para sacar el mensaje flash de guardado correctamente
use Symfony\Component\HttpFoundation\Session\Session;

/**
 * Seguimiento controller.
 *
 */
class SumariotramitesController extends Controller
{
  // variable privada par mostrar el flash Session
    private $session;
  // función privada par mostrar el flash Session
    public function __construct () {
      $this->session=new Session();
    }

    /**
     * Lists all Solicitud entities.
     *
     */
    public function indexAction()
    {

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
      SELECT CONCAT('TRAMITES ',estado) AS TRAMITES, COUNT(id) AS CANTIDAD
      FROM seguimiento
      GROUP BY estado
      ORDER BY estado DESC;

      ";

      // echo $sql;
      // exit;

        $result=mysqli_query($conn, $sql);
        $table='

        <table id="myTable" class="table table-striped dataTable no-footer" role="grid" aria-describedby="myTable_info">
        <thead>
          <tr role="row">
            <th class="sorting" tabindex="0" aria-controls="myTable" rowspan="1" colspan="1" aria-label="Solicitante: Activar para ordenar la columna de manera ascendente" style="width: 36px;">Nº</th>
            <th class="sorting" tabindex="0" aria-controls="myTable" rowspan="1" colspan="1" aria-label="FechaInicio: Activar para ordenar la columna de manera ascendente" style="width: 274px;">TRAMITES</th>
            <th class="sorting" tabindex="0" aria-controls="myTable" rowspan="1" colspan="1" aria-sort="descending" aria-label="Motivo de Solicitud: Activar para ordenar la columna de manera ascendente" style="width: 218px;">CANTIDAD</th>
          </tr>
        </thead>
        <tbody>
          <tr role="row" class="odd">';
          $c=0;
          while($row = mysqli_fetch_assoc($result)) {
            $c++;
            $table.='
            <td>'. $c.'</td>
            <td>'. $row["TRAMITES"].'</td>
            <td>'. $row["CANTIDAD"].'</td>
          <tr>';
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

      return $this->render('AdminBundle:sumariotramites:index.html.twig',
      array(
        'table' => $table
    ));

        // return $this->render('AdminBundle:Solicitud:phps.html.php');

    }
}
