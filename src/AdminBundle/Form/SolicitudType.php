<?php

namespace AdminBundle\Form;

use AdminBundle\Entity\Usuario;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SolicitudType extends AbstractType
{
    /**
     * {@inheritdoc}
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {

        $builder
//            ->add('estado')
            ->add('cliente', EntityType::class, [
                'class' => 'AdminBundle:Usuario',
                'placeholder' => '--- Seleecione un cliente',
                'choice_label' => function($usuario){
                    if($usuario->getNombre()!='ADMIN')
                        return $usuario->getNombre().' '.$usuario->getPaterno().' '.$usuario->getMaterno();
                    else
                        return "SOLICITADO POR EL ADMINISTRADOR";
                },
                'multiple' => false, // a user can select only one option per submission
                'expanded' => false, // options will be presented in a <select> element; set this to true, to present the data as checkboxes
                'attr' => array('class' => 'form-control', 'id'=>'inputEmail3')
            ])    

            ->add('descripcion', TextType::class, array('attr'=> array('class'=>'form-control')))
            ->add('observacion', TextType::class, array('attr'=> array('class'=>'form-control')))
            ->add('idTramite', EntityType::class, [
                'class' => 'AdminBundle:Tramite',
                'placeholder' => '--- Seleecione tramite',
                'choice_label' => function($tramite){
                    return $tramite->getNombre();
                },
                'multiple' => false, // a user can select only one option per submission
                'expanded' => false, // options will be presented in a <select> element; set this to true, to present the data as checkboxes
                'attr' => array('class' => 'form-control', 'id'=>'inputEmail3')
            ])    
            ->add('save', SubmitType::class,
                array('label' => ' Guardar',
                    'attr' => array('class' => 'btn btn-default')) // fa fa-floppy-o --> es el icono del boton
            );
        ;

    }/**
     * {@inheritdoc}
     */
    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(array(
            'data_class' => 'AdminBundle\Entity\Solicitud',
        ));
    }

    /**
     * {@inheritdoc}
     */
    public function getBlockPrefix()
    {
        return 'adminbundle_solicitud';
    }


}
