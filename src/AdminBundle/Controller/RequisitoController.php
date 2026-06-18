<?php

namespace AdminBundle\Controller;

use AdminBundle\Entity\Requisito;
use AdminBundle\Repository\RequisitoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;
// Session se coloca para sacar el mensaje flash de guardado correctamente
use Symfony\Component\HttpFoundation\Session\Session;

use Doctrine\ORM\EntityManager;
/**
 * Requisito controller.
 *
 */
class RequisitoController extends Controller
{
  // variable privada par mostrar el flash Session
    private $session;
  // función privada par mostrar el flash Session
    public function __construct () {
      $this->session=new Session();
    }


    /**
     * Lists all Requisito entities.
     *
     */
    public function phpsAction()
    {
        return $this->render('AdminBundle:requisito:phps.html.php');
    }

    public function pruebaAction()
    {

        return $this->render('AdminBundle:requisito:prueba2.html.twig');
    }


    /**
     * Lists all Requisito entities.
     *
     */
    public function indexAction()
    {
        $em = $this->getDoctrine()->getManager();

        $Requisitos = $em->getRepository('AdminBundle:Requisito')->findAll();
       
        $Tramites = $em->getRepository('AdminBundle:Tramite')->findAll();

        return $this->render('AdminBundle:requisito:index.html.twig', array(
            'Requisitos' => $Requisitos, 'Tramites' => $Tramites
        ));
        // return $this->render('AdminBundle:requisito:phps.html.php');

    }

    /**
     * Creates a new Requisito entity.
     *
     */
    public function newAction(Request $request)
    {
        $Requisito = new Requisito();
        $form = $this->createForm('AdminBundle\Form\RequisitoType', $Requisito);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $em->persist($Requisito);
            $em->flush();

            // inicio linea de codigo para el flash de mensaje
            $status = "Se guardaron correctamente los datos de Tipo de Trabajo";
            $this->get( 'session' )->getFlashBag()->add( 'status', $status );
            // fin flash de mensaje
            return $this->redirectToRoute('requisito_show', array('id' => $Requisito->getId()));
        }

        return $this->render('AdminBundle:requisito:new.html.twig', array(
            'Requisito' => $Requisito,
            'form' => $form->createView(),
        ));
    }

    /**
     * Finds and displays a Requisito entity.
     *
     */
    public function showAction(Requisito $Requisito)
    {
        $deleteForm = $this->createDeleteForm($Requisito);

        return $this->render('AdminBundle:requisito:show.html.twig', array(
            'Requisito' => $Requisito,
            'delete_form' => $deleteForm->createView(),
        ));
    }

    /**
     * Displays a form to edit an existing Requisito entity.
     *
     */
    public function editAction(Request $request, Requisito $Requisito)
    {
        $deleteForm = $this->createDeleteForm($Requisito);
        $editForm = $this->createForm('AdminBundle\Form\RequisitoType', $Requisito);
        $editForm->handleRequest($request);

        if ($editForm->isSubmitted() && $editForm->isValid()) {
            $this->getDoctrine()->getManager()->flush();

            // inicio linea de codigo para el flash de mensaje
            $status = "Se guardaron correctamente los datos de Tipo de Trabajo";
            $this->get( 'session' )->getFlashBag()->add( 'status', $status );
            // fin flash de mensaje
            return $this->redirectToRoute('requisito_index');
        }

        return $this->render('AdminBundle:requisito:edit.html.twig', array(
            'Requisito' => $Requisito,
            'edit_form' => $editForm->createView(),
            'delete_form' => $deleteForm->createView(),
        ));
    }

    /**
     * Deletes a Requisito entity.
     *
     */
    public function deleteAction(Request $request, Requisito $Requisito)
    {
        $form = $this->createDeleteForm($Requisito);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $em = $this->getDoctrine()->getManager();
                $em->remove($Requisito);
                $em->flush();
            }catch(\Doctrine\DBAL\DBALException $e) {
                $this->get('session')->getFlashBag()->add('status', 'El registro no se puede borrar porque tiene registros activos');
                return $this->redirect($this->generateUrl('requisito_index'));
            }
        }

        return $this->redirectToRoute('requisito_index');
    }

    /**
     * Creates a form to delete a Requisito entity.
     *
     * @param Requisito $Requisito The Requisito entity
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createDeleteForm(Requisito $Requisito)
    {
        return $this->createFormBuilder()
            ->setAction($this->generateUrl('requisito_delete', array('id' => $Requisito->getId())))
            ->setMethod('DELETE')
            ->getForm()
        ;
    }
}
