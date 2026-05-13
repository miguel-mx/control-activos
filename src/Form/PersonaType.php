<?php
namespace App\Form;

use App\Entity\Persona;
use App\Entity\TipoPersona;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PersonaType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nombre')
            ->add('apellidos')
            ->add('cargo', null, [
                'required' => false,
            ])
            ->add('activo')
            ->add('tipoPersona', EntityType::class, [
                'class' => TipoPersona::class,
                'choice_label' => 'nombre',
                'placeholder' => 'Selecciona un tipo...',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Persona::class,
        ]);
    }
}
