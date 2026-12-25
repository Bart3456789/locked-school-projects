<?php

namespace App\Controller;

use App\Entity\Person;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Form\BudgetType;
use App\Entity\Transaction;
use App\Repository\TransactionRepository;

/**
 * Handles everything to do with a user's transactions (their "budget"):
 * adding a new transaction and showing the list of saved transactions.
 *
 * Every method below is linked to a URL with a #[Route] attribute. When a browser
 * visits that URL, Symfony calls the method and sends the Response it returns back
 * to the browser (usually an HTML page rendered from a Twig template).
 *
 * Access: the URLs /budget..., /form... and /result... are only reachable for
 * logged-in users. That is not checked here but in config/packages/security.yaml
 * (the access_control section), which redirects visitors to the login page.
 */
final class BudgetController extends AbstractController
{

    /**
     * Shows the "add transaction" form and saves it when it is submitted.
     *
     * This one method handles both steps:
     *  - GET request (user opens the page): the form is not submitted yet, so we
     *    skip the if-block and just render the empty form.
     *  - POST request (user clicks "Opslaan"): handleRequest() copies the posted
     *    values into the $budget object and runs the validation rules from BudgetType.
     *    If everything is valid we save it and redirect; if not, we render the form
     *    again and Symfony shows the error messages next to the fields.
     */
    #[Route('/budget/create', name: 'app_budget_create')]
    public function add(Request $request, EntityManagerInterface $entityManager): Response
    {
        // An empty Transaction object; the form fills it with what the user types.
        $budget = new Transaction();
        $form = $this->createForm(BudgetType::class, $budget);

        // Reads the POST data (if any) and puts it into $budget.
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // A transaction always belongs to the logged-in user. The form has no
            // "user" field on purpose, so nobody can save a transaction for someone else.
            $budget->setUser($this->getUser());

            // persist() tells Doctrine to track the new object,
            // flush() actually runs the INSERT query on the database.
            $entityManager->persist($budget);
            $entityManager->flush();

            // A flash message is stored in the session and shown once on the next
            // page (see the app.flashes loop in base.html.twig).
            $this->addFlash('success', 'Budget is toegevoegd!');

            // Redirect after a successful POST so refreshing the page does not
            // submit the form a second time (the "Post/Redirect/Get" pattern).
            return $this->redirectToRoute('app_read');
        }

        // First visit, or the form had errors: show the form.
        return $this->render('budget_create/index.html.twig', [
            'form' => $form,
        ]);
    }

    /**
     * Test page: shows the name and email of the person with the given id,
     * e.g. /budget/2 shows person number 2. {user} in the route is passed to the
     * method as the $user argument. If no person has that id, find() returns null
     * and the template shows "Gebruiker niet gevonden".
     */
    #[Route('/budget/{user}', name: 'app_budget')]
    public function show(EntityManagerInterface $entityManager, int $user): Response
    {
        // 1. Haal de $user op
        $user = $entityManager->getRepository(Person::class)->find($user);

        // 2. Assign $user aan de twig
        return $this->render('budget/index.html.twig', [
            'user' => $user,
        ]);
        //Change $user to $budget
    }

    /**
     * Old route that is no longer linked from the site.
     * NOTE: the template budget/create-budget.html.twig does not exist, so visiting
     * /form/create gives an error. Transactions are added via /budget/create (add()).
     */
    #[Route('/form/create', name: 'app_create')]
    public function create(): Response
    {
        return $this->render('budget/create-budget.html.twig', [
            'controller_name' => 'BudgetController'
        ]);
    }

    /**
     * The "Transacties" page: lists all transactions of the logged-in user,
     * with the totals (income, expenses, balance) shown above the list.
     *
     * Symfony automatically passes in the TransactionRepository (this is called
     * "dependency injection"); the repository is the class that runs database
     * queries for Transaction objects.
     */
    #[Route('/result/read', name: 'app_read')]
    public function read(TransactionRepository $transactionRepository): Response
    {
        // getUser() returns the Person who is logged in. security.yaml guarantees
        // that only logged-in users reach this page, so it is never null here.
        /** @var Person $user */
        $user = $this->getUser();

        // All transactions of this user, newest first.
        // Same as: SELECT * FROM transaction WHERE user_id = ? ORDER BY id DESC
        $transactions = $transactionRepository->findBy(['user' => $user], ['id' => 'DESC']);

        // Total income and total expenses, e.g. ['income' => 2573.0, 'expense' => 1573.59].
        // The balance ("saldo") is income minus expenses.
        $totals = $transactionRepository->getTotalsForUser($user);
        $total = $totals[Transaction::TYPE_INCOME] - $totals[Transaction::TYPE_EXPENSE];

        // These variables become available in the Twig template under the same names.

        return $this->render('budget/read-budget.html.twig', [
            'transactions' => $transactions,
            'totals' => $totals,
            'total' => $total,
        ]);
    }
}
