<?php

namespace App\Form;

use App\Entity\Product;
use App\Entity\Category;
use App\Entity\Size;
use App\Enum\ProductStatus;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class ProductType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom du produit',
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Le nom du produit est requis']),
                    new Assert\Length(['min' => 3, 'minMessage' => 'Le nom doit contenir au moins 3 caractères']),
                ],
                'attr' => ['class' => 'form-control', 'placeholder' => 'Entrez le nom du produit'],
            ])
            ->add('price', MoneyType::class, [
                'label' => 'Prix',
                'currency' => 'EUR',
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Le prix est requis']),
                    new Assert\GreaterThan(['value' => 0, 'message' => 'Le prix doit être supérieur à 0']),
                ],
                'attr' => ['class' => 'form-control', 'placeholder' => '0.00'],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'constraints' => [
                    new Assert\NotBlank(['message' => 'La description est requise']),
                ],
                'attr' => ['class' => 'form-control', 'rows' => 5, 'placeholder' => 'Entrez la description du produit'],
            ])
            ->add('description_fr', TextareaType::class, [
                'label' => 'Description (FR)',
                'required' => false,
                'constraints' => [
                    new Assert\NotBlank(['message' => 'La description française est requise']),
                    new Assert\Length(['min' => 10, 'minMessage' => 'La description doit contenir au moins 10 caractères']),
                ],
                'attr' => ['class' => 'form-control', 'rows' => 5, 'placeholder' => 'Entrez la description en français'],
            ])
            ->add('description_en', TextareaType::class, [
                'label' => 'Description (EN)',
                'required' => false,
                'constraints' => [
                    new Assert\NotBlank(['message' => 'La description anglaise est requise']),
                    new Assert\Length(['min' => 10, 'minMessage' => 'La description doit contenir au moins 10 caractères']),
                ],
                'attr' => ['class' => 'form-control', 'rows' => 5, 'placeholder' => 'Enter the description in English'],
            ])
            ->add('stock', IntegerType::class, [
                'label' => 'Stock',
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Le stock est requis']),
                    new Assert\GreaterThanOrEqual(['value' => 0, 'message' => 'Le stock ne peut pas être négatif']),
                ],
                'attr' => ['class' => 'form-control', 'min' => 0],
                'help' => 'Mettez 0 pour une précommande. Le statut sera calculé automatiquement (précommande, disponible ou rupture de stock)',
            ])
            ->add('category', EntityType::class, [
                'label' => 'Catégorie',
                'class' => Category::class,
                'choice_label' => 'name',
                'placeholder' => 'Sélectionnez une catégorie',
                'constraints' => [
                    new Assert\NotBlank(['message' => 'La catégorie est requise']),
                ],
                'attr' => ['class' => 'form-select'],
            ])
            ->add('sizes', EntityType::class, [
                'label' => 'Tailles',
                'class' => Size::class,
                'choice_label' => 'size',
                'multiple' => true,
                'expanded' => true,
                'required' => false,
                'attr' => ['class' => 'form-check-input'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Product::class,
        ]);
    }
}
