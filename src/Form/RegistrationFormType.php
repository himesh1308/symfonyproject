<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\IsTrue;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Callback;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Full Name',
                'required' => true,
                'attr' => ['class' => 'form-control form-control-lg'],
                'row_attr' => ['class' => 'mb-3'],
                'constraints' => [
                    new NotBlank(),
                    new Length(['min' => 2, 'max' => 10]),
                ]
            ])
            ->add('email', TextType::class, [
                'label' => 'Email:',
                'attr' => ['class' => 'form-control'],
                'row_attr' => ['class' => 'form-group'],
                'constraints' => [
                    new NotBlank(),
                    new Length(['min' => 15, 'max' => 35]),
                    new Email(['message' => 'Invalid email format']),
                ]
            ])
            ->add('plainPassword', PasswordType::class, [
                'label' => 'Password',
                'mapped' => false,
                'attr' => ['class' => 'form-control form-control-lg', 'autocomplete' => 'new-password'],
                'row_attr' => ['class' => 'mb-3'],
                'constraints' => [
                    new NotBlank(['message' => 'Please enter a password']),
                    new Length([
                        'min' => 6,
                        'minMessage' => 'Your password should be at least {{ limit }} characters',
                        'max' => 11,
                    ]),
                ],
            ])
            ->add('repeatPassword', PasswordType::class, [
                'label' => 'Repeat Password',
                'mapped' => false,
                'attr' => ['class' => 'form-control form-control-lg', 'autocomplete' => 'new-password'],
                'row_attr' => ['class' => 'mb-3'],
                'constraints' => [
                    new NotBlank([
                        'message' => 'Please repeat your password',
                    ]),
                ],
            ])
            ->add('agreeTerms', CheckboxType::class, [
                'label' => 'I agree to the terms',
                'mapped' => false,
                'row_attr' => ['class' => 'form-check mb-3'],
                'attr' => ['class' => 'form-check-input'],
                'label_attr' => ['class' => 'form-check-label'],
                'constraints' => [
                    new IsTrue([
                        'message' => 'You should agree to our terms.',
                    ]),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,


            'constraints' => [
                new Callback([$this, 'validatePasswords']),
            ],
        ]);
    }

    public function validatePasswords($data, ExecutionContextInterface $context)
    {
        $form = $context->getRoot();

        $password = $form->get('plainPassword')->getData();
        $repeat = $form->get('repeatPassword')->getData();

        if ($password !== $repeat) {
            $context->buildViolation('Passwords do not match.')
                ->atPath('repeatPassword')
                ->addViolation();
        }
    }
}
