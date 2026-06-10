<?php

namespace App\Form;

use App\Entity\PrinterDetail;
use App\Enum\TecnologiaImpresora;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PrinterDetailType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('tecnologia', EnumType::class, [
                'class'        => TecnologiaImpresora::class,
                'choice_label' => fn(TecnologiaImpresora $e) => $e->label(),
                'placeholder'  => '— Selecciona tecnología —',
                'label'        => 'Tecnología',
                'required'     => false,
            ])
            ->add('esColor', CheckboxType::class, [
                'label'    => 'Imprime en color',
                'required' => false,
            ])
            ->add('duplex', CheckboxType::class, [
                'label'    => 'Impresión dúplex (doble cara)',
                'required' => false,
            ])
            ->add('redEnabled', CheckboxType::class, [
                'label'    => 'Conectividad de red (Ethernet)',
                'required' => false,
            ])
            ->add('wifiEnabled', CheckboxType::class, [
                'label'    => 'Wi-Fi',
                'required' => false,
            ])
            ->add('modeloCartucho', TextType::class, [
                'label'    => 'Modelo de cartucho / tóner',
                'required' => false,
                'attr'     => ['placeholder' => 'Ej. HP 305A, Canon PG-540'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'      => PrinterDetail::class,
            'csrf_protection' => false,
        ]);
    }
}
