<?php

namespace App\Form;

use App\Entity\TipoEquipo;
use App\Enum\CategoriaActivo;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TipoEquipoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nombre')
            ->add('categoriaActivo', EnumType::class, [
                'class'        => CategoriaActivo::class,
                'choice_label' => fn(CategoriaActivo $e) => $e->label(),
                'placeholder'  => '— Sin detalle técnico —',
                'label'        => 'Categoría de detalle',
                'required'     => false,
            ]);

        if ($options['is_edit']) {
            $builder->add('activo', CheckboxType::class, [
                'required' => false,
                'label' => 'Activo',
            ]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => TipoEquipo::class,
            'is_edit' => false,
        ]);
    }
}
