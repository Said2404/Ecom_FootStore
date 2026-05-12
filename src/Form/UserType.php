<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, [
                'label' => 'form.email',
                'disabled' => true,
                'constraints' => [
                    new Assert\NotBlank(['message' => 'validation.not_blank']),
                    new Assert\Email(['message' => 'validation.invalid_email']),
                ],
                'attr' => ['class' => 'form-control'],
            ])
            ->add('firstName', TextType::class, [
                'label' => 'form.first_name',
                'constraints' => [
                    new Assert\NotBlank(['message' => 'validation.not_blank']),
                    new Assert\Length(['min' => 2, 'minMessage' => 'validation.min_8_chars']),
                ],
                'attr' => ['class' => 'form-control'],
            ])
            ->add('lastName', TextType::class, [
                'label' => 'form.last_name',
                'constraints' => [
                    new Assert\NotBlank(['message' => 'validation.not_blank']),
                    new Assert\Length(['min' => 2, 'minMessage' => 'validation.min_8_chars']),
                ],
                'attr' => ['class' => 'form-control'],
            ])
            ->add('roles', ChoiceType::class, [
                'label' => 'ui.roles',
                'choices' => [
                    'admin.role_user_required' => 'ROLE_USER',
                    'admin.role_admin_optional' => 'ROLE_ADMIN',
                ],
                'multiple' => true,
                'expanded' => true,
                'attr' => ['class' => 'form-check-input'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
