<?php

namespace App\Form;

use App\Entity\Order;
use App\Enum\OrderStatus;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Form\CallbackTransformer;

class OrderType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('status', ChoiceType::class, [
                'label' => 'order.status',
                'choices' => [
                    'order.pending' => OrderStatus::PENDING->value,
                    'order.preparing' => OrderStatus::PREPARING->value,
                    'order.shipped' => OrderStatus::SHIPPED->value,
                    'order.delivered' => OrderStatus::DELIVERED->value,
                    'order.cancelled' => OrderStatus::CANCELLED->value,
                ],
                'choice_value' => function($value) {
                    return $value instanceof OrderStatus ? $value->value : $value;
                },
                'expanded' => false,
                'multiple' => false,
                'constraints' => [
                    new Assert\NotBlank(['message' => 'form.status_required']),
                ],
                'attr' => ['class' => 'form-select form-select-lg'],
            ])
        ;

        // Add transformer to convert string to OrderStatus enum
        $builder->get('status')->addModelTransformer(new CallbackTransformer(
            function($value) {
                // Object to string
                if ($value instanceof OrderStatus) {
                    return $value->value;
                }
                return $value;
            },
            function($value) {
                // String to object
                if (is_string($value)) {
                    return OrderStatus::from($value);
                }
                return $value;
            }
        ));
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Order::class,
        ]);
    }
}
