<?php
// src/Controller/DashboardController.php
namespace App\Controller;

use App\Repository\TuteurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\HttpFoundation\Response;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'dashboard')]
    public function index(SessionInterface $session, TuteurRepository $tuteurRepo): Response
    {
        $tuteurId = $session->get('tuteur_id');
        $tuteur = $tuteurRepo->find($tuteurId);

        // Redirige vers login si pas connecté
        if (!$tuteurId) {
            return $this->redirectToRoute('login');
        }

        $tuteur = $tuteurRepo->find($tuteurId);

        if (!$tuteur) {
            $this->addFlash('error', 'Tuteur introuvable');
            return $this->redirectToRoute('login');
        }

        // Transforme les collections Doctrine en tableaux PHP
        $etudiants = $tuteur->getEtudiants()->toArray();
        $visites = $tuteur->getVisites()->toArray();

        // Trie les visites par date asc
        usort($visites, function($a, $b) {
            return $a->getDate() <=> $b->getDate();
        });

        return $this->render('dashboard.html.twig', [
            'tuteur' => $tuteur,
            'etudiants' => $etudiants,
            'visites' => $visites,
        ]);
    }
}
