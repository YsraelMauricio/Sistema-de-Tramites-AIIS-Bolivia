<?php

namespace AdminBundle\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
// se usa para jalar las tablas tipo
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
// Usamos los diferentes tipo de campo
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
// use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
// use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;

class UsuarioType extends AbstractType
{
    /**
     * {@inheritdoc}
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {

        $user = $options['usuario'];
//        var_dump($user->getId()); exit();
        if($user->getRole() == 'ROLE_ADMIN')
            $choices = [
                'Administrador' => 'ROLE_ADMIN',
                'Cliente' => 'ROLE_CLIENTE'
            ];
        else
        $choices = [
                'Cliente' => 'ROLE_CLIENTE'
                ];

        $builder

        ->add('role', ChoiceType::class, array(
              'choices' => $choices,
              'required'    => false,
              'placeholder' => 'Seleccione un Rol',
              'empty_data'  => null,
              'attr' => array('class' => 'form-control', 'id'=>'inputEmail3')
              )
              )
        ->add('foto', FileType::class,array (
              'required'=> False,
              'data_class'=>null, //para indicar que es indepediente y no pertenece al entity para manejar manualmente
              'attr'=>array("class"=>"form-control fileinput fileinput-new input-group","accept"=>"image/png, .jpeg, .jpg")
              )) 
        ->add('nombre', TextType::class, array('attr'=> array('class'=>'form-control', 'id'=>'inputEmail3')))
        ->add('paterno', TextType::class, array('attr'=> array('class'=>'form-control', 'id'=>'inputEmail3')))
        ->add('materno', TextType::class, array('attr'=> array('class'=>'form-control', 'id'=>'inputEmail3')))
        ->add('ci', TextType::class, array('attr'=> array('class'=>'form-control', 'id'=>'inputEmail3')))
        ->add('idCiDepartamento',EntityType::class, array('class'=>'AdminBundle:Departamento','choice_label'=>'nombre',
              'attr' => array('class' => 'form-control', 'id'=>'inputEmail3')))
        ->add('gradoAcademico', ChoiceType::class, array(
              'choices' => array(
              'BACHILLER' => 'BACHILLER',
              'TÉCNICO' => 'TÉCNICO',
              'LICENCIATURA' => 'LICENCIATURA',
              'MAESTRÍA' => 'MAESTRIA',
              'DOCTORADO' => 'DOCTORADO'
              ),
              'required'    => false,
              'placeholder' => 'Seleccione Nivel Academico',
              'empty_data'  => null,
              'attr' => array('class' => 'form-control', 'id'=>'inputEmail3')
              ))
        ->add('email', EmailType::class, array('attr'=> array('class'=>'form-control', 'id'=>'inputEmail3')))
        ->add('telefono', TextType::class, array('attr'=> array('class'=>'form-control', 'id'=>'inputEmail3', 'maxlength'=>8, 'onkeypress'=>'return controlnum(event)')))
        ->add('usuario', TextType::class, array('attr'=> array('class'=>'form-control', 'id'=>'inputEmail3')))
        ->add('password', PasswordType::class, array('attr'=> array('class'=>'form-control', 'id'=>'inputEmail3')))
        ->add('direccion', TextareaType::class, array('attr'=> array('class'=>'form-control', 'id'=>'inputEmail3')))
        ->add('observaciones', TextareaType::class, array('attr'=> array('class'=>'form-control', 'id'=>'inputEmail3')))
        ->add('save', SubmitType::class,
                array('label' => ' Guardar',
                'attr' => array('class' => 'btn btn-default')) // fa fa-floppy-o --> es el icono del boton
              );
    }/**
     * {@inheritdoc}
     */
    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(array(
            'data_class' => 'AdminBundle\Entity\Usuario',
            'usuario' => null
        ));
    }

    /**
     * {@inheritdoc}
     */
    public function getBlockPrefix()
    {
        return 'adminbundle_usuario';
    }

}
