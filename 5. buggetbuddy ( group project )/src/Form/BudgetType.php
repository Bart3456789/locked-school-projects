<?php

namespace App\Form;

use App\Entity\Transaction;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Positive;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

/**
 * The form for adding a transaction (used on /budget/create by BudgetController::add()).
 *
 * A Symfony form class describes the fields; Symfony then builds the HTML, reads
 * the submitted values, checks them, and writes them into a Transaction object.
 * The field names ('type', 'amt', 'description') must match the property names
 * in the Transaction entity, because the form fills those properties directly.
 */
class BudgetType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Income or expense. The labels on the left are shown to the user, the
            // values on the right are what gets stored. The template turns these
            // radio buttons into the "Inkomsten | Uitgaven" toggle.
            ->add('type', ChoiceType::class, [
                'label' => 'Soort',
                'choices' => [
                    'Inkomsten' => Transaction::TYPE_INCOME,
                    'Uitgaven' => Transaction::TYPE_EXPENSE,
                ],
                'expanded' => true, // radio buttons
            ])
            // The amount. MoneyType shows a "€" in front of the field and accepts
            // Dutch notation like 12,50. The Positive rule rejects 0 and negative numbers.
            ->add('amt', MoneyType::class, [
                'label' => 'Bedrag',
                'currency' => 'EUR',
                'constraints' => [new Positive(message: 'Het bedrag moet groter dan 0 zijn.')],
            ])
            // A short text such as "Boodschappen".
            ->add('description', TextType::class, [
                'label' => 'Omschrijving',
            ])
            // The submit button (its label "Opslaan" is set in the template).
            ->add('save',SubmitType::class)
    ;}

    // data_class tells Symfony which class this form fills in.
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Transaction::class, //transaction class oproep
        ]);
    }
}