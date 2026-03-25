<?php

namespace App\Controller;

use App\Service\FirmwareMatcher;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\BrowserKit\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ApiController extends AbstractController
{
    #[Route('/api', name: 'app_api')]
    public function index(): Response
    {
        return $this->render('api/index.html.twig', [
            'controller_name' => 'ApiController',
        ]);
    }

    #[Route('/api/software/version', methods: ['POST'])]
    public function match(Request $request, FirmwareMatcher $matcher): JsonResponse
    {
        $version = $request->request->get('version');
        $hwVersion = $request->request->get('hwVersion');

        if (!$version || !$hwVersion) {
            return $this->json(['msg' => 'Missing fields'], 400);
        }

        return $this->json($matcher->match($version, $hwVersion));
    }
}
