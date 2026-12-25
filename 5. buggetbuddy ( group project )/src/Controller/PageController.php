<?php

namespace App\Controller;

use App\Entity\Person;
use App\Repository\TransactionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * The general pages of the site: home/dashboard, insights (charts) and contact.
 * These pages are public; when a user is logged in they also show that user's own numbers.
 */
final class PageController extends AbstractController
{
    /**
     * The home page. It has two versions (the template picks one with {% if app.user %}):
     *  - visitors see a landing page that explains Budget Buddy;
     *  - logged-in users see their dashboard with totals and recent transactions.
     * Both versions show 4 random budget tips.
     */
    #[Route('/home', name: 'home')]
    public function home(TransactionRepository $transactionRepository): Response
    {
        // All possible tips. Every page load picks 4 random ones (see below).
        $budgetTips = [
            "Houd elke uitgave bij — zelfs kleine bedragen tellen op.",
            "Maak een realistisch maandbudget en houd je eraan.",
            "Betaal eerst jezelf — spaar voordat je uitgeeft.",
            "Automatiseer je spaargeld om het moeiteloos te maken.",
            "Stel specifieke financiële doelen om gemotiveerd te blijven.",
            "Vermijd impulsaankopen; wacht 24 uur voordat je iets koopt.",
            "Kook thuis in plaats van uit eten te gaan.",
            "Annuleer ongebruikte abonnementen of lidmaatschappen.",
            "Gebruik contant geld voor dagelijkse uitgaven om te voorkomen dat je te veel uitgeeft.",
            "Doe boodschappen met een lijst en nooit als je honger hebt.",
            "Plan je maaltijden wekelijks om voedselverspilling te verminderen.",
            "Koop huismerken in plaats van merkproducten.",
            "Vergelijk prijzen voordat je grote aankopen doet.",
            "Los schulden met hoge rente zo snel mogelijk af.",
            "Gebruik het openbaar vervoer of carpool om brandstof te besparen.",
            "Onderhandel over rekeningen — vaak kun je betere tarieven krijgen.",
            "Voorkom te late betalingen door herinneringen in te stellen.",
            "Evalueer je budget maandelijks en pas het aan indien nodig.",
            "Koop in bulk voor producten die je regelmatig gebruikt.",
            "Gebruik een budgetteringsapp om inkomsten en uitgaven bij te houden.",
            "Houd een noodfonds aan voor onverwachte uitgaven.",
            "Vermijd creditcardschulden; betaal het saldo elke maand volledig af.",
            "Beperk online shoppen door opgeslagen kaarten te verwijderen.",
            "Spaar meevallers zoals bonussen of belastingteruggaven in plaats van ze uit te geven.",
            "Schrijf je uit voor marketingmails om verleidingen te verminderen.",
            "Doe het zelf wanneer mogelijk in plaats van hulp in te huren.",
            "Verkoop spullen die je niet meer gebruikt om extra geld te verdienen.",
            "Neem geen leningen voor luxeartikelen.",
            "Plan gratis of goedkope vormen van ontspanning.",
            "Stel automatische betalingen in om gemiste rekeningen te voorkomen.",
            "Beoordeel je verzekeringsplannen jaarlijks voor betere tarieven.",
            "Koop tweedehands meubels of kleding.",
            "Begin vroeg met investeren — zelfs kleine bedragen tellen.",
            "Vermijd het te vaak upgraden van je telefoon of gadgets.",
            "Stel een uitgavenlimiet in voor cadeaus en vieringen.",
            "Houd je aan de ‘50/30/20’-budgetregel.",
            "Bewaar je spaargeld op een aparte rekening.",
            "Volg regelmatig je nettovermogen om vooruitgang te zien.",
            "Vermijd geldautomaten met kosten — gebruik het netwerk van je eigen bank.",
            "Daag jezelf uit tot een ‘niets-uitgeven’-weekend."
        ];

        // shuffle() puts the array in a random order, array_slice() takes the first 4.
        // That is why the "Andere tips" link (which just reloads the page) shows new tips.
        shuffle($budgetTips);
        $randomTips = array_slice($budgetTips, 0, 4);

        // getUser() returns the logged-in Person, or null for a visitor.
        // Only for a logged-in user do we load numbers for the dashboard;
        // for visitors $totals stays null and $recent stays empty.
        $user = $this->getUser();
        $totals = null;
        $recent = [];
        if ($user instanceof Person) {
            // Total income/expenses, and the 5 newest transactions (findBy's 3rd argument is the limit).
            $totals = $transactionRepository->getTotalsForUser($user);
            $recent = $transactionRepository->findBy(['user' => $user], ['id' => 'DESC'], 5);
        }

        return $this->render('pagecontroller/home.html.twig', [
            'tips' => $randomTips,
            'totals' => $totals,
            'recent' => $recent,
        ]);
    }

    /**
     * The "Inzichten" page with the pie chart and bar chart.
     *
     * The charts themselves are drawn in the browser by JavaScript (Chart.js, see
     * assets/js/pie-chart.js and bar-chart.js). This method only calculates the two
     * numbers the charts need: total income and total expenses. The template puts
     * them in a data-values attribute on each <canvas>, where the JavaScript reads them.
     */
    #[Route('/money_facts', name: 'money-facts')]
    public function moneyFacts(TransactionRepository $transactionRepository): Response
    {
        $user = $this->getUser();

        // A visitor has no numbers of their own: $totals = null makes the template
        // show a "log in" message instead of the charts.
        $totals = $user instanceof Person ? $transactionRepository->getTotalsForUser($user) : null;

        return $this->render('pagecontroller/index.html.twig', [
            'totals' => $totals,
        ]);
    }
    /**
     * The contact page. It only shows fixed information (phone, email, address, map),
     * so no data has to be loaded.
     */
    #[Route('/contact', name: 'contact')]
    public function contact(): Response
    {
        return $this->render('pagecontroller/contact.html.twig', [
            'controller_name' => 'PageController',
        ]);
    }
}
