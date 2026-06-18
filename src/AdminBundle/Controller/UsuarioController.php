<?php

namespace AdminBundle\Controller;

use AdminBundle\Entity\Usuario;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;
// Session se coloca para sacar el mensaje flash de guardado correctamente
use Symfony\Component\HttpFoundation\Session\Session;

/**
 * Usuario controller.
 *
 */
class UsuarioController extends Controller
{
  // variable privada par mostrar el flash Session
    private $session;

  // función privada par mostrar el flash Session
    //Saca el error "Warning: session_cache_limiter(): Cannot change cache limiter when session is active"
//    public function __construct () {
//      $this->session=new Session();
//    }

    /**
     * Lists all usuario entities.
     *
     */
    public function indexAction()
    {
        $em = $this->getDoctrine()->getManager();

        $usuarios = $em->getRepository('AdminBundle:Usuario')->findAll();

        return $this->render('AdminBundle:usuario:index.html.twig', array(
            'usuarios' => $usuarios,
        ));
    }

    /**
     * Creates a new usuario entity.
     *
     */
    public function newAction(Request $request)
    {
        $usuario = new Usuario();
        $form = $this->createForm('AdminBundle\Form\UsuarioType', $usuario, array('usuario'=> $this->getUser()));
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
          // inicio encriptación Password
          $password = $form->get('password')->getData();

          $encoder = $this->container->get('security.password_encoder');
          $encoded = $encoder->encodePassword($usuario,$password);

          $usuario->setPassword($encoded);
          // Fin encriptación Password
          
            $em = $this->getDoctrine()->getManager();

          // codigo para subir archivo por input tipe='file' y direccionar donde se guarda
              $file = $form["foto"]->getData();

              if ($file <> null) {  

          //  extrae la extención del archivo
              $ext =  $file->guessExtension();
          // al archivo subido de asigna la fecha como nombre y concatena su extención
              $file_name = time().".".$ext;
          // el archivo lo guarda dentro de web/foto/ con el nuevo nombre  
              $file->move("foto",$file_name);
          // escribe en la base de datos en la columba "foto" el nombre el archivo 
              $usuario->setFoto($file_name); 
            } else{
              $file_name = 'desconocido.png';
              $usuario->setFoto($file_name); 
            }

            $em->persist($usuario);
            $em->flush();
            // inicio linea de codigo para el flash de mensaje
            $status = "Se guardaron correctamente los datos del Usuario";
            $this->get( 'session' )->getFlashBag()->add( 'status', $status );
            // fin flash de mensaje
            return $this->redirectToRoute('usuario_show', array('id' => $usuario->getId()));
        }

