<?php

namespace AdminBundle\Controller;

use AdminBundle\Entity\Solicitud;
use AdminBundle\Entity\Seguimiento;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;
// Session se coloca para sacar el mensaje flash de guardado correctamente
use Symfony\Component\HttpFoundation\Session\Session;

/**
 * Solicitud controller.
 *
 */
class SolicitudController extends Controller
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

        $Solicitudes = $em->getRepository('AdminBundle:Solicitud')->findAll();

        $Tramites = $em->getRepository('AdminBundle:Tramite')->findAll();

        return $this->render('AdminBundle:solicitud:index.html.twig', array(
            'Solicitudes' => $Solicitudes, 'Tramites' => $Tramites
        ));
        // return $this->render('AdminBundle:solicitud:phps.html.php');

    }

    /**
     * Creates a new Solicitud entity.
     *
     */
    public function newAction(Request $request)
    {
        $Solicitud = new Solicitud();

        $form = $this->createForm('AdminBundle\Form\SolicitudType', $Solicitud);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $em->persist($Solicitud);
            $em->flush();
      
            // inicio linea de codigo para el flash de mensaje
            $status = "Se guardaron correctamente los datos de Tipo de Trabajo";
            $this->get( 'session' )->getFlashBag()->add( 'status', $status );
            // fin flash de mensaje
            return $this->redirectToRoute('solicitud_show', array('id' => $Solicitud->getId()));
        }

        return $this->render('AdminBundle:solicitud:new.html.twig', array(
            'Solicitud' => $Solicitud,
            'form' => $form->createView(),
        ));
    }

    /**
     * Finds and displays a Solicitud entity.
     *
     */
    public function showAction(Solicitud $Solicitud)
    {
        $deleteForm = $this->createDeleteForm($Solicitud);

        return $this->render('AdminBundle:solicitud:show.html.twig', array(
            'Solicitud' => $Solicitud,
            'delete_form' => $deleteForm->createView(),
        ));
    }

    /**
     * Displays a form to edit an existing Solicitud entity.
     *
     */
    public function editAction(Request $request, Solicitud $Solicitud)
    {
        $deleteForm = $this->createDeleteForm($Solicitud);
        $editForm = $this->createForm('AdminBundle\Form\SolicitudType', $Solicitud);
        $editForm->handleRequest($request);

        if ($editForm->isSubmitted() && $editForm->isValid()) {
            $this->getDoctrine()->getManager()->flush();

            // inicio linea de codigo para el flash de mensaje
            $status = "Se guardaron correctamente los datos de Tipo de Trabajo";
            $this->get( 'session' )->getFlashBag()->add( 'status', $status );
            // fin flash de mensaje
            return $this->redirectToRoute('solicitud_index');
        }

        return $this->render('AdminBundle:solicitud:edit.html.twig', array(
            'Solicitud' => $Solicitud,
            'edit_form' => $editForm->createView(),
            'delete_form' => $deleteForm->createView(),
        ));
    }

    /**
     * Deletes a Solicitud entity.
     *
     */
    public function deleteAction(Request $request, Solicitud $Solicitud)
    {
        $form = $this->createDeleteForm($Solicitud);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $em = $this->getDoctrine()->getManager();
                $em->remove($Solicitud);
                $em->flush();
            }catch(\Doctrine\DBAL\DBALException $e) {
                $this->get('session')->getFlashBag()->add('status', 'El registro no se puede borrar porque tiene registros activos');
                return $this->redirect($this->generateUrl('solicitud_index'));
            }
        }

        return $this->redirectToRoute('solicitud_index');
    }

    /**
     * Creates a form to delete a Solicitud entity.
     *
     * @param Solicitud $Solicitud The Solicitud entity
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createDeleteForm(Solicitud $Solicitud)
    {
        return $this->createFormBuilder()
            ->setAction($this->generateUrl('solicitud_delete', array('id' => $Solicitud->getId())))
            ->setMethod('DELETE')
            ->getForm()
        ;
    }
}
