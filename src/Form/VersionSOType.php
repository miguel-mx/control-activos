<?php

namespace App\Form;

use App\Entity\SistemaOperativo;
use App\Entity\VersionSO;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class VersionSOType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('sistemaOperativo', EntityType::class, [
                'class'        => SistemaOperativo::class,
                'choice_label' => 'nombre',
                'label'        => 'Sistema operativo',
                'placeholder'  => '— Selecciona un OS —',
                'query_builder' => fn($repo) => $repo->createQueryBuilder('s')
                    ->andWhere('s.activo = true')
                    ->orderBy('s.nombre', 'ASC'),
            ])
            ->add('nombre');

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
            'data_class' => VersionSO::class,
            'is_edit'    => false,
        ]);
    }
}