        return $this->render('AdminBundle:usuario:new.html.twig', array(
            'usuario' => $usuario,
            'form' => $form->createView(),
        ));
    }

    /**
     * Creates a new usuario entity.
     *
     */
    public function newclienteAction(Request $request)
    {
        $usuario = new Usuario();
        $form = $this->createForm('AdminBundle\Form\ClienteType', $usuario);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
          // inicio encriptación Password
          $password = $form->get('password')->getData();

          $encoder = $this->container->get('security.password_encoder');
          $encoded = $encoder->encodePassword($usuario,$password);

          $usuario->setPassword($encoded);
          // Fin encriptación Password
          
            $em = $this->getDoctrine()->getManager();

          // codigo para subir archivo por input tipe='file' y direccionar donde se guarda
              $file = $form["foto"]->getData();

              if ($file <> null) {  

          //  extrae la extención del archivo
              $ext =  $file->guessExtension();
          // al archivo subido de asigna la fecha como nombre y concatena su extención
              $file_name = time().".".$ext;
          // el archivo lo guarda dentro de web/foto/ con el nuevo nombre  
              $file->move("foto",$file_name);
          // escribe en la base de datos en la columba "foto" el nombre el archivo 
              $usuario->setFoto($file_name); 
            } else{
              $file_name = 'desconocido.png';
              $usuario->setFoto($file_name); 
            }

            $em->persist($usuario);
            $em->flush();
            // inicio linea de codigo para el flash de mensaje
            $status = "Se guardaron correctamente los datos del Usuario";
            $this->get( 'session' )->getFlashBag()->add( 'status', $status );
            // fin flash de mensaje
            return $this->redirectToRoute('usuario_show', array('id' => $usuario->getId()));
        }

        return $this->render('AdminBundle:usuario:newcliente.html.twig', array(
            'usuario' => $usuario,
            'form' => $form->createView(),
        ));
    }

    /**
     * Finds and displays a usuario entity.
     *
     */
    public function showAction(Usuario $usuario)
    {
        $deleteForm = $this->createDeleteForm($usuario);

        return $this->render('AdminBundle:usuario:show.html.twig', array(
            'usuario' => $usuario,
            'delete_form' => $deleteForm->createView(),
        ));
    }

    /**
     * Displays a form to edit an existing usuario entity.
     *
     */
    public function editAction(Request $request, Usuario $usuario,$id)
    {
        $deleteForm = $this->createDeleteForm($usuario);
        $editForm = $this->createForm('AdminBundle\Form\UsuarioeditType', $usuario, array('usuario'=> $this->getUser()));
        $editForm->handleRequest($request);
 
        if ($editForm->isSubmitted() && $editForm->isValid()) {
          // inicio encriptación Password
          $password = $editForm->get('password')->getData();

          $encoder = $this->container->get('security.password_encoder');
          $encoded = $encoder->encodePassword($usuario,$password);

          $usuario->setPassword($encoded);
          // Fin encriptación Password

            $em = $this->getDoctrine()->getManager();
            $em->persist($usuario);
            $em->flush();

            // inicio linea de codigo para el flash de mensaje
            $status = "Se guardaron correctamente las Modificaciones";
            $this->get( 'session' )->getFlashBag()->add( 'status', $status );
            // fin flash de mensaje

//            var_dump(($this->getUser())->getRole()); exit();
            if(($this->getUser())->getRole() == 'ROLE_ADMIN')
                return $this->redirectToRoute('usuario_index');
            else
                return $this->redirectToRoute('admin_homepage');
        }

        return $this->render('AdminBundle:usuario:edit.html.twig', array(
            'usuario' => $usuario,
            'edit_form' => $editForm->createView(),
            'delete_form' => $deleteForm->createView(),
        ));
    }

    /**
     * Displays a form to edit an existing usuario entity.
     *
     */
    public function editclienteAction(Request $request, Usuario $usuario,$id)
    {
        $deleteForm = $this->createDeleteForm($usuario);
        $editForm = $this->createForm('AdminBundle\Form\ClienteditType', $usuario);
        $editForm->handleRequest($request);
 
        if ($editForm->isSubmitted() && $editForm->isValid()) {
          // inicio encriptación Password
          $password = $editForm->get('password')->getData();

          $encoder = $this->container->get('security.password_encoder');
          $encoded = $encoder->encodePassword($usuario,$password);

          $usuario->setPassword($encoded);
          // Fin encriptación Password

            $em = $this->getDoctrine()->getManager();
            $em->persist($usuario);
            $em->flush();

            // inicio linea de codigo para el flash de mensaje
            $status = "Se guardaron correctamente las Modificaciones";
            $this->get( 'session' )->getFlashBag()->add( 'status', $status );
            // fin flash de mensaje
            return $this->redirectToRoute('admin_homepage');
        }

        return $this->render('AdminBundle:usuario:editcliente.html.twig', array(
            'usuario' => $usuario,
            'edit_form' => $editForm->createView(),
            'delete_form' => $deleteForm->createView(),
        ));
    }

    /**
     * Displays a form to edit an existing usuario entity.
     *
     */
    public function editimgAction(Request $request, Usuario $usuario)
    {
        $editForm = $this->createForm('AdminBundle\Form\UsuarioimgType', $usuario);
        $editForm->handleRequest($request);
        
        if ($editForm->isSubmitted()){
      // IMPORTANTE. liena de abajo nos permite ver errores que de otra forma no se puede 
      // dump($editForm->getErrors(true)); die(); 
      
      //  IMPORTANTE. la condición if de abajo nos sirve para editar la subida de un archivo en caso contrario no se puede 
        if ( false === $editForm->isValid()) {

              $em = $this->getDoctrine()->getManager();

          // codigo para subir archivo por input tipe='file' y direccionar donde se guarda
              $file = $editForm["foto"]->getData();

              if ($file <> null) {  
                
          //  extrae la extención del archivo
              $ext =  $file->guessExtension();
          // al archivo subido de asigna la fecha como nombre y concatena su extención
              $file_name = time().".".$ext;
          // el archivo lo guarda dentro de web/foto/ con el nuevo nombre  
              $file->move("foto",$file_name);
          // escribe en la base de datos en la columba "foto" el nombre el archivo 
              $usuario->setFoto($file_name); 
            } else{
              $file_name = 'desconocido.png';
              $usuario->setFoto($file_name); 
            }
            

            $em->persist($usuario);
            $em->flush();
            // inicio linea de codigo para el flash de mensaje
            $status = "Se guardaron correctamente las Modificaciones";
            $this->get( 'session' )->getFlashBag()->add( 'status', $status );
            // fin flash de mensaje
            return $this->redirectToRoute('usuario_edit', array('id' => $usuario->getId()));
        }
       // dump($editForm["foto"]->getData()); die(); 
      }

        return $this->render('AdminBundle:usuario:editimg.html.twig', array(
            'usuario' => $usuario,
            'edit_form' => $editForm->createView(),
        ));
    }


    /**
     * Deletes a usuario entity.
     *
     */
    public function deleteAction(Request $request, Usuario $usuario)
    {
        $form = $this->createDeleteForm($usuario);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $em = $this->getDoctrine()->getManager();
                $em->remove($usuario);
                $em->flush();
            }catch(\Doctrine\DBAL\DBALException $e) {
                $this->get('session')->getFlashBag()->add('status', 'El registro no se puede borrar porque tiene registros activos');
                return $this->redirect($this->generateUrl('usuario_index'));
            }
        }
        // inicio linea de codigo para el flash de mensaje
        $status = "Se Borro Correctamente";
        $this->get( 'session' )->getFlashBag()->add( 'status', $status );
        // fin flash de mensaje
        return $this->redirectToRoute('usuario_index');
    }

    /**
     * Creates a form to delete a usuario entity.
     *
     * @param Usuario $usuario The usuario entity
     *
     * @return \Symfony\Component\Form\Form The form
     */
    private function createDeleteForm(Usuario $usuario)
    {
        return $this->createFormBuilder()
            ->setAction($this->generateUrl('usuario_delete', array('id' => $usuario->getId())))
            ->setMethod('DELETE')
            ->getForm()
        ;
    }
}
