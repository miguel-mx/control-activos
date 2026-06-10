<?php

namespace App\Form;

use App\Entity\ModeloProcesador;
use App\Entity\SistemaOperativo;
use App\Entity\TabletDetail;
use App\Entity\VersionSO;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TabletDetailType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('procesador', EntityType::class, [
                'class'        => ModeloProcesador::class,
                'choice_label' => fn(ModeloProcesador $m) => $m->getFabricante()->label() . ' ' . $m->getNombre(),
                'placeholder'  => '— Selecciona procesador —',
                'label'        => 'Procesador',
                'required'     => false,
                'query_builder' => fn($repo) => $repo->createQueryBuilder('m')
                    ->andWhere('m.activo = true')
                    ->orderBy('m.fabricante', 'ASC')
                    ->addOrderBy('m.nombre', 'ASC'),
            ])
            ->add('ramGb', IntegerType::class, [
                'label'    => 'RAM (GB)',
                'required' => false,
                'attr'     => ['min' => 1],
            ])
            ->add('almacenamientoGb', IntegerType::class, [
                'label'    => 'Almacenamiento (GB)',
                'required' => false,
                'attr'     => ['min' => 1],
            ])
            ->add('sistemaOperativo', EntityType::class, [
                'class'        => SistemaOperativo::class,
                'choice_label' => 'nombre',
                'placeholder'  => '— Selecciona OS —',
                'label'        => 'Sistema operativo',
                'required'     => false,
                'query_builder' => fn($repo) => $repo->createQueryBuilder('s')
                    ->andWhere('s.activo = true')
                    ->orderBy('s.nombre', 'ASC'),
            ])
            ->add('versionSO', EntityType::class, [
                'class'        => VersionSO::class,
                'choice_label' => fn(VersionSO $v) => $v->getSistemaOperativo()->getNombre() . ' ' . $v->getNombre(),
                'placeholder'  => '— Selecciona versión —',
                'label'        => 'Versión',
                'required'     => false,
                'query_builder' => fn($repo) => $repo->createQueryBuilder('v')
                    ->join('v.sistemaOperativo', 's')
                    ->andWhere('v.activo = true')
                    ->orderBy('s.nombre', 'ASC')
                    ->addOrderBy('v.nombre', 'ASC'),
            ])
            ->add('tamanoPantallaInches', NumberType::class, [
                'label'    => 'Tamaño de pantalla (pulgadas)',
                'required' => false,
                'scale'    => 1,
                'attr'     => ['step' => '0.1', 'min' => '0', 'placeholder' => 'Ej. 10.9'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'      => TabletDetail::class,
            'csrf_protection' => false,
        ]);
    }
}
