<?php

namespace AdminBundle\Form;

use Symfony\Component\Form\AbstractType;

use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Form\FormInterface;
use AdminBundle\Entity\Requisito;

// use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
// se usa para jalar las tablas tipo
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
// Usamos los diferentes tipo de campo
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
// use Symfony\Component\Form\Extension\Core\Type\TextareaType;
// use Symfony\Component\Form\Extension\Core\Type\EmailType;
// use Symfony\Component\Form\Extension\Core\Type\NumberType;
// use Symfony\Component\Form\Extension\Core\Type\PasswordType;
// use Symfony\Component\Form\Extension\Core\Type\DateType;
// use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
// use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
// use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;

class PasoType extends AbstractType
{

    /**
     * {@inheritdoc}
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('nombre', TextType::class, array('attr'=> array('class'=>'form-control')))
            ->add('plazo', TextType::class, array('attr'=> array('class'=>'form-control')))
            ->add('prioridad', HiddenType::class, array('attr'=> array('min'=>1,'class'=>'form-control')))
            ->add('idTramite',EntityType::class,
                ['class'=>'AdminBundle:Tramite',
                    'choice_label'=>'nombre',
                    'attr' => array('class' => 'form-control'),
                    'placeholder' => '---- Escoge un Tramite',
                ])
            ->add('requisito', TextType::class, array('attr'=> array('class'=>'form-control')))

            ->add('idArea',EntityType::class,
                ['class'=>'AdminBundle:Area',
                    'choice_label'=>'nombre',
                    'attr' => array('class' => 'form-control'),
                    'placeholder' => '---- Seleccione destino',
                ])

            ->add('save', SubmitType::class, array('label' => ' Guardar',
                'attr' => array('class' => 'btn btn-default')) // fa fa-floppy-o --> es el icono del boton
                );

    }/**
     * {@inheritdoc}
     */
    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(array(
            'data_class' => 'AdminBundle\Entity\Paso'
        ));
    }

    /**
     * {@inheritdoc}
     */
    public function getBlockPrefix()
    {
        return 'adminbundle_Paso';
    }


}
