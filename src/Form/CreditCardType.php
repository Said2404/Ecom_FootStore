<?php

namespace App\Form;

use App\Entity\CreditCard;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class CreditCardType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('number', TextType::class, [
                'label' => 'Numéro de carte',
                'attr' => [
                    'placeholder' => '1234 5678 9012 3456',
                    'maxlength' => 19,
                    'class' => 'form-control',
                ],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Le numéro de carte est obligatoire']),
                    new Assert\Regex([
                        'pattern' => '/^\d{13,19}$/',
                        'message' => 'Le numéro de carte doit contenir entre 13 et 19 chiffres'
                    ])
                ]
            ])
            ->add('expirationDate', TextType::class, [
                'label' => 'Date d\'expiration',
                'attr' => [
                    'placeholder' => 'MM/YY',
                    'maxlength' => 5,
                    'class' => 'form-control',
                ],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'La date d\'expiration est obligatoire']),
                    new Assert\Regex([
                        'pattern' => '/^\d{2}\/\d{2}$/',
                        'message' => 'Format: MM/YY'
                    ])
                ]
            ])
            ->add('cvv', TextType::class, [
                'label' => 'CVV',
                'attr' => [
                    'placeholder' => '123',
                    'maxlength' => 3,
                    'class' => 'form-control',
                ],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Le CVV est obligatoire']),
                    new Assert\Regex([
                        'pattern' => '/^\d{3}$/',
                        'message' => 'Le CVV doit contenir 3 chiffres'
                    ])
                ]
            ])
            ->add('isDefault', CheckboxType::class, [
                'label' => 'Définir comme carte par défaut',
                'required' => false,
                'attr' => ['class' => 'form-check-input']
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => CreditCard::class,
        ]);
    }
}
