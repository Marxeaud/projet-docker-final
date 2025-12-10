<?php
// src/Controller/VisiteController.php
namespace App\Controller;

use App\Entity\Visite;
use App\Form\VisiteType;
use App\Form\CompteRenduType;
use App\Repository\VisiteRepository;
use App\Repository\EtudiantRepository;
use App\Repository\TuteurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;

class VisiteController extends AbstractController
{
    #[Route('/etudiants/{id}/visites', name: 'visites_list')]
public function list(
    int $id,
    SessionInterface $session,
    EtudiantRepository $etudiantRepo,
    VisiteRepository $visiteRepo,
    Request $request
): Response {
    $tuteurId = $session->get('tuteur_id');
    $etudiant = $etudiantRepo->find($id);
    if (!$tuteurId || $etudiant->getTuteur()->getId() !== $tuteurId) {
        $this->addFlash('danger', 'Accès refusé');
        return $this->redirectToRoute('dashboard');
    }

    // Récupération des filtres depuis GET
    $statut = $request->query->get('statut');
    $order = $request->query->get('order', 'ASC');

    $visites = $visiteRepo->findByEtudiantWithFilterAndSort($id, $statut, $order);

    return $this->render('visite/list.html.twig', [
        'visites' => $visites,
        'etudiant' => $etudiant,
        'statut' => $statut,
        'order' => $order
    ]);
}

    #[Route('/etudiants/{id}/visites/new', name: 'visites_new')]
    public function new(int $id, Request $request, SessionInterface $session, EtudiantRepository $etudiantRepo, \Doctrine\ORM\EntityManagerInterface $em): Response
    {
        $tuteurId = $session->get('tuteur_id');
        $etudiant = $etudiantRepo->find($id);
        if (!$tuteurId || $etudiant->getTuteur()->getId() !== $tuteurId) {
            $this->addFlash('danger', 'Accès refusé');
            return $this->redirectToRoute('dashboard');
        }

        $visite = new Visite();
        $visite->setEtudiant($etudiant);
        $visite->setTuteur($etudiant->getTuteur());
        $visite->setStatut('prévue');

        $form = $this->createForm(VisiteType::class, $visite);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($visite);
            $em->flush();
            $this->addFlash('success', 'Visite ajoutée');
            return $this->redirectToRoute('visites_list', ['id' => $id]);
        }

        return $this->render('visite/new.html.twig', ['form' => $form->createView(),'etudiant' => $etudiant ]);
    }

    #[Route('/visites/{id}/edit', name: 'visites_edit')]
    public function edit(Visite $visite, Request $request, SessionInterface $session, \Doctrine\ORM\EntityManagerInterface $em): Response
    {
        $tuteurId = $session->get('tuteur_id');
        if (!$tuteurId || $visite->getTuteur()->getId() !== $tuteurId) {
            $this->addFlash('danger', 'Accès refusé');
            return $this->redirectToRoute('dashboard');
        }

        $form = $this->createForm(VisiteType::class, $visite);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Visite modifiée');
            return $this->redirectToRoute('visites_list', ['id' => $visite->getEtudiant()->getId()]);
        }

        return $this->render('visite/edit.html.twig', ['form' => $form->createView(), 'etudiant' => $visite->getEtudiant()]);
    }
    #[Route('/visites/{id}/compte-rendu', name: 'visites_compte_rendu')]
    public function compteRendu(Visite $visite, Request $request, SessionInterface $session, \Doctrine\ORM\EntityManagerInterface $em): Response
    {
        $tuteurId = $session->get('tuteur_id');
        if (!$tuteurId || $visite->getTuteur()->getId() !== $tuteurId) {
            $this->addFlash('danger', 'Accès refusé');
            return $this->redirectToRoute('dashboard');
        }

        $form = $this->createForm(CompteRenduType::class, $visite);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Compte-rendu enregistré');
            return $this->redirectToRoute('visites_list', ['id' => $visite->getEtudiant()->getId()]);
        }

        return $this->render('visite/compte_rendu.html.twig', [
            'form' => $form->createView(),
            'visite' => $visite
        ]);
    }
}