<?php

namespace App\Form;

use App\Entity\Mantenimiento;
use App\Entity\TipoMantenimiento;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MantenimientoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        if (!$options['is_close']) {
            $builder
                ->add('tipoMantenimiento', EntityType::class, [
                    'class'         => TipoMantenimiento::class,
                    'choice_label'  => 'nombre',
                    'placeholder'   => '— Selecciona un tipo —',
                    'label'         => 'Tipo de mantenimiento',
                    'query_builder' => fn($repo) => $repo->createQueryBuilder('t')
                        ->where('t.activo = true')
                        ->orderBy('t.nombre', 'ASC'),
                ])
                ->add('problema', TextareaType::class, [
                    'label' => 'Descripción del problema',
                    'attr'  => ['rows' => 4, 'placeholder' => 'Describe el problema o motivo del mantenimiento…'],
                ])
                ->add('proveedor', TextType::class, [
                    'required' => false,
                    'label'    => 'Proveedor / Técnico',
                    'attr'     => ['placeholder' => 'Empresa o persona que realiza el mantenimiento'],
                ])
                ->add('fechaInicio', DateType::class, [
                    'widget' => 'single_text',
                    'label'  => 'Fecha de inicio',
                ])
                ->add('notas', TextareaType::class, [
                    'required' => false,
                    'label'    => 'Notas adicionales',
                    'attr'     => ['rows' => 3],
                ])
            ;
        } else {
            $builder
                ->add('solucion', TextareaType::class, [
                    'required' => false,
                    'label'    => 'Descripción de la solución',
                    'attr'     => ['rows' => 4, 'placeholder' => 'Describe qué se hizo para resolver el problema…'],
                ])
                ->add('costo', MoneyType::class, [
                    'required' => false,
                    'label'    => 'Costo',
                    'currency' => false,
                    'attr'     => ['placeholder' => '0.00'],
                ])
                ->add('fechaFin', DateType::class, [
                    'widget' => 'single_text',
                    'label'  => 'Fecha de cierre',
                ])
                ->add('notas', TextareaType::class, [
                    'required' => false,
                    'label'    => 'Notas adicionales',
                    'attr'     => ['rows' => 3],
                ])
            ;
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Mantenimiento::class,
            'is_close'   => false,
        ]);
    }
}
