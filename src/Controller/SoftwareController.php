<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SoftwareController extends AbstractController
{
    #[Route('/software-download')]
    public function index(): Response
    {
        return $this->render('software/index.html.twig');
    }
}
