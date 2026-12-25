<?php

namespace App\Form;

use App\Entity\Person;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

/**
 * The sign-up form on /register (used by SecurityController::register()).
 * It fills a new Person object with a name and email, and asks for the password twice.
 * Each 'constraints' list holds validation rules; when one fails, the form shows
 * the Dutch message next to the field and nothing is saved.
 */
class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Naam',
                'constraints' => [new NotBlank(message: 'Vul je naam in.')],
            ])
            ->add('email', EmailType::class, [
                'label' => 'E-mailadres',
                'constraints' => [
                    new NotBlank(message: 'Vul je e-mailadres in.'),
                    new Email(message: 'Dit is geen geldig e-mailadres.'),
                ],
            ])
            // RepeatedType renders two password fields ("Wachtwoord" and "Herhaal
            // wachtwoord") and gives the 'invalid_message' error if they differ.
            // 'mapped' => false: the form does NOT write this value into Person,
            // because only the hashed version may be stored. The controller reads
            // it, hashes it and calls setPassword() with the hash.
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'mapped' => false,
                'first_options' => [
                    'label' => 'Wachtwoord',
                    'attr' => ['autocomplete' => 'new-password'],
                ],
                'second_options' => [
                    'label' => 'Herhaal wachtwoord',
                    'attr' => ['autocomplete' => 'new-password'],
                ],
                'invalid_message' => 'De wachtwoorden komen niet overeen.',
                'constraints' => [
                    new NotBlank(message: 'Vul een wachtwoord in.'),
                    // At least 8 characters. The max of 4096 protects the server
                    // against extremely long passwords, which are slow to hash.
                    new Length(
                        min: 8,
                        max: 4096,
                        minMessage: 'Je wachtwoord moet minimaal {{ limit }} tekens bevatten.',
                    ),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Person::class,
        ]);
    }
}
