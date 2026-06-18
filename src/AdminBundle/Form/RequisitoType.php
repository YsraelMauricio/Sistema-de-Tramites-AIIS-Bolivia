<?php

namespace AdminBundle\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class RequisitoType extends AbstractType
{
    /**
     * {@inheritdoc}
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
        ->add('detalle',TextType::class, array('attr'=> array('class'=>'form-control')))
        ->add('cantidad',IntegerType::class, array('attr'=> array('class'=>'form-control')))
        ->add('tipo', ChoiceType::class, array(
            'choices' => array(
            'Fotocopia simple'      => 'Fotocopia simple',
            'Fotocopia legalizada'  => 'Fotocopia legalizada',
            'Original'              => 'original'
            ),
            'required'    => false,
            'placeholder' => '--- Seleccione tipo',
            'empty_data'  => null,
            'attr' => array('class' => 'form-control', 'id'=>'inputEmail3')
            ))       
        ->add('observaciones',TextareaType::class, array('attr'=> array('class'=>'form-control')))
        // ->add('idTramite',EntityType::class, array(
        //     'class'=>'AdminBundle:Tramite','choice_label'=>'nombre',
        //     'attr'=> array('class'=>'form-control')))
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
    }/**
     * {@inheritdoc}
     */
    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(array(
            'data_class' => 'AdminBundle\Entity\Requisito'
        ));
    }

    /**
     * {@inheritdoc}
     */
    public function getBlockPrefix()
    {
        return 'adminbundle_requisito';
    }


}
