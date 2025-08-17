<?php
// src/Controller/AuthController.php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use function DrizzlePHP\{eq, gt, like};
use App\Services\DrizzleService;
use App\Schema\UserTable;

class LoginController extends AbstractController
{
    public function __construct(
        private DrizzleService $drizzleService
        
    ) {}
	#[Route('/auth/login', name: 'auth_login', methods: ['GET'])]
    public function login(Request $request): JsonResponse
    {
		$users = new UserTable();

		// Type-safe queries
		$results = $this->drizzleService->getDb()->select()
			->from($users)
			//->where(eq($users->id, 5))
			->fetchAll();
		return $this->json(['msg' => $results], 200);

	}
}
