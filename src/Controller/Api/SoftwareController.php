<?php

namespace App\Controller\Api;

use App\Service\FirmwareMatcher;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class SoftwareController extends AbstractController
{
    #[Route('/api/software/version', name: 'api_software_version', methods: ['POST'])]
    public function match(Request $request, FirmwareMatcher $matcher): JsonResponse
    {
        return $this->json(
            $matcher->match(
                $request->request->get('version'),
                $request->request->get('hwVersion')
            )
        );
    }
}
