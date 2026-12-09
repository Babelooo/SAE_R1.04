<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PortailController extends AbstractController
{
    #[Route('/projet', name: 'app_projet')]
    public function index(): Response
    {
        return $this->render('portail/projet.html.twig', [
            'controller_name' => 'PortailController',
        ]);
    }
    #[Route('/', name: 'app_acceuil')]
    public function acceuil(): Response
    {

         return $this->render('portail/acceuil.html.twig', [
            'title' => 'Accueil'
         ]);
    }
    #[Route('/apropos', name: 'app_apropos')]
    public function apropos(): Response
    {

         return $this->render('portail/apropos.html.twig', [
            'title' => 'À propos'
         ]);
    }
        #[Route('/veilletech', name: 'app_veilletech')]
    public function veilletech(): Response
    {

         return $this->render('portail/veilletech.html.twig', [
            'title' => 'Veille technologique'
         ]);
    }
    #[Route('/portfolio', name: 'app_portfolio')]
    public function portfolio(): Response
    {

         return $this->render('portail/portfolio.html.twig', [
            'title' => 'Portfolio'
         ]);
    }
}
