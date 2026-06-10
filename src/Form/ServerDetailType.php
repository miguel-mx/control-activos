<?php

namespace App\Form;

use App\Entity\ModeloProcesador;
use App\Entity\ServerDetail;
use App\Entity\SistemaOperativo;
use App\Entity\VersionSO;
use App\Enum\FactorFormatoServidor;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Ip;

class ServerDetailType extends AbstractType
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
            ->add('cantidadProcesadores', IntegerType::class, [
                'label'    => 'Cantidad de procesadores (sockets)',
                'required' => false,
                'attr'     => ['min' => 1],
            ])
            ->add('nucleosPorProcesador', IntegerType::class, [
                'label'    => 'Núcleos por procesador',
                'required' => false,
                'attr'     => ['min' => 1],
            ])
            ->add('ramGb', IntegerType::class, [
                'label'    => 'RAM (GB)',
                'required' => false,
                'attr'     => ['min' => 1],
            ])
            ->add('configuracionDisco', TextType::class, [
                'label'    => 'Configuración de disco',
                'required' => false,
                'attr'     => ['placeholder' => 'Ej. RAID-1, RAID-5, JBOD'],
            ])
            ->add('capacidadTotalDiscoGb', IntegerType::class, [
                'label'    => 'Capacidad total de disco (GB)',
                'required' => false,
                'attr'     => ['min' => 1],
            ])
            ->add('factorFormato', EnumType::class, [
                'class'        => FactorFormatoServidor::class,
                'choice_label' => fn(FactorFormatoServidor $e) => $e->label(),
                'placeholder'  => '— Selecciona formato —',
                'label'        => 'Factor de forma',
                'required'     => false,
            ])
            ->add('unidadesRack', IntegerType::class, [
                'label'    => 'Unidades de rack (U)',
                'required' => false,
                'attr'     => ['min' => 1, 'placeholder' => 'Ej. 1, 2, 4'],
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
            ->add('ip', TextType::class, [
                'label'       => 'Dirección IP principal',
                'required'    => false,
                'constraints' => [new Ip(['version' => 'all'])],
                'attr'        => ['placeholder' => '192.168.1.10'],
            ])
            ->add('ipGestion', TextType::class, [
                'label'       => 'IP de gestión (iLO / iDRAC / BMC)',
                'required'    => false,
                'constraints' => [new Ip(['version' => 'all'])],
                'attr'        => ['placeholder' => '192.168.1.11'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'      => ServerDetail::class,
            'csrf_protection' => false,
        ]);
    }
}
