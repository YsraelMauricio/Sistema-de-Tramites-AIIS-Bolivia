<?php

namespace AdminBundle\Controller;

use AdminBundle\Entity\Area;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;
// Session se coloca para sacar el mensaje flash de guardado correctamente
use Symfony\Component\HttpFoundation\Session\Session;

/**
 * Area controller.
 *
 */
class AreaController extends Controller
{
  // variable privada par mostrar el flash Session
    private $session;
  // función privada par mostrar el flash Session
    public function __construct () {
      $this->session=new Session();
    }


    /**
     * Lists all Area entities.
     *
     */
    public function indexAction()
    {
        $em = $this->getDoctrine()->getManager();

        $areas = $em->getRepository('AdminBundle:Area')->findAll();

        return $this->render('AdminBundle:area:index.html.twig', array(
            'areas' => $areas
        ));
        // return $this->render('AdminBundle:area:phps.html.php');

    }

    /**
     * Creates a new Area entity.
     *
     */
    public function newAction(Request $request)
    {
        $Area = new Area();
        $form = $this->createForm('AdminBundle\Form\AreaType', $Area);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em = $this->getDoctrine()->getManager();
            $em->persist($Area);
            $em->flush();

            // inicio linea de codigo para el flash de mensaje
            $status = "Se guardaron correctamente los datos de Area";
            $this->get( 'session' )->getFlashBag()->add( 'status', $status );
            // fin flash de mensaje
            return $this->redirectToRoute('area_show', array('id' => $Area->getId()));
        }

        return $this->render('AdminBundle:area:new.html.twig', array(
            'Area' => $Area,
            'form' => $form->createView(),
        ));
    }

    /**
     * Finds and displays a Area entity.
     *
     */
    public function showAction(Area $area)
    {
        $deleteForm = $this->createDeleteForm($area);

        return $this->render('AdminBundle:area:show.html.twig', array(
            'area' => $area,
            'delete_form' => $deleteForm->createView(),
        ));
    }

    /**
     * Displays a form to edit an existing Area entity.
     *
     */
    public function editAction(Request $request, Area $Area)
    {
        $deleteForm = $this->createDeleteForm($Area);
        $editForm = $this->createForm('AdminBundle\Form\AreaType', $Area);
        $editForm->handleRequest($request);

        if ($editForm->isSubmitted() && $editForm->isValid()) {
            $this->getDoctrine()->getManager()->flush();

            // inicio linea de codigo para el flash de mensaje
            $status = "Se guardaron correctamente los datos de Area";
            $this->get( 'session' )->getFlashBag()->add( 'status', $status );
            // fin flash de mensaje
            return $this->redirectToRoute('area_index');
        }

        return $this->render('AdminBundle:area:edit.html.twig', array(
            'Area' => $Area,
            'edit_form' => $editForm->createView(),
            'delete_form' => $deleteForm->createView(),
        ));
    }

    /**
     * Deletes a Area entity.
     *
     */
    public function deleteAction(Request $request, Area $Area)
    {
        $form = $this->createDeleteForm($Area);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $em = $this->getDoctrine()->getManager();
                $em->remove($Area);
                $em->flush();
            }catch(\Doctrine\DBAL\DBALException $e) {
                $this->get('session')->getFlashBag()->add('status', 'El registro no se puede borrar porque tiene registros activos');
                return $this->redirect($this->generateUrl('area_index'));
            }
        }

        return $this->redirectToRoute('area_index');
    }

    /**
     * Creates a form to delete a Area entity.
     *
     * @param Area $Area The Area entity
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createDeleteForm(Area $Area)
    {
        return $this->createFormBuilder()
            ->setAction($this->generateUrl('area_delete', array('id' => $Area->getId())))
            ->setMethod('DELETE')
            ->getForm()
        ;
    }
}
