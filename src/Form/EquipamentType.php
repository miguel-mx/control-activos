<?php
namespace App\Form;

use App\Entity\Equipament;
use App\Entity\EstadoEquipo;
use App\Entity\Location;
use App\Entity\Marca;
use App\Entity\Persona;
use App\Entity\TipoEquipo;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EquipamentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('numeroInventario')
            ->add('numeroSerie', null, [
                'required' => false,
            ])
            ->add('modelo', null, [
                'required' => false,
            ])
            ->add('observaciones', TextareaType::class, [
                'required' => false,
            ])
            ->add('activo')
            ->add('marca', EntityType::class, [
                'class' => Marca::class,
                'choice_label' => 'nombre',
                'placeholder' => 'Selecciona una marca...',
            ])
            ->add('tipoEquipo', EntityType::class, [
                'class' => TipoEquipo::class,
                'choice_label' => 'nombre',
                'placeholder' => 'Selecciona un tipo...',
            ])
            ->add('estadoEquipo', EntityType::class, [
                'class' => EstadoEquipo::class,
                'choice_label' => 'nombre',
                'placeholder' => 'Selecciona un estado...',
            ])
            ->add('persona', EntityType::class, [
                'class' => Persona::class,
                'choice_label' => 'nombre',
                'placeholder' => 'Selecciona un responsable...',
                'required' => false,
            ])
            ->add('location', EntityType::class, [
                'class' => Location::class,
                'choice_label' => 'nombre',
                'placeholder' => 'Selecciona una ubicación...',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Equipament::class,
        ]);
    }
}
