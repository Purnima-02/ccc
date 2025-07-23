<?php

namespace Domain\Terminal\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Domain\Terminal\ViewModels\TerminalViewModel;

class TerminalController extends Controller
{

    public const INDEX_ROUTE = 'admin.terminals.index';

    public function index(): InertiaResponse|RedirectResponse
    {
        $viewModel = new TerminalViewModel();

        return Inertia::render('Terminals/Index', $viewModel);
    }
}
