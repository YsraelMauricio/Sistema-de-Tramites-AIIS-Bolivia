<?php

namespace AdminBundle\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
// se usa para jalar las tablas tipo
// use Symfony\Bridge\Doctrine\Form\Type\EntityType;
// Usamos los diferentes tipo de campo
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
// use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;

class UsuarioimgType extends AbstractType
{
    /**
     * {@inheritdoc}
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
        ->add('foto', FileType::class,array (
              'required'=> False,
              'data_class'=>null, //para indicar que es indepediente y no pertenece al entity para manejar manualmente
              "attr"=>array("class"=>"form-control","accept"=>"image/png, .jpeg, .jpg")
              )) 
        ->add('save', SubmitType::class,
                array('label' => ' Guardar',
                'attr' => array('class' => 'btn btn-default')) // fa fa-floppy-o --> es el icono del boton
              );
    }

    /**
     * {@inheritdoc}
     */
    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults(array(
            'data_class' => 'AdminBundle\Entity\Usuario'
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
