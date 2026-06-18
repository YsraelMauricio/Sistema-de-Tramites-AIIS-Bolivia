<?php

namespace AdminBundle\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
// se usa para jalar las tablas tipo
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
// Usamos los diferentes tipo de campo
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;

class TramiteType extends AbstractType
{
    /**
     * {@inheritdoc}
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('nombre', TextType::class, array('attr'=> array('class'=>'form-control')))
            ->add('sigla', TextType::class, array('attr'=> array('class'=>'form-control')))
            ->add('descripcion', TextareaType::class, array('attr'=> array('class'=>'textarea_editor form-control','rows'=>'10')))
            ->add('estado', ChoiceType::class, array(
                'choices' => array(
                    'Activo' => 'Activo',
                    'Inactivo' => 'Inactivo',
                ),
                'required'    => false,
                'placeholder' => 'Seleccione Estado',
                'empty_data'  => null,
                'attr'=> array('class'=>'form-control')
            ))
            ->add('save', SubmitType::class, array('label' => ' Guardar',
                'attr' => array('class' => 'btn btn-default')) // fa fa-floppy-o --> es el icono del boton
                );
    }/**
     * {@inheritdoc}
     */
    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(array(
            'data_class' => 'AdminBundle\Entity\Tramite'
        ));
    }

    /**
     * {@inheritdoc}
     */
    public function getBlockPrefix()
    {
        return 'adminbundle_tramite';
    }


}
