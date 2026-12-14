<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\NotBlank;

class PortailController extends AbstractController
{
    #[Route('/', name: 'accueil')]
    public function accueil(): Response
    {
        return $this->render('portail/accueil.html.twig');
    }

    #[Route('/cv', name: 'cv')]
    public function cv(): Response
    {
        return $this->render('portail/cv.html.twig');
    }

    #[Route('/cv/telecharger', name: 'telecharger_cv')]
    public function telechargerCv(Request $request): Response
    {
        $session = $request->getSession();

        if (!$session->get('cv_download_authorized', false)) {
            $this->addFlash('warning', 'Veuillez renseigner le formulaire avant de télécharger le CV.');
            return $this->redirectToRoute('contact');
        }

        $session->remove('cv_download_authorized');

        $cheminPdf = $this->getParameter('kernel.project_dir') . '/public/CV_julien.pdf';

        if (!is_file($cheminPdf)) {
            throw $this->createNotFoundException(
                'Le fichier PDF du CV est introuvable. Placez-le dans public/CV_julien.pdf.'
            );
        }

        $response = new BinaryFileResponse($cheminPdf);
        $response->setContentDisposition(
            ResponseHeaderBag::DISPOSITION_ATTACHMENT,
            'CV-Julien-GONON.pdf'
        );

        return $response;
    }

    #[Route('/loisirs', name: 'loisirs')]
    public function loisirs(): Response
    {
        return $this->render('portail/loisirs.html.twig');
    }

    #[Route('/portfolio', name: 'portfolio')]
    public function portfolio(): Response
    {
        return $this->render('portail/portfolio.html.twig');
    }

    #[Route('/projets', name: 'projects')]
    public function projects(): Response
    {
        return $this->render('portail/projects.html.twig');
    }

    // Page de téléchargement du CV
    #[Route('/contact', name: 'contact')]
    public function contact(Request $request): Response
    {
        $form = $this->createFormBuilder()
            ->add('nom', TextType::class, [
                'label' => 'Nom',
                'constraints' => [new NotBlank(message: 'Le nom est obligatoire.')],
            ])
            ->add('prenom', TextType::class, [
                'label' => 'Prénom',
                'constraints' => [new NotBlank(message: 'Le prénom est obligatoire.')],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'constraints' => [
                    new NotBlank(message: "L'email est obligatoire."),
                    new Email(message: 'Cet email est invalide.'),
                ],
            ])
            ->add('envoyer', SubmitType::class, [
                'label' => 'Télécharger mon CV',
                'attr' => ['class' => 'btn-solid theme-primary'],
            ])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $request->getSession()->set('cv_download_authorized', true);
            return $this->redirectToRoute('telecharger_cv');
        }

        return $this->render('portail/contact.html.twig', ['form' => $form]);
    }
}
