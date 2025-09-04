<?php

namespace App\Controller;

use App\Form\MessageFormType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(Request $request): Response
    {

        $faq = [[
                "Cela coûte combien ?",
                "Les honoraires de votre avocat pour la vente du fonds de commerce sont de 2 % hors taxes du prix de cession sous réserve d’un forfait minimum de 1800 euros hors taxes)<br>Les tarifs sont connus à l’avance et transparents<br>Pas de surprise les honoraires font l’objet d’un devis préalable.",
            ], [
                "Y a-t-il un impôt, des frais ?",
                "La vente du fonds de commerce est soumis à l’impôt : les droits d’enregistrement<br>Ils sont de 3 % du prix jusqu’à 200.000 € avec un abattement de 23.000 €. Pour la fraction du prix supérieure à 200.000 € le taux est de 5 %.<br>Utiliser notre outil de simulation de calcul des droits<br>La vente doit être publiée dans un journal d’annonce légale. Le tarif dépend du nombre de caractère. Nous veillons à limiter le texte de l’annonce pour ne pas entraîner des coûts inutiles.<br>Le tarif de l’annonce légale est compris entre 150 et 200 € TTC.<br>Les frais sont à la charge de l’acquéreur du fonds de commerce.<br>Le devis mentionne les impôts et frais.",
            ], [
                "Est-ce long ?",
                "Le délai moyen est de trois mois entre la remise des pièces à votre avocat et la signature de la vente.<br>Mais nous pouvons accélérer s’il le faut !<br>Toutes les étapes de la ventes sont exposées ici : <a href='".$this->generateUrl('app_process')."'>schéma process</a>",
            ], [
                "Pourquoi faire appel à un avocat ?",
                "En tant que spécialiste et grâce à son expérience votre avocat a une connaissance des enjeux de la vente et assure sa sécurité.<br>Il connaît votre métier et saura vous apporter des conseils non seulement en matière juridique, mais également d’ordre fiscaux, sociaux ou administratifs.<br>Votre avocat a développé une connaissance de certains secteurs spécifiques :<br>cafés hôtels et restaurants<br>tabac<br>boulangerie pâtisserie<br>médical : officine de pharmacie – ambulances – optique<br>Votre avocat rédige les documents obligatoires pour la vente, en conformité avec les disposition légales et les formalités fiscales.<br>Votre avocat vous aide dans les problèmes rencontrés : bail expiré – autorisation de travaux par la copropriété (extraction, percement de façade, enseignes…)",
            ], [
                "Qui paie les honoraires ?",
                "Les honoraires sont usuellement à la charge de l’acheteur",
            ], [
                "Quand le vendeur reçoit-il le prix de vente ?",
                "Le prix est consigné entre les mains de l’avocat, le temps des formalités et dans l’attente de l’expiration des délais d’opposition.<br>Le séquestre est une obligation légale.<br>Nous nous efforçons de limiter le plus possible la consignation du prix.<br>Un premier versement est toujours réalisé au moment de la signature."
            ]];


        $acompagnements = [
            "La phase de négociation",
            //  : votre avocat vous aide pour la négociation du prix de vente, grâce à son expérience et à sa connaissance du marché",
            "La signature du compromis de vente du fonds de commerce",
            "La levée du droit de préemption urbain",
            "L’information des salariés",
            "L’obtention du crédit",
            "La signature de l’acte de vente du fonds de commerce",
            "La réalisation des formalités et l’obtention du k-bis",
            "Le séquestre des fonds"
        ];

        $form = $this->createForm(MessageFormType::class); 
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $data = $form->getData();

        }

        return $this->render('index.html.twig', [
            'form' => $form,
            'controller_name' => 'HomeController',
            'faq' => $faq,
            'acompagnements' => $acompagnements
        ]);
    }

    #[Route('/mention-legal', name: 'app_mention_legal')]
    public function mentionLegale(): Response
    {
        return $this->render('mention-legale.html.twig', [
            'controller_name' => 'HomeController',
        ]);
    }

    #[Route('/process', name: 'app_process')]
    public function process(): Response
    {

        return $this->file('media/CHRONOLOGIE CESSION DE FONDS.pdf', null, ResponseHeaderBag::DISPOSITION_INLINE);
    }
}
