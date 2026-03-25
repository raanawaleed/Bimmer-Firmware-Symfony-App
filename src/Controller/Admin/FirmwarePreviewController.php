<?php

namespace App\Controller\Admin;

use App\Service\FirmwareMatcher;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class FirmwarePreviewController extends AbstractController
{
    #[Route('/admin/firmware/preview', methods: ['POST'])]
    public function preview(Request $request, FirmwareMatcher $matcher): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        return $this->json($matcher->preview($data));
    }
}
