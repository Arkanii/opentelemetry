<?php

namespace App\Controller;

use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HelloController extends AbstractController
{
    public function __construct(
        private readonly LoggerInterface $logger
    )
    {
    }

    #[Route('/', name: 'app_hello')]
    public function index(): Response
    {
        $this->logger->error("Hello");

        return $this->render('hello/index.html.twig', [
            'controller_name' => 'HelloController',
        ]);
    }
}
