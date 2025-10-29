<?php

namespace App\Controller;

use App\Repository\EventRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


#[Route('/event')]
final class EventController extends AbstractController
{
    #[Route('/', name: 'app_event')]
    public function events(EventRepository $er): Response
    {
        $events = $er->findAll();
        return $this->render('event/list.html.twig', [
            'events' => $events,
        ]);
    }
}

#[Route('/new',name="app_event_new")]
public function newEvent(Request $r , EntityManagerInterface $em): Response
