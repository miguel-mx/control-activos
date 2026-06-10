<?php

namespace App\Form;

use App\Entity\ModeloProcesador;
use App\Enum\CategoriaProcesador;
use App\Enum\FabricanteProcesador;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ModeloProcesadorType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('fabricante', EnumType::class, [
                'class'        => FabricanteProcesador::class,
                'choice_label' => fn(FabricanteProcesador $e) => $e->label(),
                'placeholder'  => '— Selecciona fabricante —',
                'label'        => 'Fabricante',
            ])
            ->add('nombre')
            ->add('categoria', EnumType::class, [
                'class'        => CategoriaProcesador::class,
                'choice_label' => fn(CategoriaProcesador $e) => $e->label(),
                'placeholder'  => '— Selecciona categoría —',
                'label'        => 'Categoría',
            ]);

        if ($options['is_edit']) {
            $builder->add('activo', CheckboxType::class, [
                'required' => false,
                'label'    => 'Activo',
            ]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ModeloProcesador::class,
            'is_edit'    => false,
        ]);
    }
}
