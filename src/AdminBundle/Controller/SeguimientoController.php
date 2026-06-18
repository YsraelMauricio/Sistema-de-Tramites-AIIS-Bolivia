<?php

namespace AdminBundle\Controller;

use AdminBundle\Entity\Seguimiento;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;
// Session se coloca para sacar el mensaje flash de guardado correctamente
use Symfony\Component\HttpFoundation\Session\Session;

/**
 * Seguimiento controller.
 *
 */
class SeguimientoController extends Controller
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
        $em = $this->getDoctrine()->getManager();

        //$Solicitud = $this->getDoctrine()->getRepository( Seguimiento::class )->TramitesRequisitos($trabajo->getIdSolicitud());

        $Seguimiento = $em->getRepository('AdminBundle:Seguimiento')->findAll();

        return $this->render('AdminBundle:seguimiento:index.html.twig', array(
            'Seguimiento' => $Seguimiento,
        ));
        // return $this->render('AdminBundle:Solicitud:phps.html.php');

    }

    public function finalizarAction(Request $request, Seguimiento $Seguimiento = null)
    {
        if (!$Seguimiento) {
            throw $this->createNotFoundException('No se encontro registro');
        }
        $Seguimiento->setEstado('FINALIZADO');
        $this->getDoctrine()->getManager()->flush();

        $status = 'Se ha finalizado el paso';
        $this->get( 'session' )->getFlashBag()->add( 'status', $status );

        return $this->redirectToRoute('seguimiento_index');

    }


    public function cancelarAction(Request $request, Seguimiento $Seguimiento = null)
    {
        $entityManager = $this->getDoctrine()->getManager();
        $seguimiento = $entityManager->getRepository(Seguimiento::class)->find($Seguimiento);
    
        // if (!$seguimiento) {
        //     throw $this->createNotFoundException(
        //         'No se encontro registro'.$Seguimiento
        //     );
        // }
        // $status = 'Se ha cancelado el tramite';
        // $this->get( 'session' )->getFlashBag()->add( 'status', $status );
        // $seguimiento->setEstado('CANCELADO');
        // $entityManager->flush();

        // QUERY INICIO

        // Creador: Ysrael Mauricio Lopez Rossel
        $servername = 'db';
        $username = 'juanquimon';
        $password = '123456';
        $dbname = 'bd_service';
        
        // Create connection
        $conn = mysqli_connect($servername, $username, $password, $dbname);
        // Check connection
        if (!$conn) {
          die('Connection failed: ' . mysqli_connect_error());
        }
        
        $sql = "UPDATE seguimiento SET estado='CANCELADO' WHERE estado='PENDIENTE' AND id_solicitud=".$seguimiento->getIdSolicitud()->getId();
 
        // echo $sql;
        // exit;

        if (mysqli_query($conn, $sql)) {
        //   echo 'Record updated successfully';
        } else {
        //   echo 'Error updating record: ' . mysqli_error($conn);
        }
        
        mysqli_close($conn);
        
        // QUERY FIN
        
        return $this->redirectToRoute('seguimiento_index');

    }
}
