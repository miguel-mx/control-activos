<?php

namespace App\Form;

use App\Entity\TipoMantenimiento;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TipoMantenimientoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('nombre');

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
            'data_class' => TipoMantenimiento::class,
            'is_edit' => false,
        ]);
    }
}
