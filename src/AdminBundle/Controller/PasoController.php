<?php

namespace AdminBundle\Controller;

use AdminBundle\Entity\Paso;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;
// Session se coloca para sacar el mensaje flash de guardado correctamente
use Symfony\Component\HttpFoundation\Session\Session;

/**
 * Paso controller.
 *
 */
class PasoController extends Controller
{
  // variable privada par mostrar el flash Session
    private $session;
  // función privada par mostrar el flash Session
    public function __construct () {
      $this->session=new Session();
    }


    /**
     * Lists all Paso entities.
     *
     */
    public function phpsAction()
    {
        return $this->render('AdminBundle:paso:phps.html.php');
    }

    public function pruebaAction()
    {

        return $this->render('AdminBundle:paso:prueba2.html.twig');
    }


    /**
     * Lists all Paso entities.
     *
     */
    public function indexAction()
    {
        $em = $this->getDoctrine()->getManager();

        $Pasos = $em->getRepository('AdminBundle:Paso')->findAll();

        $Tramites = $em->getRepository('AdminBundle:Tramite')->findAll();

        return $this->render('AdminBundle:paso:index.html.twig', array(
            'Pasos' => $Pasos, 'Tramites' => $Tramites
        ));
        // return $this->render('AdminBundle:paso:phps.html.php');

    }

    /**
     * Creates a new Paso entity.
     *
     */
    public function newAction(Request $request)
    {

        
        $Paso = new Paso();
        $form = $this->createForm('AdminBundle\Form\PasoType', $Paso);
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            
            $em = $this->getDoctrine()->getManager();

            $repository = $this->getDoctrine()
            ->getManager()
            ->getRepository('AdminBundle:Paso');
            
            $ultimos = $repository->findBy(array('idTramite' => $Paso->getIdTramite()),array('prioridad' => 'DESC'),1 ,0);
            $ultimo = !empty($ultimos) ? $ultimos[0]->getPrioridad() : 0;
            $Paso->setPrioridad($ultimo+1);
            $em->persist($Paso);
            $em->flush();

            // inicio linea de codigo para el flash de mensaje
            $status = "Se guardaron correctamente los datos de Tipo de Trabajo";
            $this->get( 'session' )->getFlashBag()->add( 'status', $status );
            // fin flash de mensaje
            return $this->redirectToRoute('paso_show', array('id' => $Paso->getId()));
        }

        return $this->render('AdminBundle:paso:new.html.twig', array(
            'Paso' => $Paso,
            'form' => $form->createView(),
        ));
    }

    /**
     * Finds and displays a Paso entity.
     *
     */
    public function showAction(Paso $Paso)
    {
        $deleteForm = $this->createDeleteForm($Paso);

        return $this->render('AdminBundle:paso:show.html.twig', array(
            'Paso' => $Paso,
            'delete_form' => $deleteForm->createView(),
        ));
    }

    /**
     * Displays a form to edit an existing Paso entity.
     *
     */
    public function editAction(Request $request, Paso $Paso)
    {
        $deleteForm = $this->createDeleteForm($Paso);
        $editForm = $this->createForm('AdminBundle\Form\PasoType', $Paso);
        $editForm->handleRequest($request);

        if ($editForm->isSubmitted() && $editForm->isValid()) {
            // echo var_dump($editForm);
            // exit;
            $this->getDoctrine()->getManager()->flush();

            // inicio linea de codigo para el flash de mensaje
            $status = "Se guardaron correctamente los datos de Tipo de Trabajo";
            $this->get( 'session' )->getFlashBag()->add( 'status', $status );
            // fin flash de mensaje
            return $this->redirectToRoute('paso_index');
        }

        return $this->render('AdminBundle:paso:edit.html.twig', array(
            'Paso' => $Paso,
            'edit_form' => $editForm->createView(),
            'delete_form' => $deleteForm->createView(),
        ));
    }

    /**
     * Deletes a Paso entity.
     *
     */
    public function deleteAction(Request $request, Paso $Paso)
    {
        $form = $this->createDeleteForm($Paso);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $em = $this->getDoctrine()->getManager();
                $em->remove($Paso);
                $em->flush();
            }catch(\Doctrine\DBAL\DBALException $e) {
                $this->get('session')->getFlashBag()->add('status', 'El registro no se puede borrar porque tiene registros activos');
                return $this->redirect($this->generateUrl('paso_index'));
            }
        }

        return $this->redirectToRoute('paso_index');
    }

    /**
     * Creates a form to delete a Paso entity.
     *
     * @param Paso $Paso The Paso entity
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createDeleteForm(Paso $Paso)
    {
        return $this->createFormBuilder()
            ->setAction($this->generateUrl('paso_delete', array('id' => $Paso->getId())))
            ->setMethod('DELETE')
            ->getForm()
        ;
    }
}
