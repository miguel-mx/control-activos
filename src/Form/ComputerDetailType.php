<?php

namespace App\Form;

use App\Entity\ComputerDetail;
use App\Entity\ModeloProcesador;
use App\Entity\SistemaOperativo;
use App\Entity\VersionSO;
use App\Enum\FactorFormatoPC;
use App\Enum\TipoDisco;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Ip;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\Regex;

class ComputerDetailType extends AbstractType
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
            ->add('nucleosCpu', IntegerType::class, [
                'label'    => 'Núcleos CPU',
                'required' => false,
                'attr'     => ['min' => 1],
            ])
            ->add('frecuenciaCpuGhz', NumberType::class, [
                'label'    => 'Frecuencia CPU (GHz)',
                'required' => false,
                'scale'    => 2,
                'attr'     => ['step' => '0.01', 'min' => '0'],
            ])
            ->add('ramGb', IntegerType::class, [
                'label'    => 'RAM (GB)',
                'required' => false,
                'attr'     => ['min' => 1],
            ])
            ->add('discoCapacidadGb', IntegerType::class, [
                'label'    => 'Capacidad de disco (GB)',
                'required' => false,
                'attr'     => ['min' => 1],
            ])
            ->add('tipoDisco', EnumType::class, [
                'class'        => TipoDisco::class,
                'choice_label' => fn(TipoDisco $e) => $e->label(),
                'placeholder'  => '— Selecciona tipo —',
                'label'        => 'Tipo de disco',
                'required'     => false,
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
            ->add('factorFormato', EnumType::class, [
                'class'        => FactorFormatoPC::class,
                'choice_label' => fn(FactorFormatoPC $e) => $e->label(),
                'placeholder'  => '— Selecciona formato —',
                'label'        => 'Factor de forma',
                'required'     => false,
            ])
            ->add('direccionMac', TextType::class, [
                'label'       => 'Dirección MAC',
                'required'    => false,
                'constraints' => [
                    new Regex([
                        'pattern' => '/^([0-9A-Fa-f]{2}[:\-]){5}[0-9A-Fa-f]{2}$/',
                        'message' => 'Formato inválido. Ejemplo: AA:BB:CC:DD:EE:FF',
                    ]),
                ],
                'attr' => ['placeholder' => 'AA:BB:CC:DD:EE:FF'],
            ])
            ->add('ip', TextType::class, [
                'label'       => 'Dirección IP',
                'required'    => false,
                'constraints' => [
                    new Ip(['version' => 'all']),
                ],
                'attr' => ['placeholder' => '192.168.1.1'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'       => ComputerDetail::class,
            'csrf_protection'  => false,
        ]);
    }
}
